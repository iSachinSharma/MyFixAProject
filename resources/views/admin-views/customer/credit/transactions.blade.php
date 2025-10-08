@extends('layouts.back-end.app')

@section('title', translate('credit_transactions'))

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
                            <img width="20" src="{{asset('/public/assets/back-end/img/customer.png')}}" alt="">
                            {{translate('credit_transactions')}}
                        </h2>
                    </div>
                    <div class="d-sm-flex align-items-sm-center">
                        <h3 class="page-header-title">{{translate('customer')}}: {{$customer['f_name'].' '.$customer['l_name']}}</h3>
                    </div>
                </div>
                <div class="col-sm-auto">
                    <a href="{{ route('admin.customer-credit.index', $customer->id) }}" class="btn btn-outline-primary">
                        <i class="tio-arrow-back"></i> {{translate('back_to_credit_management')}}
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('all_credit_transactions')}}</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{translate('date')}}</th>
                                    <th>{{translate('transaction_id')}}</th>
                                    <th>{{translate('type')}}</th>
                                    <th>{{translate('amount')}}</th>
                                    <th>{{translate('balance_before')}}</th>
                                    <th>{{translate('balance_after')}}</th>
                                    <th>{{translate('description')}}</th>
                                    <th>{{translate('order')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <span class="badge badge-soft-info">{{ $transaction->transaction_id }}</span>
                                        </td>
                                        <td>
                                            @if($transaction->type == 'credit_given')
                                                <span class="badge badge-success">{{translate('credit_given')}}</span>
                                            @elseif($transaction->type == 'credit_used')
                                                <span class="badge badge-warning">{{translate('credit_used')}}</span>
                                            @elseif($transaction->type == 'credit_expired')
                                                <span class="badge badge-danger">{{translate('credit_expired')}}</span>
                                            @elseif($transaction->type == 'credit_cancelled')
                                                <span class="badge badge-secondary">{{translate('credit_cancelled')}}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="font-weight-bold {{ $transaction->type == 'credit_given' ? 'text-success' : 'text-danger' }}">
                                                {{ $transaction->type == 'credit_given' ? '+' : '-' }}{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->amount)) }}
                                            </span>
                                        </td>
                                        <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_before)) }}</td>
                                        <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_after)) }}</td>
                                        <td>
                                            <span class="text-wrap">{{ $transaction->description }}</span>
                                        </td>
                                        <td>
                                            @if($transaction->order_id)
                                                <a href="{{ route('admin.orders.details', $transaction->order_id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="tio-invisible"></i> {{translate('view_order')}}
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(count($transactions) == 0)
                            <div class="text-center p-4">
                                <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                                <p class="mb-0">{{ translate('no_transactions_found')}}</p>
                            </div>
                        @endif
                    </div>
                    <!-- Footer -->
                    <div class="card-footer">
                        <!-- Pagination -->
                        {!! $transactions->links() !!}
                        <!-- End Pagination -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_2')
@endpush
