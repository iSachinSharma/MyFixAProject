@extends('layouts.back-end.app')

@section('title', translate('all_customer_credits'))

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
                            {{translate('all_customer_credits')}}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-3">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-primary">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_remaining'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_available_credit')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-success">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_credits'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_credits_given')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-info">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_used'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_credits_used')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-warning">{{ $summary['total_customers'] ?? 0 }}</h3>
                        <p class="mb-0">{{translate('customers_with_credit')}}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('admin.customer-credit.all-credits') }}" method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{translate('search_customer')}}</label>
                                <input type="text" name="search" class="form-control" 
                                       value="{{ request('search') }}" 
                                       placeholder="{{translate('search_by_name_email_phone')}}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>{{translate('status')}}</label>
                                <select name="status" class="form-control">
                                    <option value="">{{translate('all_statuses')}}</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{translate('active')}}</option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>{{translate('expired')}}</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{translate('cancelled')}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="tio-search"></i> {{translate('search')}}
                                    </button>
                                    <a href="{{ route('admin.customer-credit.all-credits') }}" class="btn btn-secondary">
                                        <i class="tio-clear"></i> {{translate('clear')}}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <a href="{{ route('admin.customer-credit.export-credits', request()->query()) }}" class="btn btn-success btn-block">
                                        <i class="tio-download"></i> {{translate('export')}}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Credits Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{translate('customer_credits')}}</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{translate('customer')}}</th>
                            <th>{{translate('credit_amount')}}</th>
                            <th>{{translate('used_amount')}}</th>
                            <th>{{translate('remaining_amount')}}</th>
                            <th>{{translate('status')}}</th>
                            <th>{{translate('expiry_date')}}</th>
                            <th>{{translate('created_date')}}</th>
                            <th class="text-center">{{translate('action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($credits as $credit)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{asset('storage/app/public/profile')}}/{{$credit->customer->image}}"
                                             onerror="this.src='{{asset('public/assets/back-end/img/160x160/img1.jpg')}}'"
                                             class="avatar rounded-circle mr-2" alt="" width="40">
                                        <div>
                                            <div class="font-weight-bold">{{$credit->customer->f_name.' '.$credit->customer->l_name}}</div>
                                            <small class="text-muted">{{$credit->customer->email}}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->credit_amount)) }}</td>
                                <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->used_amount)) }}</td>
                                <td>
                                    <span class="font-weight-bold {{ $credit->remaining_amount > 0 ? 'text-success' : 'text-muted' }}">
                                        {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->remaining_amount)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($credit->status == 'active')
                                        <span class="badge badge-success">{{translate('active')}}</span>
                                    @elseif($credit->status == 'expired')
                                        <span class="badge badge-warning">{{translate('expired')}}</span>
                                    @else
                                        <span class="badge badge-danger">{{translate('cancelled')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($credit->expiry_date)
                                        <span class="{{ $credit->expiry_date->isPast() ? 'text-danger' : 'text-success' }}">
                                            {{ $credit->expiry_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">{{translate('no_expiry')}}</span>
                                    @endif
                                </td>
                                <td>{{ $credit->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.customer-credit.index', $credit->customer_id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="{{translate('view_credits')}}">
                                            <i class="tio-invisible"></i>
                                        </a>
                                        <a href="{{ route('admin.customer.view', $credit->customer_id) }}" 
                                           class="btn btn-sm btn-outline-info" title="{{translate('view_customer')}}">
                                            <i class="tio-user"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(count($credits) == 0)
                    <div class="text-center p-4">
                        <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                        <p class="mb-0">{{ translate('no_credits_found')}}</p>
                    </div>
                @endif
            </div>
            <!-- Footer -->
            <div class="card-footer">
                <!-- Pagination -->
                {!! $credits->links() !!}
                <!-- End Pagination -->
            </div>
        </div>
    </div>
@endsection

@push('script_2')
@endpush
