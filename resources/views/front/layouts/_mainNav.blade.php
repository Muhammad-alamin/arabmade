

<!-- header start -->
<header class="header-2 green-gradient" style="background-color: #222">
    <div class="mobile-fix-option"></div>
    <div class="top-header top-header-dark">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact">
                        <ul>
                            <li>Welcome to Our store Arab made</li>
                            <li><i class="fa fa-phone" aria-hidden="true"></i>Call Us: 123 - 456 - 7890</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 text-end">
                    <ul class="header-dropdown">
                        <li class="mobile-wishlist"><a href="{{route('wishlist')}}"><i class="fa fa-heart" aria-hidden="true"></i>
                                wishlist</a></li>
                                @if (Route::has('login'))
                                @auth()
                                    <li class="onhover-dropdown mobile-account"> <i class="fa fa-user" aria-hidden="true"></i>
                                        {{ Str::limit(auth()->user()->name,8) }}
                                    </li>
                                @else
                                    <li class="onhover-dropdown mobile-account"> <i class="fa fa-user" aria-hidden="true"></i>
                                        <a href="{{ route('login') }}">Sign In</a>
                                    </li>
                                @endauth
                            @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="main-menu border-section border-top-0">
                    <div class="menu-left">
                        <div class="navbar">
                            <a href="javascript:void(0)" onclick="openNav()">
                                <i class="fa fa-bars sidebar-bar" aria-hidden="true" style="color: white"></i>
                            </a>
                            <div id="mySidenav" class="sidenav">
                                <a href="javascript:void(0)" class="sidebar-overlay" onclick="closeNav()"></a>
                                <nav>
                                    <a href="javascript:void(0)" onclick="closeNav()">
                                        <div class="sidebar-back text-start">
                                            <i class="fa fa-angle-left pe-2" aria-hidden="true"></i> Back
                                        </div>
                                    </a>
                                    <!-- Vertical Menu -->
                                    @php
                                        $categories = DB::table('categories')->get();
                                    @endphp

                                    <ul @if(count($categories) > 0)id="sub-menu"@endif class="sm pixelstrap sm-vertical">
                                        @foreach($categories as $category)
                                            <li>
                                                <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name }}</a>
                                                @php
                                                    $sub_cat = DB::table('parent_sub_categories')->where('parent_category_id', $category->id)->get();
                                                @endphp
                                                @if(count($sub_cat) > 0)
                                                    <ul>
                                                        @foreach($sub_cat as $each_cat)
                                                            <li><a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">{{ $each_cat->sub_cat_name }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="brand-logo layout2-logo">
                        <a href="#"><img src="{{ asset('front/assets/images/icon/logo/f8.png') }}" class="img-fluid blur-up lazyload"
                                alt=""></a>
                    </div>
                    <div class="menu-right pull-right">
                        <div class="icon-nav">
                            <ul>
                                @if (request()->routeIs('home'))

                                @else
                                <li class="onhover-div mobile-search">
                                    <div><img src="{{ asset('front/assets/images/icon/search.png') }}" onclick="openSearch()"
                                            class="img-fluid blur-up lazyload" alt="">
                                            <i class="ti-search" onclick="openSearch()"></i>
                                    </div>
                                    <div id="search-overlay" class="search-overlay">
                                        <div>
                                            <span class="closebtn" onclick="closeSearch()"
                                                title="Close Overlay">×</span>
                                            <div class="overlay-content">
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-xl-12">
                                                            <form>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control"
                                                                        id="exampleInputPassword1"
                                                                        placeholder="Search a Product">
                                                                </div>
                                                                <button type="submit" class="btn btn-primary"><i
                                                                        class="fa fa-search"></i></button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                <li class="onhover-div mobile-setting">
                                    <div ><img src="{{ asset('front/assets/images/icon/setting.png') }}"
                                            class="img-fluid blur-up lazyload" alt="" style="background-color: white">
                                        <i class="ti-settings" style="background-color: white"></i>
                                    </div>
                                    <div class="show-div setting">
                                        <h6>language</h6>
                                        <ul>
                                            <li><a href="#">english</a> </li>
                                            <li><a href="#">french</a> </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row ">
            <div class="col-lg-12">
                <div class="main-nav-center">
                    <nav id="main-nav">
                        <div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
                        <ul id="main-menu" class="sm pixelstrap sm-horizontal">
                            <li>
                                <div class="mobile-back text-end">Back<i class="fa fa-angle-right ps-2"
                                        aria-hidden="true"></i></div>
                            </li>
                            <li><a href="{{ route('home') }}" style="color: white">Home</a></li>
                                <li class="mega" id="hover-cls">
                                    <a href="{{ route('front.shop') }}" style="color: white">Shop</a>
                                </li>
                                <li>
                                    <a href="{{route('seller.create')}}" style="color: white">Become an Seller</a>
                                </li>
                                <li>
                                    <a href="{{ route('all.vendors') }}" style="color: white">All Supliers</a>
                                </li>
                                <li><a href="{{ route('front.rfq.create') }}" style="color: white">RFQ</a>
                                </li>
                                <li class="mega" id="hover-cls">
                                    <a href="javascript:void(0)" style="color: white">Trade Assurance</a>
                                    <ul class="mega-menu full-mega-menu">
                                        <li>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="animated-tab-content">
                                                            <div data-name="Trade Assurance" class="tab-content">
                                                                <div class="animated-tab-content-children" data-tnh-auto-exp="Trade Assurance-children">
                                                                    <div class="ta-content">
                                                                        <div class="info" style="text-align: left;">
                                                                            <div class="img">
                                                                                <img src="https://s.alicdn.com/@img/imgextra/i2/O1CN01d18R1Z1H1GuiHHzpS_!!6000000000697-55-tps-212-32.svg" alt="" loading="lazy">
                                                                            </div>
                                                                            <h3>Enjoy protection from payment to delivery.</h3>
                                                                            <a target="_blank" href="https://tradeassurance.alibaba.com/?tracelog=PC_header_landingpage" class="tnh-button undefined">Learn more</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="col-md-3">
                                                            <div class="cards">
                                                                <a href="https://tradeassurance.alibaba.com/ta/Payment.htm?tracelog=PC_header_payment" target="_blank" class="ta-card" data-tnhkey="Safe &amp; easy payments">
                                                                    <img src="https://s.alicdn.com/@img/imgextra/i4/O1CN010KADAP2638vcOIcv4_!!6000000007605-55-tps-70-70.svg" class="img" alt="" loading="lazy">
                                                                    <div class="text">
                                                                        <h3>Safe &amp; easy payments</h3>
                                                                        <svg class="tnh-icon" aria-hidden="true">
                                                                            <use xlink:href="#icon-right-arrow"></use>
                                                                        </svg>
                                                                    </div>
                                                                </a>
                                                                <a href="https://tradeassurance.alibaba.com/ta/MoneyBackPolicy.htm?tracelog=PC_header_mb" target="_blank" class="ta-card" data-tnhkey="Money-back policy">
                                                                    <img src="https://s.alicdn.com/@img/imgextra/i3/O1CN01viHX2926YHrS5jYvf_!!6000000007673-55-tps-70-70.svg" class="img" alt="" loading="lazy">
                                                                    <div class="text">
                                                                        <h3>Money-back policy</h3>
                                                                        <svg class="tnh-icon" aria-hidden="true">
                                                                            <use xlink:href="#icon-right-arrow"></use>
                                                                        </svg>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="cards">
                                                                <a href="https://tradeassurance.alibaba.com/ta/ShippingAndLogistics.htm?tracelog=PC_header_shipping" target="_blank" class="ta-card" data-tnhkey="Shipping &amp; logistics services">
                                                                    <img src="https://s.alicdn.com/@img/imgextra/i2/O1CN01Zsnn5f28yyAQPbYyz_!!6000000008002-55-tps-70-70.svg" class="img" alt="" loading="lazy">
                                                                    <div class="text">
                                                                        <h3>Shipping &amp; logistics services</h3>
                                                                        <svg class="tnh-icon" aria-hidden="true">
                                                                            <use xlink:href="#icon-right-arrow"></use>
                                                                        </svg>
                                                                    </div>
                                                                </a>
                                                                <a href="https://tradeassurance.alibaba.com/ta/AfterSales.htm?tracelog=PC_header_Aftersales" target="_blank" class="ta-card" data-tnhkey="After-sales protections">
                                                                    <img src="https://s.alicdn.com/@img/imgextra/i4/O1CN01hoxDoj1HV2eSjAU58_!!6000000000762-55-tps-70-70.svg" class="img" alt="" loading="lazy">
                                                                    <div class="text">
                                                                        <h3>After-sales protections</h3>
                                                                        <svg class="tnh-icon" aria-hidden="true">
                                                                            <use xlink:href="#icon-right-arrow"></use>
                                                                        </svg>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>

                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end -->
