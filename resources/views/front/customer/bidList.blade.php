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
                            </li>
                        </ul>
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
                                            <h3>Bid List</h3>
                                        </div>
                                        <div class="product-wrapper-grid">
                                            <div class="row margin-res">
                                                @foreach ($bids as $bid)
                                                <div class="col-xl-3 col-6 col-grid-box">
                                                    <div class="card product-card border-0 rounded">
                                                        <div class="product-box">
                                                            <div class="img-wrapper">
                                                                <div class="front text-center">
                                                                    <a href="{{ route('front.product.details',encrypt($bid->product->id)) }}">
                                                                        <img src="{{ asset('images/products/'. $bid->product->product_thumbnail_image) }}" class="img-fluid" alt="" style="width: 500px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="product-detail text-center p-3">
                                                                <a href="{{ route('front.product.details',encrypt($bid->product->id)) }}">
                                                                    @if (app()->getLocale() == 'arab')
                                                                    <h6>{{ $bid->product->product_name_arabic }}</h6>
                                                                    @else
                                                                    <h6>{{ $bid->product->product_name }}</h6>
                                                                    @endif
                                                                </a>
                                                                @if (app()->getLocale() == 'arab')
                                                                <div class="rating">{{ $bid->vendor->company_name_arabic }}</div>
                                                                @else
                                                                <div class="rating">{{ $bid->vendor->name }}</div>
                                                                @endif
                                                                <div class="price-info">
                                                                    @if ($bid->vendor->verified_vendor == 1)
                                                                    <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                                                                    @elseif ($bid->vendor->platinum_vendor == 1)
                                                                    <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                                                                    @else
                                                                    <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">Seller</span>
                                                                    @endif
                                                                </div>
                                                                <div class="mt-3">
                                                                    <a class="btn btn-quickview btn-outline btn-default btn-sm mb-2" href="{{ URL('/chatify/'.$bid->vendor->id)}}" target="_blank">Contact Seller</a>
                                                                </div>
                                                                <div>
                                                                    <a class="btn btn-quickview btn-outline btn-default btn-sm" href="{{ route('front.product.details',encrypt($bid->product->id)) }}" target="_blank">See Details</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="row justify-content-center mt-4">
                                            <div class="col-auto">
                                                {{ $bids->links('front.pagination.custom') }}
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
    </div>
</section>
<!--  dashboard section end -->
@endsection


