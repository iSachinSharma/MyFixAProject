<?php

namespace App\Services;

use App\Model\AdminCustomerCredit;
use App\Model\AdminCreditTransaction;
use App\Model\AdminCreditPayment;
use App\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminCreditService
{
    public function giveCredit($customer_id, $amount, $notes = null, $expiry_date = null, $settled_amount = null)
    {
        // Check if customer exists
        $customer = User::findOrFail($customer_id);
        
        // Create credit record
        $credit = AdminCustomerCredit::create([
            'customer_id' => $customer_id,
            'credit_amount' => $amount,
            'used_amount' => 0,
            'remaining_amount' => $amount,
            'settled_amount' => $settled_amount ?? 0,
            'notes' => $notes,
            'status' => 'active',
            'expiry_date' => $expiry_date ? Carbon::parse($expiry_date) : null,
        ]);
        
        // Log transaction
        $transaction = $this->createTransaction(
            $customer_id,
            $credit->id,
            null,
            $amount,
            'credit_given',
            'Credit given by admin',
            $amount,
            $amount
        );
        
        return $credit;
    }
    
    public function useCredit($customer_id, $order_id, $amount)
    {
        // Get active credits for this customer
        $credits = AdminCustomerCredit::where('customer_id', $customer_id)
            ->where('status', 'active')
            ->where('remaining_amount', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();
        
        $remainingAmount = $amount;
        $totalUsed = 0;
        
        foreach ($credits as $credit) {
            if ($remainingAmount <= 0) break;
            
            $useAmount = min($remainingAmount, $credit->remaining_amount);
            
            // Update credit
            $credit->used_amount += $useAmount;
            $credit->remaining_amount -= $useAmount;
            $credit->save();
            
            $totalUsed += $useAmount;
            $remainingAmount -= $useAmount;
            
            // Log transaction
            $this->createTransaction(
                $customer_id,
                $credit->id,
                $order_id,
                $useAmount,
                'credit_used',
                'Credit used for order #' . $order_id,
                $credit->remaining_amount + $useAmount,
                $credit->remaining_amount
            );
        }
        
        return $totalUsed;
    }
    
    public function getCustomerCredit($customer_id)
    {
        return AdminCustomerCredit::where('customer_id', $customer_id)
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', Carbon::now());
            })
            ->sum('remaining_amount');
    }
    
    public function getCustomerCreditHistory($customer_id)
    {
        return AdminCustomerCredit::where('customer_id', $customer_id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    public function getCustomerTransactions($customer_id, $limit = 10)
    {
        return AdminCreditTransaction::where('customer_id', $customer_id)
            ->with(['credit', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }
    
    public function cancelCredit($credit_id, $reason)
    {
        $credit = AdminCustomerCredit::findOrFail($credit_id);
        
        if ($credit->status !== 'active') {
            throw new \Exception('Credit is not active');
        }
        
        // Check if credit has been used (any amount used)
        if ($credit->used_amount > 0) {
            throw new \Exception('Cannot cancel credit that has been used by customer. Used amount: ' . \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->used_amount)));
        }
        
        $remainingAmount = $credit->remaining_amount;
        
        // Update credit status
        $credit->status = 'cancelled';
        $credit->save();
        
        // Log transaction
        $this->createTransaction(
            $credit->customer_id,
            $credit->id,
            null,
            $remainingAmount,
            'credit_cancelled',
            'Credit cancelled: ' . $reason,
            $remainingAmount,
            0
        );
        
        return $credit;
    }
    
    public function hasSufficientCredit($customer_id, $amount)
    {
        $availableCredit = $this->getCustomerCredit($customer_id);
        return $availableCredit >= $amount;
    }
    
    public function getCustomerCreditSummary($customer_id)
    {
        $credits = AdminCustomerCredit::where('customer_id', $customer_id);
        
        return [
            // 'total_credits' => $credits->sum('credit_amount'),
            'total_credits' => $credits->where('status', '!=', 'cancelled')->sum('credit_amount'),
            'total_used' => $credits->sum('used_amount'),
            'total_remaining' => $credits->sum('remaining_amount'),
            'total_settled' => $credits->sum('settled_amount'),
            'active_credits' => $credits->where('status', 'active')->count(),
            'expired_credits' => $credits->where('status', 'expired')->count(),
            'cancelled_credits' => $credits->where('status', 'cancelled')->count(),
        ];
    }
    
    public function getAllCreditsQuery()
    {
        return AdminCustomerCredit::query();
    }
    
    public function getAdminCreditSummary()
    {
        $credits = AdminCustomerCredit::query();
        
        return [
            'total_credits' => $credits->sum('credit_amount'),
            'total_used' => $credits->sum('used_amount'),
            'total_remaining' => $credits->sum('remaining_amount'),
            'total_settled' => $credits->sum('settled_amount'),
            'active_credits' => $credits->where('status', 'active')->count(),
            'expired_credits' => $credits->where('status', 'expired')->count(),
            'cancelled_credits' => $credits->where('status', 'cancelled')->count(),
            'total_customers' => $credits->distinct('customer_id')->count(),
        ];
    }
    
    private function createTransaction($customer_id, $credit_id, $order_id, $amount, $type, $description, $balance_before, $balance_after)
    {
        return AdminCreditTransaction::create([
            'customer_id' => $customer_id,
            'admin_customer_credit_id' => $credit_id,
            'order_id' => $order_id,
            'amount' => $amount,
            'type' => $type,
            'transaction_id' => 'TXN' . time() . rand(1000, 9999),
            'description' => $description,
            'balance_before' => $balance_before,
            'balance_after' => $balance_after,
        ]);
    }
    
    public function checkExpiredCredits()
    {
        $expiredCredits = AdminCustomerCredit::where('status', 'active')
            ->where('expiry_date', '<', Carbon::now())
            ->get();
        
        foreach ($expiredCredits as $credit) {
            $credit->status = 'expired';
            $credit->save();
            
            // Log transaction
            $this->createTransaction(
                $credit->customer_id,
                $credit->id,
                null,
                $credit->remaining_amount,
                'credit_expired',
                'Credit expired automatically',
                $credit->remaining_amount,
                0
            );
        }
        
        return $expiredCredits->count();
    }

    public function restoreCredit($customer_id, $amount)
    {
        // Get credits that have been used (have settled_amount < used_amount)
        $credits = AdminCustomerCredit::where('customer_id', $customer_id)
            ->where('status', 'active')
            ->whereRaw('settled_amount < used_amount') // Has unpaid used amount
            ->orderBy('created_at', 'asc') // FIFO - restore oldest credits first
            ->get();
        
        $remainingAmount = $amount;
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
        
        return $totalRestored;
    }

    public function recordPayment($credit_transaction_id, $payment_data)
    {
        $payment = AdminCreditPayment::create([
            'credit_transaction_id' => $credit_transaction_id,
            'customer_id' => $payment_data['customer_id'],
            'admin_id' => $payment_data['admin_id'],
            'amount' => $payment_data['amount'],
            'payment_method' => $payment_data['payment_method'],
            'payment_reference' => $payment_data['payment_reference'] ?? null,
            'notes' => $payment_data['notes'] ?? null,
            'status' => $payment_data['status'] ?? 'completed',
            'payment_date' => $payment_data['payment_date'] ?? Carbon::now(),
            'received_by' => $payment_data['received_by'] ?? null,
        ]);
        
        // Restore credit for the customer
        $this->restoreCredit($payment_data['customer_id'], $payment_data['amount']);
        
        return $payment;
    }

    public function getPaymentByTransaction($credit_transaction_id)
    {
        return AdminCreditPayment::where('credit_transaction_id', $credit_transaction_id)->first();
    }

    public function updatePaymentStatus($payment_id, $status, $notes = null)
    {
        $payment = AdminCreditPayment::findOrFail($payment_id);
        $payment->status = $status;
        if ($notes) {
            $payment->notes = $notes;
        }
        $payment->save();
        return $payment;
    }

    public function getPaymentHistory($customer_id = null)
    {
        $query = AdminCreditPayment::with(['customer', 'admin', 'creditTransaction']);
        
        if ($customer_id) {
            $query->where('customer_id', $customer_id);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getPendingPayments($customer_id)
    {
        // Get credit transactions that represent credit given (not used)
        return AdminCreditTransaction::where('customer_id', $customer_id)
            ->where('type', 'credit_given')
            ->whereDoesntHave('payment') // Only transactions without payment records
            ->with(['credit'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function settlePayment($payment_id, $settlement_data)
    {
        $payment = AdminCreditPayment::findOrFail($payment_id);
        
        $payment->update([
            'status' => 'completed',
            'settlement_amount' => $settlement_data['settlement_amount'],
            'settlement_method' => $settlement_data['settlement_method'],
            'settlement_reference' => $settlement_data['settlement_reference'],
            'settlement_notes' => $settlement_data['settlement_notes'],
            'settled_by' => $settlement_data['settled_by'],
            'settlement_date' => $settlement_data['settlement_date'],
            'payment_date' => $settlement_data['settlement_date']
        ]);
        
        return $payment;
    }
}
