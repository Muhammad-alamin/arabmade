@extends('front.layouts.master')
@section('content')

<!-- vendor cover start -->
<div class="vendor-cover">
    <div>
        @if (!empty($vendor->cover_image))
        <img src="{{ asset('images/cover_image/' . $vendor->cover_image) }}" class="bg-img lazyload blur-up" alt="@lang('public.ecom')">
        @else
        <img src="{{ asset('front/assets/imgs/no_image_banner.jpg') }}" class="bg-img lazyload blur-up" alt="@lang('public.ecom')">
        @endif
    </div>
</div>
<!-- vendor cover end -->


<!-- section start -->
<section class="vendor-profile pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="profile-left">
                    <div class="profile-image">
                        <div>
                            @if (!empty($vendor->logo))
                            <img src="{{ asset('images/logo/' . $vendor->logo) }}" class="img-fluid" alt="@lang('public.ecom')">
                            @else
                            <img src="{{ asset('front/assets/imgs/No_Image_profile.jpg') }}" class="img-fluid" alt="@lang('public.ecom')">
                            @endif
                                @if (app()->getLocale() == 'arab')
                                <h3>{{ $vendor->company_name_arabic }}</h3>
                                @else
                                <h3>{{ $vendor->name }}</h3>
                                @endif
                            @if(App\Models\VendoRating::where('rating_approval','=', 'Approved')
                            ->where('vendor_id',$vendor->id)->sum('rating'))
                            <?php
                            $relatedRatingSum = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                                ->where('vendor_id',$vendor->id)->sum('rating');
                            $relatedRatingCount = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                                ->where('vendor_id',$vendor->id)->count();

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

                                    <i class="fas fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fas fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="#" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <h6>{{ $totalProducts }} @lang('public.products') <img src="{{ asset('images/india_flag_icon.png') }}" style="margin-left:10px; width: 20px; height: 20px">
                            </h6>
                        </div>
                    </div>
                    <div class="profile-detail">
                        <div>
                            @if (app()->getLocale() == 'arab')
                            <p>{{ $vendor->description_arabic }}</p>
                            @else
                            <p>{{ $vendor->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="vendor-contact">
                        <div>
                            <h6>@lang('public.badges'):</h6>
                            @if ($vendor->verified_vendor == 1)
                            <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                            @elseif ($vendor->platinum_vendor == 1)
                            <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                            @else
                            <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">@lang('public.seller')</span>
                            @endif
                            <br>
                            <h6>@lang('public.member_since'): {{ $vendor->member_since }}</h6>
                            <a href="{{ URL('/chatify/'.$vendor->id)}}" class="btn btn-solid btn-sm">@lang('public.contact_seller')</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Section ends -->


<!-- collection section start -->
<section class="section-b-space ratio_asos">
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="collection-product-wrapper">
                            <div class="product-top-filter">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="product-filter-content">
                                            <div class="search-count">
                                                <h5>@lang('public.showing_products') 1-8 @lang('public.of') {{ $products->total() }} @lang('public.results')</h5>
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
                                                <div class="cart-info cart-wrap">
                                                    <a
                                                        href="javascript:void(0)" title="@lang('public.add_to_wishlist')"><i
                                                            class="ti-heart" aria-hidden="true"></i>
                                                    </a>
                                                </div>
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
                                                        <h6>{{$product->product_name}}</h6>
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
                                                <h5>@lang('public.showing_products') {{ $products->firstItem() }}-{{ $products->lastItem() }} @lang('public.of') {{ $products->total() }} @lang('public.results')</h5>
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
<!-- collection section end -->

@endsection
