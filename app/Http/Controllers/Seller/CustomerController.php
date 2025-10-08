<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\User;
use App\Model\Order;
use App\Traits\SellerEmployeeDataFilter;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    use SellerEmployeeDataFilter;

    public function list(Request $request)
    {
        try {
            $seller_id = $this->getSellerId();
            
            if (!$seller_id) {
                return redirect()->back()->with('error', 'Seller ID not found');
            }
            
            $search = $request['search'];
            $status = $request['status'];
            $source = $request['source'];

            // Build the base query
            $query = User::query();

            // Filter customers by seller relationship
            $query->where(function($q) use ($seller_id) {
                // Customers created by this seller
                $q->where('seller_id', $seller_id)
                  // OR customers who have placed orders with this seller
                  ->orWhereHas('orders', function($orderQuery) use ($seller_id) {
                      $orderQuery->where('seller_id', $seller_id)
                                ->where('seller_is', 'seller');
                  });
            });

            // Apply search filter
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('f_name', 'like', "%{$search}%")
                      ->orWhere('l_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            // Apply status filter
            if ($status) {
                $query->where('is_active', $status == 'active' ? 1 : 0);
            }

            // Apply source filter
            if ($source) {
                if ($source == 'seller_created') {
                    $query->whereNotNull('seller_id');
                } elseif ($source == 'online_registered') {
                    $query->whereNull('seller_id');
                }
            }

            // Add order counts and sums
            $query->withCount(['orders' => function($orderQuery) use ($seller_id) {
                $orderQuery->where('seller_id', $seller_id)
                          ->where('seller_is', 'seller');
            }]);

            $query->withSum(['orders' => function($orderQuery) use ($seller_id) {
                $orderQuery->where('seller_id', $seller_id)
                          ->where('seller_is', 'seller');
            }], 'order_amount');

            // Get paginated results
            $customers = $query->latest()->paginate(25);

            return view('seller-views.customer.list', compact('customers', 'search', 'status', 'source'));
        
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error loading customers: ' . $e->getMessage());
        }
    }

    public function view($id)
    {
        $seller_id = $this->getSellerId();
        
        $customer = User::where(function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->orWhereHas('orders', function($orderQuery) use ($seller_id) {
                      $orderQuery->where('seller_id', $seller_id)
                                ->where('seller_is', 'seller');
                  });
        })
        ->where('id', $id)
        ->first();

        if (!$customer) {
            Toastr::error('Customer not found!');
            return back();
        }

        $orders = Order::where('customer_id', $id)
                      ->where('seller_id', $seller_id)
                      ->where('seller_is', 'seller')
                      ->with('details.product')
                      ->latest()
                      ->paginate(10);

        $total_orders = $orders->total();
        $total_spent = $orders->sum('order_amount');
        $last_order = $orders->first();

        // Get available credit for this customer
        $creditService = app(\App\Services\SellerCreditService::class);
        $available_credit = $creditService->getCustomerCredit($seller_id, $id);

        return view('seller-views.customer.view', compact('customer', 'orders', 'total_orders', 'total_spent', 'last_order', 'available_credit'));
    }

    public function add_new()
    {
        return view('seller-views.customer.add-new');
    }

    public function store(Request $request)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:20',
            'street_address' => 'required|string|max:500',
        ]);

        $seller_id = $this->getSellerId();

        $customer = User::create([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'city' => $request->city,
            'zip' => $request->zip,
            'street_address' => $request->street_address,
            'seller_id' => $seller_id,
            'is_active' => 1,
            'password' => bcrypt('password'), // Default password
        ]);

        Toastr::success('Customer added successfully!');
        return redirect()->route('seller.customer.list');
    }

    public function edit($id)
    {
        $seller_id = $this->getSellerId();
        
        $customer = User::where('seller_id', $seller_id)
            ->where('id', $id)
            ->first();

        if (!$customer) {
            Toastr::error('Customer not found or you do not have permission to edit this customer!');
            return back();
        }

        return view('seller-views.customer.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20|unique:users,phone,' . $id,
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:20',
            'street_address' => 'required|string|max:500',
        ]);

        $seller_id = $this->getSellerId();
        
        $customer = User::where('seller_id', $seller_id)
            ->where('id', $id)
            ->first();

        if (!$customer) {
            Toastr::error('Customer not found or you do not have permission to update this customer!');
            return back();
        }

        $customer->update([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'city' => $request->city,
            'zip' => $request->zip,
            'street_address' => $request->street_address,
        ]);

        Toastr::success('Customer updated successfully!');
        return redirect()->route('seller.customer.list');
    }

    public function status(Request $request)
    {
        $seller_id = $this->getSellerId();
        
        $customer = User::where(function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->orWhereHas('orders', function($orderQuery) use ($seller_id) {
                      $orderQuery->where('seller_id', $seller_id)
                                ->where('seller_is', 'seller');
                  });
        })
        ->where('id', $request->id)
        ->first();

        if (!$customer) {
            return response()->json(['error' => 'Customer not found!'], 404);
        }

        $customer->update(['is_active' => $request->status]);

        return response()->json(['success' => 'Status updated successfully!']);
    }

    /**
     * Show all credit transactions with filters
     */
    public function allCreditTransactions(Request $request)
    {
        $seller_id = $this->getSellerId();
        
        if (!$seller_id) {
            return redirect()->back()->with('error', 'Seller ID not found');
        }
        
        $query_param = [];
        $search = $request['search'];
        $customer_id = $request['customer_id'];
        $transaction_type = $request['transaction_type'];
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        
        // Get all credit transactions for this seller
        $creditTransactions = \App\Model\SellerCreditTransaction::with(['customer', 'credit', 'order', 'payment'])
            ->where('seller_id', $seller_id)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('f_name', 'like', "%{$search}%")
                        ->orWhere('l_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($customer_id, function ($q) use ($customer_id) {
                $q->where('customer_id', $customer_id);
            })
            ->when($transaction_type, function ($q) use ($transaction_type) {
                $q->where('type', $transaction_type);
            })
            ->when($date_from, function ($q) use ($date_from) {
                $q->whereDate('created_at', '>=', $date_from);
            })
            ->when($date_to, function ($q) use ($date_to) {
                $q->whereDate('created_at', '<=', $date_to);
            })
            ->get();

        // Get all payment records for this seller
        $payments = \App\Model\SellerCreditPayment::with(['customer', 'creditTransaction'])
            ->where('seller_id', $seller_id)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('f_name', 'like', "%{$search}%")
                        ->orWhere('l_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($customer_id, function ($q) use ($customer_id) {
                $q->where('customer_id', $customer_id);
            })
            ->when($transaction_type, function ($q) use ($transaction_type) {
                if ($transaction_type == 'settled_payment') {
                    // Only show payments when settled_payment type is selected
                } else {
                    $q->where('id', 0); // Hide payments for other types
                }
            })
            ->when($date_from, function ($q) use ($date_from) {
                $q->whereDate('payment_date', '>=', $date_from);
            })
            ->when($date_to, function ($q) use ($date_to) {
                $q->whereDate('payment_date', '<=', $date_to);
            })
            ->get();

        // Combine and sort all transactions
        $allTransactions = collect();
        
        // Add credit transactions
        foreach ($creditTransactions as $transaction) {
            $allTransactions->push((object)[
                'id' => 'credit_' . $transaction->id,
                'type' => $transaction->type,
                'amount' => $transaction->amount,
                'description' => $transaction->description,
                'balance_before' => $transaction->balance_before,
                'balance_after' => $transaction->balance_after,
                'created_at' => $transaction->created_at,
                'customer' => $transaction->customer,
                'order' => $transaction->order,
                'payment' => $transaction->payment,
                'order_id' => $transaction->order_id,
                'is_payment' => false
            ]);
        }
        
        // Add payment records as settled transactions - DISABLED
        // foreach ($payments as $payment) {
        //     $allTransactions->push((object)[
        //         'id' => 'payment_' . $payment->id,
        //         'type' => 'settled_payment',
        //         'amount' => $payment->amount,
        //         'description' => 'Settled payment - ' . ($payment->notes ?? 'Payment received'),
        //         'balance_before' => 0,
        //         'balance_after' => 0,
        //         'created_at' => $payment->payment_date,
        //         'customer' => $payment->customer,
        //         'order' => null,
        //         'payment' => $payment,
        //         'order_id' => null,
        //         'is_payment' => true
        //     ]);
        // }
        
        // Sort by date and paginate
        $transactions = $allTransactions->sortByDesc('created_at')->values();
        $perPage = 20;
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $items = $transactions->slice($offset, $perPage)->values();
        
        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $transactions->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );
        $transactions->appends($query_param);
        
        // Get customers for this seller for filter dropdown
        $customers = User::where(function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->orWhereHas('orders', function($orderQuery) use ($seller_id) {
                      $orderQuery->where('seller_id', $seller_id)
                                ->where('seller_is', 'seller');
                  });
        })
        ->select('id', 'f_name', 'l_name', 'email', 'phone')
        ->get();
        
        // Get transaction types for filter
        $transaction_types = [
            'credit_given' => 'Credit Given',
            'credit_used' => 'Credit Used',
            'credit_settled' => 'Credit Settled',
            'credit_cancelled' => 'Credit Cancelled',
            'credit_expired' => 'Credit Expired',
            'settled_payment' => 'Settled Payment'
        ];
        
        // Build query params for pagination
        $query_param = [
            'search' => $search,
            'customer_id' => $customer_id,
            'transaction_type' => $transaction_type,
            'date_from' => $date_from,
            'date_to' => $date_to
        ];
        
        return view('seller-views.customer.all-credit-transactions', compact(
            'transactions', 
            'customers', 
            'transaction_types', 
            'search', 
            'customer_id', 
            'transaction_type', 
            'date_from', 
            'date_to'
        ));
    }

    public function export(Request $request)
    {
        $seller_id = $this->getSellerId();
        $search = $request['search'];
        $status = $request['status'];
        $source = $request['source'];

        $customers = User::where(function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->orWhereHas('orders', function($orderQuery) use ($seller_id) {
                      $orderQuery->where('seller_id', $seller_id)
                                ->where('seller_is', 'seller');
                  });
        })
        ->when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('f_name', 'like', "%{$search}%")
                  ->orWhere('l_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->when($status, function($query) use ($status) {
            $query->where('is_active', $status == 'active' ? 1 : 0);
        })
        ->when($source, function($query) use ($source) {
            if ($source == 'seller_created') {
                $query->whereNotNull('seller_id');
            } elseif ($source == 'online_registered') {
                $query->whereNull('seller_id');
            }
        })
        ->withCount(['orders' => function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->where('seller_is', 'seller');
        }])
        ->withSum(['orders' => function($query) use ($seller_id) {
            $query->where('seller_id', $seller_id)
                  ->where('seller_is', 'seller');
        }], 'order_amount')
        ->get();

        $data = [];
        foreach ($customers as $customer) {
            $data[] = [
                'Name' => $customer->f_name . ' ' . $customer->l_name,
                'Email' => $customer->email,
                'Phone' => $customer->phone,
                'Country' => $customer->country,
                'City' => $customer->city,
                'Source' => $customer->seller_id ? 'Seller Created' : 'Online Registered',
                'Total Orders' => $customer->orders_count,
                'Total Spent' => \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($customer->orders_sum_order_amount ?? 0)),
                'Status' => $customer->is_active ? 'Active' : 'Inactive',
                'Joined Date' => $customer->created_at ? $customer->created_at->format('d M Y') : 'N/A',
            ];
        }

        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('customers.xlsx');
    }

    /**
     * Delete customer
     */
    public function delete($id)
    {
        $seller_id = $this->getSellerId();
        
        $customer = User::where('id', $id)
            ->where('seller_id', $seller_id)
            ->first();

        if (!$customer) {
            Toastr::error('Customer not found or you do not have permission to delete this customer!');
            return back();
        }

        // Check if customer has any orders
        $orderCount = \App\Model\Order::where('customer_id', $id)
            ->where('seller_id', $seller_id)
            ->count();

        if ($orderCount > 0) {
            Toastr::error('Cannot delete customer who has placed orders. Please contact admin if needed.');
            return back();
        }

        try {
            // Delete customer's credit records
            \App\Model\SellerCustomerCredit::where('seller_id', $seller_id)
                ->where('customer_id', $id)
                ->delete();

            // Delete customer's credit transactions
            \App\Model\SellerCreditTransaction::where('seller_id', $seller_id)
                ->where('customer_id', $id)
                ->delete();

            // Delete customer
            $customer->delete();

            Toastr::success('Customer deleted successfully!');
            
        } catch (\Exception $e) {
            Toastr::error('Error deleting customer: ' . $e->getMessage());
        }

        return redirect()->route('seller.customer.list');
    }
}
