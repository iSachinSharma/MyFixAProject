@extends('layouts.back-end.app-seller')

@section('title', translate('customer_list'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">{{translate('customer_list')}}</h1>
                    <div>{{ translate('manage_your_customers')}}.</div>
                </div>

                <div >
                    <a class="btn btn--primary" href="{{route('seller.customer.add-new')}}">
                        <i class="tio-user-add mr-1"></i> {{translate('add_new_customer')}}
                    </a>
                    <a class="btn btn--info ml-2" href="{{route('seller.customer.all-credit-transactions')}}">
                        <i class="tio-receipt mr-1"></i> {{translate('all_credit_transactions')}}
                    </a>
                    {{-- <a class="btn btn--secondary ml-2" href="{{route('seller.customer-credit.all-credits')}}">
                        <i class="tio-wallet mr-1"></i> All Credits
                    </a> --}}

                    <a href="{{ route('seller.customer.export') }}?search={{ $search ?? '' }}&status={{ $status ?? '' }}&source={{ $source ?? '' }}" class="btn btn-outline-secondary ml-2">
                        <i class="tio-download mr-1"></i> {{translate('export')}}
                    </a>

                      
                            {{-- <a href="{{ route('seller.customer.export') }}?search={{ $search ?? '' }}&status={{ $status ?? '' }}&source={{ $source ?? '' }}" 
                               class="btn btn-outline-secondary btn-block">
                                <i class="tio-download mr-1"></i> {{translate('export')}}
                            </a> --}}
                        
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('seller.customer.list') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="{{translate('search_by_name_email_phone')}}" 
                                   value="{{ $search ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">{{translate('all_status')}}</option>
                                <option value="active" {{ ($status ?? '') == 'active' ? 'selected' : '' }}>{{translate('active')}}</option>
                                <option value="inactive" {{ ($status ?? '') == 'inactive' ? 'selected' : '' }}>{{translate('inactive')}}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="source" class="form-control">
                                <option value="">{{translate('all_sources')}}</option>
                                <option value="seller_created" {{ ($source ?? '') == 'seller_created' ? 'selected' : '' }}>{{translate('seller_created')}}</option>
                                <option value="online_registered" {{ ($source ?? '') == 'online_registered' ? 'selected' : '' }}>{{translate('online_registered')}}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn--primary btn-block">
                                <i class="tio-search mr-1"></i> {{translate('search')}}
                            </button>
                        </div>
                        {{-- <div class="col-md-2">
                            <a href="{{ route('seller.customer.export') }}?search={{ $search ?? '' }}&status={{ $status ?? '' }}&source={{ $source ?? '' }}" 
                               class="btn btn--secondary btn-block">
                                <i class="tio-download mr-1"></i> {{translate('export')}}
                            </a>
                        </div> --}}
                    </div>
                </form>
            </div>
        </div>

        <!-- Customer List -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-users mr-2"></i>
                    {{translate('customers')}} ({{ $customers->total() }})
                </h5>
            </div>
            <div class="card-body">
                @if($customers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{translate('customer')}}</th>
                                    <th>{{translate('contact_info')}}</th>
                                    <th>{{translate('total_orders')}}</th>
                                    <th>{{translate('total_spent')}}</th>
                                    <th>{{translate('source')}}</th>
                                    <th>{{translate('status')}}</th>
                                    <th>{{translate('joined_date')}}</th>
                                    <th>{{translate('actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm mr-3">
                                                @if($customer->image)
                                                    <img src="{{ asset('storage/app/public/profile/' . $customer->image) }}" 
                                                         alt="Customer" class="rounded-circle"
                                                         onerror="this.onerror=null; this.src='{{ asset('public/assets/front-end/img/user.png') }}';">
                                                @else
                                                    <img src="{{ asset('public/assets/front-end/img/user.png') }}" 
                                                         alt="Customer" class="rounded-circle">
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $customer->f_name }} {{ $customer->l_name }}</h6>
                                                <small class="text-muted">{{ $customer->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div><i class="tio-phone mr-1"></i> {{ $customer->phone }}</div>
                                            <div><i class="tio-location mr-1"></i> {{ $customer->city }}, {{ $customer->country }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-info badge-pill">
                                            {{ $customer->orders_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-primary font-weight-bold">
                                            {{ \App\CPU\BackEndHelper::set_symbol(\App\CPU\BackEndHelper::usd_to_currency($customer->orders_sum_order_amount ?? 0)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($customer->seller_id)
                                            <span class="badge badge-soft-info badge-pill">
                                                <i class="tio-user-add mr-1"></i>
                                                {{translate('seller_created')}}
                                            </span>
                                        @else
                                            <span class="badge badge-soft-success badge-pill">
                                                <i class="tio-globe mr-1"></i>
                                                {{translate('online_registered')}}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <label class="switcher mx-auto" title="{{ $customer->is_active ? translate('active') : translate('inactive') }}">
                                            <input type="checkbox" 
                                                   class="switcher_input status-switch"
                                                   data-id="{{ $customer->id }}"
                                                   {{ $customer->is_active ? 'checked' : '' }}
                                                   aria-checked="{{ $customer->is_active ? 'true' : 'false' }}">
                                            <span class="switcher_control"></span>
                                        </label>
                                    
                                        {{-- <small class="d-block status-text mt-1 {{ $customer->is_active ? 'text-success' : 'text-danger' }}">
                                            {{ $customer->is_active ? translate('active') : translate('inactive') }}
                                        </small> --}}
                                    </td>
                                    
                                    <td>
                                        <span class="text-muted">
                                            {{ $customer->created_at ? $customer->created_at->format('M d, Y') : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('seller.customer.view', $customer->id) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="{{translate('view')}}">
                                                <i class="tio-visible"></i>
                                            </a>
                                            @if($customer->seller_id == auth('seller')->id())
                                                <a href="{{ route('seller.customer.edit', $customer->id) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   title="{{translate('edit')}}">
                                                    <i class="tio-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="{{translate('delete')}}"
                                                        onclick="deleteCustomer({{ $customer->id }})">
                                                    <i class="tio-delete"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $customers->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="tio-users text-muted" style="font-size: 4rem;"></i>
                        <h4 class="text-muted mt-3">{{translate('no_customers_found')}}</h4>
                        <p class="text-muted">{{translate('start_by_adding_your_first_customer')}}</p>
                        <a href="{{ route('seller.customer.add-new') }}" class="btn btn--primary">
                            <i class="tio-user-add mr-1"></i> {{translate('add_new_customer')}}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Customer Modal -->
    <div class="modal fade" id="deleteCustomerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{translate('delete_customer')}}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteCustomerForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>{{translate('are_you_sure_you_want_to_delete_this_customer')}}?</p>
                        <p class="text-danger"><strong>{{translate('this_action_cannot_be_undone')}}.</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{translate('cancel')}}</button>
                        <button type="submit" class="btn btn-danger">{{translate('delete')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
    <style>
        /* Status text styling */
        .status-text {
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        /* Loading state for switcher */
        .switcher.loading .switcher_control {
            opacity: 0.7;
        }
        
        .switcher.loading .switcher_control::after {
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        /* Disabled state for switcher */
        .switcher.disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .switcher.disabled .switcher_input {
            cursor: not-allowed;
        }
        
        /* Customer avatar styling */
        .avatar img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }
        
        .avatar-sm img {
            width: 40px;
            height: 40px;
        }
    </style>
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            // Status toggle
            $('.status-switch').on('change', function() {
                var customerId = $(this).data('id');
                var status = $(this).is(':checked') ? 1 : 0;
                var $switch = $(this);
                var $label = $switch.closest('label');
                var $statusText = $switch.closest('td').find('small');
                
                // Disable the switch during AJAX request
                $switch.prop('disabled', true);
                $label.addClass('disabled loading');
                
                $.ajax({
                    url: '{{ route("seller.customer.status") }}',
                    type: 'POST',
                    data: {
                        id: customerId,
                        status: status,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        toastr.success(response.success);
                        
                        // Update status text
                        var newStatus = status ? '{{translate("active")}}' : '{{translate("inactive")}}';
                        $statusText.text(newStatus);
                        $statusText.removeClass('active inactive').addClass(status ? 'active' : 'inactive');
                        $label.attr('title', newStatus);
                        $switch.attr('aria-checked', status ? 'true' : 'false');
                    },
                    error: function(xhr) {
                        toastr.error('{{translate("something_went_wrong")}}');
                        // Revert the switch
                        $switch.prop('checked', !$switch.is(':checked'));
                        
                        // Update status text back
                        var oldStatus = !status ? '{{translate("active")}}' : '{{translate("inactive")}}';
                        $statusText.text(oldStatus);
                        $statusText.removeClass('active inactive').addClass(!status ? 'active' : 'inactive');
                        $label.attr('title', oldStatus);
                        $switch.attr('aria-checked', !status ? 'true' : 'false');
                    },
                    complete: function() {
                        // Re-enable the switch
                        $switch.prop('disabled', false);
                        $label.removeClass('disabled loading');
                    }
                });
            });
        });

        // Delete customer function
        function deleteCustomer(customerId) {
            $('#deleteCustomerForm').attr('action', '{{ route("seller.customer.delete", "") }}/' + customerId);
            $('#deleteCustomerModal').modal('show');
        }
    </script>
@endpush
