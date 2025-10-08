@extends('layouts.back-end.app-seller')
@section('title', translate('employee_list'))
@section('content')
<div style="padding: 20px;">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm mb-2 mb-sm-0">
                <h1 class="page-header-title">{{translate('employee_list')}}</h1>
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
                    <form action="{{url('/seller/employee/list')}}" method="GET">
                        <div class="input-group input-group-merge input-group-custom">
                            <input class="form-control" type="text" name="search" value="{{$search}}" placeholder="{{translate('search_by_name_or_email_or_phone')}}" aria-label="{{translate('search')}}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">{{translate('search')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End Header -->

        <!-- Table -->
        <div class="table-responsive datatable-custom">
            <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                <thead class="thead-light">
                <tr>
                    <th>{{translate('SL')}}</th>
                    <th>{{translate('name')}}</th>
                    <th>{{translate('email')}}</th>
                    <th>{{translate('phone')}}</th>
                    <th>{{translate('role')}}</th>
                    <th>{{translate('status')}}</th>
                    <th class="text-center">{{translate('action')}}</th>
                </tr>
                </thead>

                <tbody id="set-rows">
                @foreach($employees as $key=>$employee)
                    <tr>
                        <td>{{$employees->firstItem()+$key}}</td>
                        <td class="text-capitalize">
                            <div class="media align-items-center">
                                <div class="avatar avatar-circle mr-3">
                                    <img class="avatar-img" onerror="this.src='{{asset('public/assets/admin/img/160x160/img1.jpg')}}'"
                                         src="{{asset('storage/app/public/seller-employee/'.$employee->image)}}" alt="Image Description">
                                </div>
                                <div class="media-body">
                                    <span class="text-body">{{$employee->name}}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="d-block font-size-sm text-body">
                                {{$employee->email}}
                            </span>
                        </td>
                        <td>
                            <span class="d-block font-size-sm text-body">
                                {{$employee->phone}}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-soft-info">
                                {{$employee->role->name}}
                            </span>
                        </td>
                        <td>
                            <label class="toggle-switch toggle-switch-sm" for="stocksCheckbox{{$employee->id}}">
                                <input type="checkbox" onclick="status_change_alert('{{url('/seller/employee/status')}}')" class="toggle-switch-input" id="stocksCheckbox{{$employee->id}}" {{$employee->status?'checked':''}}>
                                <span class="toggle-switch-label">
                                    <span class="toggle-switch-indicator"></span>
                                </span>
                            </label>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-10 justify-content-center">
                                <a href="{{url('/seller/employee/update/'.$employee->id)}}"
                                    class="btn btn-outline--primary btn-sm square-btn"
                                    title="{{translate('edit')}}">
                                    <i class="tio-edit"></i>
                                </a>
                                <a href="{{url('/seller/employee/view/'.$employee->id)}}"
                                    class="btn btn-outline-info btn-sm square-btn"
                                    title="{{translate('view')}}">
                                    <i class="tio-visible"></i>
                                </a>
                            </div>
                        </td>
                        
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <!-- End Table -->

        <!-- Footer -->
        <div class="card-footer">
            <!-- Pagination -->
            <div class="row justify-content-center justify-content-sm-between align-items-sm-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <div class="d-flex justify-content-center justify-content-sm-start align-items-center">
                        <span class="mr-2">{{translate('showing')}}</span>
                        <span id="datatableWithPaginationInfoCurrentPage" class="mr-2">{{$employees->firstItem()}}</span>
                        <span class="mr-2">{{translate('of')}}</span>
                        <span id="datatableWithPaginationInfoTotalPages" class="mr-2">{{$employees->lastItem()}}</span>
                        <span class="mr-2">{{translate('out_of')}}</span>
                        <span id="datatableWithPaginationInfoTotalItems" class="mr-2">{{$employees->total()}}</span>
                        <span>{{translate('results')}}</span>
                    </div>
                </div>

                <div class="col-sm-auto">
                    <div class="d-flex justify-content-center justify-content-sm-end">
                        {!! $employees->links() !!}
                    </div>
                </div>
            </div>
            <!-- End Pagination -->
        </div>
        <!-- End Footer -->
    </div>
    <!-- End Card -->
</div>
@endsection

@push('script_2')
    <script>
        function status_change_alert(url) {
            if (confirm('{{translate("are_you_sure_want_to_change_the_status")}}')) {
                location.href = url;
            }
        }
    </script>
@endpush
