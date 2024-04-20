<!-- header start -->
<style>
.lngg {
    position: relative; /* Change from absolute to relative positioning */
    bottom: auto; /* Remove bottom positioning */
    left: auto; /* Remove left positioning */
    display: inline-block; /* Ensure it stays inline */
    margin-left: 10px; /* Adjust margin as needed */
}


</style>

<script>
    $(function(){
    $('.selectpicker').selectpicker();
});
  </script>



<header class="header-2 green-gradient" style="background-color: #222">
    <div class="mobile-fix-option"></div>
    <div class="top-header top-header-dark">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact">
                        <ul>
                            <li>@lang('public.welcome')</li>
                            <li><i class="fa fa-phone" aria-hidden="true"></i>@lang('public.call_us'): 123 - 456 - 7890</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 text-end">
                    <ul class="header-dropdown">
                        <li class="mobile-wishlist"><a href="{{ route('wishlist') }}"><i class="fa fa-heart" aria-hidden="true"></i>@lang('public.wishlist')</a></li>
                        <a href="{{ route('trackOrder') }}"><li><i class="fa fa-truck" aria-hidden="true"></i>Track Order</li></a>
                        <div class="lngg">
                            <select onChange="top.location.href=this.options[this.selectedIndex].value;" class="selectpicker" data-width="fit">
                                @if(app()->getLocale() == 'en')
                                    <option value="{{ route('set.language', ['lang' => 'en']) }}" selected data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                                    <option value="{{ route('set.language', ['lang' => 'arab']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                                @else
                                    <option value="{{ route('set.language', ['lang' => 'en']) }}" data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                                    <option value="{{ route('set.language', ['lang' => 'arab']) }}" selected data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                                @endif
                            </select>
                        </div>
                        @if (Route::has('login'))
                        @auth()
                        <li class="onhover-dropdown mobile-account"> <i class="fa fa-user" aria-hidden="true"></i> {{ Str::limit(auth()->user()->name,8) }}</li>
                        @else
                        <li class="onhover-dropdown mobile-account"> <i class="fa fa-user" aria-hidden="true"></i> <a href="{{ route('login') }}">@lang('public.sign_in')</a></li>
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
                                            <i class="fa fa-angle-left pe-2" aria-hidden="true"></i> @lang('public.back')
                                        </div>
                                    </a>
                                    <!-- Vertical Menu -->
                                    @php
                                        $categories = DB::table('categories')->get();
                                    @endphp

                                    <ul @if(count($categories) > 0)id="sub-menu"@endif class="sm pixelstrap sm-vertical">
                                        @foreach($categories as $category)
                                            <li>
                                                @if (app()->getLocale() == 'arab')
                                                <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name_arabic }}</a>
                                                @else
                                                <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name }}</a>
                                                @endif
                                                @php
                                                    $sub_cat = DB::table('parent_sub_categories')->where('parent_category_id', $category->id)->get();
                                                @endphp
                                                @if(count($sub_cat) > 0)
                                                    <ul>
                                                        @foreach($sub_cat as $each_cat)
                                                        @if (app()->getLocale() == 'arab')
                                                        <li><a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">{{ $each_cat->sub_cat_name_arabic }}</a></li>
                                                        @else
                                                        <li><a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">{{ $each_cat->sub_cat_name }}</a></li>
                                                        @endif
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
                                alt="">
                        </a>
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
                                                                        placeholder="@lang('public.search_product')">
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
                                {{-- <li class="onhover-div mobile-setting">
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
                                </li> --}}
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
                                <div class="mobile-back text-end">@lang('public.back')<i class="fa fa-angle-right ps-2"
                                        aria-hidden="true"></i></div>
                            </li>
                            <li><a href="{{ route('home') }}" style="color: white">@lang('public.home')</a></li>
                                <li class="mega" id="hover-cls">
                                    <a href="{{ route('front.shop') }}" style="color: white">@lang('public.shop')</a>
                                </li>
                                <li>
                                    <a href="{{route('seller.create')}}" style="color: white">@lang('public.become_seller')</a>
                                </li>
                                <li>
                                    <a href="{{ route('all.vendors') }}" style="color: white">@lang('public.all_suppliers')</a>
                                </li>
                                <li><a href="{{ route('front.rfq.create') }}" style="color: white">@lang('public.rfq')</a>
                                </li>
                                <li class="mega" id="hover-cls">
                                    <a href="javascript:void(0)" style="color: white">@lang('public.trade_assurance')</a>
                                    <ul class="mega-menu full-mega-menu">
                                        <li>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-5"> <!-- Adjusted to col-md-5 -->
                                                        <div class="animated-tab-content" style="height: 240px;">
                                                            <div data-name="Trade Assurance" class="tab-content">
                                                                <div class="animated-tab-content-children" data-tnh-auto-exp="Trade Assurance-children">
                                                                    <div class="ta-content">
                                                                        <div class="info">
                                                                            <div class="img">
                                                                                <img src="https://s.alicdn.com/@img/imgextra/i2/O1CN01d18R1Z1H1GuiHHzpS_!!6000000000697-55-tps-212-32.svg" alt="" loading="lazy">
                                                                            </div>
                                                                            @if (app()->getLocale() == 'arab')
                                                                            <h3>@lang('public.trade_assurance_info')</h3>
                                                                            @else
                                                                            <h3>@lang('public.trade_assurance_info')</h3>
                                                                            @endif
                                                                            {{-- <a target="_blank" href="https://tradeassurance.alibaba.com/?tracelog=PC_header_landingpage" class="tnh-button undefined">Learn more</a> --}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7"> <!-- Adjusted to col-md-7 -->
                                                        <div class="animated-tab-content" style="height: 240px;">
                                                            <div data-name="Trade Assurance" class="tab-content">
                                                                <div class="animated-tab-content-children" data-tnh-auto-exp="Trade Assurance-children">
                                                                    <div class="ta-content">
                                                                        <div class="cards">
                                                                            <div class="row">
                                                                                <?php
                                                                                    $tradeAssurances = DB::table('trade_assurances')->get();
                                                                                ?>
                                                                                @foreach($tradeAssurances as $tradeAssurance)
                                                                                    <div class="col-md-6 mb-3"> <!-- Added mb-3 class for margin bottom -->
                                                                                        <a href="{{ route('front.trade_assurance.content', encrypt($tradeAssurance->id)) }}" target="_blank" class="ta-card" data-tnhkey="{{ $tradeAssurance->tradeAssuranceCategory_title }}">
                                                                                            <img src="{{ $tradeAssurance->tradeAssuranceCategory_image }}" class="img" alt="" loading="lazy" style="width: 55px; height: 55px;">
                                                                                            <div class="text" style="font-size: 14px;">
                                                                                                @if (app()->getLocale() == 'arab')
                                                                                                <h3 style="font-size: 14px;">{{ $tradeAssurance->tradeAssuranceCategory_arabic_title }}</h3>
                                                                                                @else
                                                                                                <h3 style="font-size: 14px;">{{ $tradeAssurance->tradeAssuranceCategory_title }}</h3>
                                                                                                @endif
                                                                                                <svg class="tnh-icon" aria-hidden="true" style="width: 12px; height: 12px;">
                                                                                                    <use xlink:href="#icon-right-arrow"></use>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </a>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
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



