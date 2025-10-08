<style>
    .for-count-value {
        color: {{$web_config['primary_color']}};
    }

    .count-value {
        color: {{$web_config['primary_color']}};
    }

    @media (min-width: 768px) {
        .navbar-stuck-menu {
            background-color: {{$web_config['primary_color']}};
        }

    }

    @media (max-width: 767px) {
        .search_button .input-group-text i {
            color: {{$web_config['primary_color']}}                              !important;
        }
        .navbar-expand-md .dropdown-menu > .dropdown > .dropdown-toggle {
            padding- {{Session::get('direction') === "rtl" ? 'left' : 'right'}}: 1.95rem;
        }

        .mega-nav1 {
            color: {{$web_config['primary_color']}}                              !important;
        }

        .mega-nav1 .nav-link {
            color: {{$web_config['primary_color']}}                              !important;
        }
    }

    @media (max-width: 471px) {
        .mega-nav1 {
            color: {{$web_config['primary_color']}}                              !important;
        }
        .mega-nav1 .nav-link {
            color: {{$web_config['primary_color']}} !important;
        }
    }

    .navbar-tool:after{
        content: "";
        margin-left: 20px;
        color: #666;
        opacity: .5;
        background: #666;
        width: 2px;
        height: 18px;
    }

    .sf-mega-menu .megamenu {
        padding: 20px;
        position: absolute;
        top: auto;
        left: 0;
        right: 0;
        max-width: 1240px;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
        margin:0 auto !important;
        border-radius: 10px;
    }

    .sf-mega-menu .megamenu h6{
        font-weight: 600;
        font-size: 18px;
        color: #000;
        text-decoration: underline;
        margin-block: 16px;
    }

    .sf-mega-menu .megamenu ul{
        padding: 0px 0 0 10px;
        margin: 0;
        border-right: 1px solid #ccc;
        height: 100%;
    }

    .sf-mega-menu .megamenu li{
        list-style: none;
        padding: 0 0 15px;
    }

    .sf-mega-menu .megamenu li a{
       font-size: 15px;
       color: #000;
    }

    .sf-mega-menu .menu-banner img{
        border-radius: 10px;
        display: block;
    }

    .sf-mega-menu .menu-shortImg {
        width: 35px;
        height: 35px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 10px;
    }

    .dis-img {
        max-width: 200px;
        width: 100%;
        height: 200px;
        object-fit: cover;
    }


    /**/
</style>
@php($announcement=\App\CPU\Helpers::get_business_settings('announcement'))
@if (isset($announcement) && $announcement['status']==1)
    <div class="text-center position-relative px-4 py-1" id="anouncement" style="background-color: {{ $announcement['color'] }};color:{{$announcement['text_color']}}">
        <span>{{ $announcement['announcement'] }} </span>
        <span class="__close-anouncement" onclick="myFunction()">X</span>
    </div>
@endif


