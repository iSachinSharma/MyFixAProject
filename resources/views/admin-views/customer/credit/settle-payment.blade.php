@extends('layouts.back-end.app')

@section('title', translate('settle_payment'))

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
                            {{translate('settle_payment')}}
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

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('settle_payment')}}</h5>
                    </div>
                    <div class="card-body">
                        @if(count($pendingPayments) > 0)
                            <form action="{{ route('admin.customer-credit.settle-payment', $customer->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="payment_id">{{translate('select_payment_to_settle')}} <span class="text-danger">*</span></label>
                                    <select class="form-control" id="payment_id" name="payment_id" required>
                                        <option value="">{{translate('select_payment')}}</option>
                                        @foreach($pendingPayments as $payment)
                                            <option value="{{ $payment->id }}" data-amount="{{ $payment->amount }}">
                                                {{translate('credit_given')}} - {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->amount)) }} 
                                                ({{ $payment->created_at->format('d M Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="settlement_amount">{{translate('settlement_amount')}} <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0.01" class="form-control" id="settlement_amount" name="settlement_amount" 
                                           value="{{ old('settlement_amount') }}" required>
                                    <small class="form-text text-muted">{{translate('amount_customer_paid_for_credit')}}</small>
                                    @error('settlement_amount')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="settlement_method">{{translate('settlement_method')}} <span class="text-danger">*</span></label>
                                    <select class="form-control" id="settlement_method" name="settlement_method" required>
                                        <option value="">{{translate('select_settlement_method')}}</option>
                                        <option value="cash" {{ old('settlement_method') == 'cash' ? 'selected' : '' }}>{{translate('cash')}}</option>
                                        <option value="digital" {{ old('settlement_method') == 'digital' ? 'selected' : '' }}>{{translate('digital')}}</option>
                                    </select>
                                    @error('settlement_method')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="received_by">{{translate('received_by')}} <span class="text-danger">*</span></label>
                                    @if(auth('admin')->check() && optional(auth('admin')->user())->admin_role_id != 1)
                                    @if(auth('admin')->check() && optional(auth('admin')->user())->admin_role_id != 1)
                                        <select class="form-control" id="received_by" name="received_by" required>
                                            <option value="{{ auth('admin')->id() }}" selected>{{ auth('admin')->user()->name }}</option>
                                        </select>
                                    @else
                                        <select class="form-control" id="received_by" name="received_by" required>
                                            <option value="">{{translate('select_received_by')}}</option>
                                            <option value="{{ auth('admin')->id() }}" {{ old('received_by') == auth('admin')->id() ? 'selected' : '' }}>{{translate('admin')}}</option>
                                            @foreach(\App\Model\Admin::where('admin_role_id', '!=', 1)->get() as $employee)
                                                <option value="{{$employee->id}}" {{ old('received_by') == $employee->id ? 'selected' : '' }}>
                                                    {{$employee->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error('received_by')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="settlement_reference">{{translate('settlement_reference')}} ({{translate('optional')}})</label>
                                    <input type="text" class="form-control" id="settlement_reference" name="settlement_reference" 
                                           value="{{ old('settlement_reference') }}" 
                                           placeholder="{{translate('transaction_id_receipt_number')}}">
                                    @error('settlement_reference')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="settlement_notes">{{translate('settlement_notes')}} ({{translate('optional')}})</label>
                                    <textarea class="form-control" id="settlement_notes" name="settlement_notes" rows="3" 
                                              placeholder="{{translate('add_notes_about_settlement')}}">{{ old('settlement_notes') }}</textarea>
                                    @error('settlement_notes')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="tio-check"></i> {{translate('settle_payment')}}
                                    </button>
                                    <a href="{{ route('admin.customer-credit.index', $customer->id) }}" class="btn btn-secondary">
                                        <i class="tio-arrow-back"></i> {{translate('back')}}
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="text-center p-4">
                                <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                                <h5>{{translate('no_pending_payments')}}</h5>
                                <p class="mb-0">{{translate('all_payments_have_been_settled')}}</p>
                                <a href="{{ route('admin.customer-credit.index', $customer->id) }}" class="btn btn-primary mt-3">
                                    <i class="tio-arrow-back"></i> {{translate('back_to_credit')}}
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

                <!-- Pending Payments Summary -->
                @if(count($pendingPayments) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{translate('pending_payments')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <h3 class="text-warning">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($pendingPayments->sum('amount'))) }}</h3>
                                <p class="mb-0">{{translate('total_pending_amount')}}</p>
                            </div>
                            <div class="text-center">
                                <span class="badge badge-warning">{{ count($pendingPayments) }} {{translate('pending_payments')}}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Settlement Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('settlement_guidelines')}}</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('record_actual_payment_received')}}
                            </li>
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('update_payment_status_to_completed')}}
                            </li>
                            <li class="mb-2">
                                <i class="tio-check text-success"></i> {{translate('track_settlement_method_and_reference')}}
                            </li>
                            <li class="mb-0">
                                <i class="tio-check text-success"></i> {{translate('maintain_payment_audit_trail')}}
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
        // Auto-fill settlement amount when payment is selected
        document.getElementById('payment_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const amount = selectedOption.getAttribute('data-amount');
            if (amount) {
                document.getElementById('settlement_amount').value = amount;
            }
        });
    </script>
@endpush
