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
                <div class="col-lg-6">
                    <form action="{{ route('rfq.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="contact-form">
                        <h3 class="color-brand-3 mt-60">Post your request</h3>
                        <p class="font-sm color-gray-700 mb-30">Request for Quotation</p>
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                              <input class="form-control" type="text" name="product_name_rfq" placeholder="Product name">
                              @error('product_name_rfq')<i class="text-danger">{{$message}}</i>@enderror
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                              <div class="form-group">
                                  <select class="form-control font-sm select-style1 color-gray-700" name="product_form_rfq">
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
                              </div>
                              @error('product_form_rfq')<i class="text-danger">{{$message}}</i>@enderror
                          </div>
                          <div class="col-lg-12">
                            <div class="form-group">
                              <input class="form-control" name="product_quantity_rfq" type="text" placeholder="Sourcing quantity">
                              @error('product_quantity_rfq')<i class="text-danger">{{$message}}</i>@enderror
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="form-group">
                              <textarea class="form-control" placeholder="Detailed requirements" rows="5" name="product_description_rfq"></textarea>
                              @error('product_description_rfq')<i class="text-danger">{{$message}}</i>@enderror
                            </div>
                          </div>
                          <div class="col-lg-12">
                              <div class="form-group">
                                    <input type="file" name="product_file_rfq" class="form-control" >
                                    @error('product_file_rfq')<i class="text-danger">{{$message}}</i>@enderror
                              </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="form-group">
                              <button class="btn btn-buy w-auto" type="submit">Invite suppliers to quote</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection


