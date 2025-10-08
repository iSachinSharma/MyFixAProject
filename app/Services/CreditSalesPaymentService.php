<?php

namespace App\Services;

use App\Model\CreditSalesPayment;
use App\Model\Order;
use App\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\CPU\BackEndHelper;

class CreditSalesPaymentService
{
    /**
     * Create a credit sales payment record when order is placed on credit
     */
    public function createCreditSalesPayment($order_id, $customer_id, $order_amount, $admin_id = null, $seller_id = null)
    {
        return CreditSalesPayment::create([
            'order_id' => $order_id,
            'customer_id' => $customer_id,
            'admin_id' => $admin_id,
            'seller_id' => $seller_id,
            'order_amount' => $order_amount,
            'payment_amount' => 0,
            'remaining_amount' => $order_amount,
            'payment_method' => null,
            'payment_reference' => null,
            'payment_notes' => null,
            'status' => 'pending',
            'payment_date' => null
        ]);
    }

    /**
     * Record a payment for a credit sale
     */
    public function recordPayment($order_id, $payment_data)
    {
        $creditPayment = CreditSalesPayment::where('order_id', $order_id)->first();
        
        if (!$creditPayment) {
            throw new \Exception('Credit sales payment record not found for this order');
        }

        $payment_amount = $payment_data['payment_amount'];
        $new_remaining = $creditPayment->remaining_amount - $payment_amount;

        // Determine status
        $status = 'partial';
        if ($new_remaining <= 0) {
            $status = 'completed';
            $new_remaining = 0;
        }

        $creditPayment->update([
            'payment_amount' => $payment_amount,
            'remaining_amount' => $new_remaining,
            'payment_method' => $payment_data['payment_method'],
            'payment_reference' => $payment_data['payment_reference'] ?? null,
            'payment_notes' => $payment_data['payment_notes'] ?? null,
            'status' => $status,
            'payment_date' => $payment_data['payment_date'] ?? Carbon::now()
        ]);

        return $creditPayment;
    }

    /**
     * Get pending credit sales for a customer
     */
    public function getPendingCreditSales($customer_id, $admin_id = null, $seller_id = null)
    {
        $query = CreditSalesPayment::with(['order', 'customer'])
            ->where('customer_id', $customer_id)
            ->whereIn('status', ['pending', 'partial']);

        if ($admin_id) {
            $query->where('admin_id', $admin_id);
        }

        if ($seller_id) {
            $query->where('seller_id', $seller_id);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get credit sales payment history for a customer
     */
    public function getCreditSalesPaymentHistory($customer_id, $admin_id = null, $seller_id = null)
    {
        $query = CreditSalesPayment::with(['order', 'customer', 'admin', 'seller'])
            ->where('customer_id', $customer_id);

        if ($admin_id) {
            $query->where('admin_id', $admin_id);
        }

        if ($seller_id) {
            $query->where('seller_id', $seller_id);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get credit sales summary for admin/seller
     */
    public function getCreditSalesSummary($admin_id = null, $seller_id = null)
    {
        $query = CreditSalesPayment::query();

        if ($admin_id) {
            $query->where('admin_id', $admin_id);
        }

        if ($seller_id) {
            $query->where('seller_id', $seller_id);
        }

        $total_orders = $query->count();
        $total_amount = $query->sum('order_amount');
        $total_paid = $query->sum(DB::raw('order_amount - remaining_amount'));
        $total_pending = $query->sum('remaining_amount');

        return [
            'total_orders' => $total_orders,
            'total_amount' => $total_amount,
            'total_paid' => $total_paid,
            'total_pending' => $total_pending,
            'payment_percentage' => $total_amount > 0 ? round(($total_paid / $total_amount) * 100, 2) : 0
        ];
    }

    /**
     * Get credit sales by status
     */
    public function getCreditSalesByStatus($status, $admin_id = null, $seller_id = null)
    {
        $query = CreditSalesPayment::with(['order', 'customer', 'admin', 'seller'])
            ->where('status', $status);

        if ($admin_id) {
            $query->where('admin_id', $admin_id);
        }

        if ($seller_id) {
            $query->where('seller_id', $seller_id);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Check if order has pending payments
     */
    public function hasPendingPayments($order_id)
    {
        $creditPayment = CreditSalesPayment::where('order_id', $order_id)->first();
        return $creditPayment && in_array($creditPayment->status, ['pending', 'partial']);
    }

    /**
     * Get remaining amount for an order
     */
    public function getRemainingAmount($order_id)
    {
        $creditPayment = CreditSalesPayment::where('order_id', $order_id)->first();
        return $creditPayment ? $creditPayment->remaining_amount : 0;
    }

    /**
     * Get total paid amount for an order
     */
    public function getTotalPaidAmount($order_id)
    {
        $creditPayment = CreditSalesPayment::where('order_id', $order_id)->first();
        return $creditPayment ? ($creditPayment->order_amount - $creditPayment->remaining_amount) : 0;
    }
}
