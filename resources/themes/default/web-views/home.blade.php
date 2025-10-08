@extends('layouts.front-end.app')
@section('title', $web_config['name']->value.' '.translate('online_Shopping').' | '.$web_config['name']->value.' '.translate('ecommerce'))
@push('css_or_js')
<meta property="og:image" content="{{asset('storage/app/public/company')}}/{{$web_config['web_logo']->value}}"/>
<meta property="og:title" content="Welcome To {{$web_config['name']->value}} Home"/>
<meta property="og:url" content="{{env('APP_URL')}}">
<meta property="og:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">
<meta property="twitter:card" content="{{asset('storage/app/public/company')}}/{{$web_config['web_logo']->value}}"/>
<meta property="twitter:title" content="Welcome To {{$web_config['name']->value}} Home"/>
<meta property="twitter:url" content="{{env('APP_URL')}}">
<meta property="twitter:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">
<link rel="stylesheet" href="{{asset('public/assets/front-end')}}/css/home.css"/>
<style>
   .cz-countdown-days {
   border: .5px solid{{$web_config['primary_color']}};
   }
   .btn-scroll-top {
   background: {{$web_config['primary_color']}};
   }
   .__best-selling:hover .ptr,
   .flash_deal_product:hover .flash-product-title {
   color: {{$web_config['primary_color']}};
   }
   .cz-countdown-hours {
   border: .5px solid{{$web_config['primary_color']}};
   }
   .cz-countdown-minutes {
   border: .5px solid{{$web_config['primary_color']}};
   }
   .cz-countdown-seconds {
   border: .5px solid{{$web_config['primary_color']}};
   }
   .flash_deal_product_details .flash-product-price {
   color: {{$web_config['primary_color']}};
   }
   .featured_deal_left {
   background: {{$web_config['primary_color']}} 0% 0% no-repeat padding-box;
   }
   .category_div:hover {
   color: {{$web_config['secondary_color']}};
   }
   .deal_of_the_day {
   background: {{$web_config['secondary_color']}};
   }
   .best-selleing-image {
   background: {{$web_config['primary_color']}}10;
   }
   .top-rated-image {
   background: {{$web_config['primary_color']}}10;
   }
   @media (max-width: 800px) {
   .categories-view-all {
   {{session('direction') === "rtl" ? 'margin-left: 10px;' : 'margin-right: 6px;'}}
   }
   .categories-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 0px;' : 'margin-left: 6px;'}}
   }
   .seller-list-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 0px;' : 'margin-left: 10px;'}}
   }
   .seller-list-view-all {
   {{Session::get('direction') === "rtl" ? 'margin-left: 20px;' : 'margin-right: 10px;'}}
   }
   .category-product-view-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 16px;' : 'margin-left: -8px;'}}
   }
   .category-product-view-all {
   {{Session::get('direction') === "rtl" ? 'margin-left: -7px;' : 'margin-right: 5px;'}}
   }
   }
   @media (min-width: 801px) {
   .categories-view-all {
   {{session('direction') === "rtl" ? 'margin-left: 30px;' : 'margin-right: 27px;'}}
   }
   .categories-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 25px;' : 'margin-left: 25px;'}}
   }
   .seller-list-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 6px;' : 'margin-left: 10px;'}}
   }
   .seller-list-view-all {
   {{Session::get('direction') === "rtl" ? 'margin-left: 12px;' : 'margin-right: 10px;'}}
   }
   .seller-card {
   {{Session::get('direction') === "rtl" ? 'padding-left:0px !important;' : 'padding-right:0px !important;'}}
   }
   .category-product-view-title {
   {{Session::get('direction') === "rtl" ? 'margin-right: 10px;' : 'margin-left: -12px;'}}
   }
   .category-product-view-all {
   {{Session::get('direction') === "rtl" ? 'margin-left: -20px;' : 'margin-right: 0px;'}}
   }
   }
   .countdown-card {
   background: {{$web_config['primary_color']}}10;
   }
   .flash-deal-text {
   color: {{$web_config['primary_color']}};
   }
   .countdown-background {
   background: {{$web_config['primary_color']}};
   }
   .czi-arrow-left {
   color: {{$web_config['primary_color']}};
   background: {{$web_config['primary_color']}}10;
   }
   .czi-arrow-right {
   color: {{$web_config['primary_color']}};
   background: {{$web_config['primary_color']}}10;
   }
   .flash-deals-background-image {
   background: {{$web_config['primary_color']}}10;
   }
   .view-all-text {
   color: {{$web_config['secondary_color']}}  !important;
   }
   .feature-product .czi-arrow-left {
   color: {{$web_config['primary_color']}};
   background: {{$web_config['primary_color']}}10
   }
   .feature-product .czi-arrow-right {
   color: {{$web_config['primary_color']}};
   background: {{$web_config['primary_color']}}10;
   font-size: 12px;
   }
   .links-box__wrap {
   color: #040404;
   display: block;
   width: 100%;
   height: auto;
   padding: 10px 0;
   text-align: center;
   background: #ffd9f1;
   border-radius: 50px;
   margin: 30px 20px 15px 0px;
   font-size: 14px;
   }
   .brand-slider .owl-carousel .owl-dots.disabled, .brand-slider .owl-carousel .owl-nav.disabled {
   display: block !important;
   }
   .shopNowText {
   position: absolute;
   left: 50%;
   top: 50%;
   transform: translate(-50%, -50%);
   font-size: 22px;
   font-weight: 600;
   color: #e764b4;
   opacity: 0;
   transition: 0.5s;
   }
   .brand-slider-box:hover .shopNowText {
   opacity: 1;
   }
   /*  */
