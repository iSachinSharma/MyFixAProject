@extends('layouts.back-end.app-seller')
@section('title', translate('custom_role'))
@section('content')
    <div style="padding: 20px;">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title">{{translate('custom_role')}}</h1>
                </div>
                <div class="col-sm-auto">
                    <a href="{{url('/seller/employee/add-new')}}" class="btn btn-primary">
                        <i class="tio-add"></i> {{translate('add_new_employee')}}
                    </a>
                </div>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- Card -->
        <div class="card">
            <!-- Header -->
            <div class="card-header">
                <div class="row justify-content-between align-items-center flex-grow-1">
                    <div class="col-lg-6 mb-3 mb-lg-0">
                        <form action="{{url('/seller/custom-role/create')}}" method="GET">
                            <div class="input-group input-group-merge input-group-custom">
                                <input class="form-control" type="text" name="search" value="{{$search}}"
                                    placeholder="{{translate('search_by_role_name')}}" aria-label="{{translate('search')}}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">{{translate('search')}}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End Header -->

            <!-- Body -->
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="table-responsive">
                            <table
                                class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{translate('SL')}}</th>
                                        <th>{{translate('role_name')}}</th>
                                        <th>{{translate('status')}}</th>
                                        <th class="text-center">{{translate('action')}}</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rl as $key => $role)
                                        <tr>
                                            <td>{{$key + 1}}</td>
                                            <td>
                                                <span class="d-block font-size-sm text-body">
                                                    {{$role->name}}
                                                </span>
                                            </td>
                                            <td>
                                                <label class="toggle-switch toggle-switch-sm" for="stocksCheckbox{{$role->id}}">
                                                    <input type="checkbox"
                                                        onclick="status_change_alert('{{route('seller.custom-role.employee-role-status', [$role->id, $role->status ? 0 : 1])}}')"
                                                        class="toggle-switch-input" id="stocksCheckbox{{$role->id}}"
                                                        {{$role->status ? 'checked' : ''}}>
                                                    <span class="toggle-switch-label">
                                                        <span class="toggle-switch-indicator"></span>
                                                    </span>
                                                </label>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="{{ route('seller.custom-role.update', [$role->id]) }}"
                                                       class="btn btn-outline--primary btn-sm square-btn"
                                                       title="{{ translate('edit') }}">
                                                        <i class="tio-edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                       class="btn btn-outline-danger btn-sm"
                                                       onclick="form_alert('role-{{$role->id}}','{{translate('want_to_delete_this_role')}}')"
                                                       title="{{ translate('delete') }}">
                                                        <i class="tio-delete"></i>
                                                    </a>
                                                </div>
                                            
                                                <form action="{{ route('seller.custom-role.delete') }}" method="post"
                                                      id="role-{{$role->id}}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $role->id }}">
                                                </form>
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header" style="background: #377dff;">
                                <h5 class="card-title" style="color: #fff;">
                                    <span class="card-header-icon">
                                        <i class="tio-add"></i>
                                    </span>
                                    <span>
                                        {{translate('add_new_role')}}
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <form action="{{url('/seller/custom-role/create')}}" method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label class="input-label" for="name">{{translate('role_name')}}</label>
                                        <input type="text" name="name" class="form-control" id="name"
                                            placeholder="{{translate('ex')}} : {{translate('store')}}" required>
                                    </div>

                                    <div class="d-flex gap-4 flex-wrap">
                                        <label for="name"
                                            class="title-color font-weight-bold mb-0">{{translate('module_permission')}}
                                        </label>
                                        <div class="form-group d-flex gap-2">
                                            <input type="checkbox" id="select_all" class="cursor-pointer">
                                            <label class="title-color mb-0 cursor-pointer"
                                                for="select_all">{{translate('select_All')}}</label>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="pos_management"
                                                        class="custom-control-input" id="pos_management">
                                                    <label class="custom-control-label" for="pos_management">POS
                                                        System</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="product_management"
                                                        class="custom-control-input" id="product_management">
                                                    <label class="custom-control-label" for="product_management">Product
                                                        Management</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="order_management"
                                                        class="custom-control-input" id="order_management">
                                                    <label class="custom-control-label" for="order_management">Order
                                                        Management</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="promotion_management"
                                                        class="custom-control-input" id="promotion_management">
                                                    <label class="custom-control-label" for="promotion_management">Promotion
                                                        Management</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="reports_analysis"
                                                        class="custom-control-input" id="reports_analysis">
                                                    <label class="custom-control-label" for="reports_analysis">Reports &
                                                        Analysis</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="customer_management"
                                                        class="custom-control-input" id="customer_management">
                                                    <label class="custom-control-label" for="customer_management">Customer
                                                        Management</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="modules[]" value="employee_management"
                                                        class="custom-control-input" id="employee_management">
                                                    <label class="custom-control-label" for="employee_management">Employee
                                                        Management</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="btn--container justify-content-end">
                                        <button type="submit" class="btn btn--primary">{{translate('submit')}}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Body -->
        </div>
    </div>
    <!-- End Card -->

@endsection

@push('script_2')
    <script>
        function status_change_alert(url) {
            if (confirm('{{translate("are_you_sure_want_to_change_the_status")}}')) {
                location.href = url;
            }
        }

        function form_alert(id, message) {
            if (confirm(message)) {
                $('#' + id).submit();
            }
        }

        $(document).ready(function () {
            $('#select_all').on('click', function () {
                if (this.checked) {
                    $('input[name="modules[]"]').prop('checked', true);
                } else {
                    $('input[name="modules[]"]').prop('checked', false);
                }
            });
        });
    </script>
@endpush