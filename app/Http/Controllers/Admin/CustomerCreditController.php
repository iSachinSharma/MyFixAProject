<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminCreditService;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;

class CustomerCreditController extends Controller
{
    protected $creditService;

    public function __construct(AdminCreditService $creditService)
    {
        $this->creditService = $creditService;
    }

    /**
     * Check if admin can modify this customer
     * Admin cannot modify customers created by sellers
     */
    private function canAdminModifyCustomer($customer)
    {
        return !$customer->seller_id;
    }

    /**
     * Redirect if admin cannot modify customer
     */
    private function redirectIfCannotModify($customer, $message = 'You cannot modify this customer as it was created by a seller.')
    {
        if (!$this->canAdminModifyCustomer($customer)) {
            Toastr::warning($message);
            return redirect()->route('admin.customer.view', $customer->id);
        }
        return null;
    }

    public function index($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        
        // Get credit summary
        $creditSummary = $this->creditService->getCustomerCreditSummary($customer_id);
        
        // Get credit history
        $creditHistory = $this->creditService->getCustomerCreditHistory($customer_id);
        
        // Get recent transactions (only 5 for display)
        $transactions = $this->creditService->getCustomerTransactions($customer_id, 5);
        
        return view('admin-views.customer.credit.index', compact('customer', 'creditSummary', 'creditHistory', 'transactions'));
    }

    public function giveCreditForm($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }
        
        $availableCredit = $this->creditService->getCustomerCredit($customer_id);
        