</style>
<link rel="stylesheet" href="{{asset('public/assets/front-end')}}/css/owl.carousel.min.css"/>
<link rel="stylesheet" href="{{asset('public/assets/front-end')}}/css/owl.theme.default.min.css"/>
@endpush
@section('content')
<div class="__inline-61">
   @php($decimal_point_settings = !empty(\App\CPU\Helpers::get_business_settings('decimal_point_settings')) ? \App\CPU\Helpers::get_business_settings('decimal_point_settings') : 0)
   <!-- Hero (Banners + Slider)-->
   <div class="container d-none d-md-block">
      <div class="toplinks-box d-flex justify-content-between">
         <a href="" class="links-box__wrap"><i class="fa fa-fire" aria-hidden="true"></i> 1500+ New Products Added Weekly</a>
         <a href="" class="links-box__wrap"><i class="fa fa-free-code-camp" aria-hidden="true"></i> Top Trending Styles</a>
         <a href="" class="links-box__wrap"><i class="fa fa-gratipay" aria-hidden="true"></i> View Your Personalized Favorites</a>
      </div>
   </div>
   <section class="bg-transparent py-3">
      <div class="container position-relative">
         @include('web-views.partials._home-top-slider',['main_banner'=>$main_banner])
      </div>
   </section>
   {{--<section class="bg-transparent py-3">
    <div class="container position-relative">
        <div class="row no-gutters position-relative rtl">

            <div class="col-12 col-xl-12 __top-slider-images">
                <div class="{{ Session::get('direction') === "rtl" ? 'pr-xl-2' : 'pl-xl-2' }}">
                    <div class="owl-theme owl-carousel hero-slider">
                        @foreach($main_banner as $key => $banner)
                        <a href="{{ $banner['url'] }}" class="d-block">
                           
                                <!-- Video Tag -->
                                <video class="w-100 __slide-img" controls
                                       onerror="this.src='{{ asset('public/assets/front-end/img/image-place-holder.png') }}'">
                                    <source src="https://softfix.in/demo/Asianoutlets/storage/app/public/banner/G5jCUc3s2dKuMFJtQqNke0WYci0xsiMXdj5BFnaB.mp4" type="video/mp4">
                                    <!-- Fallback content in case video cannot be loaded -->
                                    <img src="{{ asset('public/assets/front-end/img/image-place-holder.png') }}" alt="Placeholder">
                                </video>
                            
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>--}}
   <!--flash deal-->
   @if ($web_config['flash_deals'] && count($web_config['flash_deals']->products) >0 )
   @include('web-views.partials._flash-deal')
   @endif
   <!-- Products grid (featured products)-->
   @if ($featured_products->count() > 0 )
   <div class="container py-4 rtl px-0 px-md-3">
      <div class="__inline-62 pt-3">
         <div class="feature-product-title mt-0"  style="color: {{$web_config['primary_color']}}">
            {{ translate('featured_products')}}
         </div>
         <div class="text-end px-3 d-none d-md-block">
            <a class="text-capitalize view-all-text" href="{{route('products',['data_from'=>'featured','page'=>1])}}" style="color: {{$web_config['primary_color']}}!important">
            {{ translate('view_all')}}
            <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left mr-1 ml-n1 mt-1' : 'right ml-1'}}"></i>
            </a>
         </div>
         <div class="feature-product">
            <div class="carousel-wrap p-1">
               <div class="owl-carousel owl-theme " id="featured_products_list">
                  @foreach($featured_products as $product)
                  <div>
                     @include('web-views.partials._feature-product',['product'=>$product, 'decimal_point_settings'=>$decimal_point_settings])
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="text-center pt-2 d-md-none">
               <a class="text-capitalize view-all-text" href="{{route('products',['data_from'=>'featured','page'=>1])}}" style="color: {{$web_config['primary_color']}}!important">
               {{ translate('view_all')}}
               <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left mr-1 ml-n1 mt-1' : 'right ml-1'}}"></i>
               </a>
            </div>
         </div>
      </div>
   </div>
   @endif
   <!-- category --> 
   @include('web-views.partials._category-section-home')
   <!--featured deal-->
   @if($web_config['featured_deals'] && (count($web_config['featured_deals'])>0))
   <section class="featured_deal rtl">
      <div class="container">
         <div class="__featured-deal-wrap bg--light">
            <div class="d-flex flex-wrap justify-content-between gap-8 mb-3">
               <div class="w-0 flex-grow-1">
                  <span class="featured_deal_title font-bold text-dark">{{ translate('featured_deal')}}</span>
                  <br>
                  <span class="text-left text-nowrap">{{ translate('see_the_latest_deals_and_exciting_new_offers')}}!</span>
               </div>
               <div>
                  <a class="text-capitalize view-all-text" href="{{route('products',['data_from'=>'featured_deal'])}}" style="color: {{$web_config['primary_color']}}!important">
                  {{ translate('view_all')}}
                  <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left mr-1 ml-n1 mt-1' : 'right ml-1'}}"></i>
                  </a>
               </div>
            </div>
            <div class="owl-carousel owl-theme new-arrivals-product">
               @foreach($web_config['featured_deals'] as $key=>$product)
               @include('web-views.partials._product-card-1',['product'=>$product, 'decimal_point_settings'=>$decimal_point_settings])
               @endforeach
            </div>
         </div>
      </div>
   </section>
   @endif
   @if (isset($main_section_banner))
   <div class="container rtl pt-4 px-0 px-md-3">
      <a href="{{$main_section_banner->url}}"
         class="cursor-pointer d-block">
      <img class="d-block footer_banner_img __inline-63"
         onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
         src="{{asset('storage/app/public/banner')}}/{{$main_section_banner['photo']}}">
      </a>
   </div>
   @endif
   <div class="container my-5 redirect-box">
      <div class="row">
         <div class="col-md-3 mt-4">
            <div class="colum-box">
               <a href="#!">Sign Up <span><i class="fa fa-gift" aria-hidden="true"></i></span> <span>Get INR500 Off*</span></a>
            </div>
         </div>
         <div class="col-md-3 mt-4">
            <div class="colum-box">
               <a href="#!">Ready to Ship <span><i class="fa fa-truck" aria-hidden="true"></i></span> <span>Save your Time</span></a>
            </div>
         </div>
         <div class="col-md-3 mt-4">
            <div class="colum-box">
               <a href="#!">BestSellers <span><i class="fa fa-star" aria-hidden="true"></i></span> <span>The Global Favs</span></a>
            </div>
         </div>
         <div class="col-md-3 mt-4">
            <div class="colum-box">
               <a href="#!">Sign Up <span><i class="fa fa-user-plus" aria-hidden="true"></i></span> <span>Just Arrived Stylish Trends</span></a>
            </div>
         </div>
      </div>
   </div>
   <!--top seller-->
   @php($business_mode=\App\CPU\Helpers::get_business_settings('business_mode'))
   @if ($business_mode == 'multi' && count($top_sellers) > 0)
   @include('web-views.partials._top-sellers')
   @endif
   <!-- deal of the day and latest product -->
   @include('web-views.partials._deal-of-the-day')
   <!-- end deal of the day and latest product -->
   <!-- Banner  mobile-->
   @if ($footer_banner->count() > 0 )
   @foreach($footer_banner as $key=>$banner)
   @if ($key == 0)
   <div class="container rtl d-sm-none">
      <div class="row g-3">
         <div class="col-md-12">
            <a href="{{$banner->url}}" class="d-block">
            <img class="footer_banner_img __inline-63"
               onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
               src="{{asset('storage/app/public/banner')}}/{{$banner['photo']}}">
            </a>
         </div>
      </div>
   </div>
   @endif
   @endforeach
   @endif
   <!-- new-arrival -->
   <section class="app-download-banner my-5">
      <div class="container">
         <div class="app-banner">
            <h2>Download <span class="text-info">Asianoutlets</span> Mobile App</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
            <div class="d-flex justify-content-center align-items-center">
               <img src="storage/app/public/banner/google-play.png" class="mr-3">
               <img src="storage/app/public/banner/apple-store.png">
            </div>
         </div>
      </div>
   </section>
   <section class="new-arrival-section">
      <div class="container rtl mt-4">
         @if ($latest_products->count() >0 )
         <div class="section-header">
            <div class="arrival-title d-block">
               <div class="text-capitalize">
                  {{ translate('new_arrivals')}}
               </div>
            </div>
         </div>
         @endif
      </div>
      <div class="container rtl mb-3 overflow-hidden">
         <div class="py-2">
            <div class="new_arrival_product">
               <div class="carousel-wrap">
                  <div class="owl-carousel owl-theme new-arrivals-product">
                     @foreach($latest_products as $key=>$product)
                     @include('web-views.partials._product-card-2',['product'=>$product,'decimal_point_settings'=>$decimal_point_settings])
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div>
      <section class="twocol-banner my-5">
         <div class="container">
            <div class="row">
               <div class="col-md-6">
                  <div class="col-banner-wrap">
                     <img src="{{asset('storage/app/public/product/thumbnail/2024-03-27-66041c505b6f4.webp')}}">
                     <h4 class="text-dark">Lehnga </h4>
                     <a href="#">Shop now <i class="fa fa-long-arrow-right text-info ml-3" aria-hidden="true"></i></a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="col-banner-wrap">
                     <img src="{{asset('storage/app/public/product/thumbnail/2024-03-27-66041c505b6f4.webp')}}">
                     <h4>Lehnga </h4>
                     <a href="#">Shop now <i class="fa fa-long-arrow-right text-info ml-3" aria-hidden="true"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <div class="container rtl px-0 px-md-3">
         <div class="row g-3 mx-max-md-0">
            <!-- best selling product -->
            @if ($bestSellProduct->count() >0)
            @include('web-views.partials._best-selling')
            @endif
            <!-- top rated  product -->
            @if ($topRated->count() >0)
            @include('web-views.partials._top-rated')
            @endif
         </div>
      </div>
   </section>
   <!-- Banner  mobile-->
   @if ($footer_banner->count() > 0 )
   @foreach($footer_banner as $key=>$banner)
   @if ($key == 1)
   <div class="container rtl pt-4 d-sm-none">
      <div class="row g-3">
         <div class="col-md-12">
            <a href="{{$banner->url}}" class="d-block">
            <img class="footer_banner_img __inline-63"
               onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
               src="{{asset('storage/app/public/banner')}}/{{$banner['photo']}}">
            </a>
         </div>
      </div>
   </div>
   @endif
   @endforeach
   @endif
   <!-- Banner  -->
   @if ($footer_banner->count() > 0 )
   <div class="container rtl d-md-block d-none">
      <div class="row g-3">
         @foreach($footer_banner as $banner)
         <div class="col-md-6">
            <a href="{{$banner->url}}" class="d-block">
            <img class="footer_banner_img __inline-63"
               onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
               src="{{asset('storage/app/public/banner')}}/{{$banner['photo']}}">
            </a>
         </div>
         @endforeach
      </div>
   </div>
   @endif
   @if($web_config['brand_setting'] && $brands->count() > 0)
   <section class="sf-brand py-5">
      <div class="container">
         <div class="section-header">
            <div class="text-black font-bold __text-22px mb-3">
               <span> {{translate('brands')}}</span>
            </div>
            <div class="__mr-2px">
               <a class="text-capitalize view-all-text" href="{{route('brands')}}" style="color: {{$web_config['primary_color']}}!important">
               {{ translate('view_all')}}
               <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left mr-1 ml-n1 mt-1 float-left' : 'right ml-1 mr-n1'}}"></i>
               </a>
            </div>
         </div>
         <div class="brand-slider">
            <div class="owl-carousel owl-theme brands-slider">
               @foreach($brands as $brand)
               <div class="brand-slider-box mb-3">
                  <div class="brand-wrap">
                     <a href="{{route('products',['id'=> $brand['id'],'data_from'=>'brand','page'=>1])}}"
                        class="sf-brand-item">
                        <img class="img-fluid" onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                        src="{{asset("storage/app/public/brand/$brand->image")}}"
                        alt="{{$brand->name}}">
                        <h6 class="shopNowText">Shop Now</h6>
                     </a>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>
   </section>
   @endif
   <!-- Categorized product -->
   @if ($home_categories->count() > 0)
   @foreach($home_categories as $category)
   @include('web-views.partials._category-wise-product')
   @endforeach
   @endif
   <!--delivery type -->
   @php($company_reliability = \App\CPU\Helpers::get_business_settings('company_reliability'))
   @if($company_reliability != null)
   @include('web-views.partials._company-reliability')
   @endif
