@extends('layouts.back-end.app')

@section('title', translate('customer_credit_management'))

@push('css_or_js')
    <style>
        .customer-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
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
                            {{translate('customer_credit_management')}}
                        </h2>
                    </div>
                    <div class="d-sm-flex align-items-sm-center">
                        <h3 class="page-header-title">{{translate('customer')}}: {{$customer['f_name'].' '.$customer['l_name']}}</h3>
                        <span class="{{Session::get('direction') === "rtl" ? 'mr-2 mr-sm-3' : 'ml-2 ml-sm-3'}}">
                            <i class="tio-date-range"></i> {{translate('joined_At')}} : {{date('d M Y H:i:s',strtotime($customer['created_at']))}}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Info Card -->
        <div class="customer-info">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img class="avatar rounded-circle avatar-70" 
                         onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                         src="{{asset('storage/app/public/profile/'.$customer->image??'')}}" alt="Customer">
                </div>
                <div class="col-md-6">
                    <h4 class="text-white mb-1">{{$customer['f_name'].' '.$customer['l_name']}}</h4>
                    <p class="mb-1"><i class="tio-email"></i> {{$customer['email']}}</p>
                    <p class="mb-0"><i class="tio-call"></i> {{$customer['phone']}}</p>
                    @if($customer->seller_id)
                        <div class="mt-2">
                            <span class="badge badge-warning">
                                <i class="tio-store mr-1"></i>
                                {{translate('seller_created_customer')}}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('admin.customer.view', $customer->id) }}" class="btn btn-light">
                        <i class="tio-user"></i> {{translate('view_profile')}}
                    </a>
                </div>
            </div>
        </div>

        @if($customer->seller_id)
            <!-- Warning for seller-created customers -->
            <div class="alert alert-warning" role="alert">
                <div class="d-flex align-items-center">
                    <i class="tio-warning mr-2"></i>
                    <div>
                        <strong>{{translate('read_only_access')}}</strong><br>
                        {{translate('this_customer_was_created_by_a_seller_admin_can_only_view_credit_information')}}
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <!-- Credit Summary Cards -->
            <div class="col-lg-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary['total_remaining'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('available_credit')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card bg-success text-white" >
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary['total_credits'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_credits_given')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary['total_used'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_credits_used')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card bg-info text-white" >
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary['total_settled'] ?? 0)) }}</h3>
                        <p class="mb-0">{{translate('total_settled_amount')}}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Credit History -->
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('credit_history')}}</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{translate('date')}}</th>
                                    <th>{{translate('amount')}}</th>
                                    <th>{{translate('settled_amount')}}</th>
                                    <th>{{translate('remaining')}}</th>
                                    <th>{{translate('status')}}</th>
                                    <th class="text-center">{{translate('action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creditHistory as $credit)
                                    <tr>
                                        <td>{{ $credit->created_at->format('d M Y') }}</td>
                                        <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->credit_amount)) }}</td>
                                        <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->settled_amount ?? 0)) }}</td>
                                        <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->remaining_amount)) }}</td>
                                        <td>
                                            @if($credit->status == 'active')
                                                <span class="badge badge-success">{{translate('active')}}</span>
                                            @elseif($credit->status == 'expired')
                                                <span class="badge badge-warning">{{translate('expired')}}</span>
                                            @else
                                                <span class="badge badge-danger">{{translate('cancelled')}}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($credit->status == 'active' && $credit->remaining_amount > 0 && $credit->used_amount == 0 && !$customer->seller_id)
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="cancelCredit({{ $credit->id }})">
                                                    <i class="tio-clear"></i> {{translate('cancel')}}
                                                </button>
                                            @elseif($credit->status == 'active' && $credit->used_amount > 0)
                                                <span class="text-muted" title="Cannot cancel credit that has been used">
                                                    <i class="tio-lock"></i> {{translate('used')}}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(count($creditHistory) == 0)
                            <div class="text-center p-4">
                                <img class="mb-3 w-160" src="{{asset('public/assets/back-end')}}/svg/illustrations/sorry.svg" alt="Image Description">
                                <p class="mb-0">{{ translate('no_credits_found')}}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Transactions & Actions -->
            <div class="col-lg-4">
                @if(!$customer->seller_id)
                    <!-- Give Credit Card -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3">{{translate('give_credit')}}</h5>
                            <a href="{{ route('admin.customer-credit.give-credit-form', $customer->id) }}" class="btn btn-primary btn-block mb-2">
                                <i class="tio-add"></i> {{translate('give_credit')}}
                            </a>
                            <button type="button" class="btn btn-warning btn-block" id="settlePaymentBtn" onclick="$('#settlePaymentModal').modal('show')">
                                <i class="tio-money"></i> {{translate('settle_payment')}}
                            </button>
                        </div>
                    </div>                                                                                                                          
                @endif

                <!-- Recent Transactions -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('recent_transactions')}}</h5>
                    </div>
                    <div class="card-body">
                        @foreach($transactions->take(5) as $transaction)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <small class="text-muted">{{ $transaction->created_at->format('d M Y H:i') }}</small>
                                    <div class="font-weight-bold">{{ $transaction->type }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-weight-bold {{ $transaction->type == 'credit_given' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type == 'credit_given' ? '+' : '-' }}{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->amount)) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        @if(count($transactions) == 0)
                            <div class="text-center p-3">
                                <p class="mb-0 text-muted">{{ translate('no_transactions_found')}}</p>
                            </div>
                        @else
                            <div class="text-center mt-3">
                                <a href="{{ route('admin.customer-credit.transactions', $customer->id) }}" class="btn btn-outline-primary btn-sm">
                                    {{translate('view_all_transactions')}}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment History -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{translate('payment_history')}}</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $paymentHistory = app(\App\Services\AdminCreditService::class)->getPaymentHistory($customer->id);
                        @endphp
                        @foreach($paymentHistory->take(5) as $payment)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <small class="text-muted">{{ $payment->payment_date->format('d M Y H:i') }}</small>
                                    <div class="font-weight-bold">{{ ucfirst($payment->payment_method) }}</div>
                                    @if($payment->payment_reference)
                                        <small class="text-muted">{{ $payment->payment_reference }}</small>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <div class="font-weight-bold text-success">
                                        +{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($payment->amount)) }}
                                    </div>
                                    <small class="badge badge-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($payment->status) }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                        @if(count($paymentHistory) == 0)
                            <div class="text-center p-3">
                                <p class="mb-0 text-muted">{{ translate('no_payments_found')}}</p>
                            </div>
                        @else
                            <div class="text-center mt-3">
                                <a href="{{ route('admin.customer-credit.payment-history', $customer->id) }}" class="btn btn-outline-primary btn-sm">
                                    {{translate('view_all_payments')}}
                                </a>
                            </div>
                        @endif 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settle Payment Modal -->
    <!--<div class="modal fade" id="settlePaymentModal" tabindex="-1">
        <div style=" width: 100%; display: flex; align-items: center; justify-content:  center; height: 100vh; position: relative;" >
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 20;">
    
            </div>
        <div class="modal-dialog modal-lg" style="box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1); z-index: 30; margin-top: 100px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{translate('settle_payment')}}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="settlePaymentForm" method="POST" action="{{ route('admin.customer-credit.settle-payment', $customer->id) }}">
                    @csrf
                    <input type="hidden" name="form_token" value="{{ csrf_token() }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="settlement_amount">{{translate('settlement_amount')}} <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0.01" max="{{ ($creditSummary['total_used'] ?? 0) - ($creditSummary['total_settled'] ?? 0) }}" class="form-control" id="settlement_amount" name="settlement_amount" required>
                                    <small class="form-text text-muted">{{translate('amount_customer_paid_for_credit')}} (Max: {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency(($creditSummary['total_used'] ?? 0) - ($creditSummary['total_settled'] ?? 0))) }})</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="settlement_method">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-control" id="settlement_method" name="settlement_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="cash">{{translate('cash')}}</option>
                                        <option value="digital">{{translate('digital')}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="received_by">{{translate('received_by')}} <span class="text-danger">*</span></label>
                                    @if(auth('admin')->check() && optional(auth('admin')->user())->admin_role_id != 1)
                                        <select class="form-control" id="received_by" name="received_by" required>
                                            <option value="{{ auth('admin')->id() }}" selected>{{ auth('admin')->user()->name }}</option>
                                        </select>
                                    @else
                                        <select class="form-control" id="received_by" name="received_by" required>
                                            <option value="">{{translate('select_received_by')}}</option>
                                            <option value="{{ auth('admin')->id() }}">{{translate('admin')}}</option>
                                            @foreach(\App\Model\Admin::where('admin_role_id', '!=', 1)->get() as $employee)
                                                <option value="{{$employee->id}}">{{$employee->name}}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="settlement_reference">Payment Reference ({{translate('optional')}})</label>
                                    <input type="text" class="form-control" id="settlement_reference" name="settlement_reference" 
                                           placeholder="{{translate('transaction_id_receipt_number')}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                                <label for="settlement_notes">{{translate('settlement_notes')}} ({{translate('optional')}})</label>
                                    <textarea class="form-control" id="settlement_notes" name="settlement_notes" rows="3" 
                                              placeholder="{{translate('add_notes_about_settlement')}}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{translate('close')}}</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="tio-check"></i> {{translate('settle_payment')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>-->

    <!-- Cancel Credit Modal -->
    <!--<div class="modal fade" id="cancelCreditModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{translate('cancel_credit')}}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="cancelCreditForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>{{translate('reason')}}</label>
                            <textarea name="reason" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{translate('close')}}</button>
                        <button type="submit" class="btn btn-danger">{{translate('cancel_credit')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>-->
<!-- Settle Payment Modal -->
<div class="modal fade" id="settlePaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="margin-top: 0;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{translate('settle_payment')}}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="settlePaymentForm" method="POST"
                  action="{{ route('admin.customer-credit.settle-payment', $customer->id) }}">
                @csrf
                <input type="hidden" name="form_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_amount">
                                    {{translate('settlement_amount')}} <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" min="0.01"
                                       max="{{ ($creditSummary['total_used'] ?? 0) - ($creditSummary['total_settled'] ?? 0) }}"
                                       class="form-control" id="settlement_amount"
                                       name="settlement_amount" required>
                                <small class="form-text text-muted">
                                    {{translate('amount_customer_paid_for_credit')}} 
                                    (Max: {{ \App\CPU\BackEndHelper::set_symbol(
                                        \App\CPU\BackEndHelper::usd_to_currency(
                                            ($creditSummary['total_used'] ?? 0) - ($creditSummary['total_settled'] ?? 0)
                                        )
                                    ) }})
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_method">
                                    Payment Method <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="settlement_method"
                                        name="settlement_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">{{translate('cash')}}</option>
                                    <option value="digital">{{translate('digital')}}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="received_by">{{translate('received_by')}} <span class="text-danger">*</span></label>
                                @if(auth('admin')->check() && optional(auth('admin')->user())->admin_role_id != 1)
                                    <select class="form-control" id="received_by" name="received_by" required>
                                        <option value="{{ auth('admin')->id() }}" selected>{{ auth('admin')->user()->name }}</option>
                                    </select>
                                @else
                                    <select class="form-control" id="received_by" name="received_by" required>
                                        <option value="">{{translate('select_received_by')}}</option>
                                        <option value="{{ auth('admin')->id() }}">{{translate('admin')}}</option>
                                        @foreach(\App\Model\Admin::where('admin_role_id', '!=', 1)->get() as $employee)
                                            <option value="{{$employee->id}}">{{$employee->name}}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_reference">
                                    Payment Reference ({{translate('optional')}})
                                </label>
                                <input type="text" class="form-control" id="settlement_reference"
                                       name="settlement_reference"
                                       placeholder="{{translate('transaction_id_receipt_number')}}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="settlement_notes">
                                    {{translate('settlement_notes')}} ({{translate('optional')}})
                                </label>
                                <textarea class="form-control" id="settlement_notes"
                                          name="settlement_notes" rows="3"
                                          placeholder="{{translate('add_notes_about_settlement')}}"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{translate('close')}}</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="tio-check"></i> {{translate('settle_payment')}}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Credit Modal -->
