<?php

namespace App\Http\Controllers\Admin;

use App\CPU\BackEndHelper;
use App\CPU\Helpers;
use App\Exports\OrderReportExport;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Seller;
use App\Model\CreditSalesPayment;
use App\Model\AdminCreditTransaction;
use App\Model\AdminCreditPayment;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;

class OrderReportController extends Controller
{
    public function order_list(Request $request)
    {
        $seller_id = $request->seller_id ?? 'all';
        $sold_by = $request->sold_by ?? 'all';
        $date_type = $request->date_type ?? 'this_year';
        $from = $request->from;
        $to = $request->to;
        $search = $request->search;
        $query_param = ['seller_id'=>$seller_id, 'sold_by' => $sold_by, 'search' => $request->search, 'date_type' => $date_type, 'from' => $from, 'to' => $to];
        $sellers = Seller::where(['status'=>'approved'])->get();
        
        // Get admins and employees for filter dropdown
        $admins = \App\Model\Admin::all();
        $employees = \App\Model\Admin::where('admin_role_id', 2)->get();

        $chart_data = self::order_report_chart_filter($request);

        $orders = self::all_order_table_data_filter($request);
        $orders = $orders->latest('updated_at')->paginate(Helpers::pagination_limit())->appends($query_param);

        $ongoing_order_query = Order::whereIn('order_status',['out_for_delivery','processing','confirmed', 'pending']);
        $ongoing_order_query = self::apply_sold_by_filter($ongoing_order_query, $sold_by);
        $ongoing_order = self::order_count($request, $ongoing_order_query);

        $cancel_order_query = Order::whereIn('order_status',['canceled','failed','returned']);
        $cancel_order_query = self::apply_sold_by_filter($cancel_order_query, $sold_by);
        $canceled_order = self::order_count($request, $cancel_order_query);

        $delivered_order_query = Order::where('order_status','delivered');
        $delivered_order_query = self::apply_sold_by_filter($delivered_order_query, $sold_by);
        $delivered_order = self::order_count($request, $delivered_order_query);

        $order_count = array(
            'ongoing_order'=>$ongoing_order,
            'canceled_order'=>$canceled_order,
            'delivered_order'=>$delivered_order,
            'total_order'=>$canceled_order+$ongoing_order+$delivered_order,
        );

        // Calculate due amount: only non-delivered orders (exclude credit sales)
        $due_amount = Order::whereNotIn('order_status', ['delivered', 'canceled', 'returned', 'failed'])
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id');
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            });
        
        $due_amount = self::apply_sold_by_filter($due_amount, $sold_by);
        $due_amount = self::date_wise_common_filter($due_amount, $date_type, $from, $to)->sum('order_amount');

        // Calculate settled amount: delivered orders including POS credit sales
        $settled_amount = Order::where('order_status','delivered')
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id');
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            });
        
        $settled_amount = self::apply_sold_by_filter($settled_amount, $sold_by);
        $settled_amount = self::date_wise_common_filter($settled_amount, $date_type, $from, $to)->sum('order_amount');

        // Calculate credit used amount: POS credit sales (delivered orders with credit payment)
        $credit_used_amount = Order::where('order_status','delivered')
            ->whereIn('payment_method', ['admin_credit', 'seller_credit'])
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id');
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            });
        
        $credit_used_amount = self::apply_sold_by_filter($credit_used_amount, $sold_by);
        $credit_used_amount = self::date_wise_common_filter($credit_used_amount, $date_type, $from, $to)->sum('order_amount');

        // Calculate credit settled amount: actual amount customers paid back against credit usage
        $credit_settled_amount = 0;
       
        
        // Get admin credit settled transactions (actual settled amount)
        $admin_credit_query = \App\Model\AdminCreditTransaction::where('type', 'credit_settled')
            ->when($seller_id == 'inhouse' || $seller_id == 'all', function ($query) {
                // Only admin credit transactions for inhouse/all
            }, function ($query) use ($seller_id) {
                // For specific sellers, we don't show admin credit transactions
                $query->where('id', 0);
            })
            ->when($sold_by != 'all' && $sold_by != 'inhouse', function ($query) use ($sold_by) {
                // Filter by received_by through AdminCreditPayment
                $query->whereHas('payments', function ($paymentQuery) use ($sold_by) {
                    if ($sold_by == 'admin') {
                        $paymentQuery->where('received_by', 'admin');
                    } elseif (str_starts_with($sold_by, 'admin_')) {
                        $admin_id = str_replace('admin_', '', $sold_by);
                        $paymentQuery->where('received_by', $admin_id);
                    } elseif (str_starts_with($sold_by, 'employee_')) {
                        $employee_id = str_replace('employee_', '', $sold_by);
                        $paymentQuery->where('received_by', $employee_id);
                    } else {
                        $paymentQuery->where('id', 0); // Hide for other filters
                    }
                });
            });
        
        $admin_credit_restored = self::date_wise_credit_settled_filter($admin_credit_query, $date_type, $from, $to)->sum('amount');
        
        // Get seller credit settled transactions (actual settled amount)
        $seller_credit_query = \App\Model\SellerCreditTransaction::where('type', 'credit_settled')
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                if ($seller_id == 'inhouse') {
                    $query->where('id', 0); // No seller credit transactions for inhouse
                } else {
                    $query->where('seller_id', $seller_id);
                }
            })
            ->when($sold_by != 'all' && $sold_by != 'inhouse', function ($query) use ($sold_by) {
                // Filter by received_by through SellerCreditPayment
                $query->whereHas('payments', function ($paymentQuery) use ($sold_by) {
                    if ($sold_by == 'seller') {
                        $paymentQuery->where('received_by', 'seller');
                    } elseif (str_starts_with($sold_by, 'employee_')) {
                        $employee_id = str_replace('employee_', '', $sold_by);
                        $paymentQuery->where('received_by', $employee_id);
                    } else {
                        $paymentQuery->where('id', 0); // Hide for other filters
                    }
                });
            });
        
        $seller_credit_restored = self::date_wise_credit_settled_filter($seller_credit_query, $date_type, $from, $to)->sum('amount');

        $credit_settled_amount = $admin_credit_restored + $seller_credit_restored;
        
        
        $digital_payment_query = Order::where(['order_status' => 'delivered'])->whereNotIn('payment_method', ['cash', 'cash_on_delivery', 'pay_by_wallet', 'offline_payment', 'admin_credit', 'seller_credit']);
        $digital_payment = self::pie_chart_common_query($request, $digital_payment_query)->sum('order_amount');

        $cash_payment_query = Order::where(['order_status' => 'delivered'])->whereIn('payment_method', ['cash', 'cash_on_delivery']);
        $cash_payment = self::pie_chart_common_query($request, $cash_payment_query)->sum('order_amount');

        $wallet_payment_query = Order::where(['order_status' => 'delivered'])->whereIn('payment_method', ['pay_by_wallet', 'admin_credit', 'seller_credit']);
        $wallet_payment = self::pie_chart_common_query($request, $wallet_payment_query)->sum('order_amount');

        $offline_payment_query = Order::where(['payment_method' => 'offline_payment']);
        $offline_payment = self::pie_chart_common_query($request, $offline_payment_query)->sum('order_amount');

        $total_payment = $cash_payment + $wallet_payment + $digital_payment + $offline_payment;

        // Calculate credit cash payments (settlements made through cash)
        $credit_cash_query = \App\Model\AdminCreditPayment::where('payment_method', 'cash')
            ->when($seller_id == 'inhouse' || $seller_id == 'all', function ($query) {
                // Only admin credit payments for inhouse/all
            }, function ($query) use ($seller_id) {
                // For specific sellers, we don't show admin credit payments
                $query->where('id', 0);
            })
            ->when($sold_by != 'all' && $sold_by != 'inhouse', function ($query) use ($sold_by) {
                if ($sold_by == 'admin') {
                    $query->where('received_by', 'admin');
                } elseif (str_starts_with($sold_by, 'admin_')) {
                    $admin_id = str_replace('admin_', '', $sold_by);
                    $query->where('received_by', $admin_id);
                } elseif (str_starts_with($sold_by, 'employee_')) {
                    $employee_id = str_replace('employee_', '', $sold_by);
                    $query->where('received_by', $employee_id);
                } else {
                    $query->where('id', 0); // Hide for other filters
                }
            })
            ->when(($date_type == 'this_year'), function ($query) {
                return $query->whereYear('payment_date', date('Y'));
            })
            ->when(($date_type == 'this_month'), function ($query) {
                return $query->whereMonth('payment_date', date('m'))
                    ->whereYear('payment_date', date('Y'));
            })
            ->when(($date_type == 'this_week'), function ($query) {
                return $query->whereBetween('payment_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            })
            ->when(($date_type == 'custom_date' && !is_null($from) && !is_null($to)), function ($query) use ($from, $to) {
                return $query->whereDate('payment_date', '>=', $from)
                    ->whereDate('payment_date', '<=', $to);
            });

        $credit_cash = $credit_cash_query->sum('amount');

        // Calculate credit digital payments (settlements made through digital)
        $credit_digital_query = \App\Model\AdminCreditPayment::where('payment_method', 'digital')
            ->when($seller_id == 'inhouse' || $seller_id == 'all', function ($query) {
                // Only admin credit payments for inhouse/all
            }, function ($query) use ($seller_id) {
                // For specific sellers, we don't show admin credit payments
                $query->where('id', 0);
            })
            ->when($sold_by != 'all' && $sold_by != 'inhouse', function ($query) use ($sold_by) {
                if ($sold_by == 'admin') {
                    $query->where('received_by', 'admin');
                } elseif (str_starts_with($sold_by, 'admin_')) {
                    $admin_id = str_replace('admin_', '', $sold_by);
                    $query->where('received_by', $admin_id);
                } elseif (str_starts_with($sold_by, 'employee_')) {
                    $employee_id = str_replace('employee_', '', $sold_by);
                    $query->where('received_by', $employee_id);
                } else {
                    $query->where('id', 0); // Hide for other filters
                }
            })
            ->when(($date_type == 'this_year'), function ($query) {
                return $query->whereYear('payment_date', date('Y'));
            })
            ->when(($date_type == 'this_month'), function ($query) {
                return $query->whereMonth('payment_date', date('m'))
                    ->whereYear('payment_date', date('Y'));
            })
            ->when(($date_type == 'this_week'), function ($query) {
                return $query->whereBetween('payment_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            })
            ->when(($date_type == 'custom_date' && !is_null($from) && !is_null($to)), function ($query) use ($from, $to) {
                return $query->whereDate('payment_date', '>=', $from)
                    ->whereDate('payment_date', '<=', $to);
            });

        $credit_digital = $credit_digital_query->sum('amount');

        $credit_settled_amount = $credit_cash + $credit_digital;
        $payment_data = [
            'total_payment' => $total_payment,
            'cash_payment' => $cash_payment,
            'wallet_payment' => $wallet_payment,
            'offline_payment' => $offline_payment,
            'digital_payment' => $digital_payment,
            'credit_cash' => $credit_cash,
            'credit_digital' => $credit_digital,
        ];

        return view('admin-views.report.order-index', compact('orders', 'order_count', 'payment_data', 'chart_data', 'due_amount', 'settled_amount', 'credit_used_amount', 'credit_settled_amount', 'sellers', 'seller_id', 'sold_by', 'admins', 'employees', 'search', 'date_type', 'from', 'to'));
    }

    public function order_report_chart_filter($request)
    {
        $from = $request['from'];
        $to = $request['to'];
        $date_type = $request['date_type'] ?? 'this_year';

        if ($date_type == 'this_year') { //this year table
            $number = 12;
            $default_inc = 1;
            $current_start_year = date('Y-01-01');
            $current_end_year = date('Y-12-31');
            $from_year = Carbon::parse($from)->format('Y');

            $this_year = self::order_report_same_year($request, $current_start_year, $current_end_year, $from_year, $number, $default_inc);
            return $this_year;

        } elseif ($date_type == 'this_month') { //this month table
            $current_month_start = date('Y-m-01');
            $current_month_end = date('Y-m-t');
            $inc = 1;
            $month = date('m');
            $number = date('d', strtotime($current_month_end));

            $this_month = self::order_report_same_month($request, $current_month_start, $current_month_end, $month, $number, $inc);
            return $this_month;

        } elseif ($date_type == 'this_week') {
            $this_week = self::order_report_this_week($request);
            return $this_week;

        } elseif ($date_type == 'custom_date' && !empty($from) && !empty($to)) {
            $start_date = Carbon::parse($from)->format('Y-m-d 00:00:00');
            $end_date = Carbon::parse($to)->format('Y-m-d 23:59:59');
            $from_year = Carbon::parse($from)->format('Y');
            $from_month = Carbon::parse($from)->format('m');
            $from_day = Carbon::parse($from)->format('d');
            $to_year = Carbon::parse($to)->format('Y');
            $to_month = Carbon::parse($to)->format('m');
            $to_day = Carbon::parse($to)->format('d');

            if ($from_year != $to_year) {
                $different_year = self::order_report_different_year($request, $start_date, $end_date, $from_year, $to_year);
                return $different_year;

            } elseif ($from_month != $to_month) {
                $same_year = self::order_report_same_year($request, $start_date, $end_date, $from_year, $to_month, $from_month);
                return $same_year;

            } elseif ($from_month == $to_month) {
                $same_month = self::order_report_same_month($request, $start_date, $end_date, $from_month, $to_day, $from_day);
                return $same_month;
            }

        }
    }

    public function order_report_same_year($request, $start_date, $end_date, $from_year, $number, $default_inc)
    {
        $orders = self::order_report_chart_common_query($request, $start_date, $end_date)
            ->selectRaw('sum(order_amount) as order_amount, YEAR(updated_at) year, MONTH(updated_at) month')
            ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%M')"))
            ->latest('updated_at')->get();

        for ($inc = $default_inc; $inc <= $number; $inc++) {
            $month = date("F", strtotime("2023-$inc-01"));
            $order_amount[$month . '-' . $from_year] = 0;
            foreach ($orders as $match) {
                if ($match['month'] == $inc) {
                    $order_amount[$month . '-' . $from_year] = $match['order_amount'];
                }
            }
        }

        return array(
            'order_amount' => $order_amount,
        );
    }

    public function order_report_same_month($request, $start_date, $end_date, $month_date, $number, $default_inc)
    {
        $year_month = date('Y-m', strtotime($start_date));
        $month = date("F", strtotime("$year_month"));

        $orders = self::order_report_chart_common_query($request, $start_date, $end_date)
            ->selectRaw('sum(order_amount) as order_amount, YEAR(updated_at) year, MONTH(updated_at) month, DAY(updated_at) day')
            ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%D')"))
            ->latest('updated_at')->get();

        for ($inc = $default_inc; $inc <= $number; $inc++) {
            $day = date('jS', strtotime("$year_month-$inc"));
            $order_amount[$day . '-' . $month] = 0;
            foreach ($orders as $match) {
                if ($match['day'] == $inc) {
                    $order_amount[$day . '-' . $month] = $match['order_amount'];
                }
            }
        }

        return array(
            'order_amount' => $order_amount,
        );
    }

    public function order_report_this_week($request)
    {
        $start_date = Carbon::now()->startOfWeek();
        $end_date = Carbon::now()->endOfWeek();

        $number = 6;
        $period = CarbonPeriod::create(Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek());
        $day_name = array();
        foreach ($period as $date) {
            array_push($day_name, $date->format('l'));
        }

        $orders = self::order_report_chart_common_query($request, $start_date, $end_date)
            ->select(
                DB::raw('sum(order_amount) as order_amount'),
                DB::raw("(DATE_FORMAT(updated_at, '%W')) as day")
            )
            ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%D')"))
            ->latest('updated_at')->get();

        for ($inc = 0; $inc <= $number; $inc++) {
            $order_amount[$day_name[$inc]] = 0;
            foreach ($orders as $match) {
                if ($match['day'] == $day_name[$inc]) {
                    $order_amount[$day_name[$inc]] = $match['order_amount'];
                }
            }
        }

        return array(
            'order_amount' => $order_amount,
        );
    }

    public function order_report_different_year($request, $start_date, $end_date, $from_year, $to_year)
    {
        $orders = self::order_report_chart_common_query($request, $start_date, $end_date)
            ->selectRaw('sum(order_amount) as order_amount, YEAR(updated_at) year')
            ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%Y')"))
            ->latest('updated_at')->get();

        for ($inc = $from_year; $inc <= $to_year; $inc++) {
            $order_amount[$inc] = 0;
            foreach ($orders as $match) {
                if ($match['year'] == $inc) {
                    $order_amount[$inc] = $match['order_amount'];
                }
            }
        }

        return array(
            'order_amount' => $order_amount,
        );
    }

    public function order_report_chart_common_query($request, $start_date, $end_date)
    {
        $seller_id = $request['seller_id'] ?? 'all';
        $sold_by = $request['sold_by'] ?? 'all';

        $query = Order::where([ 'order_status'=>'delivered'])
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    // For inhouse, show all admin-related orders (both admin and employee sales)
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id'); // Include POS orders sold by admin/employees
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            })
            ->whereDate('updated_at', '>=', $start_date)
            ->whereDate('updated_at', '<=', $end_date);

        $query = self::apply_sold_by_filter($query, $sold_by);

        return $query;
    }

    public function pie_chart_common_query($request, $query)
    {
        $from = $request['from'];
        $to = $request['to'];
        $seller_id = $request['seller_id'] ?? 'all';
        $sold_by = $request['sold_by'] ?? 'all';
        $date_type = $request['date_type'] ?? 'this_year';

        $query_f = $query->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    // For inhouse, show all admin-related orders (both admin and employee sales)
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id'); // Include POS orders sold by admin/employees
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            });
        
        $query_f = self::apply_sold_by_filter($query_f, $sold_by);

        return self::date_wise_common_filter($query_f, $date_type, $from, $to);;
    }

    public function order_report_export_excel(Request $request){
        $orders = self::all_order_table_data_filter($request)->with(['seller', 'soldByEmployee', 'soldByAdmin'])->latest('updated_at')->get();

        $seller = $request->has('seller_id') && $request['seller_id'] != 'inhouse' && $request['seller_id'] != 'all' ? (Seller::with('shop')->find($request->seller_id)) : ($request['seller_id'] ?? 'all');
        $data = [
            'orders' =>$orders,
            'search' =>$request['search'],
            'seller' => $seller,
            'sold_by' => $request['sold_by'] ?? 'all',
            'from' => $request['from'],
            'to' => $request['to'],
            'date_type' => $request['date_type'] ?? 'this_year'
        ];
        return Excel::download(new OrderReportExport($data),'Order-Report-List.xlsx');
    }

    public function all_order_table_data_filter($request)
    {
        $search = $request['search'];
        $from = $request['from'];
        $to = $request['to'];
        $seller_id = $request['seller_id'] ?? 'all';
        $sold_by = $request['sold_by'] ?? 'all';
        $date_type = $request['date_type'] ?? 'this_year';

        $orders_query = Order::withSum('details', 'tax')
            ->withSum('details', 'discount')
            ->with(['seller', 'soldByEmployee', 'soldByAdmin']) // Load seller, employee, and admin relationships
            ->when($search, function ($q) use ($search) {
                $q->orWhere('id', 'like', "%{$search}%");
            })
            ->when($seller_id != 'all', function ($query) use ($seller_id) {
                $query->when($seller_id == 'inhouse', function ($q) {
                    // For inhouse, show all admin-related orders (both admin and employee sales)
                    $q->where(function ($subQuery) {
                        $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                                ->orWhereNotNull('sold_by_employee_id'); // Include POS orders sold by admin/employees
                    });
                })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                    $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
                });
            })
            ->when($sold_by != 'all', function ($query) use ($sold_by) {
                if ($sold_by == 'admin') {
                    // Filter for all admin sales (master admin)
                    $query->whereHas('soldByAdmin', function ($q) {
                        $q->where('admin_role_id', 1);
                    });
                } elseif ($sold_by == 'employee') {
                    // Filter for all employee sales
                    $query->whereHas('soldByAdmin', function ($q) {
                        $q->where('admin_role_id', 2);
                    });
                } elseif ($sold_by == 'online') {
                    // Filter for online orders
                    $query->where('order_type', '!=', 'POS');
                } elseif (str_starts_with($sold_by, 'admin_')) {
                    // Filter for specific admin
                    $admin_id = str_replace('admin_', '', $sold_by);
                    $query->where('sold_by_employee_id', $admin_id);
                } elseif (str_starts_with($sold_by, 'employee_')) {
                    // Filter for specific employee
                    $employee_id = str_replace('employee_', '', $sold_by);
                    $query->where('sold_by_employee_id', $employee_id);
                }
            });
        $orders = self::date_wise_common_filter($orders_query, $date_type, $from, $to);

        return $orders;
    }

    public function apply_sold_by_filter($query, $sold_by)
    {
        return $query->when($sold_by != 'all', function ($query) use ($sold_by) {
            if ($sold_by == 'admin') {
                // Filter for all admin sales (master admin)
                $query->whereHas('soldByAdmin', function ($q) {
                    $q->where('admin_role_id', 1);
                });
            } elseif ($sold_by == 'employee') {
                // Filter for all employee sales
                $query->whereHas('soldByAdmin', function ($q) {
                    $q->where('admin_role_id', 2);
                });
            } elseif ($sold_by == 'online') {
                // Filter for online orders
                $query->where('order_type', '!=', 'POS');
            } elseif (str_starts_with($sold_by, 'admin_')) {
                // Filter for specific admin
                $admin_id = str_replace('admin_', '', $sold_by);
                $query->where('sold_by_employee_id', $admin_id);
            } elseif (str_starts_with($sold_by, 'employee_')) {
                // Filter for specific employee
                $employee_id = str_replace('employee_', '', $sold_by);
                $query->where('sold_by_employee_id', $employee_id);
            }
        });
    }

    public function order_count($request, $query){
        $from = $request['from'];
        $to = $request['to'];
        $seller_id = $request['seller_id'] ?? 'all';
        $date_type = $request['date_type'] ?? 'this_year';

        $query_f = $query->when($seller_id != 'all', function ($query) use ($seller_id) {
            $query->when($seller_id == 'inhouse', function ($q) {
                // For inhouse, show all admin-related orders (both admin and employee sales)
                $q->where(function ($subQuery) {
                    $subQuery->where(['seller_id' => 1, 'seller_is' => 'admin'])
                            ->orWhereNotNull('sold_by_employee_id'); // Include POS orders sold by admin/employees
                });
            })->when($seller_id != 'inhouse', function ($q) use ($seller_id) {
                $q->where(['seller_id' => $seller_id, 'seller_is' => 'seller']);
            });
        });

        $count = self::date_wise_common_filter($query_f, $date_type, $from, $to)->count();
        return $count;
    }

    public function date_wise_common_filter($query, $date_type, $from, $to)
    {
        return $query->when(($date_type == 'this_year'), function ($query) {
            return $query->whereYear('updated_at', date('Y'));
        })
            ->when(($date_type == 'this_month'), function ($query) {
                return $query->whereMonth('updated_at', date('m'))
                    ->whereYear('updated_at', date('Y'));
            })
            ->when(($date_type == 'this_week'), function ($query) {
                return $query->whereBetween('updated_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            })
            ->when(($date_type == 'custom_date' && !is_null($from) && !is_null($to)), function ($query) use ($from, $to) {
                return $query->whereDate('updated_at', '>=', $from)
                    ->whereDate('updated_at', '<=', $to);
            });
    }

    public function date_wise_credit_settled_filter($query, $date_type, $from, $to)
    {
        return $query->when(($date_type == 'this_year'), function ($query) {
            return $query->whereYear('created_at', date('Y'));
        })
            ->when(($date_type == 'this_month'), function ($query) {
                return $query->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
            })
            ->when(($date_type == 'this_week'), function ($query) {
                return $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            })
            ->when(($date_type == 'custom_date' && !is_null($from) && !is_null($to)), function ($query) use ($from, $to) {
                return $query->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);
            });
    }
}