</div>
<style type="text/css">
   .footer-seocontent-box {
   padding-top: 30px;
   font-size: 15px;
   padding-bottom: 10px;
   }
   .footer-seocontent-inner {
   margin-bottom: 20px;
   }
   .footer-seocontent {
   display: flex;
   flex-wrap: wrap;
   align-content: center;
   justify-content: flex-start;
   align-items: center;
   }
   .footer-seocontent-inner .seocontent-link {
   margin-right: 8px;
   color: #53738f;
   font-size: 14px;
   }
   .footer-seocontent-inner .seocontent-link:after {
   content: "|";
   margin-left: 8px;
   font-size: 18px;
   }
   .footer-seocontent-inner .footer-seohead {
   text-transform: uppercase;
   color: #000;
   font-size: 16px;
   font-weight: 600;
   }
</style>
<div class="container">
   <div class="footer-seocontent-box">
      <div class="footer-seocontent-inner">
         <div class="footer-seohead">Bestseller:</div>
         <div class="footer-seocontent">
            <a class="seocontent-link" href="#" title="Silk Saree">Silk Saree</a>
            <a class="seocontent-link" href="#" title="Bandhani Sarees">Bandhani Sarees</a>
            <a class="seocontent-link" href="#" title="Bandhgala">Bandhgala</a>
            <a class="seocontent-link" href="#" title="Punjabi Suit">Punjabi Suit</a>
            <a class="seocontent-link" href="#" title="Kanchipuram Sarees">Kanchipuram Sarees</a>
            <a class="seocontent-link" href="#" title="Bollywood Saree">Bollywood Saree</a>
            <a class="seocontent-link" href="#" title="Banarasi Saree">Banarasi Saree</a>
            <a class="seocontent-link" href="#" title="Kerala Saree">Kerala Saree</a>
            <a class="seocontent-link" href="#" title="Black Saree">Black Saree</a>
            <a class="seocontent-link" href="#" title="Chiffon Saree">Chiffon Saree</a>
            <a class="seocontent-link" href="#" title="Patola Saree">Patola Saree</a>
         </div>
      </div>
      <div class="footer-seocontent-inner">
         <div class="footer-seohead">POPULAR SEARCHES:</div>
         <div class="footer-seocontent">
            <a class="seocontent-link" href="#" title="Men's Indian Clothing">Men's Indian Clothing</a>
            <a class="seocontent-link" href="#" title="Indian Wedding Dresses">Indian Wedding Dresses</a>
            <a class="seocontent-link" href="#" title="Palazzo Pants">Palazzo Pants</a>
            <a class="seocontent-link" href="#" title="Dupatta">Dupatta</a>
            <a class="seocontent-link" href="#" title="Anarkali">Anarkali</a>
            <a class="seocontent-link" href="#" title="Dhoti">Dhoti</a>
            <a class="seocontent-link" href="#" title="Saree Blouse">Saree Blouse</a>
            <a class="seocontent-link" href="#" title="Indian Bangles">Indian Bangles</a>
            <a class="seocontent-link" href="#" title="Pakistani Dresses">Pakistani Dresses</a>
            <a class="seocontent-link" href="#" title="Mysore Silk Sarees">Mysore Silk Sarees</a>
            <a class="seocontent-link" href="#" title="Turban">Turban</a>
            <a class="seocontent-link" href="#" title="White Lehenga">White Lehenga</a>
            <a class="seocontent-link" href="#" title="Black Lehenga">Black Lehenga</a>
            <a class="seocontent-link" href="#" title="White Saree">White Saree</a>
            <a class="seocontent-link" href="#" title="Maxi Dress">Maxi Dress</a>
            <a class="seocontent-link" href="#" title="Black Kurta">Black Kurta</a>
         </div>
      </div>
      <div class="footer-seocontent-inner">
         <div class="footer-seohead">SPECIAL OCCASION INDIAN DRESSES:</div>
         <div class="footer-seocontent">
            <a class="seocontent-link" href="#" title="Wedding Saree">Wedding Saree</a>
            <a class="seocontent-link" href="#" title="Wedding Lehenga">Wedding Lehenga</a>
            <a class="seocontent-link" href="#" title="Bridal Lehenga">Bridal Lehenga</a>
            <a class="seocontent-link" href="#" title="Wedding Sherwani">Wedding Sherwani</a>
            <a class="seocontent-link" href="#" title="Wedding Kurta Pajama">Wedding Kurta Pajama</a>
            <a class="seocontent-link" href="#" title="Eid">Eid</a>
            <a class="seocontent-link" href="#" title="Teej">Teej</a>
            <a class="seocontent-link" href="#" title="Holi">Holi</a>
            <a class="seocontent-link" href="#" title="Valentines Day">Valentines Day</a>
         </div>
      </div>
      <div class="footer-seocontent-inner">
         <div class="footer-seohead">TRADITIONAL INDIAN JEWELRY:</div>
         <div class="footer-seocontent">
            <a class="seocontent-link" href="#" title="Indian Jewelry">Indian Jewelry</a>
            <a class="seocontent-link" href="#" title="Indian Earrings">Indian Earrings</a>
            <a class="seocontent-link" href="#" title="Nose Rings">Nose Rings</a>
            <a class="seocontent-link" href="#" title="Kundan Jewelry">Kundan Jewelry</a>
            <a class="seocontent-link" href="#" title="Maang Tikka">Maang Tikka</a>
            <a class="seocontent-link" href="#" title="Indian Choker">Indian Choker</a>
            <a class="seocontent-link" href="#" title="Jhumkas">Jhumkas</a>
         </div>
      </div>
      <div class="footer-seocontent-inner">
         <div class="footer-seohead">USEFUL LINKS:</div>
         <div class="footer-seocontent">
            <a class="seocontent-link" href="#" title="Pre-Stitched Sarees">Pre-Stitched Sarees</a>
            <a class="seocontent-link" href="#" title="Saree Blouse Measurement">Saree Blouse Measurement</a>
            <a class="seocontent-link" href="#" title="Salwar Measurement">Salwar Measurement</a>
            <a class="seocontent-link" href="#" title="Lehenga Measurement">Lehenga Measurement</a>
            <a class="seocontent-link" href="#" title="How To Drape A Saree">How To Drape A Saree</a>
            <a class="seocontent-link" href="#" title="Plus Size Indian Clothing">Plus Size Indian Clothing</a>
         </div>
      </div>
   </div>
