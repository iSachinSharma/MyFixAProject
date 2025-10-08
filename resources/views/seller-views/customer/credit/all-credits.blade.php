@extends('layouts.back-end.app-seller')

@section('title', 'All Customer Credits')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('seller.dashboard.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('seller.customer.list') }}">Customers</a></li>
                        <li class="breadcrumb-item active">All Credits</li>
                    </ol>
                </div>
                <h4 class="page-title">All Customer Credits</h4>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Credits Given</h5>
                            <h3 class="mb-0">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_credits_given'])) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-cash-plus h1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Credits Used</h5>
                            <h3 class="mb-0">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_credits_used'])) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-cash-minus h1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Remaining Credits</h5>
                            <h3 class="mb-0">{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($summary['total_credits_remaining'])) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-wallet h1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Active Credits</h5>
                            <h3 class="mb-0">{{ $summary['active_credits_count'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-account-check h1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="header-title mb-0">Customer Credits</h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('seller.customer-credit.export-credits') }}" class="btn btn-success">
                                <i class="mdi mdi-download"></i> Export
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <form method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search customer name, email, phone" 
                                           value="{{ $search }}">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="status">
                                        <option value="">All Status</option>
                                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="expired" {{ $status == 'expired' ? 'selected' : '' }}>Expired</option>
                                        <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('seller.customer-credit.all-credits') }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-centered table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Credit Amount</th>
                                    <th>Used Amount</th>
                                    <th>Remaining</th>
                                    <th>Status</th>
                                    <th>Expiry Date</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($credits as $credit)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="avatar-title bg-light rounded-circle">
                                                    {{ strtoupper(substr($credit->customer->f_name, 0, 1)) }}{{ strtoupper(substr($credit->customer->l_name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $credit->customer->f_name }} {{ $credit->customer->l_name }}</h6>
                                                <small class="text-muted">{{ $credit->customer->email }}</small><br>
                                                <small class="text-muted">{{ $credit->customer->phone }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->credit_amount)) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->used_amount)) }}</td>
                                    <td>
                                        <span class="fw-bold {{ $credit->remaining_amount > 0 ? 'text-success' : 'text-muted' }}">
                                            {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($credit->remaining_amount)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($credit->status == 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($credit->status == 'expired')
                                            <span class="badge bg-danger">Expired</span>
                                        @else
                                            <span class="badge bg-secondary">Cancelled</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($credit->expiry_date)
                                            @if($credit->expiry_date->isPast())
                                                <span class="text-danger">{{ $credit->expiry_date->format('d M Y') }}</span>
                                            @else
                                                {{ $credit->expiry_date->format('d M Y') }}
                                            @endif
                                        @else
                                            <span class="text-muted">No Expiry</span>
                                        @endif
                                    </td>
                                    <td>{{ $credit->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('seller.customer-credit.index', $credit->customer_id) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            @if($credit->status == 'active' && $credit->remaining_amount > 0)
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="cancelCredit({{ $credit->id }})" title="Cancel Credit">
                                                    <i class="mdi mdi-close"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No credits found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($credits->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $credits->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Credit Modal -->
<div class="modal fade" id="cancelCreditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Credit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="cancelCreditForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Cancellation</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Enter reason for cancellation (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Cancel Credit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function cancelCredit(creditId) {
    document.getElementById('cancelCreditForm').action = '{{ route("seller.customer-credit.cancel", ":credit_id") }}'.replace(':credit_id', creditId);
    new bootstrap.Modal(document.getElementById('cancelCreditModal')).show();
}
</script>
@endpush
