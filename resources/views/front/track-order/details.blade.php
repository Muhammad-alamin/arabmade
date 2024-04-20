@extends('front.layouts.master')
@section('content')

    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>Track Order</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Track Order</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->


    <section class="authentication-page">
        <div class="container">
            <section class="search-block">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 offset-lg-3">
                            <form class="form-header" action="{{route('track.order.search')}}"  method="get">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="order_num" aria-label="Amount (to the nearest dollar)" placeholder="Your order number......">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-solid"><i class="fa fa-search"></i>Track</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>

    <!-- tracking page start -->
    <section class="tracking-page section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h3>status for order no: {{ $order_num->order_id }}</h3>
                    <div class="row border-part">
                        <div class="col-xl-2 col-md-3 col-sm-4">
                            <div class="product-detail">
                                <img src="{{ asset('images/products/'. $order_num->products->product_thumbnail_image) }}" class="img-fluid blur-up lazyload" alt="">
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-5 col-sm-8">
                            <div class="tracking-detail">
                                <ul>
                                    <li>
                                        <div class="left">
                                            <span>Customer name</span>
                                        </div>
                                        <div class="right">
                                            <span>{{ $order_num->customer->name }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="left">
                                            <span>order date</span>
                                        </div>
                                        <div class="right">
                                            <span>{{ $order_num->order_date }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="left">
                                            <span>Total Amount</span>
                                        </div>
                                        <div class="right">
                                            <span>$ {{ number_format($order_num->total_product_price,2) }}</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="arrow-steps clearfix">
                            <div class="step done"> <span> order placed</span> </div>
                            @if ($order_num->status == 'Processing')
                                <div class="step current"> <span>Processing</span> </div>
                            @elseif ($order_num->status == 'Shipped')
                                <div class="step current"><span> Shipped</span> </div>
                            @elseif ($order_num->status == 'Delivered')
                                <div class="step current"><span>Delivered</span> </div>
                            @elseif ($order_num->status == 'Canceled')
                                <div class="step current"><span>Canceled</span> </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tracking page end -->

@endsection
