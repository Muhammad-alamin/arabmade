@extends('front.layouts.master')
@section('content')

<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ route('home') }}">Home</a></li>
            <li><a class="font-xs color-gray-500" href="javascript:void(0)">{{ $vendor->name }}</a></li>
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template mt-30">
      <div class="container">
        <div class="d-flex box-banner-vendor">
          <div class="vendor-left">
            @if (!empty($vendor->cover_image))
            <div class="banner-vendor"><img src="{{ asset('images/cover_image/' . $vendor->cover_image) }}" style="width:825px; height: 250px;" alt="Ecom">
            @else
            <div class="banner-vendor"><img src="{{ asset('front/assets/imgs/no_image_banner.jpg') }}" style="width:825px; height: 250px;" alt="Ecom">
            @endif
              <div class="d-flex box-info-vendor">
                @if (!empty($vendor->logo))
                <div class="avarta"><img class="mb-5" src="{{ asset('images/logo/' . $vendor->logo) }}" style="height: 40px;" alt="Ecom"><a class="btn btn-buy font-xs" href="shop-fullwidth.html">{{ $totalProducts }} Products</a></div>
                @else
                <div class="avarta"><img class="mb-5" src="{{ asset('front/assets/imgs/No_Image_profile.jpg') }}" style="height: 40px;" alt="Ecom"><a class="btn btn-buy font-xs" href="shop-fullwidth.html">{{ $totalProducts }} Products</a></div>
                @endif
                <div class="info-vendor">
                  <h4 class="mb-5">{{ $vendor->name }}</h4><span class="font-xs color-gray-500 mr-20">Member since {{ $vendor->member_since }}</span>
                  <div class="d-inline-block">
                    @if ($vendor->verified_vendor == 1)
                    <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                    @elseif ($vendor->platinum_vendor == 1)
                    <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                    @else
                    <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">Seller</span>
                    @endif
                  </div>
                  <img src="{{ asset('images/india_flag_icon.png') }}" style="margin-left:10px; width: 20px; height: 20px">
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
                      <span href="#" class="rating-reviews">No Review</span>
                  </div>
                  @endif
                </div>
                {{-- <div class="vendor-contact">
                  <div class="row">
                    <div class="col-xl-7 col-lg-12">
                      <div class="d-inline-block font-md color-gray-500 location mb-10">{{ $vendor->address .' '.$vendor->city .' '.$vendor->country}}</div>
                    </div>
                    <div class="col-xl-5 col-lg-12">
                      <div class="d-inline-block font-md color-gray-500 phone">{{ $vendor->mobile }}<br>{{ $vendor->alternate_mobile_no }}</div>
                    </div>
                  </div>
                </div> --}}
              </div>
            </div>
          </div>
          <div class="vendor-right">
            <div class="box-featured-product">
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-truck"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Wide Range of Products</span>
                        <p class="font-sm color-gray-500 font-medium">Explore diverse products from trusted suppliers.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-headset"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Custom Solutions</span>
                        <p class="font-sm color-gray-500 font-medium">Collaborate for tailored business solutions.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-undo"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Reliable Supply Chain</span>
                        <p class="font-sm color-gray-500 font-medium">Secure and reliable supply chain.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-lock"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Streamlined Ordering Process</span>
                        <p class="font-sm color-gray-500 font-medium">Efficient and accurate ordering process.</p>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <div class="border-bottom mb-20 border-vendor"></div>
        <div class="row">
            <div class="col-lg-12">
              <div class="box-filters mt-0 pb-5 border-bottom">
                <div class="row">
                  <div class="col-xl-2 col-lg-3 mb-10 text-lg-start text-center"><a class="btn btn-filter font-sm color-brand-3 font-medium" href="javascript:void(0)">All of Product</a></div>
                  <div class="col-xl-10 col-lg-9 mb-10 text-lg-end text-center">
                    <span class="font-sm color-gray-900 font-medium border-1-right span"><a class="btn btn-filter font-sm color-brand-3 font-medium" href="{{ route('front.vendor.review',encrypt($vendor->id)) }}">Seller Review</a></span>
                      <div class="d-inline-block"><span class="font-sm color-gray-500 font-medium">Sort by:</span>
                          <div class="dropdown dropdown-sort border-1-right">
                              <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false">Deafult</button>
                              <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                                  <a class="dropdown-item @if(!isset($_GET['sort']) || $_GET['sort'] == 'popularity') active @endif" href="{{ route('vendor.details', ['id' => encrypt($vendor->id), 'sort' => 'popularity']) }}">Popular products</a>
                                  <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'latest') active @endif" href="{{ route('vendor.details', ['id' => encrypt($vendor->id), 'sort' => 'latest']) }}">Latest products</a>
                                  <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') active @endif" href="{{ route('vendor.details', ['id' => encrypt($vendor->id), 'sort' => 'price_asc']) }}">Sort by price: low to high</a>
                                  <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') active @endif" href="{{ route('vendor.details', ['id' => encrypt($vendor->id),'sort' => 'price_desc']) }}">Sort by price: high to low</a>
                              </ul>
                          </div>
                        </div>
                    {{-- <div class="d-inline-block"><span class="font-sm color-gray-500 font-medium">Show</span>
                      <div class="dropdown dropdown-sort border-1-right">
                        <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort2" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-display="static"><span>30 items</span></button>
                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort2">
                          <li><a class="dropdown-item active" href="#">30 items</a></li>
                          <li><a class="dropdown-item" href="#">50 items</a></li>
                          <li><a class="dropdown-item" href="#">100 items</a></li>
                        </ul>
                      </div>
                    </div> --}}
                    <div class="d-inline-block"><a class="view-type-grid mr-5 active" href="javascript:void(0)"></a></div>
                  </div>
                </div>
              </div>
              <div class="row mt-20">
                  @foreach ($products as $product)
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
              <div class="mt-20">
                <nav>
                  <span>
                      {{ $products->appends(request()->query())->links('front.pagination.custom') }}
                  </span>
                </nav>
              </div>
            </div>
          </div>
      </div>
    </section>
  </main>
@endsection
