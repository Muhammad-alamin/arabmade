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
          <div class="border-bottom mt-20 mb-40"></div>
          <div class="tab-content mt-30">
            <div class="">
              <div class="row">
                <div class="col-lg-2" style="margin-bottom: 20px;">
                    <div class="wishlist-edit"><a class="btn btn-buy" href="{{route('front.rfq.create')}}">Create an RFQ</a></div>
                </div>
                <div class="col-lg-11">
                    <div class="box-carts">
                        <div class="head-wishlist">
                          <div class="item-wishlist">
                            <div class="wishlist-product"><span class="font-md-bold color-brand-3">Product Name</span></div>
                            <div class="wishlist-status"><span class="font-md-bold color-brand-3">Quantity</span></div>
                            <div class="wishlist-action"><span class="font-md-bold color-brand-3">File</span></div>
                            <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Edit</span></div>
                            <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Bid List</span></div> <!-- Add this line -->
                            <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Remove</span></div>
                          </div>
                        </div>
                        <div class="content-wishlist mb-20">
                            @foreach ($rfqs as $rfq)
                            <div class="item-wishlist">
                                <div class="wishlist-product">
                                  <div class="product-wishlist">
                                    <div class="product-info"><a href="shop-single-product.html">
                                        <h6 class="color-brand-3">{{ $rfq->product_name_rfq }}</h6></a>
                                    </div>
                                  </div>
                                </div>
                                <div class="wishlist-price">
                                    <h4 class="color-brand-3">{{ $rfq->product_quantity_rfq	}} {{ $rfq->product_form_rfq}}</h4>
                                </div>
                                @if ($rfq->product_file_rfq)
                                <div class="wishlist-action">
                                    <a href="{{ asset('images/rfq/' . $rfq->product_file_rfq) }}" target="_blank">View File</a>
                                </div>
                                @else
                                N/A
                                @endif
                                <div class="wishlist-edit"><a class="btn btn-buy" href="{{route('rfq.edit',encrypt($rfq->id))}}">Edit</a></div>
                                @if ($rfq->bids->isNotEmpty()) <!-- Add this line -->
                                    <div class="wishlist-remove"><a class="btn btn-buy" href="{{ route('front.rfq.bid.list', encrypt($rfq->id)) }}">Bid List</a></div> <!-- Add this line -->
                                @endif <!-- Add this line -->
                                <div class="wishlist-remove"><a class="btn btn-delete" href="{{route('rfq.destroy',encrypt($rfq->id))}}" onclick="return confirm('Are You Confirm to Delete?')"></a></div>
                              </div>
                            @endforeach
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
  </main>
@endsection
