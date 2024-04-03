@extends('front.layouts.master')
@section('content')

<main class="main">
    <section class="section-box shop-template mt-30">
      <div class="container box-account-template">
        <h3>{{ auth()->user()->name }}</h3>
        <p class="font-md color-gray-500">From your account dashboard. you can easily check & view your recent orders,<br class="d-none d-lg-block">manage everything and edit your password and account details.</p>
        <div class="box-tabs mb-100">
            <ul class="nav nav-tabs nav-tabs-account" role="tablist">
                <li><a  href="{{ route('front.order.request') }}">Order Request</a></li>
                <li><a href="{{ route('front.orders') }}">Orders</a></li>
                <li><a href="{{ Url('/chatify') }}" target="_blank">Chat Box</a></li>
                <li><a href="{{ route('front.rfq') }}">My RFQ</a></li>
                <li><a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}">Setting</a></li>
            </ul>
        </div>
      </div>
    </section>
    <div class="section-box shop-template mt-30">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 order-first order-lg-last">
              <div class="row mt-20">
                @foreach ($bids as $bid)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                  <div class="card-grid-style-3">
                    <div class="card-grid-inner">
                      <div class="image-box"><a href="{{ route('front.product.details',encrypt($bid->product->id)) }}"><img src="{{ asset('images/products/'. $bid->product->product_thumbnail_image) }}" alt="Ecom"></a></div>
                      <div class="info-right"><br><a class="color-brand-3 font-sm-bold" href="{{ route('front.product.details',encrypt($bid->product->id)) }}">{{ $bid->product->product_name }}</a>
                        <div class="rating">{{ $bid->vendor->name }}</div>
                        <div class="price-info">
                            @if ($bid->vendor->verified_vendor == 1)
                            <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                            @elseif ($bid->vendor->platinum_vendor == 1)
                            <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                            @else
                            <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">Seller</span>
                            @endif
                        </div>
                        <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ URL('/chatify/'.$bid->vendor->id)}}" target="_blank">Contact Seller</a></div>
                        <div class="mt-20 box-btn-cart"><a class="btn btn-buy" href="{{ route('front.product.details',encrypt($bid->product->id)) }}" target="_blank">See Details</a></div>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
              <nav>
                <span>
                    {{ $bids->appends(request()->query())->links('front.pagination.custom') }}
                </span>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </main>
@endsection
