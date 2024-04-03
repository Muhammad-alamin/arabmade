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
                      <div class="wishlist-status"><span class="font-md-bold color-brand-3">Approval</span></div>
                      <div class="wishlist-action"><span class="font-md-bold color-brand-3">Contact</span></div>
                      <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Pay</span></div>
                    </div>
                  </div>
                  @foreach ($orderRequests as $orderRequest)
                  @if (is_array(json_decode($orderRequest->product_name)))
                  <div class="content-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-product">
                        <div class="product-wishlist">
                          <div class="product-image"><a href="shop-single-product.html"><img src="{{asset('images/no_image.webp')}}" style="width: 60px" alt="Ecom"></a></div>
                          <div class="product-info"><a href="shop-single-product.html">
                              <h6 class="color-brand-3">Custom Order Request</h6></a>
                          </div>
                        </div>
                      </div>
                      <div class="wishlist-price">
                        <h4 class="color-brand-3">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</h4>
                      </div>
                      @if ($orderRequest->status == 'Pending')
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">Unapproved</span></div>
                      @else
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">Approved</span></div>
                      @endif
                      <div class="wishlist-action"><a class="btn btn-cart font-sm-bold" target="_blank"  href="{{ URL('/chatify/'. $orderRequest->user->id)}}">Contact Supplier</a></div>
                      @if ($orderRequest->status == 'Send')
                      <div class="wishlist-remove"><a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" class="btn btn-buy w-auto">Pay</a></div>
                      @endif
                    </div>
                  </div>
                  @else
                  <div class="content-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-product">
                        <div class="product-wishlist">
                          <div class="product-image"><a href="shop-single-product.html"><img src="{{asset('images/products/'.$orderRequest->products->product_thumbnail_image)}}" style="width: 60px" alt="Ecom"></a></div>
                          <div class="product-info"><a href="shop-single-product.html">
                              <h6 class="color-brand-3">{{ $orderRequest->products->product_name }}</h6></a>
                          </div>
                        </div>
                      </div>
                      <div class="wishlist-price">
                        <h4 class="color-brand-3">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</h4>
                      </div>
                      @if ($orderRequest->status == 'Pending')
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">Unapproved</span></div>
                      @else
                      <div class="wishlist-status"><span class="btn btn-gray font-md-bold color-brand-3">Approved</span></div>
                      @endif
                      <div class="wishlist-action"><a class="btn btn-cart font-sm-bold" target="_blank"  href="{{ URL('/chatify/'. $orderRequest->user->id)}}">Contact Supplier</a></div>
                      @if ($orderRequest->status == 'Send')
                      <div class="wishlist-remove"><a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" class="btn btn-buy w-auto">Pay</a></div>
                      @endif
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


