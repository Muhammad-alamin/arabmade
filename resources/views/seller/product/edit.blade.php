@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <form action="{{route('seller.products.update',encrypt($product->id))}}" method="POST" class="gy-3" enctype="multipart/form-data">
                                @csrf
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-inner">
                                            <div class="card-head">
                                                <h5 class="card-title">@lang('public.edit_product')</h5>
                                            </div>
                                            <div class="row g-4">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label">@lang('public.category_name')</label>
                                                        <div class="form-control-wrap ">
                                                            <div class="form-control-select">
                                                                <select class="form-control" id="default-06" name="category_id" id="category_id">
                                                                    <option selected disabled>@lang('public.select_category')</option>
                                                                    @foreach($categories as $key=>$category)
                                                                    <option  @if(old('category_id',isset($product)?$product->category_id:null)  == $category->id) selected @endif value="{{$category->id}}">{{$category->category_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if (isset($product->subCategory->id))
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.sub_category_name')</label>
                                                        <div class="form-control-wrap ">
                                                            <div class="form-control-select">
                                                                <select class="form-control" name="parent_sub_cat" id="parent_sub_cat">
                                                                    <option  value="{{$product->subCategory->id}}">{{$product->subCategory->sub_cat_name}}</option>
                                                                </select>
                                                                @error('parent_sub_cat')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_name" class="form-label">@lang('public.product_name')</label>
                                                            <input type="text" class="form-control" name="product_name" id="product_name" value="{{old('product_name', isset($product)?$product->product_name:null)}}" placeholder="@lang('public.enter_product_name')">
                                                            @error('product_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_sku" class="form-label">@lang('public.product_sku')</label>
                                                            <input type="text" class="form-control" name="sku" id="sku" value="{{old('sku', isset($product)?$product->sku:null)}}" placeholder="@lang('public.enter_product_sku')">
                                                            @error('product_sku')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_code" class="form-label">@lang('public.product_code')</label>
                                                            <input type="text" class="form-control" name="product_code" id="product_code" value="{{old('product_code', isset($product)?$product->product_code:null)}}" placeholder="@lang('public.enter_product_code')">
                                                            @error('product_code')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div style="display: flex; width: 100%;">
                                                            <div style="flex: 1;">
                                                                <label for="productForm" class="form-label">@lang('public.product_form')</label>
                                                                <select class="form-control font-sm select-style1 color-gray-700" name="product_form" id="productForm" data-search="on">
                                                                    <option value="Piece" {{ old('product_form', $product->product_form) == 'Piece' ? 'selected' : '' }}>@lang('public.piece')</option>
                                                                    <option value="Pair" {{ old('product_form', $product->product_form) == 'Pair' ? 'selected' : '' }}>@lang('public.pair')</option>
                                                                    <option value="Set" {{ old('product_form', $product->product_form) == 'Set' ? 'selected' : '' }}>@lang('public.set')</option>
                                                                    <option value="Bundle" {{ old('product_form', $product->product_form) == 'Bundle' ? 'selected' : '' }}>@lang('public.bundle')</option>
                                                                    <option value="Box" {{ old('product_form', $product->product_form) == 'Box' ? 'selected' : '' }}>@lang('public.box')</option>
                                                                    <option value="Kit" {{ old('product_form', $product->product_form) == 'Kit' ? 'selected' : '' }}>@lang('public.kit')</option>
                                                                    <option value="Case" {{ old('product_form', $product->product_form) == 'Case' ? 'selected' : '' }}>@lang('public.case')</option>
                                                                    <option value="Dozen" {{ old('product_form', $product->product_form) == 'Dozen' ? 'selected' : '' }}>@lang('public.dozen')</option>
                                                                    <option value="Pack" {{ old('product_form', $product->product_form) == 'Pack' ? 'selected' : '' }}>@lang('public.pack')</option>
                                                                    <option value="Carton" {{ old('product_form', $product->product_form) == 'Carton' ? 'selected' : '' }}>@lang('public.carton')</option>
                                                                    <option value="Batch" {{ old('product_form', $product->product_form) == 'Batch' ? 'selected' : '' }}>@lang('public.batch')</option>
                                                                    <option value="Barrel" {{ old('product_form', $product->product_form) == 'Barrel' ? 'selected' : '' }}>@lang('public.barrel')</option>
                                                                    <option value="Gallon" {{ old('product_form', $product->product_form) == 'Gallon' ? 'selected' : '' }}>@lang('public.gallon')</option>
                                                                    <option value="Ream" {{ old('product_form', $product->product_form) == 'Ream' ? 'selected' : '' }}>@lang('public.ream')</option>
                                                                    <option value="Roll" {{ old('product_form', $product->product_form) == 'Roll' ? 'selected' : '' }}>@lang('public.roll')</option>
                                                                    <option value="Case pack" {{ old('product_form', $product->product_form) == 'Case pack' ? 'selected' : '' }}>@lang('public.case_pack')</option>
                                                                    <option value="Pallet" {{ old('product_form', $product->product_form) == 'Pallet' ? 'selected' : '' }}>@lang('public.pallet')</option>
                                                                    <option value="Hundredweight" {{ old('product_form', $product->product_form) == 'Hundredweight' ? 'selected' : '' }}>@lang('public.hundredweight')</option>
                                                                </select>
                                                            </div>
                                                            <div style="flex: 1;">
                                                                <label for="min_quantity" class="form-label">@lang('public.set_min_quantity_of_order')</label>
                                                                <input type="text" class="form-control" name="order_min_quantity" id="order_min_quantity" value="{{old('order_min_quantity', isset($product)?$product->order_min_quantity:null)}}" placeholder="@lang('public.set_min_quantity_of_order')">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="country" class="form-label">@lang('public.country')</label>
                                                        <select class="form-control font-sm select-style1 color-gray-700"  name="product_country">
                                                            <option value="" disabled>@lang('public.country')</option>
                                                            <option value="Afghanistan" {{ old('product_country', $product->product_country) == 'Afghanistan' ? 'selected' : '' }}>Afghanistan</option>
                                                            <option value="Åland Islands" {{ old('product_country', $product->product_country) == 'Åland Islands' ? 'selected' : '' }}>Åland Islands</option>
                                                            <option value="Albania" {{ old('product_country', $product->product_country) == 'Albania' ? 'selected' : '' }}>Albania</option>
                                                            <option value="Algeria" {{ old('product_country', $product->product_country) == 'Algeria' ? 'selected' : '' }}>Algeria</option>
                                                            <option value="American Samoa" {{ old('product_country', $product->product_country) == 'American Samoa' ? 'selected' : '' }}>American Samoa</option>
                                                            <option value="Andorra" {{ old('product_country', $product->product_country) == 'Andorra' ? 'selected' : '' }}>Andorra</option>
                                                            <option value="Angola" {{ old('product_country', $product->product_country) == 'Angola' ? 'selected' : '' }}>Angola</option>
                                                            <option value="Anguilla" {{ old('product_country', $product->product_country) == 'Anguilla' ? 'selected' : '' }}>Anguilla</option>
                                                            <option value="Antarctica" {{ old('product_country', $product->product_country) == 'Antarctica' ? 'selected' : '' }}>Antarctica</option>
                                                            <option value="Antigua and Barbuda" {{ old('product_country', $product->product_country) == 'Antigua and Barbuda' ? 'selected' : '' }}>Antigua and Barbuda</option>
                                                            <option value="Argentina" {{ old('product_country', $product->product_country) == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                                                            <option value="Armenia" {{ old('product_country', $product->product_country) == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                                                            <option value="Aruba" {{ old('product_country', $product->product_country) == 'Aruba' ? 'selected' : '' }}>Aruba</option>
                                                            <option value="Australia" {{ old('product_country', $product->product_country) == 'Australia' ? 'selected' : '' }}>Australia</option>
                                                            <option value="Austria" {{ old('product_country', $product->product_country) == 'Austria' ? 'selected' : '' }}>Austria</option>
                                                            <option value="Azerbaijan" {{ old('product_country', $product->product_country) == 'Azerbaijan' ? 'selected' : '' }}>Azerbaijan</option>
                                                            <option value="Bahamas" {{ old('product_country', $product->product_country) == 'Bahamas' ? 'selected' : '' }}>Bahamas</option>
                                                            <option value="Bahrain" {{ old('product_country', $product->product_country) == 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                                                            <option value="Bangladesh" {{ old('product_country', $product->product_country) == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                                                            <option value="Barbados" {{ old('product_country', $product->product_country) == 'Barbados' ? 'selected' : '' }}>Barbados</option>
                                                            <option value="Belarus" {{ old('product_country', $product->product_country) == 'Belarus' ? 'selected' : '' }}>Belarus</option>
                                                            <option value="Belgium" {{ old('product_country', $product->product_country) == 'Belgium' ? 'selected' : '' }}>Belgium</option>
                                                            <option value="Belize" {{ old('product_country', $product->product_country) == 'Belize' ? 'selected' : '' }}>Belize</option>
                                                            <option value="Benin" {{ old('product_country', $product->product_country) == 'Benin' ? 'selected' : '' }}>Benin</option>
                                                            <option value="Bermuda" {{ old('product_country', $product->product_country) == 'Bermuda' ? 'selected' : '' }}>Bermuda</option>
                                                            <option value="Bhutan" {{ old('product_country', $product->product_country) == 'Bhutan' ? 'selected' : '' }}>Bhutan</option>
                                                            <option value="Bolivia" {{ old('product_country', $product->product_country) == 'Bolivia' ? 'selected' : '' }}>Bolivia</option>
                                                            <option value="Bosnia and Herzegovina" {{ old('product_country', $product->product_country) == 'Bosnia and Herzegovina' ? 'selected' : '' }}>Bosnia and Herzegovina</option>
                                                            <option value="Botswana" {{ old('product_country', $product->product_country) == 'Botswana' ? 'selected' : '' }}>Botswana</option>
                                                            <option value="Bouvet Island" {{ old('product_country', $product->product_country) == 'Bouvet Island' ? 'selected' : '' }}>Bouvet Island</option>
                                                            <option value="Brazil" {{ old('product_country', $product->product_country) == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                                                            <option value="British Indian Ocean Territory" {{ old('product_country', $product->product_country) == 'British Indian Ocean Territory' ? 'selected' : '' }}>British Indian Ocean Territory</option>
                                                            <option value="Brunei Darussalam" {{ old('product_country', $product->product_country) == 'Brunei Darussalam' ? 'selected' : '' }}>Brunei Darussalam</option>
                                                            <option value="Bulgaria" {{ old('product_country', $product->product_country) == 'Bulgaria' ? 'selected' : '' }}>Bulgaria</option>
                                                            <option value="Burkina Faso" {{ old('product_country', $product->product_country) == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                                                            <option value="Burundi" {{ old('product_country', $product->product_country) == 'Burundi' ? 'selected' : '' }}>Burundi</option>
                                                            <option value="Cambodia" {{ old('product_country', $product->product_country) == 'Cambodia' ? 'selected' : '' }}>Cambodia</option>
                                                            <option value="Cameroon" {{ old('product_country', $product->product_country) == 'Cameroon' ? 'selected' : '' }}>Cameroon</option>
                                                            <option value="Canada" {{ old('product_country', $product->product_country) == 'Canada' ? 'selected' : '' }}>Canada</option>
                                                            <option value="Cape Verde" {{ old('product_country', $product->product_country) == 'Cape Verde' ? 'selected' : '' }}>Cape Verde</option>
                                                            <option value="Cayman Islands" {{ old('product_country', $product->product_country) == 'Cayman Islands' ? 'selected' : '' }}>Cayman Islands</option>
                                                            <option value="Central African Republic" {{ old('product_country', $product->product_country) == 'Central African Republic' ? 'selected' : '' }}>Central African Republic</option>
                                                            <option value="Chad" {{ old('product_country', $product->product_country) == 'Chad' ? 'selected' : '' }}>Chad</option>
                                                            <option value="Chile" {{ old('product_country', $product->product_country) == 'Chile' ? 'selected' : '' }}>Chile</option>
                                                            <option value="China" {{ old('product_country', $product->product_country) == 'China' ? 'selected' : '' }}>China</option>
                                                            <option value="Christmas Island" {{ old('product_country', $product->product_country) == 'Christmas Island' ? 'selected' : '' }}>Christmas Island</option>
                                                            <option value="Cocos (Keeling) Islands" {{ old('product_country', $product->product_country) == 'Cocos (Keeling) Islands' ? 'selected' : '' }}>Cocos (Keeling) Islands</option>
                                                            <option value="Colombia" {{ old('product_country', $product->product_country) == 'Colombia' ? 'selected' : '' }}>Colombia</option>
                                                            <option value="Comoros" {{ old('product_country', $product->product_country) == 'Comoros' ? 'selected' : '' }}>Comoros</option>
                                                            <option value="Congo" {{ old('product_country', $product->product_country) == 'Congo' ? 'selected' : '' }}>Congo</option>
                                                            <option value="Congo, The Democratic Republic of The" {{ old('product_country', $product->product_country) == 'Congo, The Democratic Republic of The' ? 'selected' : '' }}>Congo, The Democratic Republic of The</option>
                                                            <option value="Cook Islands" {{ old('product_country', $product->product_country) == 'Cook Islands' ? 'selected' : '' }}>Cook Islands</option>
                                                            <option value="Costa Rica" {{ old('product_country', $product->product_country) == 'Costa Rica' ? 'selected' : '' }}>Costa Rica</option>
                                                            <option value="Cote Divoire" {{ old('product_country', $product->product_country) == 'Cote Divoire' ? 'selected' : '' }}>Cote D'ivoire</option>
                                                            <option value="Croatia" {{ old('product_country', $product->product_country) == 'Croatia' ? 'selected' : '' }}>Croatia</option>
                                                            <option value="Cuba" {{ old('product_country', $product->product_country) == 'Cuba' ? 'selected' : '' }}>Cuba</option>
                                                            <option value="Cyprus" {{ old('product_country', $product->product_country) == 'Cyprus' ? 'selected' : '' }}>Cyprus</option>
                                                            <option value="Czech Republic" {{ old('product_country', $product->product_country) == 'Czech Republic' ? 'selected' : '' }}>Czech Republic</option>

                                                            <option value="Denmark" {{ old('product_country', $product->product_country) == 'Denmark' ? 'selected' : '' }}>Denmark</option>
                                                            <option value="Djibouti" {{ old('product_country', $product->product_country) == 'Djibouti' ? 'selected' : '' }}>Djibouti</option>
                                                            <option value="Dominica" {{ old('product_country', $product->product_country) == 'Dominica' ? 'selected' : '' }}>Dominica</option>
                                                            <option value="Dominican Republic" {{ old('product_country', $product->product_country) == 'Dominican Republic' ? 'selected' : '' }}>Dominican Republic</option>
                                                            <option value="Ecuador" {{ old('product_country', $product->product_country) == 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
                                                            <option value="Egypt" {{ old('product_country', $product->product_country) == 'Egypt' ? 'selected' : '' }}>Egypt</option>
                                                            <option value="El Salvador" {{ old('product_country', $product->product_country) == 'El Salvador' ? 'selected' : '' }}>El Salvador</option>
                                                            <option value="Equatorial Guinea" {{ old('product_country', $product->product_country) == 'Equatorial Guinea' ? 'selected' : '' }}>Equatorial Guinea</option>
                                                            <option value="Eritrea" {{ old('product_country', $product->product_country) == 'Eritrea' ? 'selected' : '' }}>Eritrea</option>
                                                            <option value="Estonia" {{ old('product_country', $product->product_country) == 'Estonia' ? 'selected' : '' }}>Estonia</option>
                                                            <option value="Ethiopia" {{ old('product_country', $product->product_country) == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                                                            <option value="Falkland Islands (Malvinas)" {{ old('product_country', $product->product_country) == 'Falkland Islands (Malvinas)' ? 'selected' : '' }}>Falkland Islands (Malvinas)</option>
                                                            <option value="Faroe Islands" {{ old('product_country', $product->product_country) == 'Faroe Islands' ? 'selected' : '' }}>Faroe Islands</option>
                                                            <option value="Fiji" {{ old('product_country', $product->product_country) == 'Fiji' ? 'selected' : '' }}>Fiji</option>
                                                            <option value="Finland" {{ old('product_country', $product->product_country) == 'Finland' ? 'selected' : '' }}>Finland</option>
                                                            <option value="France" {{ old('product_country', $product->product_country) == 'France' ? 'selected' : '' }}>France</option>
                                                            <option value="French Guiana" {{ old('product_country', $product->product_country) == 'French Guiana' ? 'selected' : '' }}>French Guiana</option>
                                                            <option value="French Polynesia" {{ old('product_country', $product->product_country) == 'French Polynesia' ? 'selected' : '' }}>French Polynesia</option>
                                                            <option value="French Southern Territories" {{ old('product_country', $product->product_country) == 'French Southern Territories' ? 'selected' : '' }}>French Southern Territories</option>

                                                            <option value="Gabon" {{ old('product_country', $product->product_country) == 'Gabon' ? 'selected' : '' }}>Gabon</option>
                                                            <option value="Gambia" {{ old('product_country', $product->product_country) == 'Gambia' ? 'selected' : '' }}>Gambia</option>
                                                            <option value="Georgia" {{ old('product_country', $product->product_country) == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                                                            <option value="Germany" {{ old('product_country', $product->product_country) == 'Germany' ? 'selected' : '' }}>Germany</option>
                                                            <option value="Ghana" {{ old('product_country', $product->product_country) == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                                            <option value="Gibraltar" {{ old('product_country', $product->product_country) == 'Gibraltar' ? 'selected' : '' }}>Gibraltar</option>
                                                            <option value="Greece" {{ old('product_country', $product->product_country) == 'Greece' ? 'selected' : '' }}>Greece</option>
                                                            <option value="Greenland" {{ old('product_country', $product->product_country) == 'Greenland' ? 'selected' : '' }}>Greenland</option>
                                                            <option value="Grenada" {{ old('product_country', $product->product_country) == 'Grenada' ? 'selected' : '' }}>Grenada</option>
                                                            <option value="Guadeloupe" {{ old('product_country', $product->product_country) == 'Guadeloupe' ? 'selected' : '' }}>Guadeloupe</option>
                                                            <option value="Guam" {{ old('product_country', $product->product_country) == 'Guam' ? 'selected' : '' }}>Guam</option>
                                                            <option value="Guatemala" {{ old('product_country', $product->product_country) == 'Guatemala' ? 'selected' : '' }}>Guatemala</option>
                                                            <option value="Guernsey" {{ old('product_country', $product->product_country) == 'Guernsey' ? 'selected' : '' }}>Guernsey</option>
                                                            <option value="Guinea" {{ old('product_country', $product->product_country) == 'Guinea' ? 'selected' : '' }}>Guinea</option>
                                                            <option value="Guinea-bissau" {{ old('product_country', $product->product_country) == 'Guinea-bissau' ? 'selected' : '' }}>Guinea-bissau</option>
                                                            <option value="Guyana" {{ old('product_country', $product->product_country) == 'Guyana' ? 'selected' : '' }}>Guyana</option>
                                                            <option value="Haiti" {{ old('product_country', $product->product_country) == 'Haiti' ? 'selected' : '' }}>Haiti</option>
                                                            <option value="Heard Island and Mcdonald Islands" {{ old('product_country', $product->product_country) == 'Heard Island and Mcdonald Islands' ? 'selected' : '' }}>Heard Island and Mcdonald Islands</option>
                                                            <option value="Holy See (Vatican City State)" {{ old('product_country', $product->product_country) == 'Holy See (Vatican City State)' ? 'selected' : '' }}>Holy See (Vatican City State)</option>
                                                            <option value="Honduras" {{ old('product_country', $product->product_country) == 'Honduras' ? 'selected' : '' }}>Honduras</option>
                                                            <option value="Hong Kong" {{ old('product_country', $product->product_country) == 'Hong Kong' ? 'selected' : '' }}>Hong Kong</option>
                                                            <option value="Hungary" {{ old('product_country', $product->product_country) == 'Hungary' ? 'selected' : '' }}>Hungary</option>

                                                            <option value="Iceland" {{ old('product_country', $product->product_country) == 'Iceland' ? 'selected' : '' }}>Iceland</option>
                                                            <option value="India" {{ old('product_country', $product->product_country) == 'India' ? 'selected' : '' }}>India</option>
                                                            <option value="Indonesia" {{ old('product_country', $product->product_country) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                                            <option value="Iran, Islamic Republic of" {{ old('product_country', $product->product_country) == 'Iran, Islamic Republic of' ? 'selected' : '' }}>Iran, Islamic Republic of</option>
                                                            <option value="Iraq" {{ old('product_country', $product->product_country) == 'Iraq' ? 'selected' : '' }}>Iraq</option>
                                                            <option value="Ireland" {{ old('product_country', $product->product_country) == 'Ireland' ? 'selected' : '' }}>Ireland</option>
                                                            <option value="Isle of Man" {{ old('product_country', $product->product_country) == 'Isle of Man' ? 'selected' : '' }}>Isle of Man</option>
                                                            <option value="Israel" {{ old('product_country', $product->product_country) == 'Israel' ? 'selected' : '' }}>Israel</option>
                                                            <option value="Italy" {{ old('product_country', $product->product_country) == 'Italy' ? 'selected' : '' }}>Italy</option>
                                                            <option value="Jamaica" {{ old('product_country', $product->product_country) == 'Jamaica' ? 'selected' : '' }}>Jamaica</option>
                                                            <option value="Japan" {{ old('product_country', $product->product_country) == 'Japan' ? 'selected' : '' }}>Japan</option>
                                                            <option value="Jersey" {{ old('product_country', $product->product_country) == 'Jersey' ? 'selected' : '' }}>Jersey</option>
                                                            <option value="Jordan" {{ old('product_country', $product->product_country) == 'Jordan' ? 'selected' : '' }}>Jordan</option>
                                                            <option value="Kazakhstan" {{ old('product_country', $product->product_country) == 'Kazakhstan' ? 'selected' : '' }}>Kazakhstan</option>
                                                            <option value="Kenya" {{ old('product_country', $product->product_country) == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                                            <option value="Kiribati" {{ old('product_country', $product->product_country) == 'Kiribati' ? 'selected' : '' }}>Kiribati</option>
                                                            <option value="Korea, Democratic People's Republic of" {{ old('product_country', $product->product_country) == 'Korea, Democratic People\'s Republic of' ? 'selected' : '' }}>Korea, Democratic People's Republic of</option>
                                                            <option value="Korea, Republic of" {{ old('product_country', $product->product_country) == 'Korea, Republic of' ? 'selected' : '' }}>Korea, Republic of</option>
                                                            <option value="Kuwait" {{ old('product_country', $product->product_country) == 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                                                            <option value="Kyrgyzstan" {{ old('product_country', $product->product_country) == 'Kyrgyzstan' ? 'selected' : '' }}>Kyrgyzstan</option>

                                                            <option value="Lao People's Democratic Republic" {{ old('product_country', $product->product_country) == "Lao People's Democratic Republic" ? 'selected' : '' }}>Lao People's Democratic Republic</option>
                                                            <option value="Latvia" {{ old('product_country', $product->product_country) == 'Latvia' ? 'selected' : '' }}>Latvia</option>
                                                            <option value="Lebanon" {{ old('product_country', $product->product_country) == 'Lebanon' ? 'selected' : '' }}>Lebanon</option>
                                                            <option value="Lesotho" {{ old('product_country', $product->product_country) == 'Lesotho' ? 'selected' : '' }}>Lesotho</option>
                                                            <option value="Liberia" {{ old('product_country', $product->product_country) == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                                                            <option value="Libyan Arab Jamahiriya" {{ old('product_country', $product->product_country) == 'Libyan Arab Jamahiriya' ? 'selected' : '' }}>Libyan Arab Jamahiriya</option>
                                                            <option value="Liechtenstein" {{ old('product_country', $product->product_country) == 'Liechtenstein' ? 'selected' : '' }}>Liechtenstein</option>
                                                            <option value="Lithuania" {{ old('product_country', $product->product_country) == 'Lithuania' ? 'selected' : '' }}>Lithuania</option>
                                                            <option value="Luxembourg" {{ old('product_country', $product->product_country) == 'Luxembourg' ? 'selected' : '' }}>Luxembourg</option>
                                                            <option value="Macao" {{ old('product_country', $product->product_country) == 'Macao' ? 'selected' : '' }}>Macao</option>
                                                            <option value="Macedonia, The Former Yugoslav Republic of" {{ old('product_country', $product->product_country) == 'Macedonia, The Former Yugoslav Republic of' ? 'selected' : '' }}>Macedonia, The Former Yugoslav Republic of</option>
                                                            <option value="Madagascar" {{ old('product_country', $product->product_country) == 'Madagascar' ? 'selected' : '' }}>Madagascar</option>
                                                            <option value="Malawi" {{ old('product_country', $product->product_country) == 'Malawi' ? 'selected' : '' }}>Malawi</option>
                                                            <option value="Malaysia" {{ old('product_country', $product->product_country) == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                                                            <option value="Maldives" {{ old('product_country', $product->product_country) == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                                                            <option value="Mali" {{ old('product_country', $product->product_country) == 'Mali' ? 'selected' : '' }}>Mali</option>
                                                            <option value="Malta" {{ old('product_country', $product->product_country) == 'Malta' ? 'selected' : '' }}>Malta</option>
                                                            <option value="Marshall Islands" {{ old('product_country', $product->product_country) == 'Marshall Islands' ? 'selected' : '' }}>Marshall Islands</option>
                                                            <option value="Martinique" {{ old('product_country', $product->product_country) == 'Martinique' ? 'selected' : '' }}>Martinique</option>
                                                            <option value="Mauritania" {{ old('product_country', $product->product_country) == 'Mauritania' ? 'selected' : '' }}>Mauritania</option>
                                                            <option value="Mauritius" {{ old('product_country', $product->product_country) == 'Mauritius' ? 'selected' : '' }}>Mauritius</option>
                                                            <option value="Mayotte" {{ old('product_country', $product->product_country) == 'Mayotte' ? 'selected' : '' }}>Mayotte</option>
                                                            <option value="Mexico" {{ old('product_country', $product->product_country) == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                                                            <option value="Micronesia, Federated States of" {{ old('product_country', $product->product_country) == 'Micronesia, Federated States of' ? 'selected' : '' }}>Micronesia, Federated States of</option>
                                                            <option value="Moldova, Republic of" {{ old('product_country', $product->product_country) == 'Moldova, Republic of' ? 'selected' : '' }}>Moldova, Republic of</option>
                                                            <option value="Monaco" {{ old('product_country', $product->product_country) == 'Monaco' ? 'selected' : '' }}>Monaco</option>
                                                            <option value="Mongolia" {{ old('product_country', $product->product_country) == 'Mongolia' ? 'selected' : '' }}>Mongolia</option>
                                                            <option value="Montenegro" {{ old('product_country', $product->product_country) == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                                                            <option value="Montserrat" {{ old('product_country', $product->product_country) == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                                                            <option value="Morocco" {{ old('product_country', $product->product_country) == 'Morocco' ? 'selected' : '' }}>Morocco</option>
                                                            <option value="Mozambique" {{ old('product_country', $product->product_country) == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                                                            <option value="Myanmar" {{ old('product_country', $product->product_country) == 'Myanmar' ? 'selected' : '' }}>Myanmar</option>

                                                            <option value="Namibia" {{ old('product_country', $product->product_country) == 'Namibia' ? 'selected' : '' }}>Namibia</option>
                                                            <option value="Nauru" {{ old('product_country', $product->product_country) == 'Nauru' ? 'selected' : '' }}>Nauru</option>
                                                            <option value="Nepal" {{ old('product_country', $product->product_country) == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                                                            <option value="Netherlands" {{ old('product_country', $product->product_country) == 'Netherlands' ? 'selected' : '' }}>Netherlands</option>
                                                            <option value="Netherlands Antilles" {{ old('product_country', $product->product_country) == 'Netherlands Antilles' ? 'selected' : '' }}>Netherlands Antilles</option>
                                                            <option value="New Caledonia" {{ old('product_country', $product->product_country) == 'New Caledonia' ? 'selected' : '' }}>New Caledonia</option>
                                                            <option value="New Zealand" {{ old('product_country', $product->product_country) == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                                                            <option value="Nicaragua" {{ old('product_country', $product->product_country) == 'Nicaragua' ? 'selected' : '' }}>Nicaragua</option>
                                                            <option value="Niger" {{ old('product_country', $product->product_country) == 'Niger' ? 'selected' : '' }}>Niger</option>
                                                            <option value="Nigeria" {{ old('product_country', $product->product_country) == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                                            <option value="Niue" {{ old('product_country', $product->product_country) == 'Niue' ? 'selected' : '' }}>Niue</option>
                                                            <option value="Norfolk Island" {{ old('product_country', $product->product_country) == 'Norfolk Island' ? 'selected' : '' }}>Norfolk Island</option>
                                                            <option value="Northern Mariana Islands" {{ old('product_country', $product->product_country) == 'Northern Mariana Islands' ? 'selected' : '' }}>Northern Mariana Islands</option>
                                                            <option value="Norway" {{ old('product_country', $product->product_country) == 'Norway' ? 'selected' : '' }}>Norway</option>
                                                            <option value="Oman" {{ old('product_country', $product->product_country) == 'Oman' ? 'selected' : '' }}>Oman</option>
                                                            <option value="Pakistan" {{ old('product_country', $product->product_country) == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                                            <option value="Palau" {{ old('product_country', $product->product_country) == 'Palau' ? 'selected' : '' }}>Palau</option>
                                                            <option value="Palestinian Territory, Occupied" {{ old('product_country', $product->product_country) == 'Palestinian Territory, Occupied' ? 'selected' : '' }}>Palestinian Territory, Occupied</option>
                                                            <option value="Panama" {{ old('product_country', $product->product_country) == 'Panama' ? 'selected' : '' }}>Panama</option>
                                                            <option value="Papua New Guinea" {{ old('product_country', $product->product_country) == 'Papua New Guinea' ? 'selected' : '' }}>Papua New Guinea</option>
                                                            <option value="Paraguay" {{ old('product_country', $product->product_country) == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
                                                            <option value="Peru" {{ old('product_country', $product->product_country) == 'Peru' ? 'selected' : '' }}>Peru</option>
                                                            <option value="Philippines" {{ old('product_country', $product->product_country) == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                                                            <option value="Pitcairn" {{ old('product_country', $product->product_country) == 'Pitcairn' ? 'selected' : '' }}>Pitcairn</option>
                                                            <option value="Poland" {{ old('product_country', $product->product_country) == 'Poland' ? 'selected' : '' }}>Poland</option>
                                                            <option value="Portugal" {{ old('product_country', $product->product_country) == 'Portugal' ? 'selected' : '' }}>Portugal</option>
                                                            <option value="Puerto Rico" {{ old('product_country', $product->product_country) == 'Puerto Rico' ? 'selected' : '' }}>Puerto Rico</option>

                                                            <option value="Qatar" {{ old('product_country', $product->product_country) == 'Qatar' ? 'selected' : '' }}>Qatar</option>
                                                            <option value="Reunion" {{ old('product_country', $product->product_country) == 'Reunion' ? 'selected' : '' }}>Reunion</option>
                                                            <option value="Romania" {{ old('product_country', $product->product_country) == 'Romania' ? 'selected' : '' }}>Romania</option>
                                                            <option value="Russian Federation" {{ old('product_country', $product->product_country) == 'Russian Federation' ? 'selected' : '' }}>Russian Federation</option>
                                                            <option value="Rwanda" {{ old('product_country', $product->product_country) == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                                                            <option value="Saint Helena" {{ old('product_country', $product->product_country) == 'Saint Helena' ? 'selected' : '' }}>Saint Helena</option>
                                                            <option value="Saint Kitts and Nevis" {{ old('product_country', $product->product_country) == 'Saint Kitts and Nevis' ? 'selected' : '' }}>Saint Kitts and Nevis</option>
                                                            <option value="Saint Lucia" {{ old('product_country', $product->product_country) == 'Saint Lucia' ? 'selected' : '' }}>Saint Lucia</option>
                                                            <option value="Saint Pierre and Miquelon" {{ old('product_country', $product->product_country) == 'Saint Pierre and Miquelon' ? 'selected' : '' }}>Saint Pierre and Miquelon</option>
                                                            <option value="Saint Vincent and The Grenadines" {{ old('product_country', $product->product_country) == 'Saint Vincent and The Grenadines' ? 'selected' : '' }}>Saint Vincent and The Grenadines</option>
                                                            <option value="Samoa" {{ old('product_country', $product->product_country) == 'Samoa' ? 'selected' : '' }}>Samoa</option>
                                                            <option value="San Marino" {{ old('product_country', $product->product_country) == 'San Marino' ? 'selected' : '' }}>San Marino</option>
                                                            <option value="Sao Tome and Principe" {{ old('product_country', $product->product_country) == 'Sao Tome and Principe' ? 'selected' : '' }}>Sao Tome and Principe</option>
                                                            <option value="Saudi Arabia" {{ old('product_country', $product->product_country) == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                                                            <option value="Senegal" {{ old('product_country', $product->product_country) == 'Senegal' ? 'selected' : '' }}>Senegal</option>
                                                            <option value="Serbia" {{ old('product_country', $product->product_country) == 'Serbia' ? 'selected' : '' }}>Serbia</option>
                                                            <option value="Seychelles" {{ old('product_country', $product->product_country) == 'Seychelles' ? 'selected' : '' }}>Seychelles</option>
                                                            <option value="Sierra Leone" {{ old('product_country', $product->product_country) == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                                                            <option value="Singapore" {{ old('product_country', $product->product_country) == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                                            <option value="Slovakia" {{ old('product_country', $product->product_country) == 'Slovakia' ? 'selected' : '' }}>Slovakia</option>
                                                            <option value="Slovenia" {{ old('product_country', $product->product_country) == 'Slovenia' ? 'selected' : '' }}>Slovenia</option>
                                                            <option value="Solomon Islands" {{ old('product_country', $product->product_country) == 'Solomon Islands' ? 'selected' : '' }}>Solomon Islands</option>
                                                            <option value="Somalia" {{ old('product_country', $product->product_country) == 'Somalia' ? 'selected' : '' }}>Somalia</option>
                                                            <option value="South Africa" {{ old('product_country', $product->product_country) == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                                            <option value="South Georgia and The South Sandwich Islands" {{ old('product_country', $product->product_country) == 'South Georgia and The South Sandwich Islands' ? 'selected' : '' }}>South Georgia and The South Sandwich Islands</option>
                                                            <option value="Spain" {{ old('product_country', $product->product_country) == 'Spain' ? 'selected' : '' }}>Spain</option>
                                                            <option value="Sri Lanka" {{ old('product_country', $product->product_country) == 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                                                            <option value="Sudan" {{ old('product_country', $product->product_country) == 'Sudan' ? 'selected' : '' }}>Sudan</option>
                                                            <option value="Suriname" {{ old('product_country', $product->product_country) == 'Suriname' ? 'selected' : '' }}>Suriname</option>
                                                            <option value="Svalbard and Jan Mayen" {{ old('product_country', $product->product_country) == 'Svalbard and Jan Mayen' ? 'selected' : '' }}>Svalbard and Jan Mayen</option>
                                                            <option value="Swaziland" {{ old('product_country', $product->product_country) == 'Swaziland' ? 'selected' : '' }}>Swaziland</option>
                                                            <option value="Sweden" {{ old('product_country', $product->product_country) == 'Sweden' ? 'selected' : '' }}>Sweden</option>
                                                            <option value="Switzerland" {{ old('product_country', $product->product_country) == 'Switzerland' ? 'selected' : '' }}>Switzerland</option>
                                                            <option value="Syrian Arab Republic" {{ old('product_country', $product->product_country) == 'Syrian Arab Republic' ? 'selected' : '' }}>Syrian Arab Republic</option>

                                                            <option value="Taiwan" {{ old('product_country', $product->product_country) == 'Taiwan' ? 'selected' : '' }}>Taiwan</option>
                                                            <option value="Tajikistan" {{ old('product_country', $product->product_country) == 'Tajikistan' ? 'selected' : '' }}>Tajikistan</option>
                                                            <option value="Tanzania, United Republic of" {{ old('product_country', $product->product_country) == 'Tanzania, United Republic of' ? 'selected' : '' }}>Tanzania, United Republic of</option>
                                                            <option value="Thailand" {{ old('product_country', $product->product_country) == 'Thailand' ? 'selected' : '' }}>Thailand</option>
                                                            <option value="Timor-leste" {{ old('product_country', $product->product_country) == 'Timor-leste' ? 'selected' : '' }}>Timor-leste</option>
                                                            <option value="Togo" {{ old('product_country', $product->product_country) == 'Togo' ? 'selected' : '' }}>Togo</option>
                                                            <option value="Tokelau" {{ old('product_country', $product->product_country) == 'Tokelau' ? 'selected' : '' }}>Tokelau</option>
                                                            <option value="Tonga" {{ old('product_country', $product->product_country) == 'Tonga' ? 'selected' : '' }}>Tonga</option>
                                                            <option value="Trinidad and Tobago" {{ old('product_country', $product->product_country) == 'Trinidad and Tobago' ? 'selected' : '' }}>Trinidad and Tobago</option>
                                                            <option value="Tunisia" {{ old('product_country', $product->product_country) == 'Tunisia' ? 'selected' : '' }}>Tunisia</option>
                                                            <option value="Turkey" {{ old('product_country', $product->product_country) == 'Turkey' ? 'selected' : '' }}>Turkey</option>
                                                            <option value="Turkmenistan" {{ old('product_country', $product->product_country) == 'Turkmenistan' ? 'selected' : '' }}>Turkmenistan</option>
                                                            <option value="Turks and Caicos Islands" {{ old('product_country', $product->product_country) == 'Turks and Caicos Islands' ? 'selected' : '' }}>Turks and Caicos Islands</option>
                                                            <option value="Tuvalu" {{ old('product_country', $product->product_country) == 'Tuvalu' ? 'selected' : '' }}>Tuvalu</option>
                                                            <option value="Uganda" {{ old('product_country', $product->product_country) == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                                                            <option value="Ukraine" {{ old('product_country', $product->product_country) == 'Ukraine' ? 'selected' : '' }}>Ukraine</option>
                                                            <option value="United Arab Emirates" {{ old('product_country', $product->product_country) == 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                                                            <option value="United Kingdom" {{ old('product_country', $product->product_country) == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                                            <option value="United States" {{ old('product_country', $product->product_country) == 'United States' ? 'selected' : '' }}>United States</option>
                                                            <option value="United States Minor Outlying Islands" {{ old('product_country', $product->product_country) == 'United States Minor Outlying Islands' ? 'selected' : '' }}>United States Minor Outlying Islands</option>
                                                            <option value="Uruguay" {{ old('product_country', $product->product_country) == 'Uruguay' ? 'selected' : '' }}>Uruguay</option>
                                                            <option value="Uzbekistan" {{ old('product_country', $product->product_country) == 'Uzbekistan' ? 'selected' : '' }}>Uzbekistan</option>
                                                            <option value="Vanuatu" {{ old('product_country', $product->product_country) == 'Vanuatu' ? 'selected' : '' }}>Vanuatu</option>
                                                            <option value="Venezuela" {{ old('product_country', $product->product_country) == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                                                            <option value="Viet Nam" {{ old('product_country', $product->product_country) == 'Viet Nam' ? 'selected' : '' }}>Viet Nam</option>
                                                            <option value="Virgin Islands, British" {{ old('product_country', $product->product_country) == 'Virgin Islands, British' ? 'selected' : '' }}>Virgin Islands, British</option>
                                                            <option value="Virgin Islands, U.S." {{ old('product_country', $product->product_country) == 'Virgin Islands, U.S.' ? 'selected' : '' }}>Virgin Islands, U.S.</option>
                                                            <option value="Wallis and Futuna" {{ old('product_country', $product->product_country) == 'Wallis and Futuna' ? 'selected' : '' }}>Wallis and Futuna</option>
                                                            <option value="Western Sahara" {{ old('product_country', $product->product_country) == 'Western Sahara' ? 'selected' : '' }}>Western Sahara</option>
                                                            <option value="Yemen" {{ old('product_country', $product->product_country) == 'Yemen' ? 'selected' : '' }}>Yemen</option>
                                                            <option value="Zambia" {{ old('product_country', $product->product_country) == 'Zambia' ? 'selected' : '' }}>Zambia</option>
                                                            <option value="Zimbabwe" {{ old('product_country', $product->product_country) == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="country" class="form-label">@lang('public.deliver_to')</label>
                                                        <select class="form-control font-sm select-style1 color-gray-700" id="js-example-basic-hide-search-multi" name="countries[]" multiple="multiple">
                                                            <optgroup label="Sepecific Region">
                                                                <option value="all">All over the world</option>
                                                                <option value="all_over_arabs">All over the Arabs Country</option>
                                                                <option value="all_over_asia">All over the Asia</option>
                                                                <option value="all_over_europe">All over the Europe</option>
                                                                <option value="all_over_america">All over the America</option>
                                                            </optgroup>
                                                            <optgroup label="Select Individual Country">
                                                                <option value="Afghanistan">Afghanistan</option>
                                                                <option value="Åland Islands">Åland Islands</option>
                                                                <option value="Albania">Albania</option>
                                                                <option value="Algeria">Algeria</option>
                                                                <option value="American Samoa">American Samoa</option>
                                                                <option value="Andorra">Andorra</option>
                                                                <option value="Angola">Angola</option>
                                                                <option value="Anguilla">Anguilla</option>
                                                                <option value="Antarctica">Antarctica</option>
                                                                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                                                <option value="Argentina">Argentina</option>
                                                                <option value="Armenia">Armenia</option>
                                                                <option value="Aruba">Aruba</option>
                                                                <option value="Australia">Australia</option>
                                                                <option value="Austria">Austria</option>
                                                                <option value="Azerbaijan">Azerbaijan</option>
                                                                <option value="Bahamas">Bahamas</option>
                                                                <option value="Bahrain">Bahrain</option>
                                                                <option value="Bangladesh">Bangladesh</option>
                                                                <option value="Barbados">Barbados</option>
                                                                <option value="Belarus">Belarus</option>
                                                                <option value="Belgium">Belgium</option>
                                                                <option value="Belize">Belize</option>
                                                                <option value="Benin">Benin</option>
                                                                <option value="Bermuda">Bermuda</option>
                                                                <option value="Bhutan">Bhutan</option>
                                                                <option value="Bolivia">Bolivia</option>
                                                                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                                                <option value="Botswana">Botswana</option>
                                                                <option value="Bouvet Island">Bouvet Island</option>
                                                                <option value="Brazil">Brazil</option>
                                                                <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                                                <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                                <option value="Bulgaria">Bulgaria</option>
                                                                <option value="Burkina Faso">Burkina Faso</option>
                                                                <option value="Burundi">Burundi</option>
                                                                <option value="Cambodia">Cambodia</option>
                                                                <option value="Cameroon">Cameroon</option>
                                                                <option value="Canada">Canada</option>
                                                                <option value="Cape Verde">Cape Verde</option>
                                                                <option value="Cayman Islands">Cayman Islands</option>
                                                                <option value="Central African Republic">Central African Republic</option>
                                                                <option value="Chad">Chad</option>
                                                                <option value="Chile">Chile</option>
                                                                <option value="China">China</option>
                                                                <option value="Christmas Island">Christmas Island</option>
                                                                <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                                                <option value="Colombia">Colombia</option>
                                                                <option value="Comoros">Comoros</option>
                                                                <option value="Congo">Congo</option>
                                                                <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                                                                <option value="Cook Islands">Cook Islands</option>
                                                                <option value="Costa Rica">Costa Rica</option>
                                                                <option value="Cote D'ivoire">Cote D'ivoire</option>
                                                                <option value="Croatia">Croatia</option>
                                                                <option value="Cuba">Cuba</option>
                                                                <option value="Cyprus">Cyprus</option>
                                                                <option value="Czech Republic">Czech Republic</option>
                                                                <option value="Denmark">Denmark</option>
                                                                <option value="Djibouti">Djibouti</option>
                                                                <option value="Dominica">Dominica</option>
                                                                <option value="Dominican Republic">Dominican Republic</option>
                                                                <option value="Ecuador">Ecuador</option>
                                                                <option value="Egypt">Egypt</option>
                                                                <option value="El Salvador">El Salvador</option>
                                                                <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                                <option value="Eritrea">Eritrea</option>
                                                                <option value="Estonia">Estonia</option>
                                                                <option value="Ethiopia">Ethiopia</option>
                                                                <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                                                <option value="Faroe Islands">Faroe Islands</option>
                                                                <option value="Fiji">Fiji</option>
                                                                <option value="Finland">Finland</option>
                                                                <option value="France">France</option>
                                                                <option value="French Guiana">French Guiana</option>
                                                                <option value="French Polynesia">French Polynesia</option>
                                                                <option value="French Southern Territories">French Southern Territories</option>
                                                                <option value="Gabon">Gabon</option>
                                                                <option value="Gambia">Gambia</option>
                                                                <option value="Georgia">Georgia</option>
                                                                <option value="Germany">Germany</option>
                                                                <option value="Ghana">Ghana</option>
                                                                <option value="Gibraltar">Gibraltar</option>
                                                                <option value="Greece">Greece</option>
                                                                <option value="Greenland">Greenland</option>
                                                                <option value="Grenada">Grenada</option>
                                                                <option value="Guadeloupe">Guadeloupe</option>
                                                                <option value="Guam">Guam</option>
                                                                <option value="Guatemala">Guatemala</option>
                                                                <option value="Guernsey">Guernsey</option>
                                                                <option value="Guinea">Guinea</option>
                                                                <option value="Guinea-bissau">Guinea-bissau</option>
                                                                <option value="Guyana">Guyana</option>
                                                                <option value="Haiti">Haiti</option>
                                                                <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                                                                <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                                                <option value="Honduras">Honduras</option>
                                                                <option value="Hong Kong">Hong Kong</option>
                                                                <option value="Hungary">Hungary</option>
                                                                <option value="Iceland">Iceland</option>
                                                                <option value="India">India</option>
                                                                <option value="Indonesia">Indonesia</option>
                                                                <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                                                                <option value="Iraq">Iraq</option>
                                                                <option value="Ireland">Ireland</option>
                                                                <option value="Isle of Man">Isle of Man</option>
                                                                <option value="Israel">Israel</option>
                                                                <option value="Italy">Italy</option>
                                                                <option value="Jamaica">Jamaica</option>
                                                                <option value="Japan">Japan</option>
                                                                <option value="Jersey">Jersey</option>
                                                                <option value="Jordan">Jordan</option>
                                                                <option value="Kazakhstan">Kazakhstan</option>
                                                                <option value="Kenya">Kenya</option>
                                                                <option value="Kiribati">Kiribati</option>
                                                                <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                                                                <option value="Korea, Republic of">Korea, Republic of</option>
                                                                <option value="Kuwait">Kuwait</option>
                                                                <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                                <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                                                <option value="Latvia">Latvia</option>
                                                                <option value="Lebanon">Lebanon</option>
                                                                <option value="Lesotho">Lesotho</option>
                                                                <option value="Liberia">Liberia</option>
                                                                <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                                                                <option value="Liechtenstein">Liechtenstein</option>
                                                                <option value="Lithuania">Lithuania</option>
                                                                <option value="Luxembourg">Luxembourg</option>
                                                                <option value="Macao">Macao</option>
                                                                <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                                                                <option value="Madagascar">Madagascar</option>
                                                                <option value="Malawi">Malawi</option>
                                                                <option value="Malaysia">Malaysia</option>
                                                                <option value="Maldives">Maldives</option>
                                                                <option value="Mali">Mali</option>
                                                                <option value="Malta">Malta</option>
                                                                <option value="Marshall Islands">Marshall Islands</option>
                                                                <option value="Martinique">Martinique</option>
                                                                <option value="Mauritania">Mauritania</option>
                                                                <option value="Mauritius">Mauritius</option>
                                                                <option value="Mayotte">Mayotte</option>
                                                                <option value="Mexico">Mexico</option>
                                                                <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                                                                <option value="Moldova, Republic of">Moldova, Republic of</option>
                                                                <option value="Monaco">Monaco</option>
                                                                <option value="Mongolia">Mongolia</option>
                                                                <option value="Montenegro">Montenegro</option>
                                                                <option value="Montserrat">Montserrat</option>
                                                                <option value="Morocco">Morocco</option>
                                                                <option value="Mozambique">Mozambique</option>
                                                                <option value="Myanmar">Myanmar</option>
                                                                <option value="Namibia">Namibia</option>
                                                                <option value="Nauru">Nauru</option>
                                                                <option value="Nepal">Nepal</option>
                                                                <option value="Netherlands">Netherlands</option>
                                                                <option value="Netherlands Antilles">Netherlands Antilles</option>
                                                                <option value="New Caledonia">New Caledonia</option>
                                                                <option value="New Zealand">New Zealand</option>
                                                                <option value="Nicaragua">Nicaragua</option>
                                                                <option value="Niger">Niger</option>
                                                                <option value="Nigeria">Nigeria</option>
                                                                <option value="Niue">Niue</option>
                                                                <option value="Norfolk Island">Norfolk Island</option>
                                                                <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                                                <option value="Norway">Norway</option>
                                                                <option value="Oman">Oman</option>
                                                                <option value="Pakistan">Pakistan</option>
                                                                <option value="Palau">Palau</option>
                                                                <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                                                                <option value="Panama">Panama</option>
                                                                <option value="Papua New Guinea">Papua New Guinea</option>
                                                                <option value="Paraguay">Paraguay</option>
                                                                <option value="Peru">Peru</option>
                                                                <option value="Philippines">Philippines</option>
                                                                <option value="Pitcairn">Pitcairn</option>
                                                                <option value="Poland">Poland</option>
                                                                <option value="Portugal">Portugal</option>
                                                                <option value="Puerto Rico">Puerto Rico</option>
                                                                <option value="Qatar">Qatar</option>
                                                                <option value="Reunion">Reunion</option>
                                                                <option value="Romania">Romania</option>
                                                                <option value="Russian Federation">Russian Federation</option>
                                                                <option value="Rwanda">Rwanda</option>
                                                                <option value="Saint Helena">Saint Helena</option>
                                                                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                                                <option value="Saint Lucia">Saint Lucia</option>
                                                                <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                                                <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                                                                <option value="Samoa">Samoa</option>
                                                                <option value="San Marino">San Marino</option>
                                                                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                                                <option value="Saudi Arabia">Saudi Arabia</option>
                                                                <option value="Senegal">Senegal</option>
                                                                <option value="Serbia">Serbia</option>
                                                                <option value="Seychelles">Seychelles</option>
                                                                <option value="Sierra Leone">Sierra Leone</option>
                                                                <option value="Singapore">Singapore</option>
                                                                <option value="Slovakia">Slovakia</option>
                                                                <option value="Slovenia">Slovenia</option>
                                                                <option value="Solomon Islands">Solomon Islands</option>
                                                                <option value="Somalia">Somalia</option>
                                                                <option value="South Africa">South Africa</option>
                                                                <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                                                                <option value="Spain">Spain</option>
                                                                <option value="Sri Lanka">Sri Lanka</option>
                                                                <option value="Sudan">Sudan</option>
                                                                <option value="Suriname">Suriname</option>
                                                                <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                                                <option value="Swaziland">Swaziland</option>
                                                                <option value="Sweden">Sweden</option>
                                                                <option value="Switzerland">Switzerland</option>
                                                                <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                                                                <option value="Taiwan">Taiwan</option>
                                                                <option value="Tajikistan">Tajikistan</option>
                                                                <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                                                                <option value="Thailand">Thailand</option>
                                                                <option value="Timor-leste">Timor-leste</option>
                                                                <option value="Togo">Togo</option>
                                                                <option value="Tokelau">Tokelau</option>
                                                                <option value="Tonga">Tonga</option>
                                                                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                                                <option value="Tunisia">Tunisia</option>
                                                                <option value="Turkey">Turkey</option>
                                                                <option value="Turkmenistan">Turkmenistan</option>
                                                                <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                                                <option value="Tuvalu">Tuvalu</option>
                                                                <option value="Uganda">Uganda</option>
                                                                <option value="Ukraine">Ukraine</option>
                                                                <option value="United Arab Emirates">United Arab Emirates</option>
                                                                <option value="United Kingdom">United Kingdom</option>
                                                                <option value="United States">United States</option>
                                                                <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                                                <option value="Uruguay">Uruguay</option>
                                                                <option value="Uzbekistan">Uzbekistan</option>
                                                                <option value="Vanuatu">Vanuatu</option>
                                                                <option value="Venezuela">Venezuela</option>
                                                                <option value="Viet Nam">Viet Nam</option>
                                                                <option value="Virgin Islands, British">Virgin Islands, British</option>
                                                                <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                                                <option value="Wallis and Futuna">Wallis and Futuna</option>
                                                                <option value="Western Sahara">Western Sahara</option>
                                                                <option value="Yemen">Yemen</option>
                                                                <option value="Zambia">Zambia</option>
                                                                <option value="Zimbabwe">Zimbabwe</option>
                                                            </optgroup>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_description" class="form-label">@lang('public.product_description')</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="product_description" id="product_description" placeholder="@lang('public.enter_product_description')"> {{old('product_description', isset($product)?$product->product_description:null)}} </textarea>
                                                            @error('product_description')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Remaining form fields -->
                                                <!-- Product Regular Price -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_regular_price" class="form-label">@lang('public.product_regular_price')</label>
                                                            <input type="text" class="form-control" name="product_regular_price" id="product_regular_price" value="{{old('product_regular_price', isset($product)?$product->product_regular_price:null)}}" placeholder="@lang('public.enter_regular_price')">
                                                            @error('product_regular_price')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Product Stock -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_quantity" class="form-label">@lang('public.product_stock')</label>
                                                            <input type="text" class="form-control" name="stock" id="stock" value="{{old('stock', isset($product)?$product->stock:null)}}" placeholder="@lang('public.enter_product_stock')">
                                                            @error('product_quantity')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Product Status -->
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.product_status')</label>
                                                        <div class="form-check">
                                                            <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Active') checked @endif value="Active" id="Active">
                                                            <label  for="active">@lang('public.active')</label>
                                                        </div>

                                                        <div class="form-check">
                                                            <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Inactive') checked @endif value="Inactive" id="Inactive">
                                                            <label for="inactive">@lang('public.inactive')</label>
                                                        </div>
                                                        @error('product_status')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>

                                                <!-- Featured Product -->
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="featured_product" class="form-check-input" @if(old('featured_products',isset($product)?$product->featured_products:null)  == '1') checked @endif value="1" id="featured_product">
                                                            <label  for="featured_product">@lang('public.featured_product')</label>
                                                            @error('featured_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Best Selling -->
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="best_selling" class="form-check-input"  @if(old('best_selling_products',isset($product)?$product->best_selling_products:null)  == '1') checked @endif value="1" id="best_selling">
                                                            <label  for="best_selling">@lang('public.best_selling')</label>
                                                            @error('best_selling')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Popular Product -->
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="popular_product" class="form-check-input"  @if(old('popular_products',isset($product)?$product->popular_products:null)  == '1') checked @endif value="1" id="popular_product">
                                                            <label  for="popular_product">@lang('public.popular_product')</label>
                                                            @error('popular_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Thumbnail Image -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.upload_thumbnail_image')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="thumbnail_image" id="images" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label>
                                                                @error('thumbnail_image')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if (isset($product))
                                                    <img src="{{asset('images/products/'. $product->product_thumbnail_image)}}" width="50px;">
                                                    @endif
                                                </div>

                                                <!-- Multiple Product Images -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.upload_multiple_images')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="images[]" id="images" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label>
                                                                @error('images')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @php($images = json_decode($product->product_image))
                                                    @if(isset($images))
                                                    @foreach($images as $eachimage)
                                                    @if (isset($eachimage))
                                                        <img src="{{asset('images/products/'. $eachimage)}}" width="50px;">
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                </div>

                                                <!-- Video in product listing -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.upload_video')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="video" id="images" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label>
                                                                @error('video')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div><!-- card -->
                                    </div>
                                </div>
                                <br>
                                <br>
                                <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">@lang('public.product_details_arabic')</h3>
                                            </div>
                                        </div>
                                        <br>
                                        @if(session('error'))
                                            <div class=" alert alert-danger">
                                                {{ session()->get('error') }}
                                            </div>
                                        @endif

                                        @if(session('success'))
                                            <div class=" alert alert-success">
                                                {{ session()->get('success') }}
                                            </div>
                                        @endif
                                    </div><!-- .nk-block-head -->
                                    <div class="row g-4">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <label for="product_name_arabic" class="form-label">@lang('public.product_name_arabic')</label>
                                                    <input type="text" class="form-control" name="product_name_arabic" id="product_name_arabic" value="{{ old('product_name_arabic', isset($product)?$product->product_name_arabic:null) }}" placeholder="@lang('public.enter_product_name_arabic')">
                                                    @error('product_name_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <label for="product_description_arabic" class="form-label">@lang('public.product_description_arabic')</label>
                                                    <textarea class="form-control no-resize summernote-basic" name="product_description_arabic" id="product_description_arabic" placeholder="@lang('public.enter_product_description_arabic')"> {{ old('product_description_arabic', isset($product)?$product->product_description_arabic:null) }} </textarea>
                                                    @error('product_description_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <div class="">
                                    <div class="card-inner">
                                        <div class="card-head">
                                            <h3 class="nk-block-title page-title">@lang('public.product_seo')</h3>
                                        </div>
                                        <br>
                                        <div class="row g-4">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_title" class="form-label">@lang('public.seo_title')</label>
                                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($product)?$product->seo_title:null) }}" placeholder="@lang('public.enter_seo_title')">
                                                        @error('seo_title')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                                $seoKeywords = old('seo_keywords', $product->seo_keywords);
                                                if (is_string($seoKeywords)) {
                                                    $seoKeywords = json_decode($seoKeywords);
                                                }
                                            ?>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_keywords" class="form-label">@lang('public.seo_keywords')</label>
                                                        <div id="keywords-container">
                                                            <input type="text" class="keyword-input" name="seo_keywords" id="seo_keywords" placeholder="@lang('public.enter_seo_keywords')" value="{{ implode(',', (array) old('seo_keywords', json_decode($product->seo_keywords, true) ?? [])) }}">
                                                        </div>
                                                        @error('seo_keywords')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <style>
                                                .keyword-input {
                                                    border: 1px solid #ccc; /* add border */
                                                    border-radius: 5px; /* add border radius */
                                                    outline: none;
                                                    background: #ffffff;
                                                    width: calc(100% - 20px);
                                                    padding: 5px;
                                                    margin-bottom: 10px;
                                                }

                                                .keyword-item {
                                                    display: inline-block;
                                                    background-color: #f0f0f0;
                                                    padding: 5px 10px;
                                                    margin-right: 5px;
                                                    margin-bottom: 5px;
                                                    border-radius: 5px;
                                                }

                                                .keyword-remove {
                                                    cursor: pointer;
                                                    margin-left: 5px;
                                                }

                                                .keyword-container {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    align-items: center;
                                                }
                                                </style>

                                                <script>
                                                    // Function to add keyword
                                                    function addKeyword(keyword) {
                                                        if (keyword.trim() !== '') {
                                                            var keywordContainer = document.getElementById('keywords-container');
                                                            var keywordItem = document.createElement('div');
                                                            keywordItem.classList.add('keyword-item');
                                                            keywordItem.textContent = keyword;

                                                            var hiddenInput = document.createElement('input');
                                                            hiddenInput.type = 'hidden';
                                                            hiddenInput.name = 'seo_keywords[]'; // Use array notation for multiple keywords
                                                            hiddenInput.value = keyword; // Set the value of hidden input to the keyword

                                                            var keywordRemove = document.createElement('span');
                                                            keywordRemove.classList.add('keyword-remove');
                                                            keywordRemove.textContent = 'x';
                                                            keywordRemove.addEventListener('click', function() {
                                                                keywordItem.remove();
                                                            });

                                                            keywordItem.appendChild(hiddenInput);
                                                            keywordItem.appendChild(keywordRemove);
                                                            keywordContainer.appendChild(keywordItem);
                                                        }
                                                    }

                                                    // Add event listener to input for adding keywords
                                                    document.getElementById('seo_keywords').addEventListener('keypress', function(event) {
                                                        if (event.key === 'Enter') {
                                                            event.preventDefault();
                                                            addKeyword(event.target.value);
                                                            event.target.value = '';
                                                        }
                                                    });

                                                    // Populate existing keywords when page loads
                                                    window.addEventListener('DOMContentLoaded', function() {
                                                        var existingKeywords = {!! json_encode(old('seo_keywords', [])) !!};
                                                        existingKeywords.forEach(function(keyword) {
                                                            addKeyword(keyword);
                                                        });
                                                    });
                                                </script>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_description" class="form-label">@lang('public.seo_description')</label>
                                                        <textarea class="form-control no-resize" name="seo_description" id="seo_description" placeholder="@lang('public.enter_seo_description')">{{ old('seo_description', isset($product)?$product->seo_description:null) }}</textarea>
                                                        @error('seo_description')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- card -->
                                    <br>
                                    <br>
                                    <div class="col-lg-12">
                                        <div class="nk-block-head nk-block-head-sm">
                                            <div class="nk-block-between g-3">
                                                <div class="nk-block-head-content">
                                                    <h3 class="nk-block-title page-title">@lang('public.product_varient')</h3>
                                                </div>
                                            </div>
                                            <br>
                                        </div><!-- .nk-block-head -->
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                <div class="field_wrapper">
                                                    @if(isset($product->attributes) && count($product->attributes) > 0)
                                                        @foreach ($product->attributes as $attributes)
                                                                <div style="display: flex">
                                                                    <input type="text" name="product_sku[]" value="{{ old('product_sku', $attributes->attributes_sku) }}" class="form-control" placeholder="@lang('public.sku')" style="width: 120px; margin-right: 5px;"/>
                                                                    <input type="text" name="product_colour[]" value="{{ old('product_colour', $attributes->attributes_colour) }}" class="form-control" placeholder="@lang('public.colour')" style="width: 120px; margin-right: 5px;"/>
                                                                    <input type="text" name="product_size[]" value="{{ old('product_size', $attributes->attributes_size) }}" class="form-control" placeholder="@lang('public.size')" style="width: 120px; margin-right: 5px;"/>
                                                                    <input type="text" name="product_price[]" value="{{ old('product_price', $attributes->attributes_price) }}" class="form-control" placeholder="@lang('public.price')" style="width: 120px; margin-right: 5px;"/>
                                                                    <input type="text" name="product_stock[]" value="{{ old('product_stock', $attributes->attributes_stock) }}" class="form-control" placeholder="@lang('public.stock')" style="width: 120px; margin-right: 5px;"/>
                                                                    <div class="custom-file">
                                                                        <input type="file" name="attributes_image[]" id="images" multiple class="custom-file-input" style="width: 100px; margin-top: 5px; margin-right: 5px;" >
                                                                    </div>
                                                                    @if (isset($attributes))
                                                                        <img src="{{ asset('images/attributes/images'. $attributes->attributes_image) }}" width="20px;">
                                                                    @endif
                                                                    <a href="javascript:void(0);" class="add_button btn btn-success btn-sm" title="@lang('public.add_field')">Add</a>
                                                                </div>
                                                        @endforeach
                                                    @else
                                                        <div style="display: flex">
                                                            <input type="text" name="product_sku[]"  value="" class="form-control" placeholder="@lang('public.sku')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_colour[]"  value="" class="form-control" placeholder="@lang('public.colour')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_size[]"  value="" class="form-control" placeholder="@lang('public.size')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_price[]"  value="" class="form-control" placeholder="@lang('public.price')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_stock[]"  value="" class="form-control" placeholder="@lang('public.stock')" style="width: 120px; margin-right: 5px;"/>
                                                            <div class="custom-file">
                                                                <input type="file" name="attributes_image[]" class="custom-file-input" multiple >
                                                            </div>
                                                            <a href="javascript:void(0);" class="add_button btn btn-success btn-sm" title="@lang('public.add_field')">Add</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
                                    <br>
                                    <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">@lang('public.whole_sale_price_range')</h3>
                                            </div>
                                        </div>
                                        <br>
                                    </div><!-- .nk-block-head -->
                                    <div class="profile-ud-list">
                                        <div class="profile-ud-item">
                                                <div class="field_range_wrapper">
                                                    @if(isset($product->priceRanges) && count($product->priceRanges) > 0)
                                                        @foreach ($product->priceRanges as $priceRanges)
                                                        <div style="display: flex">
                                                            <input type="text" name="min_quantity_range[]" value="{{ old('min_quantity_range', $priceRanges->min_quantity_range) }}" class="form-control min-quantity" placeholder="@lang('public.min_quantity')" style="width: 120px; margin-right: 5px;" />
                                                            <select class=" form-control form-control-md range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; padding:0px">
                                                                <option value="-" {{ old('selector_range', $priceRanges->selector_range) == '-' ? 'selected' : '' }} >@lang('public.to')</option>
                                                                <option value=">=" {{ old('selector_range', $priceRanges->selector_range) == '>=' ? 'selected' : '' }} >@lang('public.more_than_or_equal')</option>
                                                                <option value=">" {{ old('selector_range', $priceRanges->selector_range) == '>' ? 'selected' : '' }} >@lang('public.more_than')</option>
                                                            </select>
                                                            <input type="text" name="max_quantity_range[]" value="{{ old('max_quantity_range', $priceRanges->max_quantity_range) }}" class="form-control" placeholder="@lang('public.max_quantity')" style="width: 120px; margin-right: 5px;" />
                                                            <input type="text" name="price_range[]" value="{{ old('price_range', $priceRanges->price_range) }}" class="form-control" placeholder="@lang('public.price')" style="width: 120px; margin-right: 5px;" />
                                                            <a href="javascript:void(0);" class="add_range_button btn btn-success btn-sm" title="@lang('public.add_field')">Add</a>
                                                        </div>
                                                        @endforeach
                                                    @endif
                                                </div>

                                                <div class="profile-ud wider">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">@lang('public.submit')</button>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
    crossorigin="anonymous">

</script>

<script type="text/javascript">

    $(document).ready(function() {

        $("#add-more").click(function(){
            var html = $(".copy").html();
            $(".after-add-more").after(html);
        });

        $("body").on("click",".remove",function(){
            $(this).parents(".control-group").remove();
        });

    });

</script>



<script type="text/javascript">
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="product_sku[]"  value="" class="form-control" placeholder="SKU" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_colour[]"  value="" class="form-control" placeholder="Colour" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_size[]"  value="" class="form-control" placeholder="Size" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_price[]"  value="" class="form-control" placeholder="price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_stock[]"  value="" class="form-control" placeholder="Stock" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><div class="custom-file"><input type="file" name="attributes_image[]" id="images" multiple class="custom-file-input" ></div><a href="javascript:void(0);" class="remove_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; //New input field html
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
        });
    });
</script>


<script type="text/javascript">
    $(document).ready(function () {
        // Function to show or hide the min quantity field based on the range selector value
        $('.field_range_wrapper').on('change', '.range-selector', function () {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });

        // Setting up the rest of the script for adding and removing fields
        var maxField = 10; // Input fields increment limitation
        var addButton = $('.add_range_button'); // Add button selector
        var wrapper = $('.field_range_wrapper'); // Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="min_quantity_range[]"  value="" class="form-control min-quantity" placeholder="Min Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><select class="form-select form-control form-control-lg range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; margin-top: 5px; padding:0px"><option selected disabled>Range Selector</option><option value="-">To (-)</option><option value=">="> More than or equal (>=)</option><option value=">">More than (>)</option></select><input type="text" name="max_quantity_range[]"  value="" class="form-control" placeholder="Max Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="price_range[]"  value="" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_range_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; // New input field HTML; // Replace with your new input field HTML
        var x = 1; // Initial field counter is 1

        // Once add button is clicked
        $(document).on('click', '.add_range_button', function () {
            // Check maximum number of input fields
            if (x < maxField) {
                x++; // Increment field counter
                $(wrapper).append(fieldHTML); // Add field HTML
            }
        });

        // Once remove button is clicked
        $(wrapper).on('click', '.remove_range_button', function (e) {
            e.preventDefault();
            $(this).parent('div').remove(); // Remove field HTML
            x--; // Decrement field counter
        });

        // Initially hide or show the min quantity field based on the existing selector range value
        $('.field_range_wrapper .range-selector').each(function() {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });
    });
</script>

