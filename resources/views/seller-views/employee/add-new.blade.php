@extends('layouts.back-end.app-seller')
@section('title', translate('add_new_employee'))
@section('content')
<div style="padding: 20px;">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm mb-2 mb-sm-0">
                <h1 class="page-header-title">{{translate('add_new_employee')}}</h1>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Card -->
    <div class="card">
        <div class="card-body">
            <form action="{{url('/seller/employee/add-new')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('name')}}</label>
                            <input type="text" name="name" class="form-control" placeholder="{{translate('employee_name')}}" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('email')}}</label>
                            <input type="email" name="email" class="form-control" placeholder="{{translate('employee_email')}}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('phone')}}</label>
                            <input type="text" name="phone" class="form-control" placeholder="{{translate('employee_phone')}}" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('role')}}</label>
                            <select name="role_id" class="form-control" required>
                                <option value="">{{translate('select_role')}}</option>
                                @foreach($rls as $rl)
                                    <option value="{{$rl->id}}">{{$rl->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('password')}}</label>
                            <input type="password" name="password" class="form-control" placeholder="{{translate('employee_password')}}" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('image')}}</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('identity_type')}}</label>
                            <select name="identify_type" class="form-control">
                                <option value="">{{translate('select_identity_type')}}</option>
                                <option value="passport">{{translate('passport')}}</option>
                                <option value="driving_license">{{translate('driving_license')}}</option>
                                <option value="national_id">{{translate('national_id')}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('identity_number')}}</label>
                            <input type="text" name="identify_number" class="form-control" placeholder="{{translate('identity_number')}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="input-label" for="exampleFormControlInput1">{{translate('identity_image')}}</label>
                            <input type="file" name="identity_image[]" class="form-control" multiple>
                        </div>
                    </div>
                </div>

                <div class="btn--container justify-content-end">
                    <button type="reset" class="btn btn--reset">{{translate('reset')}}</button>
                    <button type="submit" class="btn btn--primary">{{translate('submit')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>
    <!-- End Card -->

@endsection
