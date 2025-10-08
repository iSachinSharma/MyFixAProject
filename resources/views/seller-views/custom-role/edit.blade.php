@extends('layouts.back-end.app-seller')
@section('title', translate('edit_Role'))
@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Title -->
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{asset('/public/assets/back-end/img/add-new-seller.png')}}" alt="">
                {{translate('role_Update')}}
            </h2>
        </div>
        <!-- End Page Title -->

        <!-- Content Row -->
        <div class="card">
            <div class="card-body">
                <form id="submit-create-role" action="{{url('/seller/custom-role/update/'.$role->id)}}" method="post"
                      style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label for="name" class="title-color">{{translate('role_name')}}</label>
                                <input type="text" name="name" value="{{$role->name}}" class="form-control" id="name"
                                       aria-describedby="emailHelp"
                                       placeholder="{{translate('ex')}} : {{translate('store')}}">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-4 flex-wrap">
                        <label for="module" class="title-color mb-0">{{translate('module_permission')}}
                            : </label>
                        <div class="form-group d-flex gap-2">
                            <input type="checkbox" id="select_all" class="cursor-pointer">
                            <label class="title-color mb-0  cursor-pointer"
                                   for="select_all">{{translate('select_All')}}</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="pos_management" 
                                           class="custom-control-input module-permission" id="pos_management" 
                                           {{in_array('pos_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="pos_management">POS System</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="product_management" 
                                           class="custom-control-input module-permission" id="product_management" 
                                           {{in_array('product_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="product_management">Product Management</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="order_management" 
                                           class="custom-control-input module-permission" id="order_management" 
                                           {{in_array('order_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="order_management">Order Management</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="promotion_management" 
                                           class="custom-control-input module-permission" id="promotion_management" 
                                           {{in_array('promotion_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="promotion_management">Promotion Management</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="modules[]" value="reports_analysis" 
                                               class="custom-control-input module-permission" id="reports_analysis" 
                                               {{in_array('reports_analysis',(array)$role->module_access)?'checked':''}}>
                                        <label class="custom-control-label" for="reports_analysis">Reports & Analysis</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="customer_management" 
                                           class="custom-control-input module-permission" id="customer_management" 
                                           {{in_array('customer_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="customer_management">Customer Management</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="modules[]" value="employee_management" 
                                           class="custom-control-input module-permission" id="employee_management" 
                                           {{in_array('employee_management',(array)$role->module_access)?'checked':''}}>
                                    <label class="custom-control-label" for="employee_management">Employee Management</label>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <button type="reset" class="btn btn-secondary">{{translate('reset')}}</button>
                        <button type="submit" class="btn btn--primary">{{translate('update')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>

        $('#submit-create-role').on('submit', function (e) {

            var fields = $("input[name='modules[]']").serializeArray();
            if (fields.length === 0) {
                toastr.warning("{{ translate('select_minimum_one_selection_box') }}", {
                    CloseButton: true,
                    ProgressBar: true
                });
                return false;
            } else {
                $('#submit-create-role').submit();
            }
        });
    </script>

    <script>
        $("#select_all").on('change', function () {
            if ($("#select_all").is(":checked") === true) {
                console.log($("#select_all").is(":checked"));
                $(".module-permission").prop("checked", true);
            } else {
                $(".module-permission").removeAttr("checked");
            }
        });

        $(document).ready(function(){
            checkbox_selection_check();
        })

        function checkbox_selection_check() {
            let nonEmptyCount = 0;
            $(".module-permission").each(function() {
                if ($(this).is(":checked") !== true) {
                    nonEmptyCount++;
                }
            });
            if (nonEmptyCount == 0) {
                $("#select_all").prop("checked", true);
            }else{
                $("#select_all").removeAttr("checked");
            }
        }

        $('.module-permission').click(function(){
            checkbox_selection_check();
        });
    </script>
@endpush
