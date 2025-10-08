@extends('layouts.back-end.app')

@section('title', translate('product_Add'))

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
                Add New Package (Subscription)
            </h2>
        </div>
        <!-- End Page Title -->

        <!-- Form -->
        <form class="product-form text-start" action="{{ route('admin.package.storepackage') }}" method="POST" enctype="multipart/form-data" id="package_form">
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
                                        for="{{ $lang }}_name">{{ translate('product_name') }}
                                    ({{ strtoupper($lang) }})
                                </label>
                                <input type="text" {{ $lang == $default_lang ? 'required' : '' }} name="name"
                                        id="{{ $lang }}_name" class="form-control" placeholder="Package Name">
                            </div>
                            <input type="hidden" name="lang[]" value="{{ $lang }}">
                            <div class="form-group pt-4">
                                <label class="title-color"
                                        for="{{ $lang }}_description">{{ translate('description') }}
                                    ({{ strtoupper($lang) }})</label>
                                <textarea name="description" class="textarea editor-textarea">{{ old('details') }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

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
                <input type="checkbox" id="free_plan_checkbox" name="is_free">
            </div>
        </div>
    </div>    
    <div class="row">
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="form-group">
            <label class="title-color">Max Storage Size</label>
            <input type="number" class="form-control height-35 f-14" placeholder="" value="" name="max_storage_size" id="max_storage_size" min="0" autocomplete="off">
        </div>
    </div>

    <div class="col-md-6 col-lg-4 col-xl-3" id="digital_product_type_show">
        <div class="form-group">
            <label for="digital_product_type" class="title-color">Storage Unit</label>
            <select name="digital_product_type" id="digital_product_type" class="form-control" required>
                <option value="" disabled>-{{ translate('select') }}-</option>
                <option value="MB">MB</option>
                <option value="GB">GB</option>
            </select>
        </div>
    </div>

    <!-- New input for Position -->
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="form-group">
            <label class="title-color">Position</label>
            <input type="text" class="form-control height-35 f-14" placeholder="" value="" name="position" id="position" autocomplete="off">
        </div>
    </div>

    <!-- New input for Package Sort Name -->
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="form-group">
            <label class="title-color">Package Sort Name</label>
            <input type="text" class="form-control height-35 f-14" placeholder="" value="" name="package_sort_name" id="package_sort_name" autocomplete="off">
        </div>
    </div>
</div>
        <div class="row" id="plan_inputs">
            <!-- Monthly Plan Checkbox -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="form-group">
                    <input type="checkbox" id="monthly_plan_checkbox" onclick="toggleInputFields('monthly')">
                    <label for="monthly_plan_checkbox" class="title-color">Monthly Plan</label>
                </div>
            </div>

            <!-- Yearly Plan Checkbox -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="form-group">
                    <input type="checkbox" id="yearly_plan_checkbox" onclick="toggleInputFields('yearly')">
                    <label for="yearly_plan_checkbox" class="title-color">Yearly Plan</label>
                </div>
            </div>
        </div>

        <!-- Monthly Plan Input Field -->
        <div class="row" >
            <div class="col-md-6 col-lg-4 col-xl-3" id="monthly_plan_input" style="display: none;">
                <div class="form-group">
                    <label class="title-color">Monthly Plan Input</label>
                    <input type="number" class="form-control height-35 f-14" placeholder="" value="" name="monthly_plan_input" id="monthly_plan_input_field" min="0" autocomplete="off">
                </div>
            </div>
       

        <!-- Yearly Plan Input Field -->
        
            <div class="col-md-6 col-lg-4 col-xl-3" id="yearly_plan_input" style="display: none;">
                <div class="form-group">
                    <label class="title-color">Yearly Plan Input</label>
                    <input type="number" class="form-control height-35 f-14" placeholder="" value="" name="yearly_plan_input" id="yearly_plan_input_field" min="0" autocomplete="off">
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
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="product_management"> Product Management
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="promotion_management"> Promotion Management
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="report"> Report Section
            </label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>
                <input type="checkbox" name="management_checkbox[]" class="management_checkbox" value="my_shop"> My Shop
            </label>
        </div>
    </div>
</div>
    </div>
</div>

           
            <div class="row justify-content-end gap-3 mt-3 mx-1">
                <button type="reset" class="btn btn-secondary px-5">{{ translate('reset') }}</button>
                <button type="button" onclick="check()" class="btn btn--primary px-5">{{ translate('submit') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script src="{{ asset('public/assets/back-end') }}/js/tags-input.min.js"></script>
    <script src="{{ asset('public/assets/back-end/js/spartan-multi-image-picker.js') }}"></script>
    <script>
        $(function() {
            $('#color_switcher').click(function(){
                var checkBoxes = $("#color_switcher");
                if ($('#color_switcher').prop('checked')) {
                    $('.color_image_column').removeClass('d-none');
                    $('.additional_image_column').removeClass('col-md-9');
                    $('.additional_image_column').addClass('col-md-12');
                    $('#color_wise_image').show();
                    $('#additional_Image_Section .col-md-4').addClass('col-lg-2');
                } else {
                    $('.color_image_column').addClass('d-none');
                    $('.additional_image_column').addClass('col-md-9');
                    $('.additional_image_column').removeClass('col-md-12');
                    $('#color_wise_image').hide();
                    $('#additional_Image_Section .col-md-4').removeClass('col-lg-2');
                }
            });

            $("#coba").spartanMultiImagePicker({
                fieldName: 'images[]',
                maxCount: 15,
                rowHeight: 'auto',
                groupClassName: 'col-6 col-md-4 col-lg-3 col-xl-2',
                maxFileSize: '',
                placeholderImage: {
                    image: '{{ asset("public/assets/back-end/img/400x400/img2.jpg") }}',
                    width: '100%',
                },
                dropFileLabel: "Drop Here",
                onAddRow: function(index, file) {

                },
                onRenderedPreview: function(index) {

                },
                onRemoveRow: function(index) {

                },
                onExtensionErr: function(index, file) {
                    toastr.error('{{ translate("please_only_input_png_or_jpg_type_file") }}', {
                            CloseButton: true,
                            ProgressBar: true
                        });
                },
                onSizeErr: function(index, file) {
                    toastr.error('{{ translate("file_size_too_big") }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            });

        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#viewer').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#customFileUpload").change(function() {
            readURL(this);
        });


        $(".js-example-theme-single").select2({
            theme: "classic"
        });

        $(".js-example-responsive").select2({
            width: 'resolve'
        });
    </script>

    <script>
        function getRequest(route, id, type) {
            $.get({
                url: route,
                dataType: 'json',
                success: function(data) {
                    if (type == 'select') {
                        $('#' + id).empty().append(data.select_tag);
                    }
                },
            });
        }

        $('input[name="colors_active"]').on('change', function() {
            if (!$('input[name="colors_active"]').is(':checked')) {
                $('#colors-selector').prop('disabled', true);
            } else {
                $('#colors-selector').prop('disabled', false);
            }
        });

        $('#choice_attributes').on('change', function() {
            $('#customer_choice_options').html(null);
            $.each($("#choice_attributes option:selected"), function() {
                add_more_customer_choice_option($(this).val(), $(this).text());
            });
        });

        function add_more_customer_choice_option(i, name) {
            let n = name.split(' ').join('');
            $('#customer_choice_options').append(
                '<div class="col-md-6"><div class="form-group"><input type="hidden" name="choice_no[]" value="' + i + '"><label class="title-color">' + n + '</label><input type="text" name="choice[]" value="' + n +
                '" hidden><div class=""><input type="text" class="form-control" name="choice_options_' + i + '[]" placeholder="{{ translate('enter_choice_values') }}" data-role="tagsinput" onchange="update_sku()"></div></div></div>'
            );

            $("input[data-role=tagsinput], select[multiple][data-role=tagsinput]").tagsinput();
        }

        $('#colors-selector').on('change', function() {
            update_sku();
            $('#color_switcher').prop('checked')
            {
                color_wise_image($('#colors-selector'));
            }
            $('.remove_button').on('click',function(){
                alert('ok');
                $(this).parents('.upload_images').find('.color_image').attr('src','{{ asset('public/assets/back-end/img/400x400/img2.jpg') }}')
            })
        });


        function color_wise_image(t){
            let colors = t.val();
            $('#color_wise_image').html('')
            $.each(colors, function(key, value){
                let value_id = value.replace('#','');
                let color= "color_image_"+value_id;

                html = `<div class="col-sm-12 col-md-4">
                            <div class="custom_upload_input position-relative border-dashed-2">
                                <input type="file" name="`+color+`" class="custom-upload-input-file" id="color-img-upload-`+value_id+`" data-index="1" data-imgpreview="additional_Image_${value_id}"
                                    accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*" required onchange="uploadColorImage(this)">

                                <div class="position-absolute right-0 top-0 d-flex gap-2">
                                    <label for="color-img-upload-`+value_id+`" class="delete_file_input_css btn btn-outline-danger btn-sm square-btn position-relative" style="background: ${value};border-color: ${value};color:#fff">
                                        <i class="tio-edit"></i>
                                    </label>

                                    <span class="delete_file_input btn btn-outline-danger btn-sm square-btn position-relative" style="display: none">
                                        <i class="tio-delete"></i>
                                    </span>
                                </div>

                                <div class="img_area_with_preview position-absolute z-index-2 border-0">
                                    <img id="additional_Image_${value_id}" class="h-auto aspect-1 bg-white" src="img" onerror="this.classList.add('d-none')">
                                </div>
                                <div class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                    <div class="d-flex flex-column justify-content-center align-items-center">
                                        <img src="{{asset('public/assets/back-end/img/icons/product-upload-icon.svg')}}" class="w-50">
                                        <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                $('#color_wise_image').append(html);

                $('.delete_file_input').click(function () {
                    let $parentDiv = $(this).parent().parent();
                    $parentDiv.find('input[type="file"]').val('');
                    $parentDiv.find('.img_area_with_preview img').attr("src", " ");
                    $(this).hide();
                });

                $('.custom-upload-input-file').on('change', function(){
                    if (parseFloat($(this).prop('files').length) != 0) {
                        let $parentDiv = $(this).closest('div');
                        $parentDiv.find('.delete_file_input').fadeIn();
                    }
                });

                uploadColorImage();
            });
        }

        function uploadColorImage(thisData = null){
            if(thisData){
                document.getElementById(thisData.dataset.imgpreview).setAttribute("src", window.URL.createObjectURL(thisData.files[0]));
                document.getElementById(thisData.dataset.imgpreview).classList.remove('d-none');
            }
        }




        $('input[name="unit_price"]').on('keyup', function() {
            let product_type = $('#product_type').val();
            if(product_type === 'physical') {
                update_sku();
            }
        });

        function update_sku() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: '{{ route('admin.product.sku-combination') }}',
                data: $('#product_form').serialize(),
                success: function(data) {
                    $('#sku_combination').html(data.view);
                    if (data.length > 1) {
                        $('#quantity').hide();
                    } else {
                        $('#quantity').show();
                    }
                }
            });
        }

        $(document).ready(function() {
            // color select select2
            $('.color-var-select').select2({
                templateResult: colorCodeSelect,
                templateSelection: colorCodeSelect,
                escapeMarkup: function(m) {
                    return m;
                }
            });

            function colorCodeSelect(state) {
                var colorCode = $(state.element).val();
                if (!colorCode) return state.text;
                return "<span class='color-preview' style='background-color:" + colorCode + ";'></span>" + state
                    .text;
            }
        });

        function toggleInputFields(planType) {
            if (planType === 'monthly') {
                var monthlyInput = document.getElementById('monthly_plan_input');
                var monthlyCheckbox = document.getElementById('monthly_plan_checkbox');
                monthlyInput.style.display = monthlyCheckbox.checked ? 'block' : 'none';
            } else if (planType === 'yearly') {
                var yearlyInput = document.getElementById('yearly_plan_input');
                var yearlyCheckbox = document.getElementById('yearly_plan_checkbox');
                yearlyInput.style.display = yearlyCheckbox.checked ? 'block' : 'none';
            }
        }
    </script>

    <script>
        function check() {
            Swal.fire({
                title: '{{ translate("are_you_sure") }}?',
                text: 'Want to add this Package!',
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '#377dff',
                cancelButtonText: '{{ translate("no") }}',
                confirmButtonText: '{{ translate("yes") }}',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {

                    let discount_value = parseFloat($('#discount').val());
                    let submit_status = 1;
                     $('#package_form').submit();

                   

                }
            })
        };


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
    </script>

    <script>
        $(".lang_link").click(function(e) {
            e.preventDefault();
            $(".lang_link").removeClass('active');
            $(".lang_form").addClass('d-none');
            $(this).addClass('active');

            let form_id = this.id;
            let lang = form_id.split("-")[0];
            console.log(lang);
            $("#" + lang + "-form").removeClass('d-none');
            if (lang == '{{ $default_lang }}') {
                $(".rest-part").removeClass('d-none');
            } else {
                $(".rest-part").addClass('d-none');
            }
        })

        $(document).ready(function(){
            product_type();
            digital_product_type();

            $('#product_type').change(function(){
                product_type();
            });

            $('#digital_product_type').change(function(){
                digital_product_type();
            });

            $('#color_wise_image').hide();
        });

        function product_type(){
            let product_type = $('#product_type').val();

            if(product_type === 'physical'){
                $('#digital_product_type_show').hide();
                $('#digital_file_ready_show').hide();
                $('.physical_product_show').show();
                $('#digital_product_type').val($('#digital_product_type option:first').val());
                $('#digital_file_ready').val('');
            }else if(product_type === 'digital'){
                $('#digital_product_type_show').show();
                $('.physical_product_show').hide();

            }
        }

        function digital_product_type(){
            let digital_product_type = $('#digital_product_type').val();
            if (digital_product_type === 'ready_product') {
                $('#digital_file_ready_show').show();
            } else if (digital_product_type === 'ready_after_sell') {
                $('#digital_file_ready_show').hide();
                $("#digital_file_ready").val('');
            }
        }

        $('#discount_type').on('change', function(){
            if ($(this).val() == 'flat') {
                $('.discount_amount_symbol').html("({{\App\CPU\BackEndHelper::currency_symbol()}})").fadeIn();
            }else{
                $('.discount_amount_symbol').html("(%)").fadeIn();
            }
        })
    </script>

    {{-- ck editor --}}
    <script src="{{ asset('/') }}vendor/ckeditor/ckeditor/ckeditor.js"></script>
    <script src="{{ asset('/') }}vendor/ckeditor/ckeditor/adapters/jquery.js"></script>
    <script>
        $('.textarea').ckeditor({
            contentsLangDirection: '{{ Session::get('direction') }}',
        });
    </script>

    {{-- ck editor --}}

    <script>
        $('.delete_file_input').click(function () {
            let $parentDiv = $(this).closest('div');
            $parentDiv.find('input[type="file"]').val('');
            $parentDiv.find('.img_area_with_preview img').attr("src", " ");
            $(this).hide();
        });

        $('.custom-upload-input-file').on('change', function(){
            if (parseFloat($(this).prop('files').length) != 0) {
                let $parentDiv = $(this).closest('div');
                $parentDiv.find('.delete_file_input').fadeIn();
            }
        })
    </script>

    <script>
        function addMoreImage(thisData, targetSection){

            let $fileInputs = $(targetSection +" input[type='file']");
            let nonEmptyCount = 0;

            $fileInputs.each(function() {
                if (parseFloat($(this).prop('files').length) == 0) {
                    nonEmptyCount++;
                }
            });

            // let input_id = thisData.id;
            document.getElementById(thisData.dataset.imgpreview).setAttribute("src", window.URL.createObjectURL(thisData.files[0]));
            document.getElementById(thisData.dataset.imgpreview).classList.remove('d-none');

            if (nonEmptyCount == 0) {

                let dataset_index = thisData.dataset.index + 1;

                let newHtmlData = `<div class="col-sm-12 col-md-4">
                        <div class="custom_upload_input position-relative border-dashed-2">
                            <input type="file" name="${thisData.name}" class="custom-upload-input-file" data-index="${dataset_index}" data-imgpreview="additional_Image_${dataset_index}"
                                accept=".jpg, .webp, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*" onchange="addMoreImage(this, '${targetSection}')">

                            <span class="delete_file_input delete_file_input_section btn btn-outline-danger btn-sm square-btn" style="display: none">
                                <i class="tio-delete"></i>
                            </span>

                            <div class="img_area_with_preview position-absolute z-index-2 border-0">
                                <img id="additional_Image_${dataset_index}" class="h-auto aspect-1 bg-white" src="img" onerror="this.classList.add('d-none')">
                            </div>
                            <div class="position-absolute h-100 top-0 w-100 d-flex align-content-center justify-content-center">
                                <div class="d-flex flex-column justify-content-center align-items-center">
                                    <img src="{{asset('public/assets/back-end/img/icons/product-upload-icon.svg')}}" class="w-50">
                                    <h3 class="text-muted">{{ translate('Upload_Image') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>`;

                    $(targetSection).append(newHtmlData);
            }


            $('.custom-upload-input-file').on('change', function(){
                if (parseFloat($(this).prop('files').length) != 0) {
                    let $parentDiv = $(this).closest('div');
                    $parentDiv.find('.delete_file_input').fadeIn();
                }
            })

            $('.delete_file_input_section').click(function () {
                let $parentDiv = $(this).closest('div').parent().remove();
                // var filledInputs = $(targetSection +' input[type="file"]').length;
            });

            if ($('#color_switcher').prop('checked')) {
                $('#additional_Image_Section .col-md-4').addClass('col-lg-2');
            } else {
                $('#additional_Image_Section .col-md-4').removeClass('col-lg-2');
            }
        }

        $(document).ready(function() {
        $('#free_plan_checkbox').change(function() {
            if ($(this).is(':checked')) {
                $('#plan_inputs').hide(); // Hide the plan input fields
            } else {
                $('#plan_inputs').show(); // Show the plan input fields
            }
        });
    });

    </script>
@endpush
