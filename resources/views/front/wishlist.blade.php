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
                            </li>                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="tab-pane fade active show" id="wishlist" role="tabpanel">
                    <div class="row">
                        <div class="col-12">
                            <div class="card dashboard-table mt-0">
                                <div class="card-body table-responsive-sm">
                                    <div class="top-sec">
                                        <h3>My Wishlist</h3>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="table cart-table wishlist-table">
                                            <thead>
                                                <tr class="table-head">
                                                    <th scope="col">image</th>
                                                    <th scope="col">Stock</th>
                                                    <th scope="col">Product Details</th>
                                                    <th scope="col">Price</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($wishlist as $eachWishlist)
                                                <tr>
                                                    <td>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('images/products/'.$eachWishlist->product->product_thumbnail_image)}}" class="blur-up lazyloaded" alt="">
                                                        </a>
                                                    </td>
                                                    <td>
                                                        @php($attrPro = \App\Models\Attributes::where('product_id',$eachWishlist->product->id)->count())
                                                        @if($eachWishlist->product->product_quantity > 0)
                                                            <label class="product-label label-discount" style="color: green">Stock in</label>
                                                        @elseif($attrPro > 0)
                                                            <label class="product-label label-discount" style="color: rebeccapurple">Variant Product</label>
                                                        @else
                                                            <label class="product-label label-discount"  style="color: red">Stock out</label>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (app()->getLocale() == 'arab')
                                                        <span>{{$eachWishlist->product->product_name_arabic}}</span>
                                                        @else
                                                        <span>{{$eachWishlist->product->product_name}}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($eachWishlist->product->product_discount_price == null)
                                                            <span class="new-price">$ {{ number_format($eachWishlist->product->product_regular_price) }}</span>
                                                        @else
                                                            <span class="new-price">$ {{ number_format($eachWishlist->product->product_discount_price )}}</span>
                                                            <span class="old-price">$ {{number_format($eachWishlist->product->product_regular_price)}}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-lg-flex">
                                                            <a href="{{ route('front.product.details',encrypt($eachWishlist->product->id)) }}"
                                                                style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">Details</a>
                                                            <form action="{{route('delete.wishlist.product',$eachWishlist->id)}}" onclick="return confirm('Are You Confirm to Delete?')" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                            <button type="submit" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0 btn-cart">Remove</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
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
</section>
<!--  dashboard section end -->

@endsection


