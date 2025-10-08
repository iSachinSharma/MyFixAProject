@extends('layouts.back-end.app')

@section('title', translate('give_credit'))

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">{{ translate('give_credit') }}</h1>
                    <div>{{ translate('add_credit_for') }} {{ $customer->f_name }} {{ $customer->l_name }}</div>
                </div>

                <div>
                    <a class="btn btn--secondary" href="{{ route('admin.customer-credit.index', $customer->id) }}">
                        <i class="tio-arrow-back mr-1"></i> {{ translate('back_to_credit_management') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-light border-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="tio-plus mr-2 text-primary"></i>
                            <span>{{ translate('give_credit_to') }} {{ $customer->f_name }} {{ $customer->l_name }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.customer-credit.give-credit', $customer->id) }}" method="POST">
                            @csrf

                            <!-- Credit Amount -->
                            <div class="form-group mb-4">
                                <label for="amount">{{ translate('credit_amount') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ \App\CPU\BackEndHelper::currency_symbol() }}</span>
                                    <input type="number" step="0.01" min="0.01"
                                           class="form-control @error('amount') is-invalid @enderror"
                                           id="amount" name="amount" value="{{ old('amount') }}" required>
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="form-group mb-4">
                                <label for="notes">{{ translate('notes') }} ({{ translate('optional') }})</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror"
                                          id="notes" name="notes" rows="3"
                                          placeholder="{{ translate('add_notes_about_this_credit') }}">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="form-group">
                                <button type="submit" class="btn btn--primary">
                                    <i class="tio-check mr-1"></i> {{ translate('give_credit') }}
                                </button>
                                <a href="{{ route('admin.customer-credit.index', $customer->id) }}"
                                   class="btn btn--secondary ml-2">
                                    <i class="tio-arrow-left mr-1"></i> {{ translate('back') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Customer Info Card -->
                <div class="card shadow-sm border-0 rounded-lg mb-3">
                    <div class="card-header bg-light border-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="tio-user text-primary mr-2 fs-5"></i>
                            <span>{{ translate('Customer Information') }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            @if($customer->image)
                                <img src="{{ asset('storage/app/public/profile/' . $customer->image) }}" 
                                     alt="Customer" 
                                     class="rounded-circle shadow-sm border" 
                                     style="width: 90px; height: 90px; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='{{ asset('public/assets/front-end/img/user.png') }}';">
                            @else
                                <img src="{{ asset('public/assets/front-end/img/user.png') }}" 
                                     alt="Customer" 
                                     class="rounded-circle shadow-sm border" 
                                     style="width: 90px; height: 90px; object-fit: cover;">
                            @endif
                            <h6 class="mt-3 mb-0 font-weight-bold">{{ ($customer->f_name ?? '') . ' ' . ($customer->l_name ?? '') ?: translate('Unknown Customer') }}</h6>
                            <small class="text-muted">{{ $customer->email }}</small>
                        </div>
            
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-wallet text-success mr-2"></i> {{ translate('Available Credit') }}</span>
                                <span class="text-success font-weight-bold">
                                    {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($availableCredit)) }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-call-talking mr-2 text-secondary"></i> {{ translate('Phone') }}</span>
                                <span>{{ $customer->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-calendar mr-2 text-info"></i> {{ translate('Customer Since') }}</span>
                                <span>{{ $customer->created_at ? $customer->created_at->format('M d, Y') : 'N/A' }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-shopping-basket-outlined mr-2 text-warning"></i> {{ translate('Total Orders') }}</span>
                                <span>{{ $customer->orders()->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-money mr-2 text-danger"></i> {{ translate('Total Spent') }}</span>
                                <span class="text-danger font-weight-bold">
                                    {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($customer->orders()->sum('order_amount'))) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Credit Guidelines -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-light border-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="tio-info text-warning mr-2 fs-5"></i>
                            <span>{{ translate('credit_guidelines') }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('credit_can_be_used_for_future_purchases') }}</li>
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('set_expiry_date_to_limit_credit_validity') }}</li>
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('credit_can_be_cancelled_if_needed') }}</li>
                            <li><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('all_transactions_are_tracked') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
