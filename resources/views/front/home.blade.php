@extends('front.layouts.master')
@section('content')
<style>

.search-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 99999; /* Increase z-index to ensure it's above other elements */
    bottom: 10px;
    top: 150px;
}

.tt-menu {
    position: absolute;
    z-index: 10000; /* Increase z-index to ensure it's above other elements */
    top: calc(100% + 10px); /* Adjust the position of the dropdown as necessary */
    left: 0;
    width: 100%;
    background-color: rgba(255, 255, 255, 0.95); /* Add semi-transparent background */
    display: none; /* Initially hide the dropdown */
    overflow: auto; /* Allow scrolling if necessary */
}

/* Adjust z-index for other elements to ensure they appear below the search box and dropdown menu */
.title1,
.container,
.section-b-space {
    position: relative;
    z-index: 1; /* Adjust as necessary to position them below the search box and dropdown menu */
}


    /* Hide scrollbar for all elements */
    ::-webkit-scrollbar {
        display: none; /* Safari and Chrome */
    }

    /* Hide scrollbar for Firefox */
    * {
        scrollbar-width: none;
    }

    .product-name {
    color: #666; /* Change this to the desired lighter color */
    font-size: 14px; /* Change this to the desired smaller font size */
}

</style>

<section class="p-0 small-slider" style="background-color: #222">
    <div class="slider-animate home-slider slick-initialized slick-slider">
        <div class="slick-list draggable">
            <div class="slick-track" style="opacity: 1; width: 1360px;">
                <div class="slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false" style="width: 1360px; position: relative; left: 0px; top: 0px; z-index: 999; opacity: 1;">
                    <div>
                        <div style="width: 100%; display: inline-block;">
                            <div class="home bg-size blur-up lazyloaded" style="background-image: url(&quot;../assets/images/vegetables/banner/16.jpg&quot;); background-size: cover; background-position: center center; display: block;">
                                <img src="../assets/images/vegetables/banner/16.jpg" alt="" class="bg-img blur-up lazyload" style="display: none;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col">
                                            <div class="slider-contain product-detail text-center">
                                                <div class="search-container">
                                                    <form class="form_search ajax-search the-basics" role="form">
                                                        <span class="twitter-typeahead" style="position: relative; display: inline-block;">
                                                            <input type="search" name="search" id="search" onfocus="this.value=''" placeholder="@lang('public.search_product')" class="nav-search nav-search-field typeahead tt-input" aria-expanded="true" autocomplete="off" spellcheck="false" dir="auto" style="position: relative; vertical-align: top; background-color: transparent;">
                                                            <pre aria-hidden="true" style="position: absolute; visibility: hidden; white-space: pre; font-family: Lato, sans-serif; font-size: 18px; font-style: normal; font-variant: normal; font-weight: 400; word-spacing: 0px; letter-spacing: 0px; text-indent: 0px; text-rendering: auto; text-transform: none;">a</pre>
                                                            <div class="tt-menu" style="position: absolute; top: 100%; left: 0px; z-index: 100; display: none; height: 200px;">
                                                                <div class="tt-dataset tt-dataset-states" id="search_list">
                                                                    <!-- Search results will be appended here -->
                                                                </div>
                                                            </div>
                                                        </span>
                                                        <button type="submit" name="nav-submit-button" class="btn-search">
                                                            <i class="ti-search"></i>
                                                        </button>
                                                    </form>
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


<!-- Paragraph-->
<div class="title1 section-t-space">
    {{-- <h4>@lang('public.special_offer')</h4> --}}
    <h2 class="title-inner1">@lang('public.best_selling_products')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- Product slider -->
<section class="section-b-space pt-0 ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="product-4 product-m no-arrow">
                    @foreach ($best_selling_products as $product)
                    <div class="product-box">
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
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
                                <span href="javascript:void(0)" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product slider end -->


 <!-- Paragraph-->
 <div class="title1 section-t-space">
    <h2 class="title-inner1">@lang('public.featured_products')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- Product slider -->
<section class="section-b-space pt-0 ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="product-4 product-m no-arrow">
                    @foreach ($featured_products as $product)
                    <div class="product-box">
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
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
                                <span href="javascript:void(0)" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product slider end -->

 <!-- Paragraph-->
 <div class="title1 section-t-space">
    {{-- <h4>@lang('public.special_offer')</h4> --}}
    <h2 class="title-inner1">@lang('public.popular_products')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- Product slider -->
<section class="section-b-space pt-0 ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="product-4 product-m no-arrow">
                    @foreach ($popular_products as $product)
                    <div class="product-box">
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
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
                                <span href="javascript:void(0)" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product slider end -->


@endsection

