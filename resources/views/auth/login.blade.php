{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ml-3">
                {{ __('Log in') }}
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
            <h3>Member Login</h3>
            <p class="font-md color-gray-500">Welcome back!</p>
            <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-register mt-30 mb-30">
              <div class="form-group">
                <label class="mb-5 font-sm color-gray-700">Email *</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror " name="email" id="email"   value="{{ old('email') }}" required autocomplete="email" autofocus >
                @error('email')
                <span class="invalid-feedback" role="alert" style="color: red">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
              <div class="form-group">
                <label class="mb-5 font-sm color-gray-700">Password *</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror " name="password" id="password"  required autocomplete="current-password">
                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label class="color-gray-500 font-xs">
                        <input type="checkbox" class="custom-checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} > Remember Me
                    </label>
                  </div>
                </div>
                @if (Route::has('password.request'))
                <div class="col-lg-6 text-end">
                    <div class="form-group"><a class="font-xs color-gray-500" href="{{ route('password.request') }}">Forgot your password?</a></div>
                  </div>
                 @endif
                <div class="form-group mb-0">
                    {!! NoCaptcha::renderJs() !!}
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                </div>
                {{-- <div class="col-lg-6 text-end">
                  <div class="form-group">
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forget your password?</a>
                    @endif
                  </div>
                </div> --}}
              </div>
              <br>
              <div class="form-group">
                <input class="font-md-bold btn btn-buy" type="submit" value="Sign In">
              </div>
              <div class="mt-20"><span class="font-xs color-gray-500 font-medium">Dont have an account?</span><a class="font-xs color-brand-3 font-medium" href="{{ route('register') }}">Sign Up</a></div>
            </div>
            </form>
          </div>
          <div class="col-lg-5">
            <div class="box-login-social pt-65 pl-50">
              <h5 class="text-center">Use Social Network Account</h5>
              <div class="box-button-login mt-25">
                <a href="{{ url('authorized/google') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign in with<img src="{{ asset('front/assets/imgs/page/account/google.svg') }}" alt="Ecom"></a>
                {{-- <a href="{{ url('redirect') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign in with<span class="color-blue font-md-bold">Facebook</span></a> --}}
                <a href="{{ route('auth.github') }}" class="btn btn-login font-md-bold color-brand-3 mb-15">Sign in with Github<img src="{{ asset('front/assets/imgs/page/account/github.svg') }}" alt="Ecom"></a>
            </div>
              <div class="mt-10 text-center"><span class="font-xs color-gray-900">Buying for work?</span><a class="color-brand-1 font-xs" href="#">Create a free business account</a></div>
            </div>
          </div>
        </div>
      </div>
    </section>
    {{-- <section class="section-box box-newsletter">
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
    </section> --}}
  </main>
@endsection
