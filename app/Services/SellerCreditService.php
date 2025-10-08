<?php

namespace App\Services;

use App\Model\SellerCustomerCredit;
use App\Model\SellerCreditTransaction;
use App\User;
use App\Model\Seller;
use App\Model\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\CPU\Convert;

class SellerCreditService
{
    /**
     * Give credit to a customer
     */
    public function giveCredit($seller_id, $customer_id, $amount, $notes = null, $expiry_date = null, $settled_amount = null)
    {
        try {
            DB::beginTransaction();

            // Convert amount to USD
            $amount_usd = Convert::usd($amount);
            $settled_amount_usd = $settled_amount ? Convert::usd($settled_amount) : 0;

            // Always create a new credit record for each credit given
            $credit = SellerCustomerCredit::create([
                'seller_id' => $seller_id,
                'customer_id' => $customer_id,
                'credit_amount' => $amount_usd,
                'used_amount' => 0,
                'remaining_amount' => $amount_usd,
                'settled_amount' => $settled_amount_usd,
                'notes' => $notes,
                'status' => 'active',
                'expiry_date' => $expiry_date
            ]);

            // Create transaction record
            $this->createTransaction(
                $seller_id,
                $customer_id,
                $credit->id,
                null,
                $amount_usd,
                'credit_given',
                'Credit given by seller',
                $credit->remaining_amount - $amount_usd,
                $credit->remaining_amount
            );

            DB::commit();
            return $credit;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Use credit for an order
     */
    public function useCredit($seller_id, $customer_id, $order_id, $amount)
    {
        try {
            DB::beginTransaction();

            $amount_usd = Convert::usd($amount);

            // Get active credit
            // Get all available credits ordered by creation date (FIFO - First In, First Out)
            $credits = SellerCustomerCredit::where('seller_id', $seller_id)
                ->where('customer_id', $customer_id)
                ->where('status', 'active')
                ->where('remaining_amount', '>', 0)
                ->orderBy('created_at', 'asc')
                ->get();

            $total_available = $credits->sum('remaining_amount');
            if ($total_available < $amount_usd) {
                throw new \Exception('Insufficient credit available');
            }

            $remaining_to_use = $amount_usd;
            $used_credits = [];

            // Use credits in FIFO order
            foreach ($credits as $credit) {
                if ($remaining_to_use <= 0) break;

                $balance_before = $credit->remaining_amount;
                $use_from_this_credit = min($remaining_to_use, $credit->remaining_amount);
                
                $credit->used_amount += $use_from_this_credit;
                $credit->remaining_amount -= $use_from_this_credit;
                $credit->save();

                $used_credits[] = [
                    'credit' => $credit,
                    'amount_used' => $use_from_this_credit,
                    'balance_before' => $balance_before
                ];

                $remaining_to_use -= $use_from_this_credit;
            }

            // Create transaction records for each credit used
            foreach ($used_credits as $used_credit) {
                $this->createTransaction(
                    $seller_id,
                    $customer_id,
                    $used_credit['credit']->id,
                    $order_id,
                    $used_credit['amount_used'],
                    'credit_used',
                    'Credit used for order #' . $order_id,
                    $used_credit['balance_before'],
                    $used_credit['credit']->remaining_amount
                );
            }

            DB::commit();
            return $used_credits;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Get customer's available credit
     */
    public function getCustomerCredit($seller_id, $customer_id)
    {
        return SellerCustomerCredit::where('seller_id', $seller_id)
            ->where('customer_id', $customer_id)
            ->where('status', 'active')
            ->where('remaining_amount', '>', 0)
            ->sum('remaining_amount');
    }

    /**
     * Get customer's total credit history
     */
    public function getCustomerCreditHistory($seller_id, $customer_id)
    {
        return SellerCustomerCredit::where('seller_id', $seller_id)
            ->where('customer_id', $customer_id)
            ->with('transactions')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get customer's credit transactions
     */
    public function getCustomerTransactions($seller_id, $customer_id, $limit = 20)
    {
        return SellerCreditTransaction::where('seller_id', $seller_id)
            ->where('customer_id', $customer_id)
            ->with(['credit', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }

    /**
     * Cancel credit
     */
    public function cancelCredit($seller_id, $credit_id, $reason = null)
    {
        try {
            DB::beginTransaction();

            $credit = SellerCustomerCredit::where('seller_id', $seller_id)
                ->where('id', $credit_id)
                ->where('status', 'active')
                ->first();

            if (!$credit) {
                throw new \Exception('Credit not found or already cancelled');
            }

            // Check if credit has been used (any amount used)
            if ($credit->used_amount > 0) {
                throw new \Exception('Cannot cancel credit that has been used by customer. Used amount: ' . \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->used_amount)));
            }

            $balance_before = $credit->remaining_amount;
            $credit->status = 'cancelled';
            $credit->remaining_amount = 0;
            $credit->save();

            // Create transaction record
            $this->createTransaction(
                $seller_id,
                $credit->customer_id,
                $credit->id,
                null,
                $balance_before,
                'credit_cancelled',
                $reason ?: 'Credit cancelled by seller',
                $balance_before,
                0
            );

            DB::commit();
            return $credit;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Create transaction record
     */
    private function createTransaction($seller_id, $customer_id, $credit_id, $order_id, $amount, $type, $description, $balance_before, $balance_after)
    {
        return SellerCreditTransaction::create([
            'seller_id' => $seller_id,
            'customer_id' => $customer_id,
            'seller_customer_credit_id' => $credit_id,
            'order_id' => $order_id,
            'amount' => $amount,
            'type' => $type,
            'transaction_id' => Str::uuid(),
            'description' => $description,
            'balance_before' => $balance_before,
            'balance_after' => $balance_after
        ]);
    }

    /**
     * Check if customer has sufficient credit for order
     */
    public function hasSufficientCredit($seller_id, $customer_id, $amount)
    {
        $available_credit = $this->getCustomerCredit($seller_id, $customer_id);
        $amount_usd = Convert::usd($amount);
        return $available_credit >= $amount_usd;
    }

    /**
     * Get seller's credit summary
     */
    public function getSellerCreditSummary($seller_id)
    {
        $credits = SellerCustomerCredit::where('seller_id', $seller_id);
        
        return [
            'total_credits_given' => $credits->sum('credit_amount'),
            'total_credits_used' => $credits->sum('used_amount'),
            'total_credits_remaining' => $credits->where('status', 'active')->sum('remaining_amount'),
            'active_credits_count' => $credits->where('status', 'active')->count(),
            'expired_credits_count' => $credits->where('status', 'expired')->count(),
            'cancelled_credits_count' => $credits->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Get pending payments for a customer
     */
    public function getPendingPayments($seller_id, $customer_id)
    {
        return SellerCreditTransaction::where('seller_id', $seller_id)
            ->where('customer_id', $customer_id)
            ->where('type', 'credit_given')
            ->whereDoesntHave('payments')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Restore credit when customer makes payment
     */
    public function restoreCredit($seller_id, $customer_id, $amount)
    {
        try {
            DB::beginTransaction();

            $amount_usd = Convert::usd($amount);

            // Get credits that have been used (have settled_amount < used_amount)
            $credits = SellerCustomerCredit::where('seller_id', $seller_id)
                ->where('customer_id', $customer_id)
                ->where('status', 'active')
                ->whereRaw('settled_amount < used_amount') // Has unpaid used amount
                ->orderBy('created_at', 'asc') // FIFO - restore oldest credits first
                ->get();
            
            $remainingAmount = $amount_usd;
            $totalRestored = 0;
            
            foreach ($credits as $credit) {
                if ($remainingAmount <= 0) break;
                
                // Calculate how much can be restored from this credit
                $unpaidAmount = $credit->used_amount - $credit->settled_amount;
                $restoreAmount = min($remainingAmount, $unpaidAmount);
                
                // Update credit
                $credit->settled_amount += $restoreAmount;
                $credit->remaining_amount += $restoreAmount;
                $credit->save();
                
                $totalRestored += $restoreAmount;
                $remainingAmount -= $restoreAmount;
                
                // Log transaction
                $this->createTransaction(
                    $seller_id,
                    $customer_id,
                    $credit->id,
                    null,
                    $restoreAmount,
                    'credit_settled',
                    'Credit settled from payment',
                    $credit->remaining_amount - $restoreAmount,
                    $credit->remaining_amount
                );
            }
            
            DB::commit();
            return $totalRestored;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Record payment for credit transaction
     */
    public function recordPayment($credit_transaction_id, $payment_data)
    {
        try {
            DB::beginTransaction();

            $payment = \App\Model\SellerCreditPayment::create([
                'credit_transaction_id' => $credit_transaction_id,
                'seller_id' => $payment_data['seller_id'],
                'customer_id' => $payment_data['customer_id'],
                'amount' => $payment_data['amount'],
                'payment_method' => $payment_data['payment_method'],
                'payment_reference' => $payment_data['payment_reference'] ?? null,
                'notes' => $payment_data['notes'] ?? null,
                'status' => $payment_data['status'] ?? 'completed',
                'payment_date' => $payment_data['payment_date'] ?? now(),
                'received_by' => $payment_data['received_by'] ?? null,
            ]);
            
            // Restore credit for the customer
            $this->restoreCredit($payment_data['seller_id'], $payment_data['customer_id'], $payment_data['amount']);
            
            DB::commit();
            return $payment;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Get customer credit summary
     */
    public function getCustomerCreditSummary($seller_id, $customer_id)
    {
        $credits = SellerCustomerCredit::where('seller_id', $seller_id)
            ->where('customer_id', $customer_id);
        
        $activeCredits = $credits->where('status', '!=', 'cancelled');
        
        return [
            'total_credits' => $activeCredits->sum('credit_amount'),
            'total_used' => $activeCredits->sum('used_amount'),
            'total_settled' => $activeCredits->sum('settled_amount'),
            'total_remaining' => $credits->where('status', 'active')->sum('remaining_amount'),
        ];
    }
}
