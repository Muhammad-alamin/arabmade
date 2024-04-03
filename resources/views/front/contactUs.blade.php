@extends('front.layouts.master')
@section('content')
<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div mb-0">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ route('home') }}">Home</a></li>
            <li><a class="font-xs color-gray-500" href="javascript:void(0)">Contact</a></li>
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template mt-0">
        <div class="container" style="margin-top: 25px">
          @if(Session::has('success'))
          <div class="alert alert-success alert-block">
          <strong>{{ session('success') }}</strong>
              {{-- <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button> --}}
                  </div>
                  @endif
                  @if(Session::has('error'))
                      <div class="alert alert-danger alert-block">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                          <strong>{{ session('error') }}</strong>
                      </div>
                  @endif
        </div>
      </section>
    <section class="section-box shop-template mt-0">
      <div class="container">
        <div class="box-contact">
          <div class="row">
            <div class="col-lg-6">
              <div class="contact-form">
                <h3 class="color-brand-3 mt-60">Contact Us</h3>
                <p class="font-sm color-gray-700 mb-30">Our team would love to hear from you!</p>
                <div class="row">
                    <form class="form contact-us-form" action="{{ route('contact.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="username">Your Name</label>
                            <input type="text" id="username" name="name"
                                class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="email_1">Your Email</label>
                            <input type="email" id="email_1" name="email"
                                class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" cols="30" rows="5"
                                class="form-control"></textarea>
                        </div>
                        <div class="form-group mb-0">
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                            @error('g-recaptcha-response')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                        </div>
                        <br>
                        <button type="submit" class="btn btn-dark btn-rounded">Send Now</button>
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
