@extends('layouts.back-end.app-seller')

@section('title', translate('customer_details'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">{{translate('customer_details')}}</h1>
                    <div>{{ translate('view_customer_information_and_orders')}}.</div>
                </div>

                <div>
                    <a class="btn btn--secondary" href="{{route('seller.customer.list')}}">
                        <i class="tio-arrow-back mr-1"></i> {{translate('back_to_list')}}
                    </a>
                    <a class="btn btn--primary ml-2" href="{{route('seller.customer.edit', $customer->id)}}">
                        <i class="tio-edit mr-1"></i> {{translate('edit_customer')}}
                    </a>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <!-- Customer Information -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="tio-user mr-2"></i>
                            {{translate('customer_information')}}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            @if($customer->image)
                                <img src="{{ asset('storage/app/public/profile/' . $customer->image) }}" 
                                     alt="Customer" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='{{ asset('public/assets/front-end/img/user.png') }}';">
                            @else
                                <img src="{{ asset('public/assets/front-end/img/user.png') }}" 
                                     alt="Customer" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                            @endif
                        </div>
                        
                        <div class="customer-info">
                            <div class="info-item">
                                <strong>{{translate('name')}}:</strong>
                                <span>{{ $customer->f_name }} {{ $customer->l_name }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('email')}}:</strong>
                                <span>{{ $customer->email }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('phone')}}:</strong>
                                <span>{{ $customer->phone }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('country')}}:</strong>
                                <span>{{ $customer->country }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('city')}}:</strong>
                                <span>{{ $customer->city }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('zip_code')}}:</strong>
                                <span>{{ $customer->zip }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('address')}}:</strong>
                                <span>{{ $customer->street_address }}</span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('status')}}:</strong>
                                <span class="badge badge-{{ $customer->is_active ? 'success' : 'danger' }}">
                                    {{ $customer->is_active ? translate('active') : translate('inactive') }}
                                </span>
                            </div>
                            <div class="info-item">
                                <strong>{{translate('joined_date')}}:</strong>
                                <span>{{ $customer->created_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Statistics -->
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h3 class="text-white">{{ $total_orders }}</h3>
                                <p class="mb-0">{{translate('total_orders')}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($total_spent)) }}</h3>
                                <p class="mb-0">{{translate('total_spent')}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3 class="text-white">
                                    @if($last_order)
                                        {{ $last_order->created_at->format('M d, Y') }}
                                    @else
                                        {{translate('no_orders')}}
                                    @endif
                                </h3>
                                <p class="mb-0">{{translate('last_order')}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Credit Information -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($available_credit ?? 0)) }}</h3>
                                <p class="mb-0">Available Credit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-secondary text-white">
                            <div class="card-body text-center">
                                <a href="{{ route('seller.customer-credit.index', $customer->id) }}" class="text-white text-decoration-none">
                                    <h3 class="text-white">
                                        <i class="tio-wallet mr-1"></i>
                                        Manage Credit
                                    </h3>
                                    <p class="mb-0">View Credit Details</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="tio-shopping-cart mr-2"></i>
                            {{translate('recent_orders')}}
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>{{translate('order_id')}}</th>
                                            <th>{{translate('date')}}</th>
                                            <th>{{translate('amount')}}</th>
                                            <th>{{translate('status')}}</th>
                                            <th>{{translate('actions')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('seller.orders.details', $order->id) }}" class="text-primary">
                                                    #{{ $order->id }}
                                                </a>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                <span class="font-weight-bold">
                                                    {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($order->order_amount)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'processing' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('seller.orders.details', $order->id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="tio-visible"></i> {{translate('view')}}
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $orders->links() }}
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="tio-shopping-cart text-muted" style="font-size: 3rem;"></i>
                                <h5 class="text-muted mt-2">{{translate('no_orders_found')}}</h5>
                                <p class="text-muted">{{translate('this_customer_has_not_placed_any_orders_yet')}}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
    <style>
        .customer-info .info-item {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .customer-info .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .customer-info .info-item strong {
            display: block;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .customer-info .info-item span {
            display: block;
            font-weight: 500;
        }
    </style>
@endpush
