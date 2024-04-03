@extends('front.layouts.master')
@section('content')

<style>
    .input-group {
    margin-bottom: 10px; /* Adjust the value as needed */
}

.input-group input,
.input-group button {
    margin-right: 5px; /* Adjust the value as needed */
}

/* CSS styles for custom scrollbar */
.widget-body.myclass {
    scrollbar-width: thin;
    scrollbar-color: #a0a0a0 #f4f4f4; /* You can customize the scrollbar colors */
}

.widget-body.myclass::-webkit-scrollbar {
    width: 6px; /* Adjust the width of the scrollbar */
}

.widget-body.myclass::-webkit-scrollbar-thumb {
    background-color: #a0a0a0; /* Adjust the color of the scrollbar thumb */
}

.widget-body.myclass::-webkit-scrollbar-track {
    background-color: #f4f4f4; /* Adjust the color of the scrollbar track */
}


</style>
<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ 'home' }}">Home</a></li>
            <li><a class="font-xs color-gray-500" href="jaavascript:void(0)">Shop</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="section-box shop-template mt-30">
      <div class="container">
        <div class="row">
          <div class="col-lg-9 order-first order-lg-last">
            {{-- <div class="banner-ads-top mb-30"><a href="shop-single-product-3.html"><img src="assets/imgs/page/shop/banner.png" alt="Ecom"></a></div> --}}
            <div class="box-filters mt-0 pb-5 border-bottom">
              <div class="row">
                <div class="col-xl-2 col-lg-3 mb-10 text-lg-start text-center"></div>
                <div class="col-xl-10 col-lg-9 mb-10 text-lg-end text-center"><span class="font-sm color-gray-900 font-medium border-1-right span"></span>
                  <div class="d-inline-block"><span class="font-sm color-gray-500 font-medium">Sort by:</span>
                    <div class="dropdown dropdown-sort border-1-right">
                        <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false">Deafult</button>
                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                            <a class="dropdown-item @if(!isset($_GET['sort']) || $_GET['sort'] == 'popularity') active @endif" href="{{ route('front.shop', ['sort' => 'popularity']) }}">Popular products</a>
                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'latest') active @endif" href="{{ route('front.shop', ['sort' => 'latest']) }}">Latest products</a>
                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') active @endif" href="{{ route('front.shop', ['sort' => 'price_asc']) }}">Sort by price: low to high</a>
                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') active @endif" href="{{ route('front.shop', ['sort' => 'price_desc']) }}">Sort by price: high to low</a>
                        </ul>
                    </div>
                  </div>
                  <div class="d-inline-block"><a class="view-type-grid mr-5 active" href="shop-grid.html"></a></div>
                </div>
              </div>
            </div>
            <div class="row mt-20">
                @foreach ($products as $product)
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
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
            <nav>
                <span>
                    {{ $products->appends(request()->query())->links('front.pagination.custom') }}
                </span>
            </nav>
          </div>
          <div class="col-lg-3 order-last order-lg-first">
            <div class="sidebar-border mb-0">
              <div class="sidebar-head">
                <h6 class="color-gray-900">Product Categories</h6>
              </div>
              <div class="sidebar-content">
                <ul class="list-nav-arrow">
                    @php $limit = 8; @endphp
                    @foreach($categories->take($limit) as $category)
                        <li><a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name }}<span class="number">{{ $category->products()->count() }}</span></a></li>
                    @endforeach
                </ul>

                <div>
                    <div class="collapse" id="moreMenu">
                        <ul class="list-nav-arrow">
                            @foreach($categories->slice($limit) as $category)
                                <li><a href="{{ route('category.product', encrypt($category->id)) }}">{{ $category->category_name }}<span class="number">{{ $category->products()->count() }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <a class="link-see-more mt-5" data-bs-toggle="collapse" href="#moreMenu" role="button" aria-expanded="false" aria-controls="moreMenu">See More</a>
                </div>
            </div>

            </div>
            <div class="sidebar-border mb-40">
              <div class="sidebar-head">
                <h6 class="color-gray-900">Price Filter</h6>
              </div>
              <div class="sidebar-content">
                <h6 class="color-gray-900 mt-10 mb-10">Price range</h6>
                <div class="box-slider-range mt-20 mb-15">
                    <div class="row">
                        <div class="col-lg-12">
                            <form class="price-range" action="{{ route('front.shop') }}" method="GET">
                                <div class="input-group flex">
                                    <input type="text" name="min_price" class="form-control min_price" placeholder="Min">
                                    {{-- <span class="delimiter">-</span> --}}
                                    <input type="text" name="max_price" class="form-control max_price" placeholder="Max">
                                    <button type="submit" class="btn btn-primary btn-rounded">Go</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="sidebar-border mb-40">
                <div class="sidebar-head">
                  <h6 class="color-gray-900">Filter By Company</h6>
                </div>
                <div class="sidebar-content">
                  <!-- Start of Collapsible Widget -->
                  <form action="{{route('front.shop')}}" method="GET" enctype="multipart/form-data">
                    <div class="widget widget-collapsible ">
                        <div class="widget-body">
                            <span>Filter: </span>
                            <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px"> Filter </button>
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
                                <li>
                                    <label class="cb-container">
                                      <input type="checkbox"><span class="text-small" name="brandFilter[]" value="{{$eachbrand->id}}" @if(in_array($eachbrand->id,$checked)) checked @endif >{{$eachbrand->name}}</span><span class="checkmark"></span>
                                    </label>
                                  </li>
                            @endforeach
                        </ul>
                    </div>
                </form>
                <!-- End of Collapsible Widget -->
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection
