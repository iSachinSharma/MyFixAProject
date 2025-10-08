@extends('layouts.back-end.app')

@section('title', 'video')

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Title -->
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2">
                    <img width="20" src="{{asset('/public/assets/back-end/img/banner.png')}}" alt="">
                    Video Update Form
                </h2>
            </div>
            <div>
                <a class="btn btn--primary text-white" href="{{ route('admin.banner.list') }}">
                    <i class="tio-chevron-left"></i> {{ translate('back') }}</a>
            </div>
        </div>
        <!-- End Page Title -->

        <!-- Content Row -->
        <div class="row" style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('admin.banner.videoupdate')}}" method="post" enctype="multipart/form-data"
                              class="banner_form">
                            @csrf
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="hidden" id="id" name="id">
                                    </div>

                                    
                                    <div class="form-group">
                                        <label for="name"
                                               class="title-color text-capitalize">Video Type</label>
                                        <select class="js-example-responsive form-control w-100" id="video_type" name="video_type" required>
                                            <option value="homepage_video" {{$bannervideo['video_type']=='homepage_video'?'selected':''}}>HomePage Video</option>
                                            <option value="product_page" {{$bannervideo['video_type']=='product_page'?'selected':''}}>ProductPage Video</option>
                                            <option value="category_page" {{$bannervideo['video_type']=='category_page'?'selected':''}}>CategoryPage Video</option>
                                            <option value="product_details_page" {{$bannervideo['video_type']=='product_details_page'?'selected':''}}>ProductDetailsPage Video</option>
                                            <option value="cart_page" {{$bannervideo['video_type']=='cart_page'?'selected':''}}>CartPage Video</option>
                                            <option value="vendor_profile_page" {{$bannervideo['video_type']=='vendor_profile_page'?'selected':''}}>VendorProfilePage Video </option>
                                            

                                            
                                        </select>
                                    </div>
                                    <input type="hidden" value="{{$bannervideo['id']}}" name="id">
                                    <div class="form-group" id="homepage_div" style="display: {{$bannervideo['video_type']=='homepage_video'?'block':'none'}}">
                                        <label for="name"
                                               class="title-color text-capitalize">HomePage Type</label>
                                        <select class="js-example-responsive form-control w-100" name="homepage_type">
                                            <option value="header_video" {{$bannervideo['homepage_type']=='header_video'?'selected':''}}>Header Video</option>
                                            <option value="footer_video" {{$bannervideo['homepage_type']=='footer_video'?'selected':''}}>Footer Video</option>
                                            <option value="brand_video" {{$bannervideo['homepage_type']=='brand_video'?'selected':''}}>Brand Video</option>
                                            <option value="best_selling" {{$bannervideo['homepage_type']=='best_selling'?'selected':''}}>BestSelling Video</option>
                                            <option value="new_arrival" {{$bannervideo['homepage_type']=='new_arrival'?'selected':''}}>NewArrival Video</option>
                                            <option value="product_video" {{$bannervideo['homepage_type']=='product_video'?'selected':''}}>Product Video </option>
                                            

                                            
                                        </select>
                                    </div>
                                       <div class="form-group mb-3 col-md-6">
                                        <label for="video_file" class="title-color text-capitalize">Upload Video</label>
                                        <input type="file" name="video_file" class="form-control-file" id="video_file" onchange="readVideo(this)" accept=".mp4, .avi, .mov, .mkv, .webm | video/*">
                                        <!-- Optional: Display video preview -->
                                        <div id="video_preview" class="mt-2">
                                        <?php if($bannervideo['video'] != "") { ?>
                                        <video controls width="300">
                                                <source src="{{url('/storage/app/public')}}/{{$bannervideo['video']}}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php } ?>
                                        </div>
                                    </div>
                                   
                                    --or--
                                 
                                     <div class="form-group mb-3">
                                        <label for="name" class="title-color text-capitalize">Video Url</label>
                                        <input type="url" name="url" value="{{$bannervideo['url'] ?? ""}}" class="form-control" id="url" placeholder="{{ translate('Enter_url') }}">
                                    </div>
                                    <div id="product_div" style="display: {{$bannervideo['video_type']!='homepage_video'?'block':'none'}}">
                                    <div class="form-group">
                                        <label for="resource_id" class="title-color text-capitalize">{{translate('resource_type')}}</label>
                                        <select onchange="display_data(this.value)"
                                                class="js-example-responsive form-control w-100"
                                                name="resource_type" required>
                                            <option value="product" {{$bannervideo['resource_type']=='product'?'selected':''}}>{{ translate('product') }}</option>
                                            <option value="category" {{$bannervideo['resource_type']=='category'?'selected':''}}>{{ translate('category') }}</option>
                                            <option value="shop" {{$bannervideo['resource_type']=='shop'?'selected':''}}>{{ translate('shop') }}</option>
                                            <option value="brand" {{$bannervideo['resource_type']=='brand'?'selected':''}}>{{ translate('brand') }}</option>
                                        </select>
                                    </div>

                                    <div class="form-group mb-0" id="resource-product" style="display: {{$bannervideo['resource_type']=='product'?'block':'none'}}">
                                        <label for="product_id" class="title-color text-capitalize">{{translate('product')}}</label>
                                        <select class="js-example-responsive form-control w-100"
                                                name="product_id">
                                            @foreach(\App\Model\Product::active()->get() as $product)
                                                <option value="{{$product['id']}}" {{$bannervideo['resource_id']==$product['id']?'selected':''}}>{{$product['name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-0" id="resource-category" style="display: {{$bannervideo['resource_type']=='category'?'block':'none'}}">
                                        <label for="name" class="title-color text-capitalize">{{translate('category')}}</label>
                                        <select class="js-example-responsive form-control w-100"
                                                name="category_id">
                                            @foreach(\App\CPU\CategoryManager::parents() as $category)
                                                <option value="{{$category['id']}}" {{$bannervideo['resource_id']==$category['id']?'selected':''}}>{{$category['name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-0" id="resource-shop" style="display: {{$bannervideo['resource_type']=='shop'?'block':'none'}}">
                                        <label for="shop_id" class="title-color text-capitalize">{{translate('shop')}}</label>
                                        <select class="js-example-responsive form-control w-100"
                                                name="shop_id">
                                            @foreach(\App\Model\Shop::active()->get() as $shop)
                                                <option value="{{$shop['id']}}" {{$bannervideo['resource_id']==$shop['id']?'selected':''}}>{{$shop['name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-0" id="resource-brand" style="display: {{$bannervideo['resource_type']=='brand'?'block':'none'}}">
                                        <label for="brand_id" class="title-color text-capitalize">{{translate('brand')}}</label>
                                        <select class="js-example-responsive form-control w-100"
                                                name="brand_id">
                                            @foreach(\App\Model\Brand::all() as $brand)
                                                <option value="{{$brand['id']}}" {{$bannervideo['resource_id']==$brand['id']?'selected':''}}>{{$brand['name']}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                   </div>

                                </div>
                                
                                <div class="col-md-12 d-flex justify-content-end gap-3">
                                    <button type="reset" class="btn btn-secondary px-4">{{ translate('reset')}}</button>
                                    <button type="submit" class="btn btn--primary px-4">{{ translate('update')}}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).on('ready', function () {
            theme_wise_ration();
        });

        function theme_wise_ration(){
            let banner_type = $('#banner_type_select').val();
            let theme = '{{ theme_root_path() }}';
            let theme_ratio = {!! json_encode(THEME_RATIO) !!};
            let get_ratio= theme_ratio[theme][banner_type];

            $('#theme_ratio').text(get_ratio);
        }

        $('#banner_type_select').on('change',function(){
            theme_wise_ration();
        });

        $(".js-example-theme-single").select2({
            theme: "classic"
        });

        $(".js-example-responsive").select2({
            // dir: "rtl",
            width: 'resolve'
        });

        function display_data(data) {

            $('#resource-product').hide()
            $('#resource-brand').hide()
            $('#resource-category').hide()
            $('#resource-shop').hide()

            if (data === 'product') {
                $('#resource-product').show()
            } else if (data === 'brand') {
                $('#resource-brand').show()
            } else if (data === 'category') {
                $('#resource-category').show()
            } else if (data === 'shop') {
                $('#resource-shop').show()
            }
        }
    </script>

    <script>
        function mbimagereadURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#mbImageviewer').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#mbimageFileUploader").change(function () {
            mbimagereadURL(this);
        });

        function readUrl(input) {
            if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = (e) => {
                let imgData = e.target.result;
                let imgName = input.files[0].name;
                input.setAttribute("data-title", "");
                let img = new Image();
                img.onload = function() {
                    let imgWidth = img.naturalWidth;
                    let imgHeight = img.naturalHeight;

                    if(imgWidth > 700){
                        imgWidth = 700;
                    }
                    $('.input_image').css({
                        "background-image": `url('${imgData}')`,
                        "width": "100%",
                        "height": "auto",
                        backgroundPosition: "center",
                        backgroundSize: "contain",
                        backgroundRepeat: "no-repeat",
                    });
                    $('.input_image').addClass('hide-before-content')
                };
                img.src = imgData;
            }
            reader.readAsDataURL(input.files[0]);
        }
        }
    </script>

    <!-- New Added JS - Start -->
    <script>
        $('#banner_type_select').on('change',function(){
            let input_value = $(this).val();

            if (input_value == "Main Banner") {
                $('.input_field_for_main_banner').removeClass('d-none');
            } else {
                $('.input_field_for_main_banner').addClass('d-none');
            }
        });

        $('#video_type').on('change',function(){
            let input_value = $(this).val();
            var videoType = document.getElementById('video_type');
            var homepageDiv = document.getElementById('homepage_div');
            var productDiv = document.getElementById('product_div');

            if (videoType) {
                var selectedValue = videoType.value;

                if (selectedValue === 'homepage_video') {
                    homepageDiv.style.display = 'block';
                    productDiv.style.display = 'none';
                } else {
                    homepageDiv.style.display = 'none';
                    productDiv.style.display = 'block';
                }
            }
        });
    </script>
    <!-- New Added JS - End -->

@endpush