<div class="modal fade" id="cancelCreditModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{translate('cancel_credit')}}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="cancelCreditForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{translate('reason')}}</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{translate('close')}}</button>
                    <button type="submit" class="btn btn-danger">{{translate('cancel_credit')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection

@push('script_2')
    <script>
        function cancelCredit(creditId) {
            $('#cancelCreditForm').attr('action', '{{ route("admin.customer-credit.cancel", "") }}/' + creditId);
            $('#cancelCreditModal').modal('show');
        }

        // Settle Payment Modal functionality
        $(document).ready(function() {
            console.log('Document ready - Settle Payment Modal script loaded');
            
            // Ensure modal opens when button is clicked
            $('#settlePaymentBtn').on('click', function(e) {
                e.preventDefault();
                console.log('Settle Payment button clicked');
                
                // Check if modal exists
                if ($('#settlePaymentModal').length) {
                    console.log('Modal found, attempting to show');
                    $('#settlePaymentModal').modal('show');
                } else {
                    console.error('Modal not found!');
                }
            });

            // Alternative click handler using event delegation
            $(document).on('click', '#settlePaymentBtn', function(e) {
                e.preventDefault();
                console.log('Settle Payment button clicked (delegated)');
                $('#settlePaymentModal').modal('show');
            });



            // Reset form when modal is closed
            $('#settlePaymentModal').on('hidden.bs.modal', function() {
                console.log('Modal hidden');
                $('#settlePaymentForm')[0].reset();
                $('#settlement_amount').removeAttr('max');
                // Re-enable submit button
                $('#settlePaymentForm button[type="submit"]').prop('disabled', false);
            });

            // Prevent multiple form submissions
            $('#settlePaymentForm').on('submit', function(e) {
                const submitBtn = $(this).find('button[type="submit"]');
                
                // Check if button is already disabled
                if (submitBtn.prop('disabled')) {
                    e.preventDefault();
                    return false;
                }
                
                // Disable submit button to prevent multiple clicks
                submitBtn.prop('disabled', true);
                
                // Change button text to show processing
                const originalText = submitBtn.html();
                submitBtn.html('<i class="tio-loading"></i> {{translate("processing")}}...');
                
                // Re-enable button after 5 seconds if form doesn't submit
                setTimeout(function() {
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                }, 5000);
            });

            // Ensure modal shows properly
            $('#settlePaymentModal').on('show.bs.modal', function() {
                console.log('Modal showing');
                // Reset form when modal opens
                $('#settlePaymentForm')[0].reset();
                $('#settlement_amount').removeAttr('max');
                // Re-enable submit button
                $('#settlePaymentForm button[type="submit"]').prop('disabled', false);
            });

            // Check if Bootstrap modal is available
            if (typeof $.fn.modal === 'undefined') {
                console.error('Bootstrap modal plugin not found!');
            } else {
                console.log('Bootstrap modal plugin is available');
            }

            // Check if modal element exists
            if ($('#settlePaymentModal').length) {
                console.log('Modal element found in DOM');
            } else {
                console.error('Modal element not found in DOM!');
            }

            // Check if button exists
            if ($('#settlePaymentBtn').length) {
                console.log('Settle Payment button found in DOM');
            } else {
                console.error('Settle Payment button not found in DOM!');
            }

            // Client-side validation for settlement amount
            $('#settlement_amount').on('input', function() {
                const settlementAmount = parseFloat($(this).val()) || 0;
                const totalUsed = {{ $creditSummary['total_used'] ?? 0 }};
                const totalSettled = {{ $creditSummary['total_settled'] ?? 0 }};
                const maxSettlementAllowed = totalUsed - totalSettled;
                
                // Remove previous error styling
                $(this).removeClass('is-invalid');
                $('.settlement-amount-error').remove();
                
                if (settlementAmount > maxSettlementAllowed) {
                    $(this).addClass('is-invalid');
                    $(this).after('<div class="invalid-feedback settlement-amount-error">Settlement amount cannot exceed the remaining unsettled credit amount. Maximum allowed: {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary["total_used"] ?? 0)) }} - {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($creditSummary["total_settled"] ?? 0)) }} = {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency(($creditSummary["total_used"] ?? 0) - ($creditSummary["total_settled"] ?? 0))) }}</div>');
                }
            });

            // Form submission validation
            $('#settlePaymentForm').on('submit', function(e) {
                const settlementAmount = parseFloat($('#settlement_amount').val()) || 0;
                const totalUsed = {{ $creditSummary['total_used'] ?? 0 }};
                const totalSettled = {{ $creditSummary['total_settled'] ?? 0 }};
                const maxSettlementAllowed = totalUsed - totalSettled;
                
                if (settlementAmount > maxSettlementAllowed) {
                    e.preventDefault();
                    Toastr.error('Settlement amount cannot exceed the remaining unsettled credit amount!');
                    return false;
                }
            });
        });
    </script>
@endpush
