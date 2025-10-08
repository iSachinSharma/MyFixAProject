@extends('layouts.back-end.app')

@section('title', translate('credit_sales_payment_history'))

@push('css_or_js')
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="d-print-none pb-2">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <div class="mb-3">
                        <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                            <img width="20" src="{{asset('/public/assets/back-end/img/payment.png')}}" alt="">
                            {{translate('credit_sales_payment_history')}}
                        </h2>
                    </div>
                    <div class="d-sm-flex align-items-sm-center">
                        <h3 class="page-header-title">{{translate('customer')}}: {{$customer['f_name'].' '.$customer['l_name']}}</h3>
                    </div>
                </div>
                <div class="col-sm-auto">
                    <a href="{{ route('admin.customer.view', $customer->id) }}" class="btn btn-secondary">
                        <i class="tio-arrow-back"></i> {{translate('back_to_customer')}}
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment History Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{translate('payment_history')}}</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{translate('order_id')}}</th>
                            <th>{{translate('order_date')}}</th>
                            <th>{{translate('order_amount')}}</th>
                            <th>{{translate('payment_amount')}}</th>
                            <th>{{translate('remaining_amount')}}</th>
                            <th>{{translate('payment_method')}}</th>
                            <th>{{translate('payment_date')}}</th>
                            <th>{{translate('status')}}</th>
                            <th>{{translate('reference')}}</th>
                            <th>{{translate('notes')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paymentHistory as $payment)
                            <tr>
                                <td>
                                    <div class="font-weight-bold">
                                        <a href="#" class="text-primary">#{{ $payment->order_id }}</a>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div class="font-weight-bold">{{ $payment->created_at->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $payment->created_at->format('H:i') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold">
                                        {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->order_amount)) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-success">
                                        {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->payment_amount)) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold {{ $payment->remaining_amount > 0 ? 'text-warning' : 'text-success' }}">
                                        {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->remaining_amount)) }}
                                    </div>
                                </td>
                                <td>
                                    @if($payment->payment_method)
                                        <span class="badge badge-soft-info">
                                            {{ ucfirst($payment->payment_method) }}
                                        </span>
                                    @else
                                        <span class="text-muted">{{translate('not_paid')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->payment_date)
                                        <div>
                                            <div class="font-weight-bold">{{ $payment->payment_date->format('d M Y') }}</div>
                                            <small class="text-muted">{{ $payment->payment_date->format('H:i') }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">{{translate('not_paid')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->status == 'completed')
                                        <span class="badge badge-success">{{translate('completed')}}</span>
                                    @elseif($payment->status == 'partial')
                                        <span class="badge badge-warning">{{translate('partial')}}</span>
                                    @elseif($payment->status == 'pending')
                                        <span class="badge badge-danger">{{translate('pending')}}</span>
                                    @else
                                        <span class="badge badge-secondary">{{translate('failed')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->payment_reference)
                                        <span class="font-weight-bold">{{ $payment->payment_reference }}</span>
                                    @else
                                        <span class="text-muted">{{translate('no_reference')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->payment_notes)
                                        <span class="text-muted">{{ Str::limit($payment->payment_notes, 50) }}</span>
                                    @else
                                        <span class="text-muted">{{translate('no_notes')}}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(count($paymentHistory) == 0)
                    <div class="text-center p-4">
                        <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                        <p class="mb-0">{{ translate('no_payment_history_found')}}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Summary -->
        @if(count($paymentHistory) > 0)
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-primary">{{ count($paymentHistory) }}</h3>
                            <p class="mb-0">{{translate('total_orders')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-success">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($paymentHistory->sum('payment_amount'))) }}</h3>
                            <p class="mb-0">{{translate('total_paid')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-warning">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($paymentHistory->sum('remaining_amount'))) }}</h3>
                            <p class="mb-0">{{translate('total_pending')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-info">{{ $paymentHistory->where('status', 'completed')->count() }}</h3>
                            <p class="mb-0">{{translate('completed_orders')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('script_2')
@endpush
