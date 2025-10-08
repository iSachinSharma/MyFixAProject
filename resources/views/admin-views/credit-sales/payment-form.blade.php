@extends('layouts.back-end.app')

@section('title', translate('credit_sales_payment'))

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
                            {{translate('credit_sales_payment')}}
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

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('record_payment_for_credit_sales')}}</h5>
                    </div>
                    <div class="card-body">
                        @if(count($pendingCreditSales) > 0)
                            <form action="{{ route('admin.credit-sales.process-payment', $customer->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="order_id">{{translate('select_order')}} <span class="text-danger">*</span></label>
                                    <select class="form-control" id="order_id" name="order_id" required>
                                        <option value="">{{translate('select_order')}}</option>
                                        @foreach($pendingCreditSales as $creditSale)
                                            <option value="{{ $creditSale->order_id }}" 
                                                    data-remaining="{{ $creditSale->remaining_amount }}"
                                                    data-order-amount="{{ $creditSale->order_amount }}">
                                                Order #{{ $creditSale->order_id }} - 
                                                {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSale->order_amount)) }} 
                                                ({{translate('remaining')}}: {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSale->remaining_amount)) }})
                                                - {{ $creditSale->created_at->format('d M Y') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('order_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_amount">{{translate('payment_amount')}} <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0.01" class="form-control" id="payment_amount" name="payment_amount" 
                                           value="{{ old('payment_amount') }}" required>
                                    <small class="form-text text-muted">{{translate('amount_customer_is_paying')}}</small>
                                    @error('payment_amount')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_method">{{translate('payment_method')}} <span class="text-danger">*</span></label>
                                    <select class="form-control" id="payment_method" name="payment_method" required>
                                        <option value="">{{translate('select_payment_method')}}</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>{{translate('cash')}}</option>
                                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>{{translate('card')}}</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{translate('bank_transfer')}}</option>
                                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>{{translate('check')}}</option>
                                        <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>{{translate('other')}}</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_reference">{{translate('payment_reference')}} ({{translate('optional')}})</label>
                                    <input type="text" class="form-control" id="payment_reference" name="payment_reference" 
                                           value="{{ old('payment_reference') }}" 
                                           placeholder="{{translate('transaction_id_receipt_number')}}">
                                    @error('payment_reference')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_notes">{{translate('payment_notes')}} ({{translate('optional')}})</label>
                                    <textarea class="form-control" id="payment_notes" name="payment_notes" rows="3" 
                                              placeholder="{{translate('add_notes_about_payment')}}">{{ old('payment_notes') }}</textarea>
                                    @error('payment_notes')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="tio-check"></i> {{translate('record_payment')}}
                                    </button>
                                    <a href="{{ route('admin.customer.view', $customer->id) }}" class="btn btn-secondary">
                                        <i class="tio-arrow-back"></i> {{translate('back')}}
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="text-center p-4">
                                <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                                <h5>{{translate('no_pending_credit_sales')}}</h5>
                                <p class="mb-0">{{translate('all_credit_sales_have_been_paid')}}</p>
                                <a href="{{ route('admin.customer.view', $customer->id) }}" class="btn btn-primary mt-3">
                                    <i class="tio-arrow-back"></i> {{translate('back_to_customer')}}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Customer Info -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('customer_information')}}</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img class="avatar rounded-circle avatar-70" 
                                 onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                                 src="{{asset('storage/app/public/profile/'.$customer->image??'')}}" alt="Customer">
                        </div>
                        <div class="text-center">
                            <h5>{{$customer['f_name'].' '.$customer['l_name']}}</h5>
                            <p class="text-muted mb-1">{{$customer['email']}}</p>
                            <p class="text-muted mb-3">{{$customer['phone']}}</p>
                        </div>
                    </div>
                </div>

                <!-- Pending Credit Sales Summary -->
                @if(count($pendingCreditSales) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{translate('pending_credit_sales')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <h3 class="text-warning">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($pendingCreditSales->sum('remaining_amount'))) }}</h3>
                                <p class="mb-0">{{translate('total_pending_amount')}}</p>
                            </div>
                            <div class="text-center">
                                <span class="badge badge-warning">{{ count($pendingCreditSales) }} {{translate('pending_orders')}}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Payment Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('payment_guidelines')}}</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('select_the_order_to_pay')}}
                            </li>
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('enter_payment_amount')}}
                            </li>
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('choose_payment_method')}}
                            </li>
                            <li class="mb-0">
                                <i class="tio-check text-success"></i> {{translate('record_payment_details')}}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_2')
    <script>
        // Auto-fill payment amount when order is selected
        document.getElementById('order_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const remainingAmount = selectedOption.getAttribute('data-remaining');
            if (remainingAmount) {
                document.getElementById('payment_amount').value = remainingAmount;
                document.getElementById('payment_amount').max = remainingAmount;
            }
        });

        // Validate payment amount
        document.getElementById('payment_amount').addEventListener('input', function() {
            const selectedOption = document.getElementById('order_id').options[document.getElementById('order_id').selectedIndex];
            const remainingAmount = selectedOption.getAttribute('data-remaining');
            
            if (this.value > remainingAmount) {
                this.setCustomValidity('Payment amount cannot exceed remaining amount');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
@endpush
