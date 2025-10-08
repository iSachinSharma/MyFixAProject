@extends('layouts.back-end.app-seller')

@section('title', 'Give Credit to Customer')

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">Give Credit to Customer</h1>
                    <div>Add credit for {{ $customer->f_name }} {{ $customer->l_name }}</div>
                </div>

                <div>
                    <a class="btn btn--secondary" href="{{ route('seller.customer-credit.index', $customer->id) }}">
                        <i class="tio-arrow-back mr-1"></i> Back to Credit Management
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="tio-plus mr-2"></i>
                            Give Credit to {{ $customer->f_name }} {{ $customer->l_name }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('seller.customer-credit.give-credit', $customer->id) }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount">Credit Amount <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">{{ \App\CPU\BackEndHelper::currency_symbol() }}</span>
                                            <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                                   id="amount" name="amount" step="0.01" min="0.01" 
                                                   value="{{ old('amount') }}" required>
                                        </div>
                                        @error('amount')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="notes">Notes (Optional)</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Enter any notes about this credit">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn--primary">
                                    <i class="tio-check mr-1"></i> Give Credit
                                </button>
                                <a href="{{ route('seller.customer-credit.index', $customer->id) }}" class="btn btn--secondary ml-2">
                                    <i class="tio-arrow-left mr-1"></i> Back
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Customer Info Card -->
                <div class="card shadow-sm border-0 rounded-lg">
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
                                    {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($available_credit)) }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-call-talking mr-2 text-secondary"></i> {{ translate('Phone') }}</span>
                                <span>{{ $customer->phone }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-calendar mr-2 text-info"></i> {{ translate('Customer Since') }}</span>
                                <span>{{ $customer->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-shopping-basket-outlined mr-2 text-warning"></i> {{ translate('Total Orders') }}</span>
                                <span>{{ $customer->orders()->where('seller_id', auth('seller')->id())->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="tio-money mr-2 text-danger"></i> {{ translate('Total Spent') }}</span>
                                <span class="text-danger font-weight-bold">
                                    {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($customer->orders()->where('seller_id', auth('seller')->id())->sum('order_amount'))) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            
                <!-- Credit Guidelines Card -->
                <div class="card shadow-sm border-0 rounded-lg mt-3">
                    <div class="card-header bg-light border-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="tio-info text-warning mr-2 fs-5"></i>
                            <span>{{ translate('Credit Guidelines') }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('Credit can be used for future purchases') }}</li>
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('Set expiry date to limit credit validity') }}</li>
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('Credit can be cancelled if needed') }}</li>
                            <li class="mb-2"><i class="tio-checkmark-circle text-success mr-2"></i> {{ translate('All transactions are tracked') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
@endsection

@push('css_or_js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date for expiry date
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    const expiryDateInput = document.getElementById('expiry_date');
    if (expiryDateInput) {
        expiryDateInput.min = tomorrow.toISOString().split('T')[0];
    }
});
</script>
@endpush
