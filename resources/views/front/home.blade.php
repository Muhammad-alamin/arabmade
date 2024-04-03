@extends('front.layouts.master')
@section('content')
    <!-- Start of Main-->

    <main class="main">
        <div class="section-box mt-5">
            <div class="container">
              <div class="row">
                <div class="col-lg-12 col-md-8 mb-15">
                  <div class="box-swiper swiper-home7">
                    <div class="swiper-container swiper-group-1">
                      <div class="swiper-wrapper">
                        @foreach ($sliders as $slider)
                        <div class="swiper-slide">
                          <div class="banner-big-7"><a href="{{ $slider->link }}"><img src="{{ asset($slider->slider_image) }}" alt="Ecom"></a></div>
                        </div>
                        @endforeach
                      </div>
                      <div class="swiper-pagination swiper-pagination-1"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
        <section class="section-box mt-30">
            <div class="container">
              <div class="border-bottom pb-25 head-main">
                <h3>Top Categories</h3>
                <p class="font-base">Choose your necessary products from this top categories.</p>
                <!-- Button slider-->
                <div class="box-button-slider">
                  <div class="swiper-button-next swiper-button-next-group-2" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-ead347d5ecbefa15"></div>
                  <div class="swiper-button-prev swiper-button-prev-group-2" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-ead347d5ecbefa15"></div>
                </div>
                <!-- End Button slider-->
              </div>
              <div class="mt-10">
                <div class="box-swiper">
                  <div class="swiper-container swiper-group-style-2 swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events">
                    <div class="swiper-wrapper pt-5" id="swiper-wrapper-ead347d5ecbefa15" aria-live="off" style="transform: translate3d(-2232px, 0px, 0px); transition-duration: 0ms;"><div class="swiper-slide swiper-slide-duplicate swiper-slide-next swiper-slide-duplicate-prev" data-swiper-slide-index="0" role="group" aria-label="1 / 3" style="width: 1116px;"></div>
                      <div class="swiper-slide swiper-slide-duplicate-active swiper-slide-prev swiper-slide-duplicate-next" data-swiper-slide-index="0" role="group" aria-label="2 / 3" style="width: 1116px;">
                        <ul class="list-9-col">
                        @foreach ($categories as $category)
                            <li>
                                <div class="box-category hover-up">
                                    <div class="image">
                                        <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">
                                            <img src="{{ asset($category->category_image) }}" alt="Ecom">
                                        </a>
                                    </div>
                                    <div class="text-info">
                                        <a class="font-sm color-gray-900 font-bold" href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">
                                            {{ $category->category_name }}
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                        </ul>
                      </div>
                  <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                </div>
              </div>
            </div>
          </section>
        <section class="section-box pt-50">
            <div class="container">
              <div class="head-main">
                <div class="row">
                  <div class="col-xl-10 col-lg-10">
                    <h3 class="mb-5">Best Selling Products</h3>
                    <p class="font-base color-gray-500">Best Selling products in this month.</p>
                  </div>
                  <div class="col-xl-2 col-lg-2">
                    <a class="btn btn-view-all font-md-bold" href="{{ route('front.shop') }}">View All</a>
                  </div>
                </div>
              </div>
              <div class="row mt-20">
                @foreach ($best_selling_products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card-grid-style-3">
                        <div class="card-grid-inner">
                            <div class="image-box"><a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}" alt="Ecom"></a></div>
                            <div class="info-right"><a class="font-xs color-gray-500" href="{{ encrypt($product->category_id) }}">{{ $product->category_name }}</a><br><a class="color-brand-3 font-sm-bold" href="{{ route('front.product.details',encrypt($product->id)) }}">{{$product->product_name}}</a>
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
                                    <span href="#" class="rating-reviews">No Review</span>
                                </div>
                                @endif
                            <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$ {{number_format($product->product_regular_price,2)}}</strong></div>
                            <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('front.product.details',encrypt($product->id)) }}">Details</a></div>
                            </div>
                        </div>
                    </div>
                </div>
              @endforeach
            </div>
        </section>
        <section class="section-box pt-50">
            <div class="container">
              <div class="head-main">
                <div class="row">
                  <div class="col-xl-10 col-lg-10">
                    <h3 class="mb-5">Featured Products</h3>
                    <p class="font-base color-gray-500">Featured products in this month.</p>
                  </div>
                  <div class="col-xl-2 col-lg-2">
                    <a class="btn btn-view-all font-md-bold" href="{{ route('front.shop') }}">View All</a>
                  </div>
                </div>
              </div>
              <div class="row mt-20">
                @foreach ($featured_products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card-grid-style-3">
                        <div class="card-grid-inner">
                            <div class="image-box"><a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}" alt="Ecom"></a></div>
                            <div class="info-right"><a class="font-xs color-gray-500" href="{{ encrypt($product->category_id) }}">{{ $product->category_name }}</a><br><a class="color-brand-3 font-sm-bold" href="{{ route('front.product.details',encrypt($product->id)) }}">{{$product->product_name}}</a>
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
                                    <span href="#" class="rating-reviews">No Review</span>
                                </div>
                                @endif
                            <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$ {{number_format($product->product_regular_price,2)}}</strong></div>
                            <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('front.product.details',encrypt($product->id)) }}">Details</a></div>
                            </div>
                        </div>
                    </div>
                </div>
              @endforeach
            </div>
        </section>
        <section class="section-box pt-50">
            <div class="container">
              <div class="head-main">
                <div class="row">
                  <div class="col-xl-10 col-lg-10">
                    <h3 class="mb-5">Popular Products</h3>
                    <p class="font-base color-gray-500">Popular products in this month.</p>
                  </div>
                  <div class="col-xl-2 col-lg-2">
                    <a class="btn btn-view-all font-md-bold" href="{{ route('front.shop') }}">View All</a>
                  </div>
                </div>
              </div>
              <div class="row mt-20">
                @foreach ($popular_products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card-grid-style-3">
                        <div class="card-grid-inner">
                            <div class="image-box"><a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}" alt="Ecom"></a></div>
                            <div class="info-right"><a class="font-xs color-gray-500" href="{{ encrypt($product->category_id) }}">{{ $product->category_name }}</a><br><a class="color-brand-3 font-sm-bold" href="{{ route('front.product.details',encrypt($product->id)) }}">{{$product->product_name}}</a>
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
                                    <span href="#" class="rating-reviews">No Review</span>
                                </div>
                                @endif
                            <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$ {{number_format($product->product_regular_price,2)}}</strong></div>
                            <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('front.product.details',encrypt($product->id)) }}">Details</a></div>
                            </div>
                        </div>
                    </div>
                </div>
              @endforeach
            </div>
        </section>
      </main>
@endsection
