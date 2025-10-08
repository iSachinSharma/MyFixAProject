@extends('layouts.back-end.app-seller')

@section('title', translate('dashboard'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">{{translate('dashboard')}}</h1>
                    <div>Hi {{ $employee_name }}, {{ translate('welcome_message')}}.</div>
                </div>

                <div>
                    @if(\App\Traits\SellerEmployeePermission::hasModulePermission('product_management'))
                    <a class="btn btn--primary" href="{{route('seller.product.list')}}">
                        <i class="tio-premium-outlined mr-1"></i> {{translate('products')}}
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Welcome Card for Employee -->
        <div class="card mb-3 remove-card-shadow employee-dashboard-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="text-primary mb-2">Welcome, {{ $employee_name }}!</h4>
                        <p class="text-muted mb-0">
                            You are logged in as an employee for 
                            <strong>{{ $shop->name ?? 'Shop' }}</strong>
                        </p>
                        <p class="text-muted mb-0">
                            You have access to the modules assigned to your role. Please contact your manager for any additional permissions.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <div class="text-center">
                            <i class="tio-user text-primary" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0 text-muted">Employee Dashboard</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Statistics (Limited) -->
        @if(\App\Traits\SellerEmployeePermission::hasModulePermission('order_management'))
        <div class="card mb-3 remove-card-shadow employee-dashboard-card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center g-2 mb-3">
                    <div class="col-sm-6">
                        <h4 class="d-flex align-items-center text-capitalize gap-10 mb-0">
                            <img src="{{asset('/public/assets/back-end/img/business_analytics.png')}}" alt="">
                            {{translate('order_overview')}}
                        </h4>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-title bg-soft-primary rounded">
                                            <i class="tio-shopping-cart text-primary"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ml-3">
                                    <h5 class="mb-0">{{ $data['total_orders'] }}</h5>
                                    <span class="text-muted">{{translate('total_orders')}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-title bg-soft-warning rounded">
                                            <i class="tio-time text-warning"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ml-3">
                                    <h5 class="mb-0">{{ $data['pending_orders'] }}</h5>
                                    <span class="text-muted">{{translate('pending')}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-title bg-soft-info rounded">
                                            <i class="tio-settings text-info"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ml-3">
                                    <h5 class="mb-0">{{ $data['processing_orders'] }}</h5>
                                    <span class="text-muted">{{translate('processing')}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-title bg-soft-success rounded">
                                            <i class="tio-checkmark text-success"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ml-3">
                                    <h5 class="mb-0">{{ $data['delivered_orders'] }}</h5>
                                    <span class="text-muted">{{translate('delivered')}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Recent Orders -->
        @if(\App\Traits\SellerEmployeePermission::hasModulePermission('order_management'))
        <div class="row g-2">
            <div class="col-lg-8">
                <div class="card h-100 remove-card-shadow">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="tio-clock text-primary mr-2"></i>
                            {{translate('recent_orders')}}
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($recent_orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>{{translate('order_id')}}</th>
                                            <th>{{translate('customer')}}</th>
                                            <th>{{translate('amount')}}</th>
                                            <th>{{translate('status')}}</th>
                                            <th>{{translate('date')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recent_orders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('seller.orders.details', ['id' => $order->id]) }}" class="text-primary">
                                                    #{{ $order->id }}
                                                </a>
                                            </td>
                                            <td>{{ $order->customer->f_name ?? 'N/A' }} {{ $order->customer->l_name ?? '' }}</td>
                                            <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($order->order_amount)) }}</td>
                                            <td>
                                                <span class="badge badge-soft-{{ $order->order_status == 'pending' ? 'warning' : ($order->order_status == 'delivered' ? 'success' : 'info') }}">
                                                    {{ translate($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="tio-shopping-cart text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">{{translate('no_orders_found')}}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100 remove-card-shadow">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="tio-user text-primary mr-2"></i>
                            {{translate('your_permissions')}}
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $permissions = \App\Traits\SellerEmployeePermission::getCurrentUserPermissions();
                        @endphp
                        
                        @if(count($permissions) > 0)
                            <ul class="list-unstyled mb-0">
                                @foreach($permissions as $permission)
                                    <li class="d-flex align-items-center mb-2">
                                        <i class="tio-checkmark-circle text-success mr-2"></i>
                                        <span class="text-capitalize">{{ str_replace('_', ' ', $permission) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center py-3">
                                <i class="tio-lock text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">{{translate('no_permissions_assigned')}}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @else
        <!-- No Order Permission Message -->
        {{-- <div class="card remove-card-shadow">
            <div class="card-body text-center py-5">
                <i class="tio-lock text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">{{translate('access_restricted')}}</h4>
                <p class="text-muted">{{translate('you_dont_have_permission_to_view_orders')}}</p>
                <p class="text-muted">{{translate('contact_your_manager_for_access')}}</p>
            </div>
        </div> --}}
        @endif

        <!-- Quick Actions -->
        {{-- <div class="card mt-3 remove-card-shadow employee-dashboard-card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-bolt text-primary mr-2"></i>
                    {{translate('quick_actions')}}
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @if(\App\Traits\SellerEmployeePermission::canAccessPOS())
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('seller.pos.index') }}" class="btn btn-outline-primary btn-block quick-action-btn">
                            <i class="tio-shopping mr-2"></i>
                            {{translate('POS')}}
                        </a>
                    </div>
                    @else
                    <div class="col-md-3 col-sm-6">
                        <button class="btn btn-outline-secondary btn-block quick-action-btn" disabled>
                            <i class="tio-lock mr-2"></i>
                            {{translate('POS')}} ({{translate('no_access')}})
                        </button>
                    </div>
                    @endif
                    
                    @if(\App\Traits\SellerEmployeePermission::hasModulePermission('order_management'))
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('seller.orders.list', ['all']) }}" class="btn btn-outline-info btn-block quick-action-btn">
                            <i class="tio-shopping-cart mr-2"></i>
                            {{translate('view_orders')}}
                        </a>
                    </div>
                    @endif
                    
                    @if(\App\Traits\SellerEmployeePermission::hasModulePermission('product_management'))
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('seller.product.list') }}" class="btn btn-outline-success btn-block quick-action-btn">
                            <i class="tio-premium-outlined mr-2"></i>
                            {{translate('products')}}
                        </a>
                    </div>
                    @endif
                    
                    @if(\App\Traits\SellerEmployeePermission::hasModulePermission('promotion_management'))
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('seller.coupon.add-new') }}" class="btn btn-outline-warning btn-block quick-action-btn">
                            <i class="tio-users-switch mr-2"></i>
                            {{translate('coupons')}}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div> --}}
    </div>
@endsection

@push('script')
    <script>
        // Simple script for employee dashboard
        $(document).ready(function() {
            // Add any employee-specific functionality here
            console.log('Employee dashboard loaded');
        });
    </script>
@endpush
