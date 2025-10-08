@extends('layouts.back-end.app-seller')

@section('title', translate('all_credit_transactions'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="content container-fluid">
    <!-- Page Title -->
    <div class="mb-4">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img width="20" src="{{asset('/public/assets/back-end/img/receipt.png')}}" alt="">
            {{translate('all_credit_transactions')}}
            <span class="badge badge-soft-dark radius-50">{{$transactions->total()}}</span>
        </h2>
    </div>
    <!-- End Page Title -->

    <!-- Card -->
    <div class="card">
        <!-- Header -->
        <div class="px-3 py-4">
            <div class="row gy-2 align-items-center">
                <div class="col-sm-8 col-md-6 col-lg-4">
                    <!-- Search -->
                    <form action="{{ url()->current() }}" method="GET">
                        <div class="input-group input-group-merge input-group-custom">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="tio-search"></i>
                                </div>
                            </div>
                            <input id="datatableSearch_" type="search" name="search" class="form-control"
                                   placeholder="{{translate('search_by_customer_name_email_phone')}}"
                                   aria-label="Search transactions" value="{{ $search }}">
                            <button type="submit" class="btn btn--primary">{{translate('search')}}</button>
                        </div>
                    </form>
                    <!-- End Search -->
                </div>
                <div class="col-sm-4 col-md-6 col-lg-8 mb-2 mb-sm-0">
                    <div class="d-flex justify-content-sm-end">
                        <a class="btn btn--primary mr-2" href="{{route('seller.customer.list')}}">
                            <i class="tio-back mr-1"></i> {{translate('back_to_customers')}}
                        </a>
                    </div>
                </div>
            </div>
            <!-- End Row -->
        </div>
        <!-- End Header -->

        <!-- Filters -->
        <div class="px-3 pb-3">
            <form action="{{ url()->current() }}" method="GET" class="row g-2">
                <div class="col-md-3">
                    <select name="customer_id" class="form-control">
                        <option value="">{{translate('all_customers')}}</option>
                        @foreach($customers as $customer)
                            <option value="{{$customer->id}}" {{$customer_id == $customer->id ? 'selected' : ''}}>
                                {{$customer->f_name}} {{$customer->l_name}} ({{$customer->phone}})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="transaction_type" class="form-control">
                        <option value="">{{translate('all_types')}}</option>
                        @foreach($transaction_types as $key => $label)
                            <option value="{{$key}}" {{$transaction_type == $key ? 'selected' : ''}}>
                                {{$label}}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" 
                           placeholder="{{translate('from_date')}}" value="{{$date_from}}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" 
                           placeholder="{{translate('to_date')}}" value="{{$date_to}}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn--primary w-100">
                        <i class="tio-filter mr-1"></i> {{translate('filter')}}
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{route('seller.customer.all-credit-transactions')}}" class="btn btn--secondary w-100">
                        <i class="tio-clear mr-1"></i> {{translate('clear')}}
                    </a>
                </div>
            </form>
        </div>
        <!-- End Filters -->

        <!-- Table -->
        <div class="table-responsive datatable-custom">
            <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                <thead class="thead-light">
                    <tr>
                        <th>{{translate('sl')}}</th>
                        <th>{{translate('customer')}}</th>
                        <th>{{translate('transaction_type')}}</th>
                        <th>{{translate('amount')}}</th>
                        <th>{{translate('order_id')}}</th>
                        <th>{{translate('description')}}</th>
                        <th>{{translate('balance_before')}}</th>
                        <th>{{translate('balance_after')}}</th>
                        <th>{{translate('payment_status')}}</th>
                        <th>{{translate('date')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $key => $transaction)
                        <tr>
                            <td>{{$transactions->firstItem() + $key}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{asset('storage/app/public/profile')}}/{{$transaction->customer->image}}"
                                         onerror="this.src='{{asset('public/assets/back-end/img/160x160/img1.jpg')}}'"
                                         class="avatar rounded-circle mr-2" alt="" width="30">
                                    <div>
                                        <strong>{{$transaction->customer->f_name}} {{$transaction->customer->l_name}}</strong>
                                        <br>
                                        <small class="text-muted">{{$transaction->customer->email}}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $typeColors = [
                                        'credit_given' => 'success',
                                        'credit_used' => 'warning',
                                        'credit_restored' => 'info',
                                        'credit_cancelled' => 'danger',
                                        'credit_expired' => 'secondary',
                                        'settled_payment' => 'success'
                                    ];
                                    $color = $typeColors[$transaction->type] ?? 'primary';
                                @endphp
                                <span class="badge badge-soft-{{$color}}">
                                    {{$transaction_types[$transaction->type] ?? ucfirst(str_replace('_', ' ', $transaction->type))}}
                                </span>
                            </td>
                            <td>
                                <strong class="text-{{$transaction->type == 'credit_given' || $transaction->type == 'credit_restored' || $transaction->type == 'credit_settled' || $transaction->type == 'settled_payment' ? 'success' : 'danger'}}">
                                    {{$transaction->type == 'credit_given' || $transaction->type == 'credit_restored' || $transaction->type == 'credit_settled' || $transaction->type == 'settled_payment' ? '+' : '-'}}
                                    {{\App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->amount))}}
                                </strong>
                            </td>
                            <td>
                                @if($transaction->order_id)
                                    <a href="{{route('seller.orders.details', $transaction->order_id)}}" class="title-color">
                                        #{{$transaction->order_id}}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-wrap">{{$transaction->description}}</span>
                            </td>
                            <td>
                                {{\App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_before))}}
                            </td>
                            <td>
                                {{\App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_after))}}
                            </td>
                            <td>
                                @if($transaction->type == 'settled_payment' || $transaction->type == 'credit_settled')
                                    <span class="badge badge-soft-success">
                                        <i class="tio-checkmark-circle mr-1"></i> {{translate('paid')}}
                                    </span>
                                @elseif($transaction->payment)
                                    <span class="badge badge-soft-success">
                                        <i class="tio-checkmark-circle mr-1"></i> {{translate('paid')}}
                                    </span>
                                @elseif($transaction->type == 'credit_used')
                                    <span class="badge badge-soft-warning">
                                        <i class="tio-clock mr-1"></i> {{translate('pending')}}
                                    </span>
                                @else
                                    <span class="badge badge-soft-info">
                                        <i class="tio-info mr-1"></i> {{translate('n_a')}}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{$transaction->created_at->format('d M Y')}}</strong>
                                    <br>
                                    <small class="text-muted">{{$transaction->created_at->format('h:i A')}}</small>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- End Table -->

        <!-- Footer -->
        <div class="table-responsive mt-4 px-3">
            <div class="d-flex justify-content-lg-end">
                {{$transactions->links()}}
            </div>
        </div>
        <!-- End Footer -->
    </div>
    <!-- End Card -->
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        // Auto-submit form on filter change
        $('select[name="customer_id"], select[name="transaction_type"]').change(function() {
            $(this).closest('form').submit();
        });
    });
</script>
@endpush
