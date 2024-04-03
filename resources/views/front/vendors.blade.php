@extends('front.layouts.master')
@section('content')
<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ route('home') }}">Home</a></li>
            <li><a class="font-xs color-gray-500" href="javascript:void(0)">supplier listing</a></li>
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template mt-0">
      <div class="container">
        <h2>Suppliers Listing</h2>
        <div class="row align-items-center">
          <div class="col-lg-6 mb-30">
            <p class="font-md color-gray-500">We have<span class="font-md-bold color-brand-3"> {{ $vendorsCount }}</span><span> suppliers now</span></p>
          </div>
          <div class="col-lg-6 mb-30 text-end"><a class="font-sm color-gray-900 mr-30" href="#"></a><a class="font-sm color-gray-900 mr-30" href="#"></a><a class="btn btn-buy w-auto font-sm-bold" href="{{ route('seller.create') }}">Open a Shop</a></div>
        </div>
        <div class="border-bottom pt-0 mb-30"></div>
        <div class="row">
          <div class="col-lg-9 order-first order-lg-last">
            <div class="box-filters mt-0 pb-5 border-bottom">
              <div class="row">
                <div class="col-xl-2 col-lg-3 mb-10 text-lg-start text-center"></div>
                <div class="col-xl-10 col-lg-9 mb-10 text-lg-end text-center">
                    <span class="font-sm color-gray-900 font-medium border-1-right span">Showing 1–12 results</span>
                  <div class="d-inline-block"><a class="view-type-grid mr-5 active" href="javascript:void(0)"></a></div>
                </div>
              </div>
            </div>
            <div class="row mt-20">
            @foreach ($vendors as $vendor)
            {{-- Count the products for the specific vendor --}}
            @php
            $productsCount = DB::table('products')
                ->where('vendor_id', $vendor->id)
                ->count();
            @endphp
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                <div class="card-vendor">
                  <div class="card-top-vendor">
                    @if (!empty($vendor->logo))
                    <div class="card-top-vendor-left"><a href="{{ route('vendor.details', encrypt($vendor->id)) }}"><img src="{{ asset('images/logo/' . $vendor->logo) }}" style="height: 40px;" alt="Ecom"></a>
                    @else
                    <div class="card-top-vendor-left"><a href="{{ route('vendor.details', encrypt($vendor->id)) }}"><img src="{{ asset('front/assets/imgs/No_Image_profile.jpg') }}" style="height: 40px;" alt="Ecom"></a>
                    @endif
                        @if ($vendor->verified_vendor == 1)
                        <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                        @elseif ($vendor->platinum_vendor == 1)
                        <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                        @else
                        <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">Seller</span>
                        @endif
                    </div>
                    <div class="card-top-vendor-right"><a class="btn btn-gray" href="{{ route('vendor.details', encrypt($vendor->id)) }}">{{ $productsCount }} Products</a>
                      <p class="font-xs color-gray-500 mt-10">Member since {{ $vendor->member_since }}</p>
                    </div>
                  </div>
                  <div class="card-bottom-vendor">
                    <p class="font-sm color-gray-500 location mb-10">{{ $vendor->address .' '.$vendor->city .' '.$vendor->country}}</p>
                    {{-- <p class="font-sm color-gray-500 phone">{{ $vendor->mobile }}</p> --}}
                  </div>
                </div>
              </div>
            @endforeach
            </div>
            <nav>
                <span>
                    {{ $vendors->appends(request()->query())->links('front.pagination.custom') }}
                </span>
            </nav>
          </div>
          <div class="col-lg-3 order-last order-lg-first">
            <div class="sidebar-border">
              <div class="sidebar-head">
                <h6 class="color-gray-900">Supplier by categories</h6>
              </div>
              <div class="sidebar-content">
                <ul class="list-nav-arrow">
                    @php $limit = 8; @endphp
                    @foreach($categories->take($limit) as $category)
                        <li><a href="{{ route('category.vendor', encrypt($category->id)) }}">{{ $category->category_name }}<span class="number">{{ $category->products()->count() }}</span></a></li>
                    @endforeach
                </ul>

                <div>
                    <div class="collapse" id="moreMenu">
                        <ul class="list-nav-arrow">
                            @foreach($categories->slice($limit) as $category)
                                <li><a href="{{ route('category.vendor', encrypt($category->id)) }}">{{ $category->category_name }}<span class="number">{{ $category->products()->count() }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <a class="link-see-more mt-5" data-bs-toggle="collapse" href="#moreMenu" role="button" aria-expanded="false" aria-controls="moreMenu">See More</a>
                </div>
              </div>
            </div>
            <div class="box-slider-item">
              <div class="head pb-15 border-brand-2">
                <h5 class="color-gray-900">Supplier by Specification</h5>
              </div>
              <div class="content-slider mb-50">
                <a class="btn btn-border mr-5" href="{{ route('all.vendors', ['sort' => 'platinum']) }}">
                    <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                </a>
                <a class="btn btn-border mr-5" href="{{ route('all.vendors', ['sort' => 'verified']) }}">
                    <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                </a>
              </div>
            </div>
            <div class="box-slider-item">
              <div class="head pb-15 border-brand-2 mb-20">
                <h5 class="color-gray-900">Filter by Supplier</h5>
              </div>
              <form action="{{ route('all.vendors') }}" method="GET" enctype="multipart/form-data">
                <div class="widget widget-collapsible">
                    <div class="widget-body">
                        <span>Filter: </span>
                        <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px">Filter</button>
                    </div>
                    <br>
                    <ul class="list-checkbox">
                        @foreach($supplier as $eachsupplier)
                            <li>
                                <label class="cb-container">
                                    <input type="checkbox" name="supplierFilter[]" value="{{ $eachsupplier->id }}"
                                        {{ in_array($eachsupplier->id, request()->input('supplierFilter', [])) ? 'checked' : '' }}>
                                    <span class="text-small">{{ $eachsupplier->name }}</span>
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