</div>
<style type="text/css">
   .review-wrap {
   background: #ff009d10;
   padding: 15px;
   }
   .review-wrap li i{
   color: #ea339a;
   }
   .review-wrap p{
   color: #000;
   font-size: 14px;
   }
</style>
<!-- review slider -->
<div class="review-slider-sec py-4">
   <div class="container">
      <div class="review owl-carousel owl-theme">
         <div class="item review-wrap">
            <div class="review-icon d-flex justify-content-between align-items-center mb-2">
               <ul class="m-0 p-0 d-flex justify-content-center" style="list-style:none;">
                  <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  <li><i class="fa fa-star-half-o" aria-hidden="true"></i></li>
               </ul>
               <h6><i class="fa fa-check text-info" aria-hidden="true"></i> Verified</h6>
            </div>
            <div class="review-content">
               <h6 class="font-weight-bold">Lorem ipsum dolor sit amet.</h6>
               <p>Consectetur adipisicing elit,  Ut enim ad minim veniam,
                  quis nostrud exercitation ullamco laboris nisi ...
               </p>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
@push('script')
<script>
   /*--flash deal Progressbar --*/
   function update_flash_deal_progress_bar(){
       const current_time_stamp = new Date().getTime();
       const start_date = new Date('{{$web_config['flash_deals']['start_date'] ?? ''}}').getTime();
       const countdownElement = document.querySelector('.cz-countdown');
       const get_end_time = countdownElement.getAttribute('data-countdown');
       const end_time = new Date(get_end_time).getTime();
       let time_progress = ((current_time_stamp - start_date) / (end_time - start_date))*100;
       const progress_bar = document.querySelector('.flash-deal-progress-bar');
       progress_bar.style.width = time_progress + '%';
   }
       update_flash_deal_progress_bar();
       setInterval(update_flash_deal_progress_bar, 10000);
   /*-- end flash deal Progressbar --*/
