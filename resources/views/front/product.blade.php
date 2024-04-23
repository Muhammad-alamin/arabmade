@extends('front.layouts.master')
@section('content')

<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.shop')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('public.shop')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->


<!-- section start -->
<section class="section-b-space ratio_asos">
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-sm-3 collection-filter">
                    <!-- side-bar colleps block stat -->
                    <div class="collection-filter-block">
                        <!-- brand filter start -->
                        <div class="collection-mobile-back"><span class="filter-back"><i class="fa fa-angle-left"
                                    aria-hidden="true"></i> @lang('public.back')</span></div>
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.category')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <ul class="list-nav-arrow">
                                    @php $limit = 8; @endphp
                                    @foreach($categories->take($limit) as $category)
                                        <li style="padding: 10px;">
                                            @if (app()->getLocale() == 'arab')
                                            <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}" style="font-size: medium; color: grey;">
                                                {{ $category->category_name_arabic }}
                                            </a>
                                            @else
                                            <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}" style="font-size: medium; color: grey;">
                                                {{ $category->category_name }}
                                            </a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>

                                <div>
                                    <div class="collapse" id="moreMenu">
                                        <ul class="list-nav-arrow">
                                            @foreach($categories->slice($limit) as $category)
                                                <li style="padding: 10px;">
                                                    @if (app()->getLocale() == 'arab')
                                                    <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}" style="font-size: medium; color: grey;">
                                                        {{ $category->category_name_arabic }}
                                                    </a>
                                                    @else
                                                    <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}" style="font-size: medium; color: grey;">
                                                        {{ $category->category_name }}
                                                    </a>
                                                    @endif

                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <a class="link-see-more mt-5" data-bs-toggle="collapse" href="#moreMenu" role="button" aria-expanded="false" aria-controls="moreMenu" style="font-size: medium; color: orange;">@lang('public.see_more')</a>
                                </div>
                            </div>
                        </div>
                        <!-- color filter start here -->
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.price_range')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="box-slider-range">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <form class="price-range" action="{{ route('front.shop') }}" method="GET">
                                                <div class="input-group flex">
                                                    <input type="text" name="min_price" class="form-control min_price" placeholder="@lang('public.min')">
                                                    <input type="text" name="max_price" class="form-control max_price" placeholder="@lang('public.max')">
                                                    <button type="submit" class="btn btn-primary btn-rounded">@lang('public.go')</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- size filter start here -->
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">@lang('public.filter_by_company')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter">
                                    <form action="{{ route('front.shop') }}" method="GET" enctype="multipart/form-data">
                                        <div class="widget widget-collapsible">
                                            <div class="widget-body">
                                                <span>@lang('public.filter'): </span>
                                                <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px">@lang('public.filter')</button>
                                            </div>
                                            <br>
                                            <ul class="list-checkbox">
                                                @foreach($brand as $eachbrand)
                                                @php
                                                $checked = [];
                                                if (isset($_GET['brandFilter']))
                                                {
                                                $checked = $_GET['brandFilter'];
                                                }
                                                @endphp
                                                    @if (app()->getLocale() == 'arab')
                                                    <li style="margin-bottom: 5px;">
                                                        <label class="cb-container" style="color: grey;">
                                                            <input type="checkbox" name="brandFilter[]" value="{{$eachbrand->id}}" @if(in_array($eachbrand->id,$checked)) checked @endif >
                                                            <span class="text-small" style="margin-left: 5px;">{{$eachbrand->company_name_arabic}}</span><span class="checkmark"></span>
                                                        </label>
                                                    </li>
                                                    @else
                                                    <li style="margin-bottom: 5px;">
                                                        <label class="cb-container" style="color: grey;">
                                                            <input type="checkbox" name="brandFilter[]" value="{{$eachbrand->id}}" @if(in_array($eachbrand->id,$checked)) checked @endif >
                                                            <span class="text-small" style="margin-left: 5px;">{{$eachbrand->name}}</span><span class="checkmark"></span>
                                                        </label>
                                                    </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Country filter start here -->
                        <?php
                            $countries = DB::table('countries')->get();
                        ?>
                        <!-- Country filter start here -->
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">@lang('public.filter_by_country')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter" style="max-height: 200px; overflow-y: auto;">
                                    <form action="{{ route('front.shop') }}" method="GET" enctype="multipart/form-data">
                                        <div class="widget widget-collapsible">
                                            <div class="widget-body">
                                                <span>@lang('public.filter'): </span>
                                                <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px">@lang('public.filter')</button>
                                            </div>
                                            <br>
                                            <ul class="list-checkbox">
                                                @foreach($countries as $country)
                                                @php
                                                $checked = [];
                                                if (isset($_GET['countryFilter']))
                                                {
                                                $checked = $_GET['countryFilter'];
                                                }
                                                @endphp
                                                <li style="margin-bottom: 5px; display: block;">
                                                    <label class="cb-container" style="color: grey;">
                                                        <input type="checkbox" name="countryFilter[]" value="{{ $country->name }}" @if(in_array($country->name, $checked)) checked @endif >
                                                        <span class="text-small" style="margin-left: 5px;">{{ $country->name }}</span><span class="checkmark"></span>
                                                    </label>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Country filter end here -->

                        <!-- Country filter end here -->

                    </div>
                    <!-- silde-bar colleps block end here -->

                    <!-- side-bar banner start here -->
                    <div class="collection-sidebar-banner">
                        <a href="#"><img src="../assets/images/side-banner.png" class="img-fluid blur-up lazyload"
                                alt=""></a>
                    </div>
                    <!-- side-bar banner end here -->
                </div>
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="collection-product-wrapper">
                                    <div class="product-top-filter">
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="filter-main-btn"><span
                                                        class="filter-btn btn btn-theme"><i class="fa fa-filter"
                                                            aria-hidden="true"></i> @lang('public.filter')</span></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="product-filter-content">
                                                    <div class="search-count">
                                                        <h5>@lang('public.showing_products', ['start' => $products->firstItem(), 'end' => $products->lastItem(), 'total' => $products->total()])</h5>
                                                    </div>
                                                    <div class="collection-view">
                                                        <ul>
                                                            <li><i class="fa fa-th grid-layout-view"></i></li>
                                                            <li><i class="fa fa-list-ul list-layout-view"></i></li>
                                                        </ul>
                                                    </div>
                                                    <div class="collection-grid-view">
                                                        {{-- <ul>
                                                            <li><img src="../assets/images/icon/2.png" alt=""
                                                                    class="product-2-layout-view"></li>
                                                            <li><img src="../assets/images/icon/3.png" alt=""
                                                                    class="product-3-layout-view"></li>
                                                            <li><img src="../assets/images/icon/4.png" alt=""
                                                                    class="product-4-layout-view"></li>
                                                            <li><img src="../assets/images/icon/6.png" alt=""
                                                                    class="product-6-layout-view"></li>
                                                        </ul> --}}
                                                    </div>
                                                    <div class="product-page-filter">
                                                        <div class="d-inline-block">
                                                            <div class="dropdown dropdown-sort border-1-right">
                                                                <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="margin-top: 10px;">@lang('public.sorting_items')</button>
                                                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                                                                    <a class="dropdown-item @if(!isset($_GET['sort']) || $_GET['sort'] == 'popularity') active @endif" href="{{ route('front.shop', ['sort' => 'popularity']) }}">@lang('public.popular_products')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'latest') active @endif" href="{{ route('front.shop', ['sort' => 'latest']) }}">@lang('public.latest_products')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') active @endif" href="{{ route('front.shop', ['sort' => 'price_asc']) }}">@lang('public.sort_by_price_low_to_high')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') active @endif" href="{{ route('front.shop', ['sort' => 'price_desc']) }}">@lang('public.sort_by_price_high_to_low')</a>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-wrapper-grid">
                                        <div class="row margin-res">
                                            @foreach ($products as $product)
                                            <div class="col-xl-3 col-6 col-grid-box">
                                                <div class="product-box">
                                                    <div class="img-wrapper">
                                                        <div class="front">
                                                            <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                                                    class="img-fluid blur-up lazyload bg-img"
                                                                    alt=""></a>
                                                        </div>
                                                        <div class="back">
                                                            <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                                                    class="img-fluid blur-up lazyload bg-img"
                                                                    alt=""></a>
                                                        </div>
                                                        @if(\Illuminate\Support\Facades\Auth::check())
                                                        @php($countWishlist = \App\Models\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id ])->count())
                                                        <div class="cart-info cart-wrap">
                                                            <a
                                                                href="javascript:void(0)" title="@lang('public.add_to_wishlist')" data-pro_id="{{$product->id}}" class="updateWishlist">
                                                                <i class=" @if($countWishlist > 0) fa-solid fa-heart @else fa-regular fa-heart @endif ">
                                                                </i>
                                                            </a>
                                                        </div>
                                                        @else
                                                        <div class="cart-info cart-wrap">
                                                            <a
                                                                href="javascript:void(0)" class="userLogin" title="@lang('public.add_to_wishlist')">
                                                                <i class="fa-regular fa-heart"></i>
                                                            </a>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    <div class="product-detail">
                                                        <div>
                                                            @if(App\Models\Rating::where('rating_approval','=', 'Approved')
                                                                ->where('product_id',$product->id)->sum('rating'))
                                                                <?php
                                                                $relatedRatingSum = App\Models\Rating::where('rating_approval','=', 'Approved')
                                                                    ->where('product_id',$product->id)->sum('rating');
                                                                $relatedRatingCount = App\Models\Rating::where('rating_approval','=', 'Approved')
                                                                    ->where('product_id',$product->id)->count();

                                                                if ($relatedRatingCount>0){
                                                                    $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                                                    $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                                                                }else{
                                                                    $relatedAvarageStarRating = 0;
                                                                    $relatedAvarageRating = 0;
                                                                }
                                                                ?>
                                                            <div class="rating">

                                                                @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                                                    <i class="fa fa-star" style="color: darkorange; font-size: 10px;"></i>
                                                                @endfor

                                                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                                                    <i class="fa fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                                                @endfor

                                                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                                                            </div>
                                                            @else
                                                            <br>
                                                            <div>
                                                                <span href="#" class="rating-reviews">@lang('public.no_review')</span>
                                                            </div>
                                                            @endif
                                                            <a href="product-page(no-sidebar).html">
                                                                @if (app()->getLocale() == 'arab')
                                                                <h6>{{$product->product_name_arabic}}</h6>
                                                                @else
                                                                <h6>{{$product->product_name}}</h6>
                                                                @endif
                                                            </a>
                                                            <p>{!! \Illuminate\Support\Str::limit(strip_tags($product->product_description), 1500) !!}</p>
                                                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="product-pagination">
                                        <div class="theme-paggination-block">
                                            <div class="row">
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <nav aria-label="Page navigation">
                                                        <ul class="pagination">
                                                            <!-- Previous Page Link -->
                                                            @if ($products->previousPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}" aria-label="@lang('public.previous')">&laquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&laquo;</a></li>
                                                            @endif

                                                            <!-- Pagination Elements -->
                                                            @for ($i = 1; $i <= $products->lastPage(); $i++)
                                                                <li class="page-item {{ $products->currentPage() === $i ? 'active' : '' }}"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                                                            @endfor

                                                            <!-- Next Page Link -->
                                                            @if ($products->nextPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}" aria-label="@lang('public.next')">&raquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&raquo;</a></li>
                                                            @endif
                                                        </ul>
                                                    </nav>
                                                </div>
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <div class="product-search-count-bottom">
                                                        <h5>@lang('public.showing_products', ['start' => $products->firstItem(), 'end' => $products->lastItem(), 'total' => $products->total()])</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- section End -->


@endsection
