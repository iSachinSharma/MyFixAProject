<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CreditSalesPaymentService;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;

class CreditSalesPaymentController extends Controller
{
    protected $creditSalesPaymentService;

    public function __construct(CreditSalesPaymentService $creditSalesPaymentService)
    {
        $this->creditSalesPaymentService = $creditSalesPaymentService;
    }

    /**
     * Show credit sales payment form for a customer
     */
    public function paymentForm($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        $pendingCreditSales = $this->creditSalesPaymentService->getPendingCreditSales(
            $customer_id, 
            auth('admin')->id()
        );
        
        return view('admin-views.credit-sales.payment-form', compact('customer', 'pendingCreditSales'));
    }

    /**
     * Process credit sales payment
     */
    public function processPayment(Request $request, $customer_id)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer,check,other',
            'payment_reference' => 'nullable|string|max:255',
            'payment_notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            // Check if payment amount is valid
            $remainingAmount = $this->creditSalesPaymentService->getRemainingAmount($request->order_id);
            if ($request->payment_amount > $remainingAmount) {
                Toastr::error('Payment amount cannot exceed remaining amount');
                return back()->withInput();
            }

            // Record the payment
            $this->creditSalesPaymentService->recordPayment($request->order_id, [
                'payment_amount' => $request->payment_amount,
                'payment_method' => $request->payment_method,
                'payment_reference' => $request->payment_reference,
                'payment_notes' => $request->payment_notes,
                'payment_date' => now()
            ]);

            DB::commit();

            Toastr::success('Payment recorded successfully!');
            return redirect()->route('admin.credit-sales.payment-history', $customer_id);

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error recording payment: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Show payment history for a customer
     */
    public function paymentHistory($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        $paymentHistory = $this->creditSalesPaymentService->getCreditSalesPaymentHistory(
            $customer_id, 
            auth('admin')->id()
        );
        
        return view('admin-views.credit-sales.payment-history', compact('customer', 'paymentHistory'));
    }

    /**
     * Show all credit sales for admin
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search', '');
        
        $query = \App\Model\CreditSalesPayment::with(['order', 'customer', 'admin'])
            ->where('admin_id', auth('admin')->id());

        // Filter by status
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Search by customer name or order ID
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('customer', function($customerQuery) use ($search) {
                    $customerQuery->where('f_name', 'like', "%{$search}%")
                                 ->orWhere('l_name', 'like', "%{$search}%")
                                 ->orWhere('phone', 'like', "%{$search}%");
                })->orWhere('order_id', 'like', "%{$search}%");
            });
        }

        $creditSales = $query->orderBy('created_at', 'desc')
                            ->paginate(20)
                            ->appends($request->all());

        $summary = $this->creditSalesPaymentService->getCreditSalesSummary(auth('admin')->id());

        return view('admin-views.credit-sales.index', compact('creditSales', 'summary', 'status', 'search'));
    }

    /**
     * Show credit sales summary dashboard
     */
    public function summary()
    {
        $summary = $this->creditSalesPaymentService->getCreditSalesSummary(auth('admin')->id());
        
        // Get recent credit sales
        $recentCreditSales = \App\Model\CreditSalesPayment::with(['order', 'customer'])
            ->where('admin_id', auth('admin')->id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get pending payments
        $pendingPayments = \App\Model\CreditSalesPayment::with(['order', 'customer'])
            ->where('admin_id', auth('admin')->id())
            ->whereIn('status', ['pending', 'partial'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin-views.credit-sales.summary', compact('summary', 'recentCreditSales', 'pendingPayments'));
    }
}