</script>
<!-- Owl Carousel -->
<script src="{{asset('public/assets/front-end')}}/js/owl.carousel.min.js"></script>
<script type="text/javascript">
   $(function() {
   var owl = $(".review.owl-carousel");
   owl.owlCarousel({
   items: 1,
   margin: 10,
   loop: true,
   nav: true,
   responsive: {
           576: {
               items: 1
           },
           //Medium
           768: {
               items: 2
           },
           //Large
           992: {
               items: 4
           },
           //Extra large
           1200: {
               items: 4
           },
       }
   });
   });
</script>
<script>
   $('.flash-deal-slider').owlCarousel({
       loop: false,
       autoplay: true,
       center:false,
       margin: 10,
       nav: true,
       navText: ["<i class='czi-arrow-left'></i>", "<i class='czi-arrow-right'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': false,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 1.1
           },
           360: {
               items: 1.2
           },
           375: {
               items: 1.4
           },
           480: {
               items: 1.8
           },
           //Small
           576: {
               items: 2
           },
           //Medium
           768: {
               items: 3
           },
           //Large
           992: {
               items: 4
           },
           //Extra large
           1200: {
               items: 4
           },
       }
   })
   $('.flash-deal-slider-mobile').owlCarousel({
       loop: false,
       autoplay: true,
       center:true,
       margin: 10,
       nav: true,
       navText: ["<i class='czi-arrow-left'></i>", "<i class='czi-arrow-right'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': false,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 1.1
           },
           360: {
               items: 1.2
           },
           375: {
               items: 1.4
           },
           480: {
               items: 1.8
           },
           //Small
           576: {
               items: 2
           },
           //Medium
           768: {
               items: 3
           },
           //Large
           992: {
               items: 4
           },
           //Extra large
           1200: {
               items: 4
           },
       }
   })
   
   $('#web-feature-deal-slider').owlCarousel({
       loop: false,
       autoplay: true,
       margin: 20,
       nav: false,
       //navText: ["<i class='czi-arrow-left'></i>", "<i class='czi-arrow-right'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': true,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 1
           },
           360: {
               items: 1
           },
           375: {
               items: 1
           },
           540: {
               items: 2
           },
           //Small
           576: {
               items: 2
           },
           //Medium
           768: {
               items: 2
           },
           //Large
           992: {
               items: 2
           },
           //Extra large
           1200: {
               items: 2
           },
           //Extra extra large
           1400: {
               items: 2
           }
       }
   })
   
   $('.new-arrivals-product').owlCarousel({
       loop: true,
       autoplay: true,
       margin: 20,
       nav: true,
       navText: ["<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}'></i>", "<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': true,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 1.1
           },
           360: {
               items: 1.2
           },
           375: {
               items: 1.4
           },
           540: {
               items: 2
           },
           //Small
           576: {
               items: 2
           },
           //Medium
           768: {
               items: 2
           },
           //Large
           992: {
               items: 2
           },
           //Extra large
           1200: {
               items: 4
           },
           //Extra extra large
           1400: {
               items: 4
           }
       }
   })
   
   $('.category-wise-product-slider').owlCarousel({
       loop: true,
       autoplay: true,
       margin: 20,
       nav: true,
       navText: ["<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}'></i>", "<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': true,
       responsive: {
           0: {
               items: 1.2
           },
           375: {
               items: 1.4
           },
           425: {
               items: 2
           },
           576: {
               items: 3
           },
           768: {
               items: 4
           },
           992: {
               items: 5
           },
           1200: {
               items: 6
           },
       }
   })
</script>
<script>
   $('#featured_products_list').owlCarousel({
       loop: true,
       autoplay: true,
       margin: 20,
       nav: true,
       navText: ["<i class='czi-arrow-left'></i>", "<i class='czi-arrow-right'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': false,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 1
           },
           360: {
               items: 1
           },
           375: {
               items: 1
           },
           540: {
               items: 2
           },
           //Small
           576: {
               items: 2
           },
           //Medium
           768: {
               items: 3
           },
           //Large
           992: {
               items: 4
           },
           //Extra large
           1200: {
               items: 6
           },
       }
   });
