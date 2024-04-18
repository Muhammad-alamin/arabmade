@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner card-inner-lg">
                                        <div class="nk-block-head">
                                            <div class="nk-block-head-content">
                                                <h4 class="nk-block-title">General Setting</h4>
                                                <div class="nk-block-des">
                                                    <p>Edit info</p>
                                                </div>
                                            </div>
                                        </div>
                                        <form action="{{route('seller.account.information.update',encrypt(auth()->user()->id))}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            {{-- @method('put') --}}
                                            <div class="form-group">
                                                <label for="name" class="form-label">Company Name</label>
                                                <input type="text" name="name" class="form-control form-control-lg" id="name" value="{{old('name', isset($user)?$user->name:null)}}" placeholder="Enter Company Name">
                                                @error('name')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Company Name Arabic</label>
                                                <input type="text" name="company_name_arabic" class="form-control form-control-lg" id="company_name_arabic" value="{{old('company_name_arabic', isset($user)?$user->company_name_arabic:null)}}" placeholder="Enter Company Name Arabic">
                                                @error('company_name_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control form-control-lg" id="email" value="{{old('email', isset($user)?$user->email:null)}}" placeholder="Enter User Email">
                                                @error('email')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="email" class="form-label">Mobile No</label>
                                                <input type="text" name="mobile" class="form-control form-control-lg" id="mobile" value="{{old('mobile', isset($user)?$user->mobile:null)}}" placeholder="Enter Your Valid Mobile No">
                                                @error('mobile')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="email" class="form-label">Alternate Mobile No</label>
                                                <input type="text" name="alternate_mobile" class="form-control form-control-lg" id="mobile" value="{{old('mobile', isset($user)?$user->mobile:null)}}" placeholder="Enter Your Valid Mobile No">
                                                @error('mobile')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Address</label>
                                                <input type="text" name="address" class="form-control form-control-lg" id="address" value="{{old('address', isset($user)?$user->address:null)}}" placeholder="Enter Your Address">
                                                @error('address')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Address Arabic</label>
                                                <input type="text" name="address_arabic" class="form-control form-control-lg" id="address" value="{{old('address_arabic', isset($user)?$user->address_arabic:null)}}" placeholder="Enter Your Address Arabic">
                                                @error('address_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="default-06">Select Country</label>
                                                <div class="form-control-wrap ">
                                                    <div class="form-control-select">
                                                        <select class="form-control" id="default-06" name="country">
                                                            <option selected="" disabled="" >Select Country</option>
                                                            <option  value="Bangladesh"{{$user->country == "Bangladesh" ? 'selected' : ''}}>Bangladesh</option>
                                                            <option  value="India"{{$user->country == "India" ? 'selected' : ''}}>India</option>
                                                            <option  value="Pakistan"{{$user->country == "Pakistan" ? 'selected' : ''}}>Pakistan</option>
                                                        </select>
                                                        @error('country')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">City</label>
                                                <input type="text" name="city" class="form-control form-control-lg" id="address" value="{{old('city', isset($user)?$user->city:null)}}" placeholder="Enter Your city">
                                                @error('address')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">State</label>
                                                <input type="text" name="state" class="form-control form-control-lg" id="state" value="{{old('state', isset($user)?$user->state:null)}}" placeholder="Enter State">
                                                @error('state')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Zip</label>
                                                <input type="text" name="zip" class="form-control form-control-lg" id="zip" value="{{old('zip', isset($user)?$user->zip:null)}}" placeholder="Enter Zip">
                                                @error('zip')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Member Since</label>
                                                <input type="text" name="member_since" class="form-control form-control-lg" id="member_since" value="{{old('member_since', isset($user)?$user->member_since:null)}}" placeholder="Enter Year">
                                                @error('member_since')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">About Your Company</label>
                                                <textarea type="text" name="description" class="form-control form-control-lg" id="description" value="" placeholder="Tell Something About Your Company">{{old('description', isset($user)?$user->description:null)}}</textarea>
                                                @error('member_since')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">About Your Company Arabic</label>
                                                <textarea type="text" name="description_arabic" class="form-control form-control-lg" id="description_arabic" value="" placeholder="Tell Something About Your Company Arabic">{{old('description_arabic', isset($user)?$user->description_arabic:null)}}</textarea>
                                                @error('description_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="default-06">Upload Logo</label>
                                                <div class="form-control-wrap">
                                                    <div class="custom-file">
                                                        <input type="file" name="logo" id="logo" multiple class="custom-file-input" >
                                                        @error('logo')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            @if (isset($user))
                                            <img src="{{asset('images/logo/'. $user->logo)}}" width="150px;">
                                            @endif
                                            <div class="form-group">
                                                <label class="form-label" for="default-06">Cover Image</label>
                                                <div class="form-control-wrap">
                                                    <div class="custom-file">
                                                        <input type="file" name="cover_image" id="logo" multiple class="custom-file-input" >
                                                        @error('cover_image')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            @if (isset($user))
                                            <img src="{{asset('images/cover_image/'. $user->cover_image)}}" width="150px;">
                                            @endif
                                            <div class="form-group">
                                                <label class="form-label" for="password">Password</label>
                                                <div class="form-control-wrap">
                                                    <a href="#" class="form-icon form-icon-right passcode-switch" data-target="password">
                                                        <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                        <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                                    </a>
                                                    <input type="password" name="password" class="form-control form-control-lg" id="password" placeholder="Enter User password">
                                                    @error('password')<i class="text-danger">{{$message}}</i>@enderror
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="password">Confirm Password</label>
                                                <div class="form-control-wrap">
                                                    <input type="password" name="password_confirmation" class="form-control form-control-lg" id="password_confirmation" placeholder="Confirm password">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <button class="btn btn-md btn-primary btn-block">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection

