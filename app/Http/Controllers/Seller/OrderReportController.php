<?php

namespace App\Http\Controllers\Seller;

use App\CPU\BackEndHelper;
use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Category;
use App\Model\Product;
use App\Traits\SellerEmployeeDataFilter;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class OrderReportController extends Controller
{
    use SellerEmployeeDataFilter;
    // public function order_report(Request $request)
    // {
    //     $date_type = $request->date_type ?? 'this_year';
    //     $from = $request->from;
    //     $search = $request->search;
    //     $to = $request->to;

    //     $category_id = $request->category_id ?? 'all';
    //     $product_id = $request->product_id ?? 'all';

    //     $query_param = [
    //         'search' => $search,
    //         'date_type' => $date_type,
    //         'from' => $from,
    //         'to' => $to,
    //         'category_id' => $category_id,
    //         'product_id' => $product_id,
    //     ];

    //     // Category aur product list for filter
    //     $categories = Category::where('position',0)->get();
    //     $products = Product::where('user_id', $this->getSellerId())->get();

    //     // Base orders query
    //     $orders = self::all_order_table_data_filter($request);

    //     // ✅ Product filter
    //     if ($product_id != 'all') {
    //         $orders = $orders->whereHas('details', function($q) use ($product_id) {
    //             $q->where('product_id', $product_id);
    //         });
    //     }

    //     // ✅ Category filter
    //     if ($category_id != 'all') {
    //         $orders = $orders->whereHas('details.product', function($q) use ($category_id) {
    //             $q->where('category_id', $category_id);
    //         });
    //     }

    //     $orders = $orders->latest('updated_at')->paginate(Helpers::pagination_limit())->appends($query_param);
    //     // $query_param = ['search' => $request->search, 'date_type' => $date_type, 'from' => $from, 'to' => $to];

    //     $chart_data = self::order_report_chart_filter($request);

    //     // $orders = self::all_order_table_data_filter($request);
    //     // $orders = $orders->latest('updated_at')->paginate(Helpers::pagination_limit())->appends($query_param);

    //     $ongoing_order_query = Order::whereIn('order_status',['out_for_delivery','processing','confirmed', 'pending']);
    //     $ongoing_order = self::pie_chart_and_order_count_common_query($request, $ongoing_order_query)->count();

    //     $cancel_order_query = Order::whereIn('order_status',['canceled','failed','returned']);
    //     $canceled_order = self::pie_chart_and_order_count_common_query($request, $cancel_order_query)->count();

    //     $delivered_order_query = Order::where('order_status','delivered');
    //     $delivered_order = self::pie_chart_and_order_count_common_query($request, $delivered_order_query)->count();

    //     $order_count = array(
    //         'ongoing_order'=>$ongoing_order,
    //         'canceled_order'=>$canceled_order,
    //         'delivered_order'=>$delivered_order,
    //         'total_order'=>$canceled_order+$ongoing_order+$delivered_order,
    //     );

    //     $due_amount_order_query = Order::whereNotIn('order_status', ['delivered', 'canceled', 'returned', 'failed'])
    //         ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
    //     $due_amount = self::date_wise_common_filter($due_amount_order_query, $date_type, $from, $to)->sum('order_amount');

    //     $settled_amount_query = Order::where('order_status','delivered')
    //         ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
    //     $settled_amount = self::date_wise_common_filter($settled_amount_query, $date_type, $from, $to)->sum('order_amount');

    //     $digital_payment_query = Order::where(['order_status' => 'delivered'])->whereNotIn('payment_method', ['cash', 'cash_on_delivery', 'pay_by_wallet', 'offline_payment']);
    //     $digital_payment = self::pie_chart_and_order_count_common_query($request, $digital_payment_query)->sum('order_amount');

    //     $cash_payment_query = Order::where(['order_status' => 'delivered'])->whereIn('payment_method', ['cash', 'cash_on_delivery']);
    //     $cash_payment = self::pie_chart_and_order_count_common_query($request, $cash_payment_query)->sum('order_amount');

    //     $wallet_payment_query = Order::where(['order_status' => 'delivered'])->where(['payment_method' => 'pay_by_wallet']);
    //     $wallet_payment = self::pie_chart_and_order_count_common_query($request, $wallet_payment_query)->sum('order_amount');

    //     $offline_payment_query = Order::where(['payment_method' => 'offline_payment']);
    //     $offline_payment = self::pie_chart_and_order_count_common_query($request, $offline_payment_query)->sum('order_amount');

    //     $total_payment = $cash_payment + $wallet_payment + $digital_payment + $offline_payment;

    //     $payment_data = [
    //         'total_payment' => $total_payment,
    //         'cash_payment' => $cash_payment,
    //         'wallet_payment' => $wallet_payment,
    //         'digital_payment' => $digital_payment,
    //         'offline_payment' => $offline_payment,
    //     ];

    //     return view('seller-views.report.order-report', compact('orders', 'order_count', 'payment_data', 'chart_data', 'due_amount', 'settled_amount', 'search', 'date_type', 'from', 'to','category_id','product_id'));
    // }

    public function order_report(Request $request)
    {
        $date_type = $request->date_type ?? 'this_year';
        $from = $request->from;
        $search = $request->search;
        $to = $request->to;

        $category_id = $request->category_id ?? 'all';
        $product_id = $request->product_id ?? 'all';
        $sold_by_filter = $request->sold_by_filter ?? '';

        $query_param = [
            'search' => $search,
            'date_type' => $date_type,
            'from' => $from,
            'to' => $to,
            'category_id' => $category_id,
            'product_id' => $product_id,
            'sold_by_filter' => $sold_by_filter,
        ];

        // Category aur product list for filter
        $categories = Category::where('position',0)->get();
        $products = Product::where('user_id', $this->getSellerId())->get();

        // Base orders query
        $orders = self::all_order_table_data_filter($request);

        // Product filter
        if ($product_id != 'all') {
            $orders = $orders->whereHas('details', function($q) use ($product_id) {
                $q->where('product_id', $product_id);
            });
        }

        // Category filter
        if ($category_id != 'all') {
            $orders = $orders->whereHas('details.product', function($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }

        // Apply sold by filter using dedicated method
        $orders = self::apply_sold_by_filter($orders, $sold_by_filter);

        $orders = $orders->latest('updated_at')
            ->paginate(Helpers::pagination_limit())
            ->appends($query_param);

        // ✅ Common filter function
        $applyAllFilters = function($query) use ($category_id, $product_id, $sold_by_filter) {
            // Category filter
            if ($category_id != 'all') {
                $query = $query->whereHas('details.product', function($q) use ($category_id) {
                    $q->where('category_id', $category_id);
                });
            }
            
            // Product filter
            if ($product_id != 'all') {
                $query = $query->whereHas('details', function($q) use ($product_id) {
                    $q->where('product_id', $product_id);
                });
            }
            
            // Apply sold by filter using dedicated method
            $query = self::apply_sold_by_filter($query, $sold_by_filter);
            
            return $query;
        };

        // Ongoing orders
        $ongoing_order_query = Order::whereIn('order_status',['out_for_delivery','processing','confirmed', 'pending'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $ongoing_order_query = $applyAllFilters($ongoing_order_query);
        $ongoing_order = self::date_wise_common_filter($ongoing_order_query, $date_type, $from, $to)->count();

        // Canceled orders
        $cancel_order_query = Order::whereIn('order_status',['canceled','failed','returned'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $cancel_order_query = $applyAllFilters($cancel_order_query);
        $canceled_order = self::date_wise_common_filter($cancel_order_query, $date_type, $from, $to)->count();

        // Delivered orders
        $delivered_order_query = Order::where('order_status','delivered')
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $delivered_order_query = $applyAllFilters($delivered_order_query);
        $delivered_order = self::date_wise_common_filter($delivered_order_query, $date_type, $from, $to)->count();

        $order_count = [
            'ongoing_order'=>$ongoing_order,
            'canceled_order'=>$canceled_order,
            'delivered_order'=>$delivered_order,
            'total_order'=>$canceled_order+$ongoing_order+$delivered_order,
        ];

        // Due amount: only non-delivered orders (exclude credit sales)
        $due_amount_order_query = Order::whereNotIn('order_status', ['delivered', 'canceled', 'returned', 'failed'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $due_amount_order_query = $applyAllFilters($due_amount_order_query);
        $due_amount = self::date_wise_common_filter($due_amount_order_query, $date_type, $from, $to)->sum('order_amount');

        // Settled amount: delivered orders including POS credit sales
        $settled_amount_query = Order::where('order_status','delivered')
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $settled_amount_query = $applyAllFilters($settled_amount_query);
        $settled_amount = self::date_wise_common_filter($settled_amount_query, $date_type, $from, $to)->sum('order_amount');

        // Credit used amount: delivered credit sales
        $credit_used_amount_query = Order::where('order_status','delivered')
            ->whereIn('payment_method', ['admin_credit', 'seller_credit'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $credit_used_amount_query = $applyAllFilters($credit_used_amount_query);
        $credit_used_amount = self::date_wise_common_filter($credit_used_amount_query, $date_type, $from, $to)->sum('order_amount');

        // Credit settled amount: sum of actual payments received against credit
        $credit_settled_amount_query = \App\Model\SellerCreditPayment::where('seller_id', $this->getSellerId())
            ->when($sold_by_filter, function ($query) use ($sold_by_filter) {
                if ($sold_by_filter == 'seller') {
                    // Match both legacy 'seller' string and actual seller ID
                    $current_seller_id = $this->getSellerId();
                    $query->where(function($q) use ($current_seller_id) {
                        $q->where('received_by', 'seller')
                          ->orWhere('received_by', $current_seller_id);
                    });
                } elseif (strpos($sold_by_filter, 'employee_') === 0) {
                    $employee_id = str_replace('employee_', '', $sold_by_filter);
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

            
        $credit_settled_amount = $credit_settled_amount_query->sum('amount');
        // dd($credit_settled_amount);
        // Digital payments
        $digital_payment_query = Order::where(['order_status' => 'delivered'])
            ->whereNotIn('payment_method', ['cash', 'cash_on_delivery', 'pay_by_wallet', 'offline_payment', 'admin_credit', 'seller_credit'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $digital_payment_query = $applyAllFilters($digital_payment_query);
        $digital_payment = self::date_wise_common_filter($digital_payment_query, $date_type, $from, $to)->sum('order_amount');

        // Cash payments
        $cash_payment_query = Order::where(['order_status' => 'delivered'])
            ->whereIn('payment_method', ['cash', 'cash_on_delivery'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $cash_payment_query = $applyAllFilters($cash_payment_query);
        $cash_payment = self::date_wise_common_filter($cash_payment_query, $date_type, $from, $to)->sum('order_amount');

        // Wallet payments
        $wallet_payment_query = Order::where(['order_status' => 'delivered'])
            ->whereIn('payment_method', ['pay_by_wallet', 'admin_credit', 'seller_credit'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $wallet_payment_query = $applyAllFilters($wallet_payment_query);
        $wallet_payment = self::date_wise_common_filter($wallet_payment_query, $date_type, $from, $to)->sum('order_amount');

        // Offline payments
        $offline_payment_query = Order::where(['payment_method' => 'offline_payment'])
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $offline_payment_query = $applyAllFilters($offline_payment_query);
        $offline_payment = self::date_wise_common_filter($offline_payment_query, $date_type, $from, $to)->sum('order_amount');

        $total_payment = $cash_payment + $wallet_payment + $digital_payment + $offline_payment;

        // Calculate credit cash payments (settlements made through cash)
        $credit_cash_query = \App\Model\SellerCreditPayment::where('payment_method', 'cash')
            ->where('seller_id', $this->getSellerId())
            ->when($sold_by_filter, function ($query) use ($sold_by_filter) {
                if ($sold_by_filter == 'seller') {
                    // Check for both 'seller' string and actual seller ID
                    $query->where(function($q) {
                        $q->where('received_by', 'seller')
                          ->orWhere('received_by', $this->getSellerId());
                    });
                } elseif (strpos($sold_by_filter, 'employee_') === 0) {
                    $employee_id = str_replace('employee_', '', $sold_by_filter);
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
        $credit_digital_query = \App\Model\SellerCreditPayment::where('payment_method', 'digital')
            ->where('seller_id', $this->getSellerId())
            ->when($sold_by_filter, function ($query) use ($sold_by_filter) {
                if ($sold_by_filter == 'seller') {
                    // Check for both 'seller' string and actual seller ID
                    $query->where(function($q) {
                        $q->where('received_by', 'seller')
                          ->orWhere('received_by', $this->getSellerId());
                    });
                } elseif (strpos($sold_by_filter, 'employee_') === 0) {
                    $employee_id = str_replace('employee_', '', $sold_by_filter);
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

        // Keep Credit Settled in sync with Payment Statistics parts
        // $credit_settled_amount = $credit_cash + $credit_digital;

        $payment_data = [
            'total_payment' => $total_payment,
            'cash_payment' => $cash_payment,
            'wallet_payment' => $wallet_payment,
            'digital_payment' => $digital_payment,
            'offline_payment' => $offline_payment,
            'credit_cash' => $credit_cash,
            'credit_digital' => $credit_digital,
        ];

        // Generate chart data with filters applied
        $chart_data = self::order_report_chart_filter($request);

        return view('seller-views.report.order-report', compact(
            'orders',
            'order_count',
            'payment_data',
            'chart_data',
            'due_amount',
            'settled_amount',
            'credit_used_amount',
            'credit_settled_amount',
            'search',
            'date_type',
            'from',
            'to',
            'category_id',
            'product_id',
            'sold_by_filter'
        ));
    }


    public function order_report_chart_filter($request)
    {
        $from = $request['from'];
        $to = $request['to'];
        $date_type = $request['date_type'] ?? 'this_year';
        $category_id = $request['category_id'] ?? 'all';
        $product_id = $request['product_id'] ?? 'all';
        $sold_by_filter = $request['sold_by_filter'] ?? '';
        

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
        $category_id = $request['category_id'] ?? 'all';
        $product_id = $request['product_id'] ?? 'all';
        $sold_by_filter = $request['sold_by_filter'] ?? '';
        
        $orders = self::order_report_chart_common_query($start_date, $end_date, $category_id, $product_id, $sold_by_filter)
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
        $category_id = $request['category_id'] ?? 'all';
        $product_id = $request['product_id'] ?? 'all';
        $sold_by_filter = $request['sold_by_filter'] ?? '';
        
        $year_month = date('Y-m', strtotime($start_date));
        $month = date("F", strtotime("$year_month"));

        $orders = self::order_report_chart_common_query($start_date, $end_date, $category_id, $product_id, $sold_by_filter)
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

        $category_id = $request['category_id'] ?? 'all';
        $product_id = $request['product_id'] ?? 'all';
        $sold_by_filter = $request['sold_by_filter'] ?? '';
        
        $orders = self::order_report_chart_common_query($start_date, $end_date, $category_id, $product_id, $sold_by_filter)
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
        $category_id = $request['category_id'] ?? 'all';
        $product_id = $request['product_id'] ?? 'all';
        $sold_by_filter = $request['sold_by_filter'] ?? '';
        
        $orders = self::order_report_chart_common_query($start_date, $end_date, $category_id, $product_id, $sold_by_filter)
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

    public function all_order_table_data_filter($request)
    {
        $search = $request['search'];
        $from = $request['from'];
        $to = $request['to'];
        $date_type = $request['date_type'] ?? 'this_year';

        $orders_query = Order::withSum('details', 'tax')
            ->withSum('details', 'discount')
            ->with(['soldByEmployee', 'soldByAdmin', 'soldBySeller'])
            ->when($search, function ($q) use ($search) {
                $q->orWhere('id', 'like', "%{$search}%");
            })
            ->where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId()]);
        $orders = self::date_wise_common_filter($orders_query, $date_type, $from, $to);

        return $orders;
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

    public function pie_chart_and_order_count_common_query($request, $query){
        $from = $request['from'];
        $to = $request['to'];
        $date_type = $request['date_type'] ?? 'this_year';

        // Don't reapply seller filter since it's already applied in the main query
        return self::date_wise_common_filter($query, $date_type, $from, $to);
    }

    public function order_report_export_excel(Request $request){
        $orders = self::all_order_table_data_filter($request)->latest('updated_at')->get();

        $data = array();
        foreach ($orders as $order) {
            $data[] = array(
                'Order ID' => $order->id,
                'Total Amount' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->order_amount)),
                'Product Discount' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->details_sum_discount)),
                'Coupon Discount' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->discount_amount)),
                'Shipping Charge' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->shipping_cost - ($order->extra_discount_type == 'free_shipping_over_order_amount' ? $order->extra_discount : 0))),
                'VAT/TAX' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->details_sum_tax)),
                'Commission' => BackEndHelper::set_symbol(BackEndHelper::usd_to_currency($order->admin_commission)),
                'Status' => BackEndHelper::order_status($order->order_status)
            );
        }

        return (new FastExcel($data))->download('order_report_list.xlsx');
    }

    public function order_report_chart_common_query($start_date, $end_date, $category_id = 'all', $product_id = 'all', $sold_by_filter = '')
    {
        $query = Order::where(['seller_is'=>'seller', 'seller_id'=>$this->getSellerId(), 'order_status'=>'delivered'])
            ->whereDate('updated_at', '>=', $start_date)
            ->whereDate('updated_at', '<=', $end_date);
            
        // Apply category filter
        if ($category_id != 'all') {
            $query = $query->whereHas('details.product', function($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }
        
        // Apply product filter
        if ($product_id != 'all') {
            $query = $query->whereHas('details', function($q) use ($product_id) {
                $q->where('product_id', $product_id);
            });
        }
        
        // Apply sold by filter using dedicated method
        $query = self::apply_sold_by_filter($query, $sold_by_filter);
        
        return $query;
    }

    public function apply_sold_by_filter($query, $sold_by_filter)
    {
        return $query->when($sold_by_filter, function ($query) use ($sold_by_filter) {
            if ($sold_by_filter == 'direct') {
                // Filter for direct sales (no specific seller/employee)
                $query->whereNull('sold_by_employee_id');
            } elseif ($sold_by_filter == 'seller') {
                // Filter for seller's direct sales
                $current_seller_id = $this->getSellerId();
                $query->where('sold_by_employee_id', $current_seller_id);
            } elseif (strpos($sold_by_filter, 'employee_') === 0) {
                // Filter for specific employee
                $employee_id = str_replace('employee_', '', $sold_by_filter);
                $query->where('sold_by_employee_id', $employee_id);
            }
        });
    }
}
