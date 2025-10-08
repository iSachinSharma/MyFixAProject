@extends('layouts.back-end.app-seller')

@section('title', 'Credit Transactions')

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">Credit Transactions</h1>
                    <div>Transaction history for {{ $customer->f_name }} {{ $customer->l_name }}</div>
                </div>

                <div>
                    <a class="btn btn--primary" href="{{ route('seller.customer-credit.index', $customer->id) }}">
                        <i class="tio-arrow-back mr-1"></i> Back to Credit Management
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-history mr-2"></i>
                    Credit Transactions for {{ $customer->f_name }} {{ $customer->l_name }}
                </h5>
            </div>
            <div class="card-body">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Transaction ID</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Balance Before</th>
                                    <th>Balance After</th>
                                    <th>Description</th>
                                    <th>Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('M d, Y H:i:s') }}</td>
                                    <td>
                                        <span class="badge badge-light">{{ Str::limit($transaction->transaction_id, 8) }}</span>
                                    </td>
                                    <td>
                                        @if($transaction->type == 'credit_given')
                                            <span class="badge badge-success">Credit Given</span>
                                        @elseif($transaction->type == 'credit_used')
                                            <span class="badge badge-warning">Credit Used</span>
                                        @elseif($transaction->type == 'credit_cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                        @elseif($transaction->type == 'credit_expired')
                                            <span class="badge badge-secondary">Expired</span>
                                        @else
                                            <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->type == 'credit_given' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->type == 'credit_given' ? '+' : '-' }}{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->amount)) }}
                                        </span>
                                    </td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_before)) }}</td>
                                    <td>{{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($transaction->balance_after)) }}</td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        @if($transaction->order_id)
                                            <a href="{{ route('seller.pos.order-details', $transaction->order_id) }}" class="btn btn-sm btn-outline-primary">
                                                #{{ $transaction->order_id }}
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

                    <!-- Pagination -->
                    @if($transactions->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $transactions->links() }}
                        </div>
                    @endif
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
    </div>
</div>
@endsection
