@extends('layouts.back-end.app')

@section('title', translate('Edit Package'))

@push('css_or_js')
    <link href="{{ asset('public/assets/back-end/css/tags-input.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #dedede;
            border: 1px solid #dedede;
            border-radius: 2px;
            color: #222;
            display: flex;
            gap: 4px;
            align-items: center;
        }
    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Title -->
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <h2 class="h1 mb-0 d-flex gap-2">
                <img src="{{asset('/public/assets/back-end/img/inhouse-product-list.png')}}" alt="">
                Edit Package (Subscription)
            </h2>
        </div>
        <!-- End Page Title -->

        <!-- Form -->
        <form class="product-form text-start" action="{{ route('admin.package.packageupdate') }}" method="POST" enctype="multipart/form-data" id="package_form">
            @csrf
            
            <div class="card">
                <div class="px-4 pt-3">
                    @php($language = \App\Model\BusinessSetting::where('type', 'pnc_language')->first())
                    @php($language = $language->value ?? null)
                    @php($default_lang = 'en')

                    @php($default_lang = json_decode($language)[0])
                    <ul class="nav nav-tabs w-fit-content mb-4">
                        @foreach (json_decode($language) as $lang)
                            <li class="nav-item">
                                <a class="nav-link text-capitalize lang_link {{ $lang == $default_lang ? 'active' : '' }}"
                                    href="#"
                                    id="{{ $lang }}-link">{{ \App\CPU\Helpers::get_language_name($lang) . '(' . strtoupper($lang) . ')' }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-body">
                    @foreach (json_decode($language) as $lang)
                        <div class="{{ $lang != $default_lang ? 'd-none' : '' }} lang_form"
                                id="{{ $lang }}-form">
                            <div class="form-group">
                                <label class="title-color"
                                        for="{{ $lang }}_name">{{ translate('package_name') }}
                                    ({{ strtoupper($lang) }})
                                </label>
                                <input type="text" {{ $lang == $default_lang ? 'required' : '' }} name="name"
                                        id="{{ $lang }}_name" class="form-control" placeholder="Package Name" value="{{ old('name', $package->name) }}">
                            </div>
                            <input type="hidden" name="lang[]" value="{{ $lang }}">
                            <div class="form-group pt-4">
                                <label class="title-color"
                                        for="{{ $lang }}_description">{{ translate('description') }}
                                    ({{ strtoupper($lang) }})</label>
                                <textarea name="description" class="textarea editor-textarea">{{ old('description', $package->description) }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
             <input type="hidden" name="id" class="form-control" value="{{ $package->id }}">
            <div class="card mt-3 rest-part">
                <div class="card-header">
                    <div class="d-flex gap-2">
                        <i class="tio-user-big"></i>
                        <h4 class="mb-0">{{ translate('general_setup') }}</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <label class="title-color">Free Plan</label>
                                <input type="checkbox" id="free_plan_checkbox" name="is_free" {{ $package->is_free ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <label class="title-color">Max Storage Size</label>
                                <input type="number" class="form-control height-35 f-14" placeholder="" value="{{ old('max_storage_size', $package->max_storage_size) }}" name="max_storage_size" id="max_storage_size" min="0" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 col-xl-3" id="digital_product_type_show">
                            <div class="form-group">
                                <label for="digital_product_type" class="title-color">Storage Unit</label>
                                <select name="digital_product_type" id="digital_product_type" class="form-control" required>
                                    <option value="" disabled>-{{ translate('select') }}-</option>
                                    <option value="MB" {{ $package->max_storage_size_unit == 'MB' ? 'selected' : '' }}>MB</option>
                                    <option value="GB" {{ $package->max_storage_size_unit == 'GB' ? 'selected' : '' }}>GB</option>
                                </select>
                            </div>
                        </div>

                        <!-- New input for Position -->
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <label class="title-color">Position</label>
                                <input type="text" class="form-control height-35 f-14" placeholder="" value="{{ old('sort', $package->sort) }}" name="position" id="position" autocomplete="off">
                            </div>
                        </div>

                        <!-- New input for Package Sort Name -->
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <label class="title-color">Package Sort Name</label>
                                <input type="text" class="form-control height-35 f-14" placeholder="" value="{{ old('sort_name', $package->sort_name) }}" name="package_sort_name" id="package_sort_name" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row" id="plan_inputs">
                        <!-- Monthly Plan Checkbox -->
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <input type="checkbox" id="monthly_plan_checkbox" onclick="toggleInputFields('monthly')" {{ $package->monthly_price !== null ? 'checked' : '' }}>
                                <label for="monthly_plan_checkbox" class="title-color">Monthly Plan</label>
                            </div>
                        </div>

                        <!-- Yearly Plan Checkbox -->
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="form-group">
                                <input type="checkbox" id="yearly_plan_checkbox" onclick="toggleInputFields('yearly')" {{ $package->annual_price !== null ? 'checked' : '' }}>
                                <label for="yearly_plan_checkbox" class="title-color">Yearly Plan</label>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Plan Input Field -->
                    <div class="row">
                        <div class="col-md-6 col-lg-4 col-xl-3" id="monthly_plan_input" style="{{ $package->monthly_price !== null ? '' : 'display: none;' }}">
                            <div class="form-group">
                                <label class="title-color">Monthly Plan Input</label>
                                <input type="number" class="form-control height-35 f-14" placeholder="" value="{{ old('monthly_price', $package->monthly_price) }}" name="monthly_plan_input" id="monthly_plan_input_field" min="0" autocomplete="off">
                            </div>
                        </div>

                        <!-- Yearly Plan Input Field -->
                        <div class="col-md-6 col-lg-4 col-xl-3" id="yearly_plan_input" style="{{ $package->annual_price !== null ? '' : 'display: none;' }}">
                            <div class="form-group">
                                <label class="title-color">Yearly Plan Input</label>
                                <input type="number" class="form-control height-35 f-14" placeholder="" value="{{ old('annual_price', $package->annual_price) }}" name="yearly_plan_input" id="yearly_plan_input_field" min="0" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <b style="color:#222; padding-bottom:20px">Select Modules for this package</b>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" id="select_all"> Select All
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row"> 
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="product_management" 
                    {{ in_array('product_management', $package->module_in_package) ? 'checked' : '' }}> Product Management
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="promotion_management"
                {{ in_array('promotion_management', $package->module_in_package) ? 'checked' : '' }}> Promotion Management
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="report"
                {{ in_array('report', $package->module_in_package) ? 'checked' : '' }}> Report Section
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="my_shop"
                {{ in_array('my_shop', $package->module_in_package) ? 'checked' : '' }}> My Shop
            </label>
        </div>
    </div>
</div>
                    
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
            </div>
        </form>
        <!-- End Form -->
    </div>
@endsection

@push('script')
    <script src="{{ asset('public/assets/back-end/js/tags-input.min.js') }}"></script>
    <script src="{{ asset('public/assets/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('public/assets/back-end/js/spartan-multi-image-picker.js') }}"></script>
    <script src="{{ asset('public/assets/back-end/js/custom.js') }}"></script>
    <script>
        function toggleInputFields(planType) {
            const planInput = document.getElementById(`${planType}_plan_input`);
            planInput.style.display = planInput.style.display === 'none' ? '' : 'none';
        }

        $(document).ready(function() {
            $('#select_all').change(function() {
                $('.module-checkbox').prop('checked', $(this).is(':checked'));
            });
        });



         document.getElementById('select_all').addEventListener('change', function() {
        var checkboxes = document.querySelectorAll('.management_checkbox');
        for (var checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
        });

    
        var checkboxes = document.querySelectorAll('.management_checkbox');
        for (var checkbox of checkboxes) {
            checkbox.addEventListener('change', function() {
                var allChecked = true;
                for (var cb of checkboxes) {
                    if (!cb.checked) {
                        allChecked = false;
                        break;
                    }
                }
                document.getElementById('select_all').checked = allChecked;
            });
        }



        document.addEventListener('DOMContentLoaded', function () {
    const selectAllCheckbox = document.getElementById('select_all');
    const checkboxes = document.querySelectorAll('.management_checkbox');

    // Function to update the "Select All" checkbox
    function updateSelectAll() {
        const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
        selectAllCheckbox.checked = allChecked;
    }

    // Function to update individual checkboxes when "Select All" is toggled
    selectAllCheckbox.addEventListener('change', function () {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });

    // Update "Select All" status on individual checkbox change
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectAll);
    });

    // Initial call to set the correct "Select All" state on page load
    updateSelectAll();
});
    </script>
@endpush
