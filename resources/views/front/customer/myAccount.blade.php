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
                            <li class="nav-item"><a href="{{ route('front.order.request') }}" class="nav-link">Order Request</a></li>
                            <li class="nav-item"><a href="{{ route('front.orders') }}" class="nav-link">Orders</a></li>
                            <li class="nav-item"><a href="{{ Url('/chatify') }}" target="_blank" class="nav-link">Chat Box</a></li>
                            <li class="nav-item"><a href="{{ route('front.rfq') }}" class="nav-link">My RFQ</a></li>
                            <li class="nav-item"><a href="{{ route('wishlist') }}" class="nav-link">Wishlist</a></li>
                            <li class="nav-item"><a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}" class="nav-link">Settings</a></li>
                            <li class="nav-item"><a href="#" class="nav-link">Log Out</a></li>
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
                                    edit information.</p>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/sale.png') }}" class="img-fluid">
                                        <div>
                                            <h3>25</h3>
                                            <h5>Total Order</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/homework.png') }}" class="img-fluid">
                                        <div>
                                            <h3>5</h3>
                                            <h5>Pending Orders</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/order.png') }}" class="img-fluid">
                                        <div>
                                            <h3>50</h3>
                                            <h5>Wishlist</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-account box-info">
                                <div class="box-head">
                                    <h4>Create RFQ</h4>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="box">
                                            <div class="box-content">
                                                <form action="{{ route('rfq.store') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="product_name">Product Name</label>
                                                        <input type="text" class="form-control" id="product_name" name="product_name_rfq" placeholder="Product name">
                                                        @error('product_name_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_form">Product Form</label>
                                                        <select class="form-control" id="product_form" name="product_form_rfq">
                                                            <option value="Piece">Piece</option>
                                                            <option value="Pair">Pair</option>
                                                            <option value="Set">Set</option>
                                                            <option value="Bundle">Bundle</option>
                                                            <option value="Box">Box</option>
                                                            <option value="Kit">Kit</option>
                                                            <option value="Case">Case</option>
                                                            <option value="Dozen">Dozen</option>
                                                            <option value="Pack">Pack</option>
                                                            <option value="Carton">Carton</option>
                                                            <option value="Batch">Batch</option>
                                                            <option value="Barrel">Barrel</option>
                                                            <option value="Gallon">Gallon</option>
                                                            <option value="Ream">Ream</option>
                                                            <option value="Roll">Roll</option>
                                                            <option value="Case pack">Case pack</option>
                                                            <option value="Pallet">Pallet</option>
                                                            <option value="Hundredweight">Hundredweight</option>
                                                        </select>
                                                        @error('product_form_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_quantity">Product Quantity</label>
                                                        <input type="text" class="form-control" id="product_quantity" name="product_quantity_rfq" placeholder="Sourcing quantity">
                                                        @error('product_quantity_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_description">Detailed Requirements</label>
                                                        <textarea class="form-control" id="product_description" rows="5" name="product_description_rfq" placeholder="Detailed requirements"></textarea>
                                                        @error('product_description_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_file">Attachment (Optional)</label>
                                                        <input type="file" class="form-control" id="product_file" name="product_file_rfq">
                                                        @error('product_file_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Submit RFQ</button>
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


