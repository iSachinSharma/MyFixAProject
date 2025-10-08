@extends('layouts.back-end.app-seller')

@section('title', 'Customer Credit Management')

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">Customer Credit Management</h1>
                    <div>Manage credit for {{ $customer->f_name }} {{ $customer->l_name }}</div>
                </div>

                <div>
                    <a class="btn btn-secondary" style={{
                        "background: #377dff;
                        color: #fff;"
                    }}  href="{{ route('seller.customer.list') }}">
                        <i class="tio-arrow-back mr-1"></i> Back to Customers
                    </a>
                    <a class="btn btn-primary ml-2" href="{{ route('seller.customer-credit.give-credit-form', $customer->id) }}">
                        <i class="tio-plus mr-1"></i> Give Credit
                    </a>
                    <button type="button" class="btn btn-primary ml-2" id="settlePaymentBtn" onclick="$('#settlePaymentModal').modal('show')">
                        <i class="tio-money mr-1"></i> Settle Payment
                    </button>
                </div>
            </div>
        </div>

        <!-- Credit Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($available_credit)) }}</h3>
                        <p class="mb-0">Available Credit</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit_history->where('status', '!=', 'cancelled')->sum('credit_amount'))) }}</h3>
                        <p class="mb-0">Total Credit Given</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit_history->where('status', '!=', 'cancelled')->sum('used_amount'))) }}</h3>
                        <p class="mb-0">Total Credit Used</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h3 class="text-white">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit_history->where('status', '!=', 'cancelled')->sum('settled_amount'))) }}</h3>
                        <p class="mb-0">Total Settled Amount</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Credit History -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-wallet mr-2"></i>
                    Credit History
                    {{-- <small class="text-muted ml-2">(Newest first)</small> --}}
                </h5>
                <div class="card-header-actions">
                    <a href="{{ route('seller.customer-credit.index', $customer->id) }}" class="btn btn-sm btn-outline-primary" title="Refresh">
                        <i class="tio-refresh"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($credit_history->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Credit Amount</th>
                                    <th>Settled Amount</th>
                                    <th>Used Amount</th>
                                    <th>Remaining</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($credit_history as $index => $credit)
                                <tr>
                                    <td>
                                        {{ $credit->created_at->format('M d, Y') }}
                                        @if($index === 0 && $credit->created_at->isToday())
                                            <span class="badge badge-primary badge-sm ml-1">NEW</span>
                                        @endif
                                    </td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->credit_amount)) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->settled_amount ?? 0)) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->used_amount)) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->remaining_amount)) }}</td>
                                    <td>
                                        @if($credit->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                        @elseif($credit->status == 'expired')
                                            <span class="badge badge-danger">Expired</span>
                                        @else
                                            <span class="badge badge-secondary">Cancelled</span>
                                        @endif
                                    </td>
                                    {{-- <td>
                                        @if($credit->expiry_date)
                                            {{ $credit->expiry_date->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">No Expiry</span>
                                        @endif
                                    </td> --}}
                                    <td>{{ $credit->notes ?: '-' }}</td>
                                    <td class="text-center">
                                        @if($credit->status == 'active' && $credit->remaining_amount > 0 && $credit->used_amount == 0)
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
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="tio-wallet text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-2">No credit history found</h5>
                        <p class="text-muted">This customer has no credit history yet.</p>
                    </div>
                @endif
                                                </div>
        </div>

        <!-- Recent Transactions -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-history mr-2"></i>
                    Recent Transactions
                </h5>
            </div>
            <div class="card-body">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Balance Before</th>
                                    <th>Balance After</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions->take(5) as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        @if($transaction->type == 'credit_given')
                                            <span class="badge badge-success">Credit Given</span>
                                        @elseif($transaction->type == 'credit_used')
                                            <span class="badge badge-warning">Credit Used</span>
                                        @elseif($transaction->type == 'credit_cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ \App\CPU\BackEndHelper::usd_to_currency($transaction->amount) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::usd_to_currency($transaction->balance_before) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::usd_to_currency($transaction->balance_after) }}</td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        @if($transaction->order_id)
                                            <a href="{{ route('seller.pos.order-details', $transaction->order_id) }}" class="btn btn-sm btn-outline-primary" title="View Order Details">
                                                <i class="tio-visible"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('seller.customer-credit.transactions', $customer->id) }}" class="btn btn-outline-primary btn-sm">
                            View All Transactions
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="tio-history text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-2">No transactions found</h5>
                        <p class="text-muted">No credit transactions have been recorded yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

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
<!-- Cancel Credit Modal -->
<div class="modal fade" id="cancelCreditModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('cancel_credit') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ translate('close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="cancelCreditForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ translate('reason') }}</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        {{ translate('close') }}
                    </button>
                    <button type="submit" class="btn btn-danger">
                        {{ translate('cancel_credit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        function cancelCredit(creditId) {
            $('#cancelCreditForm').attr('action', '{{ route("seller.customer-credit.cancel", "") }}/' + creditId);
            $('#cancelCreditModal').modal('show');
        }

        // Show alert if new credit was added
        @if(session('credit_added'))
            $(document).ready(function() {
                // Highlight the first row (newest credit) with a subtle animation
                setTimeout(function() {
                    $('tbody tr:first').addClass('table-success');
                    setTimeout(function() {
                        $('tbody tr:first').removeClass('table-success');
                    }, 3000);
                }, 500);
            });
        @endif
    </script>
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

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-actions {
            margin-left: auto;
        }

        .table-success {
            background-color: #d4edda !important;
            transition: background-color 0.3s ease;
        }
    </style>
@endpush

<!-- Settle Payment Modal -->
<div class="modal fade" id="settlePaymentModal"   tabindex="-1">
    <div style=" width: 100%; display: flex; align-items: center; justify-content:  center; height: 100vh; position: relative;" >
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 20;">

        </div>
    <div class="modal-dialog modal-lg" style="box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1); z-index: 30;" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Settle Payment</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="settlePaymentForm" method="POST" action="{{ route('seller.customer-credit.settle-payment', $customer->id) }}">
                @csrf
                <input type="hidden" name="form_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_amount">Settlement Amount <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" max="{{ ($credit_history->sum('used_amount') ?? 0) - ($credit_history->sum('settled_amount') ?? 0) }}" class="form-control" id="settlement_amount" name="settlement_amount" required>
                                <small class="form-text text-muted">Amount customer paid for credit (Max: {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency(($credit_history->sum('used_amount') ?? 0) - ($credit_history->sum('settled_amount') ?? 0))) }})</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_method">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-control" id="settlement_method" name="settlement_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="digital">Digital</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="received_by">{{translate('received_by')}} <span class="text-danger">*</span></label>
                                @if(auth('seller')->check())
                                    {{-- Seller is logged in - show seller + employees --}}
                                    <select class="form-control" id="received_by" name="received_by" required>
                                        <option value="">{{translate('select_received_by')}}</option>
                                        <option value="{{ auth('seller')->id() }}">{{translate('seller')}}</option>
                                        @foreach(\App\Model\SellerEmployee::where('seller_id', auth('seller')->id())->get() as $employee)
                                            <option value="{{$employee->id}}">{{$employee->name}}</option>
                                        @endforeach
                                    </select>
                                @elseif(auth('seller_employee')->check())
                                    {{-- Seller employee is logged in - show only employee name (readonly) --}}
                                    @php
                                        $employee = auth('seller_employee')->user();
                                    @endphp
                                    <input type="text" class="form-control" value="{{$employee->name}}" readonly>
                                    <input type="hidden" name="received_by" value="{{$employee->id}}">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_reference">Payment Reference</label>
                                <input type="text" class="form-control" id="settlement_reference" name="settlement_reference" placeholder="Transaction ID, Check Number, etc.">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settlement_notes">Notes</label>
                                <textarea class="form-control" id="settlement_notes" name="settlement_notes" rows="2" placeholder="Additional notes (optional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Settle Payment</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>