        return view('admin-views.customer.credit.give-credit', compact('customer', 'availableCredit'));
    }

    public function giveCredit(Request $request, $customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'settled_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'expiry_date' => 'nullable|date|after:today'
        ]);

        try {
            DB::beginTransaction();
            
            // Give credit
            $this->creditService->giveCredit(
                $customer_id,
                $request->amount,
                $request->notes,
                $request->expiry_date,
                $request->settled_amount
            );
            
            DB::commit();
            
            Toastr::success('Credit given successfully!');
            return redirect()->route('admin.customer-credit.index', $customer_id);
            
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error giving credit: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function transactions($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        $transactions = $this->creditService->getCustomerTransactions($customer_id, 50);
        
        return view('admin-views.customer.credit.transactions', compact('customer', 'transactions'));
    }

    public function paymentHistory($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        $payments = $this->creditService->getPaymentHistory($customer_id);
        
        return view('admin-views.customer.credit.payment-history', compact('customer', 'payments'));
    }

    public function settlePaymentForm($customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }
        
        // Get pending payments (payments that need to be settled)
        $pendingPayments = $this->creditService->getPendingPayments($customer_id);
        
        return view('admin-views.customer.credit.settle-payment', compact('customer', 'pendingPayments'));
    }

    public function settlePayment(Request $request, $customer_id)
    {
        
        $customer = \App\User::findOrFail($customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }

        // Get credit summary to validate settlement amount
        $creditSummary = $this->creditService->getCustomerCreditSummary($customer_id);
        $totalUsed = $creditSummary['total_used'] ?? 0;
        $totalSettled = $creditSummary['total_settled'] ?? 0;
        $maxSettlementAllowed = $totalUsed - $totalSettled;

        $request->validate([
            'settlement_amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:' . $maxSettlementAllowed
            ],
            'settlement_method' => 'required|in:cash,digital',
            'settlement_reference' => 'nullable|string|max:255',
            'settlement_notes' => 'nullable|string|max:500',
            'received_by' => 'required'
        ], [
            'settlement_amount.max' => 'Settlement amount cannot exceed the remaining unsettled credit amount. Total credits used: ' . \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($totalUsed)) . ', Already settled: ' . \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($totalSettled)) . ', Maximum allowed: ' . \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($maxSettlementAllowed))
        ]);

        try {
            DB::beginTransaction();
            
            // Get the most recent credit transaction for this customer
            $creditTransaction = \App\Model\AdminCreditTransaction::where('customer_id', $customer_id)
                ->where('type', 'credit_given')
                ->orderBy('created_at', 'desc')
                ->first();
            
            if (!$creditTransaction) {
                DB::rollback();
                Toastr::error('No credit transaction found for this customer!');
                return back()->withInput();
            }
            
            // Create a new payment record (this will automatically restore credit)
            // Force received_by to current admin if employee logged in (role 2), to prevent tampering
            $receivedBy = $request->received_by;
            if (auth('admin')->check() && optional(auth('admin')->user())->admin_role_id == 2) {
                $receivedBy = auth('admin')->id();
            }

            $payment = $this->creditService->recordPayment($creditTransaction->id, [
                'customer_id' => $customer_id,
                'admin_id' => auth('admin')->id(),
                'amount' => $request->settlement_amount,
                'payment_method' => $request->settlement_method,
                'payment_reference' => $request->settlement_reference,
                'notes' => $request->settlement_notes,
                'status' => 'completed',
                'payment_date' => now(),
                'received_by' => $receivedBy
            ]);
            
            DB::commit();
            
            Toastr::success('Payment settled successfully!');
            return redirect()->route('admin.customer-credit.index', $customer_id);
            
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error settling payment: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function settleCreditTransaction(Request $request, $customer_id)
    {
        $customer = \App\User::findOrFail($customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'transaction_id' => 'required|exists:admin_credit_transactions,id',
            'settlement_amount' => 'required|numeric|min:0.01',
            'settlement_method' => 'required|in:cash,digital',
            'settlement_reference' => 'nullable|string|max:255',
            'settlement_notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();
            
            // Get the credit transaction
            $transaction = \App\Model\AdminCreditTransaction::findOrFail($request->transaction_id);
            
            // Check if payment already exists for this transaction (prevent duplicates)
            $existingPayment = \App\Model\AdminCreditPayment::where('credit_transaction_id', $transaction->id)->first();
            if ($existingPayment) {
                DB::rollback();
                Toastr::warning('Payment for this credit transaction has already been recorded!');
                return redirect()->route('admin.customer-credit.index', $customer_id);
            }
            
            // Create payment record for this transaction (this will automatically restore credit)
            $this->creditService->recordPayment($transaction->id, [
                'customer_id' => $customer_id,
                'admin_id' => auth('admin')->id(),
                'amount' => $request->settlement_amount,
                'payment_method' => $request->settlement_method,
                'payment_reference' => $request->settlement_reference,
                'notes' => $request->settlement_notes,
                'status' => 'completed',
                'payment_date' => now(),
                'received_by' => auth('admin')->id()
            ]);
            
            DB::commit();
            
            Toastr::success('Credit payment recorded successfully!');
            return redirect()->route('admin.customer-credit.index', $customer_id);
            
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error recording payment: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function cancelCredit(Request $request, $credit_id)
    {
        // Get the credit record to find the customer
        $credit = \App\Model\AdminCustomerCredit::findOrFail($credit_id);
        $customer = \App\User::findOrFail($credit->customer_id);
        
        // Check if admin can modify this customer
        $redirect = $this->redirectIfCannotModify($customer);
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        try {
            DB::beginTransaction();
            
            $this->creditService->cancelCredit($credit_id, $request->reason);
            
            DB::commit();
            
            Toastr::success('Credit cancelled successfully!');
            return back();
            
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error cancelling credit: ' . $e->getMessage());
            return back();
        }
    }

    public function allCredits(Request $request)
    {
        $query = $this->creditService->getAllCreditsQuery();
        
        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('f_name', 'like', "%{$search}%")
                  ->orWhere('l_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Apply status filter
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        $credits = $query->with('customer')->latest()->paginate(25);
        
        // Get summary statistics
        $summary = $this->creditService->getAdminCreditSummary();
        
        return view('admin-views.customer.credit.all-credits', compact('credits', 'summary'));
    }

    public function exportCredits(Request $request)
    {
        $query = $this->creditService->getAllCreditsQuery();
        
        // Apply filters
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('f_name', 'like', "%{$search}%")
                  ->orWhere('l_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        $credits = $query->with('customer')->get();
        
        $filename = 'customer_credits_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($credits) {
            $file = fopen('php://output', 'w');
            
            // Add headers
            fputcsv($file, [
                'Customer ID',
                'Customer Name',
                'Email',
                'Phone',
                'Credit Amount',
                'Used Amount',
                'Remaining Amount',
                'Status',
                'Expiry Date',
                'Created Date'
            ]);
            
            // Add data
            foreach ($credits as $credit) {
                fputcsv($file, [
                    $credit->customer_id,
                    $credit->customer->f_name . ' ' . $credit->customer->l_name,
                    $credit->customer->email,
                    $credit->customer->phone,
                    $credit->credit_amount,
                    $credit->used_amount,
                    $credit->remaining_amount,
                    $credit->status,
                    $credit->expiry_date ? $credit->expiry_date->format('Y-m-d') : 'No Expiry',
                    $credit->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
