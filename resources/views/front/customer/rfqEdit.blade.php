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
                <div class="faq-content tab-content" id="top-tabContent">
                    <div class="tab-pane fade show active" id="info">
                        <div class="counter-section">
                            <div class="box-account box-info">
                                <div class="box-head">
                                    <h4>Edit RFQ</h4>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="box">
                                            <div class="box-content">
                                                <form action="{{ route('front.rfq.update', encrypt($rfq->id)) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="product_name">Product Name</label>
                                                        <input type="text" class="form-control" id="product_name" name="product_name_rfq" value="{{ old('product_name_rfq', $rfq->product_name_rfq) }}" placeholder="Product name">
                                                        @error('product_name_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_form">Product Form</label>
                                                        <select class="form-control" id="product_form" name="product_form_rfq">
                                                            @foreach ([
                                                            'Piece', 'Pair', 'Set', 'Bundle', 'Box', 'Kit', 'Case', 'Dozen', 'Pack',
                                                            'Carton', 'Batch', 'Barrel', 'Gallon', 'Ream', 'Roll', 'Case pack', 'Pallet', 'Hundredweight'
                                                            ] as $option)
                                                            <option value="{{ $option }}" {{ old('product_form_rfq', $rfq->product_form_rfq) == $option ? 'selected' : '' }}>
                                                                {{ $option }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        @error('product_form_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_quantity">Product Quantity</label>
                                                        <input type="text" class="form-control" id="product_quantity" name="product_quantity_rfq" value="{{ old('product_quantity_rfq', $rfq->product_quantity_rfq) }}" placeholder="Sourcing quantity">
                                                        @error('product_quantity_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_description">Detailed Requirements</label>
                                                        <textarea class="form-control" id="product_description" rows="5" name="product_description_rfq" placeholder="Detailed requirements">{{ old('product_description_rfq', $rfq->product_description_rfq) }}</textarea>
                                                        @error('product_description_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_file">Attachment (Optional)</label>
                                                        <input type="file" class="form-control" id="product_file" name="product_file_rfq">
                                                        @error('product_file_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                        <br>
                                                        @if (isset($rfq->product_file_rfq))
                                                        <a href="{{ asset('images/rfq/' . $rfq->product_file_rfq) }}" target="_blank">View File</a>
                                                        @endif
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Invite suppliers to quote</button>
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