</script>
<script>
   $('.hero-slider').owlCarousel({
       loop: false,
       autoplay: true,
       margin: 20,
       nav: true,
       navText: ["<i class='czi-arrow-left'></i>", "<i class='czi-arrow-right'></i>"],
       dots: true,
       autoplayHoverPause: true,
       // '{{session('direction')}}': false,
       // center: true,
       items: 1
   });
</script>
<script>
   $('.brands-slider').owlCarousel({
       loop: false,
       autoplay: true,
       margin: 10,
       nav: false,
       '{{session('direction')}}': true,
       autoplayHoverPause: true,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 2,
               dots: true,
           },
           360: {
               items: 2,
               dots: true,
           },
           //Small
           576: {
               items: 2,
               dots: false,
           },
           //Medium
           768: {
               items: 4,
               dots: false,
           },
           //Large
           992: {
               items: 4,
               dots: false,
           },
           //Extra large
           1200: {
               items: 5,
               dots: false,
           },
           //Extra extra large
           1400: {
               items: 5,
               dots: false,
           }
       }
   })
</script>
<script>
   $('#category-slider, #top-seller-slider').owlCarousel({
       loop: false,
       autoplay: true,
       margin: 20,
       nav: false,
       // navText: ["<i class='czi-arrow-left'></i>","<i class='czi-arrow-right'></i>"],
       dots: true,
       autoplayHoverPause: true,
       '{{session('direction')}}': true,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 2
           },
           360: {
               items: 3
           },
           375: {
               items: 3
           },
           540: {
               items: 4
           },
           //Small
           576: {
               items: 5
           },
           //Medium
           768: {
               items: 6
           },
           //Large
           992: {
               items: 8
           },
           //Extra large
           1200: {
               items: 10
           },
           //Extra extra large
           1400: {
               items: 11
           }
       }
   })
   $('.categories--slider').owlCarousel({
       loop: false,
       autoplay: true,
       margin: 20,
       nav: false,
       // navText: ["<i class='czi-arrow-left'></i>","<i class='czi-arrow-right'></i>"],
       dots: false,
       autoplayHoverPause: true,
       '{{session('direction')}}': true,
       // center: true,
       responsive: {
           //X-Small
           0: {
               items: 3
           },
           360: {
               items: 3.2
           },
           375: {
               items: 3.5
           },
           540: {
               items: 4
           },
           //Small
           576: {
               items: 5
           },
           //Medium
           768: {
               items: 6
           },
           //Large
           992: {
               items: 8
           },
           //Extra large
           1200: {
               items: 10
           },
           //Extra extra large
           1400: {
               items: 11
           }
       }
   })
</script>
<script>
   // Others Store Slider
   const othersStore = $(".others-store-slider").owlCarousel({
       responsiveClass: true,
       nav: false,
       dots: false,
       loop: true,
       autoplay: true,
       autoplayTimeout: 5000,
       autoplayHoverPause: true,
       smartSpeed: 600,
       rtl: {{ session()->get('direction') == 'rtl' ? true : 'false'}},
       responsive: {
           0: {
               items: 1.3,
               margin: 10,
           },
           480: {
               items: 2,
               margin: 26,
           },
           768: {
               items: 2,
               margin: 26,
           },
           992: {
               items: 3,
               margin: 26,
           },
           1200: {
               items: 4,
               margin: 26,
           },
       },
   });
   $(".store-next").on("click", function () {
       othersStore.trigger("next.owl.carousel", [600]);
   });
   $(".store-prev").on("click", function () {
       othersStore.trigger("prev.owl.carousel", [600]);
   });
</script>
@endpush