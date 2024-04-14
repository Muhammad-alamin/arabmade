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
                        <div class="profile-image">
                            <img src="../assets/images/avtar.jpg" alt="" class="img-fluid">
                        </div>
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
                <div class="faq-content tab-content" id="top-tabContent">
                    <div class="tab-pane fade show active" id="info">
                        <div class="counter-section">
                            <div class="welcome-msg">
                                <h4>Hello, {{ auth()->user()->name }} !</h4>
                                <p>From your My Account Dashboard you have the ability to view a snapshot of your
                                    recent
                                    account activity and update your account information. Select a link below to
                                    view or
                                    edit information.
                                </p>
                            </div>
                            <?php
                                $countOrder = DB::table('orders')->where('customer_id',auth()->user()->id)->where('status','Paid')->count();
                                $countOrderRequest = DB::table('order_requests')->where('customer_id',auth()->user()->id)->where('status','Send')->count();
                                $wishList = DB::table('wishlists')->where('user_id',auth()->user()->id)->count();

                            ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/sale.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $countOrder }}</h3>
                                            <h5>Total Order</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/homework.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $countOrderRequest }}</h3>
                                            <h5>Pending Orders</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/order.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $wishList }}</h3>
                                            <h5>Wishlist</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-account box-info">
                                <div class="box-head">
                                    <h4>Account Information</h4>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="box">
                                            <div class="box-content">
                                                <form action="{{ route('front.account.update', encrypt($userId->id)) }}" method="POST">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="username">Username</label>
                                                        <input type="text" class="form-control" id="username" name="username" value="{{ $userId->name }}" placeholder="Username">
                                                        @error('username')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="email">Email</label>
                                                        <input type="email" class="form-control" id="email" name="email" value="{{ $userId->email }}" placeholder="Email">
                                                        @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="mobile">Mobile</label>
                                                        <input type="text" class="form-control" id="mobile" name="mobile" value="{{ $userId->mobile }}" placeholder="Mobile">
                                                        @error('mobile')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="cur_password">Current Password</label>
                                                        <input type="password" class="form-control" id="cur_password" name="cur_password" placeholder="Current Password">
                                                        @error('cur_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="new_password">New Password</label>
                                                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password">
                                                        @error('new_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="conf_password">Confirm Password</label>
                                                        <input type="password" class="form-control" id="conf_password" name="conf_password" placeholder="Confirm Password">
                                                        @error('conf_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Update Account</button>
                                                </form>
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


