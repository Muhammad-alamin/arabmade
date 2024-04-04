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
 <!-- breadcrumb start -->
 <div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>create account</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">create account</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->


<!-- section start -->
<section class="register-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>Create an account</h3>
                <div class="theme-card">
                    <form method="post" action="{{ route('register') }}" class="theme-form">
                        @csrf
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="fname">First Name</label>
                                <input type="text" class="form-control" id="fname" name="name" placeholder="First Name" required="">
                                @error('name')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lname">Last Name</label>
                                <input type="text" class="form-control" id="lname" placeholder="Last Name" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required="">
                                @error('email')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required="">
                                @error('password')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="password_confirmation">Re-Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>
                                        <input class="checkagree" type="checkbox">  By clicking Register button, you agree our terms and policy
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-12">
                                {{-- {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!} --}}
                                @error('g-recaptcha-response')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-solid">create Account</button>
                            </div>
                        </div>
                        <br>
                        <div class="form-row row mt-20">
                            <div class="col-md-12">
                                <span class="font-xs color-gray-500 font-large" style="font-size: 18px;">Already have an account?</span>
                                <a class="font-xs color-brand-3 font-large" style="font-size: 18px;" href="{{ route('login') }}">Sign In</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Section ends -->

@endsection
