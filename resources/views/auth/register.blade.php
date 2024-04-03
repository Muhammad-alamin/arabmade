{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}



@extends('front.layouts.master')
@section('content')
<main class="main">
      <section class="section-box shop-template mt-60">
        <div class="container">
          <div class="row mb-100">
            <div class="col-lg-1"></div>
            <div class="col-lg-5">
              <h3>Create an account</h3>
              <p class="font-md color-gray-500">Access to all features. No credit card required.</p>
              <form method="post" action="{{ route('register') }}">
                @csrf
                <div class="form-register mt-30 mb-30">
                    <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">User Name *</label>
                    <input type="text" class="form-control" name="name" id="name" >
                    @error('name')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                    </div>
                    <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">Email *</label>
                    <input type="email" class="form-control" name="email" id="email" >
                    @error('email')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                    </div>
                    {{-- <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">Mobile *</label>
                    <input type="text" class="form-control" name="mobile" id="mobile" >
                    @error('mobile')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                    </div> --}}
                    <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">Password *</label>
                    <input type="password" class="form-control" name="password" id="password" >
                    @error('password')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                    </div>
                    <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">Re-Password *</label>
                    <input type="password" class="form-control" name="password_confirmation" id="confirmed_password" >
                    </div>
                    <div class="form-group">
                    <label>
                        <input class="checkagree" type="checkbox">By clicking Register button, you agree our terms and policy,
                    </label>
                    </div>
                    <div class="form-group mb-0">
                        {!! NoCaptcha::renderJs() !!}
                        {!! NoCaptcha::display() !!}
                        @error('g-recaptcha-response')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                    </div>
                    <br>
                    <div class="form-group">
                    <button class="font-md-bold btn btn-buy" type="submit">Sign Up</button>
                    </div>
                    <div class="mt-20"><span class="font-xs color-gray-500 font-medium">Already have an account?</span><a class="font-xs color-brand-3 font-medium" href="{{ route('login') }}"> Sign In</a></div>
                </div>
              </form>
            </div>
            <div class="col-lg-5">
              <div class="box-login-social pt-65 pl-50">
                <h5 class="text-center">Use Social Network Account</h5>
                <div class="box-button-login mt-25">
                    <a href="{{ url('authorized/google') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign up with<img src="{{ asset('front/assets/imgs/page/account/google.svg') }}" alt="Ecom"></a>
                    {{-- <a href="{{ url('redirect') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign up with<span class="color-blue font-md-bold">Facebook</span></a> --}}
                    <a href="{{ route('auth.github') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign up with Github<img src="{{ asset('front/assets/imgs/page/account/github.svg') }}" alt="Ecom"></a>
                </div>
                <div class="mt-10 text-center"><span class="font-xs color-gray-900">Buying for work?</span><a class="color-brand-1 font-xs" href="#">Create a free business account</a></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="section-box box-newsletter">
        <div class="container">
          <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12">
              <h3 class="color-white">Subscrible &amp; Get <span class="color-warning">10%</span> Discount</h3>
              <p class="font-lg color-white">Get E-mail updates about our latest shop and <span class="font-lg-bold">special offers.</span></p>
            </div>
            <div class="col-lg-4 col-md-5 col-sm-12">
              <div class="box-form-newsletter mt-15">
                <form class="form-newsletter">
                  <input class="input-newsletter font-xs" value="" placeholder="Your email Address">
                  <button class="btn btn-brand-2">Sign Up</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
@endsection
