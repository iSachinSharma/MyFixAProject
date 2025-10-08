@extends('layouts.back-end.app')
@section('title', translate('customer_Details'))

@push('css_or_js')
<style>
    /* ===== Profile Header ===== */
    .customer-profile-header {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    .customer-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #f1f1f1;
        object-fit: cover;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        font-size: 14px;
        color: #555;
    }
    .info-item i {
        margin-right: 10px;
        font-size: 16px;
        color: #6c63ff;
    }
    .status-badge {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .status-active {
        background: #e6f7ed;
        color: #2e7d32;
    }
    .status-inactive {
        background: #fdecea;
        color: #c62828;
    }

    /* ===== Stats Card ===== */
    .stats-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none;
    }
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 20px;
    }

    /* ===== Credit Cards ===== */
    .credit-card {
        background: linear-gradient(135deg, #ff9a9e, #fecfef);
        border-radius: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(255, 154, 158, 0.2);
    }
    .credit-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(255, 154, 158, 0.35);
    }
    .manage-credit-card {
        background: linear-gradient(135deg, #a8edea, #fed6e3);
        border-radius: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(168, 237, 234, 0.2);
    }
    .manage-credit-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(168, 237, 234, 0.35);
    }

    /* ===== Orders Table ===== */
    .order-table {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0,0,0,0.06);
    }
    .order-table thead {
        background: #f9fafc;
    }
    .order-table th {
        font-weight: 600;
        font-size: 14px;
        color: #555;
    }
    .order-table td {
        vertical-align: middle;
    }

    /* ===== Search Box ===== */
    .search-box {
        background: #fff;
        border-radius: 30px;
        padding: 5px 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.06);
    }
    .search-box .form-control {
        border: none;
        border-radius: 30px;
        padding: 10px 15px;
        font-size: 14px;
    }
    .search-box .btn {
        border-radius: 30px;
        padding: 10px 20px;
    }

    /* ===== Quick Actions ===== */
    .btn {
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
</style>
@endpush

@section('content')
<div class="content container-fluid">
    <!-- Customer Profile Header -->
    <div class="customer-profile-header">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img class="customer-avatar"
                     onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                     src="{{asset('storage/app/public/profile/'.$customer->image??'')}}"
                     alt="Customer Avatar">
            </div>
            <div class="col-md-6">
                <h2 class="mb-2">{{$customer['f_name'].' '.$customer['l_name']}}</h2>
                <p class="mb-3 text-muted">Customer ID: #{{$customer['id']}}</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="tio-email"></i>
                            <span>{{$customer['email']}}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="tio-call"></i>
                            <span>{{$customer['phone']}}</span>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="tio-date-range"></i>
                    <span>{{translate('joined_At')}}: {{date('d M Y H:i:s',strtotime($customer['created_at']))}}</span>
                </div>
                <div class="info-item">
                    <i class="tio-user"></i>
                    <span class="status-badge {{ $customer['is_active'] ? 'status-active' : 'status-inactive' }}">
                        {{ $customer['is_active'] ? translate('active') : translate('inactive') }}
                    </span>
                </div>
            </div>
            <div class="col-md-3 text-center mt-4 mt-md-0">
                <div class="stats-card " style="display:flex; flex-direction: column; justify-content: center;align-items: center">
                    <div class="stats-icon bg-primary text-white">
                        <i class="tio-shopping-cart"></i>
                    </div>
                    <h3 class="mb-1">{{$orders->total()}}</h3>
                    <p class="mb-0 text-muted">{{translate('total_orders')}}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Orders Section -->
        <!-- Orders Section -->
            <div class="col-lg-8 mb-4">
                <div class="card order-table">
                    <div class="card-header bg-white border-0" >
                        <div class="row align-items-center" style=" width:100%">
                            <div class="col-auto">
                                <h4 class="mb-0 d-flex align-items-center">
                                    <i class="tio-shopping-cart mr-2 text-primary"></i>
                                    {{ translate('order_history') }}
                                </h4>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="search-box">
                                        <div class="input-group">
                                            <input type="search" name="search" class="form-control"
                                                placeholder="{{ translate('search_orders') }}"
                                                value="{{ $search }}">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn--primary">
                                                    <i class="tio-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>{{ translate('sl') }}</th>
                                    <th>{{ translate('order_ID') }}</th>
                                    <th>{{ translate('total') }}</th>
                                    <th class="text-center">{{ translate('action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $key => $order)
                                    <tr>
                                        <td>{{ $orders->firstItem() + $key }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.details', ['id' => $order['id']]) }}"
                                                class="font-weight-bold text-primary">
                                                #{{ $order['id'] }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold">
                                                {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($order['order_amount'])) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a class="btn btn-sm btn-outline-primary" title="{{ translate('view') }}"
                                                    href="{{ route('admin.orders.details', ['id' => $order['id']]) }}">
                                                    <i class="tio-invisible"></i>
                                                </a>
                                                <a class="btn btn-sm btn-outline-info" title="{{ translate('invoice') }}"
                                                    target="_blank"
                                                    href="{{ route('admin.orders.generate-invoice', [$order['id']]) }}">
                                                    <i class="tio-download"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if (count($orders) == 0)
                            <div class="text-center p-5">
                                <img class="mb-3 w-160"
                                    src="{{ asset('public/assets/back-end') }}/svg/illustrations/sorry.svg"
                                    alt="No Orders">
                                <h5 class="text-muted">{{ translate('no_orders_found') }}</h5>
                                <p class="text-muted">{{ translate('this_customer_has_not_placed_any_orders_yet') }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($orders->hasPages())
                        <div class="card-footer bg-white border-0">
                            {!! $orders->links() !!}
                        </div>
                    @endif
                </div>
            </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Credit Information -->
            <div class="card mb-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0 d-flex align-items-center">
                        <i class="tio-wallet mr-2 text-warning"></i>
                        {{translate('credit_information')}}
                    </h5>
                </div>
                <div class="card-body">
                    @if($customer->seller_id)
                    <div class="alert alert-warning" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="tio-warning mr-2"></i>
                            <div>
                                <strong>{{translate('read_only_access')}}</strong><br>
                                {{translate('this_customer_was_created_by_a_seller_admin_can_only_view')}}
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="credit-card text-white text-center p-4">
                                <h2 class="mb-2">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($available_credit ?? 0)) }}</h2>
                                <p class="mb-0 opacity-75">{{translate('available_credit')}}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="manage-credit-card text-center p-4">
                                <a href="{{ route('admin.customer-credit.index', $customer->id) }}"
                                   class="text-dark text-decoration-none d-block">
                                    <h5 class="mb-2">
                                        <i class="tio-settings mr-2"></i>
                                        {{translate('manage_credit')}}
                                    </h5>
                                    <p class="mb-0 opacity-75">{{translate('view_credit_details')}}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0 d-flex align-items-center">
                        <i class="tio-bolt mr-2 text-success"></i>
                        {{translate('quick_actions')}}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(!$customer->seller_id)
                        <a href="{{ route('admin.customer-credit.give-credit-form', $customer->id) }}"
                           class="btn btn-primary">
                            <i class="tio-add mr-2"></i>
                            {{translate('give_credit')}}
                        </a>
                        @endif
                        <a href="{{ route('admin.customer.list') }}"
                           class="btn btn-outline-secondary">
                            <i class="tio-arrow-back mr-2"></i>
                            {{translate('back_to_customers')}}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script_2')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.stats-card, .credit-card, .manage-credit-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 120);
        });
    });
</script>
@endpush