<header class="box-shadow-sm rtl __inline-10">
 <!-- Topbar-->
 <!--  <div class="topbar">
        <div class="container">
            <div>
                <div class="topbar-text dropdown d-md-none {{Session::get('direction') === "rtl" ? 'mr-auto' : 'ml-auto'}}">
                    <a class="topbar-link" href="tel: {{$web_config['phone']->value}}">
                        <i class="fa fa-phone"></i> {{$web_config['phone']->value}}
                    </a>
                </div>
                <div class="d-none d-md-block {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}} text-nowrap">
                    <a class="topbar-link d-none d-md-inline-block" href="tel:{{$web_config['phone']->value}}">
                        <i class="fa fa-phone"></i> {{$web_config['phone']->value}}
                    </a>
                </div>
            </div>

            <div>
                @php($currency_model = \App\CPU\Helpers::get_business_settings('currency_model'))
                @if($currency_model=='multi_currency')
                    <div class="topbar-text dropdown disable-autohide {{Session::get('direction') === "rtl" ? 'mr-4' : 'mr-4'}}">
                        <a class="topbar-link dropdown-toggle" href="#" data-toggle="dropdown">
                            <span>{{session('currency_code')}} {{session('currency_symbol')}}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}"
                            style="min-width: 160px!important;text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                            @foreach (\App\Model\Currency::where('status', 1)->get() as $key => $currency)
                                <li class="dropdown-item cursor-pointer"
                                    onclick="currency_change('{{$currency['code']}}')">
                                    {{ $currency->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php( $local = \App\CPU\Helpers::default_lang())
                <div
                    class="topbar-text dropdown disable-autohide  __language-bar text-capitalize">
                    <a class="topbar-link dropdown-toggle" href="#" data-toggle="dropdown">
                        @foreach(json_decode($language['value'],true) as $data)
                            @if($data['code']==$local)
                                <img class="{{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}" width="20"
                                     src="{{asset('public/assets/front-end')}}/img/flags/{{$data['code']}}.png"
                                     alt="Eng">
                                {{$data['name']}}
                            @endif
                        @endforeach
                    </a>
                    <ul class="dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}"
                        style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                        @foreach(json_decode($language['value'],true) as $key =>$data)
                            @if($data['status']==1)
                                <li>
                                    <a class="dropdown-item pb-1" href="{{route('lang',[$data['code']])}}">
                                        <img class="{{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}"
                                             width="20"
                                             src="{{asset('public/assets/front-end')}}/img/flags/{{$data['code']}}.png"
                                             alt="{{$data['name']}}"/>
                                        <span style="text-transform: capitalize">{{$data['name']}}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div> -->

    <div class="top-noti bg-light p-2 text-center">
        <div class="container">
            <div class="d-flex justify-content-between">
                <p class="m-0 font-weight-bold">Flat 30% Off + Free Shipping</p>
            <div class="ml-4 font-weight-bold">
                <i class="fa fa-info " aria-hidden="true"></i> Help
            </div>
            </div>
        </div>
    </div>


    <div class="navbar-sticky bg-light mobile-head">
        <div class="navbar navbar-expand-md navbar-light">
            <div class="container ">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand d-none d-sm-block {{Session::get('direction') === "rtl" ? 'mr-3' : 'mr-3'}} flex-shrink-0 __min-w-7rem" href="{{route('home')}}">
                    <img class="__inline-11"
                         src="{{asset("storage/app/public/company")."/".$web_config['web_logo']->value}}"
                         onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                         alt="{{$web_config['name']->value}}"/>
                </a>
                <a class="navbar-brand d-sm-none"
                   href="{{route('home')}}">
                    <img class="mobile-logo-img __inline-12"
                         src="{{asset("storage/app/public/company")."/".$web_config['mob_logo']->value}}"
                         onerror="this.src='{{asset('public/assets/front-end/img/image-place-holder.png')}}'"
                         alt="{{$web_config['name']->value}}"/>
                </a>
                <!-- Search-->
                <div class="input-group-overlay mx-lg-4 search-form-mobile"
                     style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}}">
                     <div style="text-align: {{Session::get('direction') === "rtl" ? 'left' : 'right'}}" class="d-lg-none">
                        <button class="btn close-search-form-mobile">
                            <i class="tio-clear"></i>
                        </button>
                     </div>
                    <form action="{{route('products')}}" type="submit" class="search_form">
                        <input class="form-control appended-form-control search-bar-input" type="text"
                               autocomplete="off"
                               placeholder="{{ translate("search_here")}}..."
                               name="name">
                        <button class="input-group-append-overlay search_button" type="submit"
                                style="border-radius: {{Session::get('direction') === "rtl" ? '7px 0px 0px 7px; right: unset; left: 0' : '0px 7px 7px 0px; left: unset; right: 0'}};top:0">
                                <span class="input-group-text __text-20px">
                                    <i class="czi-search text-white"></i>
                                </span>
                        </button>
                        <input name="data_from" value="search" hidden>
                        <input name="page" value="1" hidden>
                        <diV class="card search-card __inline-13">
                            <div class="card-body search-result-box __h-400px overflow-x-hidden overflow-y-auto"></div>
                        </diV>
                    </form>
                </div>
                <!-- Toolbar-->
                <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                    <a class="navbar-tool navbar-stuck-toggler" href="#">
                        <span class="navbar-tool-tooltip">{{ translate('expand_Menu') }}</span>
                        <div class="navbar-tool-icon-box">
                            <i class="navbar-tool-icon czi-menu open-icon"></i>
                            <i class="navbar-tool-icon czi-close close-icon"></i>
                        </div>
                    </a>
                    <div class="navbar-tool open-search-form-mobile d-lg-none {{Session::get('direction') === "rtl" ? 'mr-md-3' : 'ml-md-3'}}">
                        <a class="navbar-tool-icon-box bg-secondary" href="#0">
                            <i class="tio-search"></i>
                        </a>
                    </div>
                    <div class="navbar-tool dropdown d-none d-md-block {{Session::get('direction') === "rtl" ? 'mr-md-3' : 'ml-md-3'}}">
                        <a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="{{route('wishlists')}}">
                            <span class="navbar-tool-label">
                                <span
                                    class="countWishlist">{{session()->has('wish_list')?count(session('wish_list')):0}}</span>
                           </span>
                            <i class="navbar-tool-icon czi-heart"></i>
                        </a>
                    </div>
                    @if(auth('customer')->check())
                        <div class="dropdown">
                            <a class="navbar-tool ml-3" type="button" data-toggle="dropdown" aria-haspopup="true"
                               aria-expanded="false">
                                <div class="navbar-tool-icon-box bg-secondary">
                                    <div class="navbar-tool-icon-box bg-secondary">
                                        <img  src="{{asset('storage/app/public/profile/'.auth('customer')->user()->image)}}"
                                             onerror="this.src='{{asset('public/assets/front-end/img/user.png')}}'"
                                             class="img-profile rounded-circle __inline-14">
                                    </div>
                                </div>
                                <div class="navbar-tool-text">
                                    <small>{{translate('hello')}}, {{auth('customer')->user()->f_name}}</small>
                                    {{translate('dashboard')}}
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"
                                   href="{{route('account-oder')}}"> {{ translate('my_Order')}} </a>
                                <a class="dropdown-item"
                                   href="{{route('user-account')}}"> {{ translate('my_Profile')}}</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item"
                                   href="{{route('customer.auth.logout')}}">{{ translate('logout')}}</a>
                            </div>
                        </div>
                    @else
                        <div class="dropdown">
                            <a class="navbar-tool {{Session::get('direction') === "rtl" ? 'mr-md-3' : 'ml-md-3'}}"
                               type="button" data-toggle="dropdown" aria-haspopup="true"
                               aria-expanded="false">
                                <div class="navbar-tool-icon-box bg-secondary">
                                    <div class="navbar-tool-icon-box bg-secondary">
                                        <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4.25 4.41675C4.25 6.48425 5.9325 8.16675 8 8.16675C10.0675 8.16675 11.75 6.48425 11.75 4.41675C11.75 2.34925 10.0675 0.666748 8 0.666748C5.9325 0.666748 4.25 2.34925 4.25 4.41675ZM14.6667 16.5001H15.5V15.6667C15.5 12.4509 12.8825 9.83341 9.66667 9.83341H6.33333C3.11667 9.83341 0.5 12.4509 0.5 15.6667V16.5001H14.6667Z" fill="#1B7FED"/>
                                        </svg>

                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu __auth-dropdown dropdown-menu-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}" aria-labelledby="dropdownMenuButton"
                                 style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                                <a class="dropdown-item" href="{{route('customer.auth.login')}}">
                                    <i class="fa fa-sign-in {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}"></i> {{translate('sign_in')}}
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{route('customer.auth.sign-up')}}">
                                    <i class="fa fa-user-circle {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}"></i>{{translate('sign_up')}}
                                </a>
                            </div>
                        </div>
                    @endif
                    <div id="cart_items">
                        @include('layouts.front-end.partials.cart')
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar navbar-expand-md navbar-stuck-menu"  >
            <div class="container px-10px">
                <div class="collapse navbar-collapse" id="navbarCollapse"
                    style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}}; ">
                    <div class="w-100 d-md-none" style="text-align: {{Session::get('direction') === "rtl" ? 'left' : 'right'}};">
                        <button class="navbar-toggler p-0" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                            <i class="tio-clear __text-26px"></i>
                        </button>
                    </div>
                    <!-- @php($categories=\App\Model\Category::with(['childes.childes'])->where('position', 0)->priority()->paginate(11))
                    <ul class="navbar-nav mega-nav pr-lg-2 pl-lg-2 {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}} d-none d-md-block __mega-nav">
                        <li class="nav-item {{!request()->is('/')?'dropdown':''}}">

                            <a class="nav-link dropdown-toggle category-menu-toggle-btn {{Session::get('direction') === "rtl" ? 'pr-0' : 'pl-0'}}"
                               href="javascript:void()">
                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.875 12.9195C9.875 12.422 9.6775 11.9452 9.32563 11.5939C8.97438 11.242 8.4975 11.0445 8 11.0445C6.75875 11.0445 4.86625 11.0445 3.625 11.0445C3.1275 11.0445 2.65062 11.242 2.29937 11.5939C1.9475 11.9452 1.75 12.422 1.75 12.9195V17.2945C1.75 17.792 1.9475 18.2689 2.29937 18.6202C2.65062 18.972 3.1275 19.1695 3.625 19.1695H8C8.4975 19.1695 8.97438 18.972 9.32563 18.6202C9.6775 18.2689 9.875 17.792 9.875 17.2945V12.9195ZM19.25 12.9195C19.25 12.422 19.0525 11.9452 18.7006 11.5939C18.3494 11.242 17.8725 11.0445 17.375 11.0445C16.1337 11.0445 14.2413 11.0445 13 11.0445C12.5025 11.0445 12.0256 11.242 11.6744 11.5939C11.3225 11.9452 11.125 12.422 11.125 12.9195V17.2945C11.125 17.792 11.3225 18.2689 11.6744 18.6202C12.0256 18.972 12.5025 19.1695 13 19.1695H17.375C17.8725 19.1695 18.3494 18.972 18.7006 18.6202C19.0525 18.2689 19.25 17.792 19.25 17.2945V12.9195ZM16.5131 9.66516L19.1206 7.05766C19.8525 6.32578 19.8525 5.13828 19.1206 4.4064L16.5131 1.79891C15.7813 1.06703 14.5937 1.06703 13.8619 1.79891L11.2544 4.4064C10.5225 5.13828 10.5225 6.32578 11.2544 7.05766L13.8619 9.66516C14.5937 10.397 15.7813 10.397 16.5131 9.66516ZM9.875 3.54453C9.875 3.04703 9.6775 2.57015 9.32563 2.2189C8.97438 1.86703 8.4975 1.66953 8 1.66953C6.75875 1.66953 4.86625 1.66953 3.625 1.66953C3.1275 1.66953 2.65062 1.86703 2.29937 2.2189C1.9475 2.57015 1.75 3.04703 1.75 3.54453V7.91953C1.75 8.41703 1.9475 8.89391 2.29937 9.24516C2.65062 9.59703 3.1275 9.79453 3.625 9.79453H8C8.4975 9.79453 8.97438 9.59703 9.32563 9.24516C9.6775 8.89391 9.875 8.41703 9.875 7.91953V3.54453Z" fill="currentColor"/>
                                </svg>
                                <span class="category-menu-toggle-btn-text">
                                    {{ translate('categories')}}
                                </span>
                            </a>
                        </li>
                    </ul> -->

                    <ul class="navbar-nav mega-nav1 pr-md-2 pl-md-2 d-block d-xl-none w-100 justify-content-between"><!--mobile-->
                        <li class="nav-item dropdown d-md-none">
                            <a class="nav-link dropdown-toggle {{Session::get('direction') === "rtl" ? 'pr-0' : 'pl-0'}}"
                               href="javascript:void()" data-toggle="dropdown">
                                <i class="czi-menu align-middle mt-n1 {{Session::get('direction') === "rtl" ? 'ml-2' : 'mr-2'}}"></i>
                                <span
                                    style="margin-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}: 20px;">{{ translate('categories')}}</span>
                            </a>
                            <ul class="dropdown-menu __dropdown-menu-2"
                                style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                                @foreach($categories as $category)
                                    <li class="dropdown">

                                        <a <?php if ($category->childes->count() > 0) echo ""?>
                                        href="{{route('products',['id'=> $category['id'],'data_from'=>'category','page'=>1])}}">
                                            <span>{{$category['name']}}</span>

                                        </a>
                                        @if ($category->childes->count() > 0)
                                            <a  data-toggle='dropdown' class='__ml-50px'>
                                                <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}} __inline-16"></i>
                                            </a>
                                        @endif

                                        @if($category->childes->count()>0)
                                            <ul class="dropdown-menu"
                                                style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                                                @foreach($category['childes'] as $subCategory)
                                                    <li class="dropdown">
                                                        <a  href="{{route('products',['id'=> $subCategory['id'],'data_from'=>'category','page'=>1])}}">
                                                            <span>{{$subCategory['name']}}</span>
                                                        </a>

                                                        @if($subCategory->childes->count()>0)
                                                        <a style="font-family:  sans-serif !important;font-size: 1rem;
                                                            font-weight: 300;line-height: 1.5;margin-left:50px;" data-toggle='dropdown'>
                                                                <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}} __inline-16"></i>
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                @foreach($subCategory['childes'] as $subSubCategory)
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                           href="{{route('products',['id'=> $subSubCategory['id'],'data_from'=>'category','page'=>1])}}">{{$subSubCategory['name']}}</a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    </ul>


                    <!-- Primary menu-->
                    <ul class="navbar-nav w-100 justify-content-between"  style="{{Session::get('direction') === "rtl" ? 'padding-right: 0px' : ''}}">
                        <li class="nav-item dropdown {{request()->is('/')?'active':''}}">
                            <a class="nav-link" href="{{route('home')}}">{{ translate('home')}}</a>
                        </li>

                    <!-- megamenu -->
                    @foreach($categories as $category)
                    <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" id="navbarDropdown" role="button">{{$category['name']}}</a>

                        @if($category['name'] == 'Discover')
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-4">
                                    <div class="d-flex justify-content-between p-4">
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between p-4">
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                    </div>
                                </li>
                                <li class="col-md-3">
                                    <ul style="border-left: 1px solid #ccc;">
                                        @foreach($category['childes'] as $subCategory)
                                        <h6 class="list-header">{{$subCategory['name']}}</h6>
                                        @foreach($subCategory['childes'] as $subSubCategory)
                                        <li>
                                            <a href="#">{{$subSubCategory['name']}}</a>
                                        </li>
                                        @endforeach
                                        @endforeach
                                    </ul>
                                </li>
                                    <li class="col-md-5">
                                        <div class="menu-banner p-4 d-flex justify-content-between">
                                            <img src="{{ asset('storage/app/public/banner/2024-03-27-66040571e1d6a.webp') }}" class="dis-img">
                                            <img src="{{ asset('storage/app/public/banner/2024-03-21-65fbe975df2d1.webp') }}" class="dis-img">
                                        </div>
                                    </li>
                                </div>
                        </ul>
                        @else
                        @if($category['name'] == 'Indowestern')
                        @else
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                @foreach($category['childes'] as $subCategory)
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">{{$subCategory['name']}}</h6>
                                        @foreach($subCategory['childes'] as $subSubCategory)
                                        <li>
                                            @if($subCategory['name'] == 'More')
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">
                                            @endif
                                            @if($subCategory['name'] == 'Alternates')
                                            <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">
                                            @endif
                                            @if($subCategory['name'] == 'Accessories')
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">
                                            @endif
                                            @if($subCategory['name'] == 'Trending')
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">
                                            @endif
                                            <a href="{{route('products',['id'=> $subSubCategory['id'],'data_from'=>'category','page'=>1])}}">{{$subSubCategory['name']}}</a>
                                        </li>
                                        @endforeach
                                        
                                    </ul>
                                </li>
                                @endforeach
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                        @endif
                        @endif
                    </li>
                    @endforeach
                   

                    <!-- megamenu -->
                    <!-- <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" id="navbarDropdown" role="button">Saree</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Fabric</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">More</h6>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Blouse</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Petticoat</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Handbag</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>


                    <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="{{route('home')}}" id="navbarDropdown" role="button">Salwar Kameez</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Fabric</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Alternates</h6>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg"> Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg"> Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg"> Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg"> Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>



                        <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="{{route('home')}}" id="navbarDropdown" role="button">Men</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Fabric</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Accessories</h6>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Mens Accessories</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Turban / Pagri</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Dupattas</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Kantha</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Kilangi</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>



                        <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="{{route('home')}}" id="navbarDropdown" role="button">Kids</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Fabric</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Accessories</h6>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Mens Accessories</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Turban / Pagri</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Dupattas</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Kantha</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Kilangi</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>


                        <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="{{route('home')}}" id="navbarDropdown" role="button">Discover</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-4">
                                    <div class="d-flex justify-content-between p-4">
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between p-4">
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                        <div class="text-center">
                                            <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="d-block m-auto rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                        <a href="#" class="mt-3">Arrived this Week</a>
                                        </div>
                                    </div>
                                </li>
                                <li class="col-md-3">
                                    <ul style="border-left: 1px solid #ccc;">
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="col-md-5">
                                    <div class="menu-banner p-4 d-flex justify-content-between">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="dis-img">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="dis-img">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>


                        <li class="nav-item dropdown ">
                            <a class="nav-link" href="{{route('home')}}">Indowestern</a>
                        </li> -->

