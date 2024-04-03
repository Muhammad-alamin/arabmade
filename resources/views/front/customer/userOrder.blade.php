@extends('front.layouts.master')
@section('content')

<main class="main">
    <section class="section-box shop-template mt-30">
      <div class="container box-account-template">
        <h3>{{ auth()->user()->name }}</h3>
        <p class="font-md color-gray-500">From your account dashboard. you can easily check & view your recent orders,<br class="d-none d-lg-block">manage everything and edit your password and account details.</p>
        <div class="box-tabs mb-100">
          <ul class="nav nav-tabs nav-tabs-account" role="tablist">
            <li><a href="{{ route('front.order.request') }}">Order Request</a></li>
            <li><a href="{{ route('front.orders') }}">Orders</a></li>
            <li><a href="{{ Url('/chatify') }}" target="_blank">Chat Box</a></li>
            <li><a href="{{ route('front.rfq') }}">My RFQ</a></li>
            <li><a href="{{ route('front.account.edit',encrypt(auth()->user()->id)) }}">Setting</a></li>
          </ul>
          <div class="border-bottom mt-20 mb-40"></div>
          <div class="tab-content mt-30">

            <div >
                <div class="box-wishlist">
                  <div class="head-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-product"><span class="font-md-bold color-brand-3">Product</span></div>
                      <div class="wishlist-price"><span class="font-md-bold color-brand-3">Total Price</span></div>
                      <div class="wishlist-status"><span class="font-md-bold color-brand-3">Status</span></div>
                      <div class="wishlist-action"><span class="font-md-bold color-brand-3">Details</span></div>
                    </div>
                  </div>
                  @foreach ($orders as $order)
                  @if (is_array(json_decode($order->product_name)))
                  <div class="content-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-product">
                        <div class="product-wishlist">
                          <div class="product-image"><a href="shop-single-product.html"><img src="{{asset('images/no_image.webp')}}" style="width: 60px" alt="Ecom"></a></div>
                          <div class="product-info"><a href="shop-single-product.html">
                              <h6 class="color-brand-3">Custom Order</h6></a>
                          </div>
                        </div>
                      </div>
                      <div class="wishlist-price">
                        <h4 class="color-brand-3">$ {{ $order->total_product_price }}</h4>
                      </div>
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">{{ $order->status }}</span></div>
                      <div class="wishlist-remove"><a href="{{ route('front.order.details', encrypt($order->id)) }}" class="btn btn-buy w-auto">Details</a></div>
                    </div>
                  </div>
                  @else
                  <div class="content-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-product">
                        <div class="product-wishlist">
                          <div class="product-image">
                            @if (isset($order->products->product_thumbnail_image))
                            <a href="shop-single-product.html">
                                <img src="{{asset('images/products/'.$order->products->product_thumbnail_image)}}" style="width: 60px" alt="Ecom">
                            </a>
                            @else
                            <a href="shop-single-product.html">
                                <img src="{{asset('images/no_image.webp')}}" style="width: 60px" alt="Ecom">
                            </a>
                            @endif
                            </div>
                          <div class="product-info">
                            @if (isset($order->products->product_name))
                            <a href="shop-single-product.html">
                              <h6 class="color-brand-3">{{ $order->products->product_name }}</h6>
                            </a>
                            @else
                            <a href="shop-single-product.html">
                                <h6 class="color-brand-3">Custom Order Request</h6>
                              </a>
                            @endif
                          </div>
                        </div>
                      </div>
                      <div class="wishlist-price">
                        <h4 class="color-brand-3">$ {{ $order->total_product_price }}</h4>
                      </div>
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">{{ $order->status }}</span></div>
                      <div class="wishlist-remove"><a href="{{ route('front.order.details', encrypt($order->id)) }}" class="btn btn-buy w-auto">Details</a></div>
                    </div>
                  </div>
                  @endif
                  @endforeach
                </div>
              </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection


