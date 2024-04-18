@extends('front.layouts.master')
@section('content')

<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>dashboard</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->


<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <div class="profile-top">
                        <div class="profile-detail">
                            <h5>{{ auth()->user()->name }}</h5>
                            <h6>{{ auth()->user()->email }}</h6>
                        </div>
                    </div>
                    <div class="faq-tab">
                        <ul class="nav nav-tabs" id="top-tab" role="tablist">
                            <li class="nav-item"><a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}" class="nav-link">Dashboard</a></li>
                            <li class="nav-item"><a href="{{ route('front.order.request') }}" class="nav-link">Order Request</a></li>
                            <li class="nav-item"><a href="{{ route('front.orders') }}" class="nav-link">Orders</a></li>
                            <li class="nav-item"><a href="{{ Url('/chatify') }}" target="_blank" class="nav-link">Chat Box</a></li>
                            <li class="nav-item"><a href="{{ route('front.rfq') }}" class="nav-link">My RFQ</a></li>
                            <li class="nav-item"><a href="{{ route('wishlist') }}" class="nav-link">Wishlist</a></li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}"
                                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                                <em class="icon ni ni-signout"></em><span>Sign out</span>
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                            </li>                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="faq-content">
                    <div class="">
                        <div class="row">
                            <div class="col-12">
                                <div class="card dashboard-table mt-0">
                                    <div class="card-body table-responsive-sm">
                                        <div class="top-sec">
                                            <h3>My Order Request</h3>
                                        </div>
                                        <div class="table-responsive-xl">
                                            <table class="table cart-table order-table">
                                                <thead>
                                                    <tr class="table-head">
                                                        <th scope="col">Image</th>
                                                        <th scope="col">Product name</th>
                                                        <th scope="col">Total Price</th>
                                                        <th scope="col">Approval</th>
                                                        <th scope="col">Contact</th>
                                                        <th scope="col">Details</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($orderRequests as $orderRequest)
                                                        @if (is_array(json_decode($orderRequest->product_name)))
                                                            <tr>
                                                                <td>
                                                                    <a href="javascript:void(0)">
                                                                        <img src="{{asset('images/no_image.webp')}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <span class="mt-0">Custom Order Request</span>
                                                                </td>
                                                                <td>
                                                                    <span class="fs-6">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($orderRequest->status == 'Pending')
                                                                        <span class="badge rounded-pill bg-danger custom-badge">Unapproved</span>
                                                                    @else
                                                                        <span class="badge rounded-pill bg-success custom-badge">Approved</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ URL('/chatify/'. $orderRequest->user->id)}}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">Contact Supplier</a>
                                                                </td>
                                                                @if ($orderRequest->status == 'Send')
                                                                    <td>
                                                                        <a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">Details</a>
                                                                    </td>
                                                                @else
                                                                    <td></td>
                                                                @endif
                                                            </tr>
                                                        @else
                                                            <tr>
                                                                <td>
                                                                    <a href="javascript:void(0)">
                                                                        <img src="{{asset('images/products/'.$orderRequest->products->product_thumbnail_image)}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    @if (app()->getLocale() == 'arab')
                                                                    <span class="mt-0">{{ $orderRequest->products->product_name_arabic }}</span>
                                                                    @else
                                                                    <span class="mt-0">{{ $orderRequest->products->product_name }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <span class="fs-6">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($orderRequest->status == 'Pending')
                                                                        <span class="badge rounded-pill bg-danger custom-badge">Unapproved</span>
                                                                    @else
                                                                        <span class="badge rounded-pill bg-success custom-badge">Approved</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ URL('/chatify/'. $orderRequest->user->id)}}"  class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">Contact Supplier</a>
                                                                </td>
                                                                @if ($orderRequest->status == 'Send')
                                                                    <td>
                                                                        <a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">Details</a>
                                                                    </td>
                                                                @else
                                                                    <td></td>
                                                                @endif
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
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
<!--  dashboard section end -->
@endsection