<!--                         @if(\App\Model\BusinessSetting::where(['type'=>'product_brand'])->first()->value)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#"
                               data-toggle="dropdown">{{ translate('brand') }}</a>
                            <ul class="dropdown-menu __dropdown-menu-sizing dropdown-menu-{{Session::get('direction') === "rtl" ? 'right' : 'left'}} scroll-bar"
                                style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                                @foreach(\App\CPU\BrandManager::get_active_brands() as $brand)
                                    <li class="__inline-17">
                                        <div>
                                            <a class="dropdown-item"
                                               href="{{route('products',['id'=> $brand['id'],'data_from'=>'brand','page'=>1])}}">
                                                {{$brand['name']}}
                                            </a>
                                        </div>
                                        <div class="align-baseline">
                                            @if($brand['brand_products_count'] > 0 )
                                                <span class="count-value px-2">( {{ $brand['brand_products_count'] }} )</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                                <li class="__inline-17">
                                    <div>
                                        <a class="dropdown-item" href="{{route('brands')}}"
                                        style="color: {{$web_config['primary_color']}} !important;">
                                            {{ translate('view_more') }}
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        @endif -->


                        <!-- <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="{{route('home')}}" id="navbarDropdown" role="button">Jewelry</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Style</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Work</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Trending</h6>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Chokers</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Chandbalis</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Jhumkas</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="menu-shortImg">Ear Cuffs</a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="menu-shortImg">Bracelets</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>
 -->
                   <!-- megamenu -->
                   <!--  <li class="nav-item dropdown position-static sf-mega-menu">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" id="navbarDropdown" role="button">Women</a>
                        <ul class="dropdown-menu megamenu">
                            <div class="row">
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">New Arrivals</a>
                                        </li>
                                        <li>
                                            <a href="#">Bestsellers</a>
                                        </li>
                                        <li>
                                            <a href="#">Ready to Ship</a>
                                        </li>
                                        <li>
                                            <a href="#">Sale</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Occasion</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Fabric</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-2">
                                    <ul>
                                        <h6 class="list-header">Featured</h6>
                                        <li>
                                            <a href="#">Wedding Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Party Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Bridal Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Festive Wear</a>
                                        </li>
                                        <li>
                                            <a href="#">Casual Wear</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <div class="menu-banner p-4">
                                        <img src="storage/app/public/banner/2024-03-27-66040571e1d6a.webp" class="img-fluid">
                                        <img src="storage/app/public/banner/2024-03-21-65fbe975df2d1.webp" class="img-fluid mt-4">
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li> -->











                       <!--  @php($discount_product = App\Model\Product::with(['reviews'])->active()->where('discount', '!=', 0)->count())
                        @if ($discount_product>0)
                            <li class="nav-item dropdown {{request()->is('/')?'active':''}}">
                                <a class="nav-link text-capitalize" href="{{route('products',['data_from'=>'discounted','page'=>1])}}">{{ translate('discounted_products')}}</a>
                            </li>
                        @endif

                        @php($business_mode=\App\CPU\Helpers::get_business_settings('business_mode'))
                        @if ($business_mode == 'multi')
                            <li class="nav-item dropdown {{request()->is('/')?'active':''}}">
                                <a class="nav-link text-capitalize" href="{{route('sellers')}}">{{ translate('all_sellers')}}</a>
                            </li>
                        @endif

                        @if(auth('customer')->check())
                            <li class="nav-item d-md-none">
                                <a href="{{route('user-account')}}" class="nav-link text-capitalize">
                                    {{translate('user_profile')}}
                                </a>
                            </li>
                            <li class="nav-item d-md-none">
                                <a href="{{route('wishlists')}}" class="nav-link">
                                    {{translate('Wishlist')}}
                                </a>
                            </li>
                        @else
                            <li class="nav-item d-md-none">
                                <a class="dropdown-item pl-2" href="{{route('customer.auth.login')}}">
                                    <i class="fa fa-sign-in {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}"></i> {{translate('sign_in')}}
                                </a>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li class="nav-item d-md-none">
                                <a class="dropdown-item pl-2" href="{{route('customer.auth.sign-up')}}">
                                    <i class="fa fa-user-circle {{Session::get('direction') === "rtl" ? 'mr-2' : 'mr-2'}}"></i>{{translate('sign_up')}}
                                </a>
                            </li>
                        @endif

                        @if ($business_mode == 'multi')
                            @php($seller_registration=\App\Model\BusinessSetting::where(['type'=>'seller_registration'])->first()->value)
                            @if($seller_registration)
                                <li class="nav-item">
                                    <div class="dropdown">
                                        <button class="btn dropdown-toggle text-white text-max-md-dark text-capitalize" type="button" id="dropdownMenuButton"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                style="padding-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}: .5rem">
                                            {{ translate('seller_zone')}}
                                        </button>
                                        <div class="dropdown-menu __dropdown-menu-3 __min-w-165px" aria-labelledby="dropdownMenuButton"
                                            style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};">
                                            <a class="dropdown-item" href="{{route('shop.apply')}}">
                                                {{ translate('become_a_seller')}}
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="{{route('seller.auth.login')}}">
                                                {{ translate('seller_login')}}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        @endif -->
                    </ul>
                    @if(auth('customer')->check())
                        <div class="logout-btn mt-auto d-md-none">
                            <hr>
                            <a href="{{route('customer.auth.logout')}}" class="nav-link">
                                <strong class="text-base">{{translate('logout')}}</strong>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="megamenu-wrap">
            <div class="container">
                <div class="category-menu-wrap">
                    <ul class="category-menu">
                        @foreach ($categories as $key=>$category)
                            <li>
                                <a href="{{route('products',['id'=> $category['id'],'data_from'=>'category','page'=>1])}}">{{$category->name}}</a>
                                @if ($category->childes->count() > 0)
                                    <div class="mega_menu z-2">
                                        @foreach ($category->childes as $key=>$sub_category)
                                            <div class="mega_menu_inner">
                                                <h6><a href="{{route('products',['id'=> $sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_category->name}}</a></h6>
                                                @if ($sub_category->childes->count() >0)
                                                    @foreach ($sub_category->childes as $sub_sub_category)
                                                        <div><a href="{{route('products',['id'=> $sub_sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_sub_category->name}}</a></div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </li>
                        @endforeach
                        <li class="text-center"><a href="{{route('categories')}}" class="text-primary font-weight-bold justify-content-center">View All</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
@push('script')
    <script>
        function myFunction() {
            $('#anouncement').slideUp(300);
        }
        $(".category-menu").find(".mega_menu").parents("li").addClass("has-sub-item").find("> a").append("<i class='czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}'></i>");

        $('.category-menu-toggle-btn').on('click', function() {
            $('.megamenu-wrap').toggleClass('show')
        });

        $('.navbar-tool-icon-box').on('click', function() {
            $('.megamenu-wrap').removeClass('show')
        })

        // mega menu will remove when window reload
        $(window).on('scroll', function() {
            $('.megamenu-wrap').removeClass('show')
        });



    </script>

    <script>
        $('.close-search-form-mobile').on('click', function(){
            $('.search-form-mobile').removeClass('active')
        })
        $('.open-search-form-mobile').on('click', function(){
            $('.search-form-mobile').addClass('active')
        })
    </script>
@endpush
