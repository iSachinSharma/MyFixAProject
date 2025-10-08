@extends('layouts.back-end.app')

@section('title', translate('payment_history'))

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
                            {{translate('payment_history')}}
                        </h2>
                    </div>
                    <div class="d-sm-flex align-items-sm-center">
                        <h3 class="page-header-title">{{translate('customer')}}: {{$customer['f_name'].' '.$customer['l_name']}}</h3>
                    </div>
                </div>
                <div class="col-sm-auto">
                    <a href="{{ route('admin.customer-credit.index', $customer->id) }}" class="btn btn-secondary">
                        <i class="tio-arrow-back"></i> {{translate('back_to_credit')}}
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
                                <th>{{translate('date')}}</th>
                                <th>{{translate('amount')}}</th>
                                <th>{{translate('payment_method')}}</th>
                                <th>{{translate('reference')}}</th>
                                <th>{{translate('status')}}</th>
                                <th>{{translate('admin')}}</th>
                                <th>{{translate('notes')}}</th>
                            </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>
                                    <div>
                                        <div class="font-weight-bold">{{ $payment->payment_date->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $payment->payment_date->format('H:i') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-success">
                                        +{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->amount)) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-soft-info">
                                        {{ ucfirst($payment->payment_method) }}
                                    </span>
                                </td>
                                <td>
                                    @if($payment->payment_reference)
                                        <span class="font-weight-bold">{{ $payment->payment_reference }}</span>
                                    @else
                                        <span class="text-muted">{{translate('no_reference')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->status == 'completed')
                                        <span class="badge badge-success">{{translate('completed')}}</span>
                                    @elseif($payment->status == 'pending')
                                        <span class="badge badge-warning">{{translate('pending')}}</span>
                                    @elseif($payment->status == 'failed')
                                        <span class="badge badge-danger">{{translate('failed')}}</span>
                                    @else
                                        <span class="badge badge-secondary">{{translate('refunded')}}</span>
                                    @endif
                                </td>
                                {{-- <td>
                                    @if($payment->status == 'completed' && $payment->settlement_date)
                                        <div class="small">
                                            <div class="font-weight-bold">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->settlement_amount)) }}</div>
                                            <div class="text-muted">{{ ucfirst($payment->settlement_method) }}</div>
                                            <div class="text-muted">{{ $payment->settlement_date->format('d M Y') }}</div>
                                            @if($payment->settledBy)
                                                <div class="text-muted">{{ $payment->settledBy->name }}</div>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">{{translate('not_settled')}}</span>
                                    @endif
                                </td> --}}
                                <td>
                                    @if($payment->admin)
                                        <div class="font-weight-bold">{{ $payment->admin->name }}</div>
                                    @else
                                        <span class="text-muted">{{translate('unknown')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->notes)
                                        <span class="text-muted">{{ Str::limit($payment->notes, 50) }}</span>
                                    @else
                                        <span class="text-muted">{{translate('no_notes')}}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(count($payments) == 0)
                    <div class="text-center p-4">
                        <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                        <p class="mb-0">{{ translate('no_payments_found')}}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Summary -->
        @if(count($payments) > 0)
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-success">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payments->sum('amount'))) }}</h3>
                            <p class="mb-0">{{translate('total_payments')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-primary">{{ $payments->where('status', 'completed')->count() }}</h3>
                            <p class="mb-0">{{translate('completed_payments')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-info">{{ $payments->unique('payment_method')->count() }}</h3>
                            <p class="mb-0">{{translate('payment_methods_used')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('script_2')
@endpush
