@extends('front.layouts.master')
@section('content')
<style>
    .list-attributes {
        /* border: 1px solid lightgray; Add a thin light color border around the ul */
        padding: 10px; /* Add some padding to the ul */
        display: flex; /* Make the ul items appear in a row */
        list-style: none; /* Remove default list styles */
        justify-content: space-around; /* Spread out the li elements evenly */
    }

    .list-attributes li {
        flex: 1; /* Ensure each li takes up an equal amount of space */
        text-align: center; /* Center the content within each li */
    }

    @media (max-width: 1024px) {
        .list-attributes li {
            flex: none; /* Remove flex property when the screen size is less than or equal to 767px */

        }
    }
</style>


<style>
    #loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-spinner {
        border: 4px solid rgba(0, 0, 0, 0.1);
        border-left: 4px solid #3498db;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ route('home') }}">Home</a></li>
            @if (isset($product->category->category_name))
            <li><a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $product->category->category_name)]) }}" class="font-xs color-gray-500">{{ $product->category->category_name }}</a></li>
            @endif
            @if (isset($product->subCategory->sub_cat_name))
            <li><a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $product->category->category_name), 'subCategoryName' => str_replace(' ', '-', $product->subCategory->sub_cat_name)]) }}" class="font-xs color-gray-500">{{ $product->subCategory->sub_cat_name }}</a></li>
            @endif
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template">
      <div class="container">
        <form id="form">
            @csrf
            <div class="row">
            <div class="col-lg-12">
                <h3 class="color-brand-3 mb-5 mw-80">{{$product->product_name}}</h3>
                <input type="hidden" name="product_name" value="{{$product->product_name}}">
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input type="hidden" name="category_id" value="{{$product->category_id}}">
                <input type="hidden" name="sub_category_id" value="{{$product->sub_category_id}}">
                <input type="hidden" name="vendor_id" value="{{$product->vendor_id}}">
                <input type="hidden" name="sku" value="{{$product->sku}}">
                <input type="hidden" name="product_code" value="{{$product->product_code}}">
                <div class="row">
                <div class="col-xl-6 col-lg-7 col-md-8 col-sm-7 text-center text-sm-start mb-mobile"><span class="bytext color-gray-500 font-xs font-medium">by</span><a class="byAUthor color-gray-900 font-xs font-medium" href="{{ route('vendor.details',encrypt($product->user->id)) }}"> {{ $product->user->name }}</a>
                </div>
                </div>
                <div class="border-bottom pt-10 mb-20"></div>
            </div>
            <div class="col-lg-5">
                <div class="gallery-image">
                <div class="galleries">
                    <div class="detail-gallery">
                    <div class="product-image-slider">
                        <figure class="border-radius-10"><img src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt="product image"></figure>
                        @php($images = json_decode($product->product_image))
                        @if($images)
                        @foreach($images as $eachimage)
                        <figure class="border-radius-10"><img src="{{asset('images/products/'.$eachimage)}}" alt="product image"></figure>
                        @endforeach
                        @endif
                    </div>
                    </div>
                    <div class="slider-nav-thumbnails">
                    <div>
                        <div class="item-thumb"><img src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt="product image"></div>
                    </div>
                    @php($images = json_decode($product->product_image))
                        @if($images)
                        @foreach($images as $eachimage)
                        <div>
                            <div class="item-thumb"><img src="{{asset('images/products/'.$eachimage)}}" alt="product image"></div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
                </div>
                <div class="box-tags mt-15 mb-30">
                @if (isset($product->category->category_name))
                <div class="d-inline-block mr-25"><span class="font-sm font-medium color-gray-900">Category:</span><a class="link">{{ $product->category->category_name }}</a></div>
                @endif
                @if (isset($product->subCategory->sub_cat_name))
                <div class="d-inline-block"><span class="font-sm font-medium color-gray-900">Subcategory:</span><a class="link">{{ $product->subCategory->sub_cat_name }}</a></div>
                @endif
            </div>
            </div>
            <div class="col-lg-7">
                <div class="row">
                <div class="col-lg-12 col-md-7 mb-30">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="box-product-price">
                                <h3 class="color-brand-3 price-main d-inline-block mr-10">$ {{number_format($product->product_regular_price,2)}}</h3>
                            </div>
                            <br>
                            <div class="col-xl-12 col-lg-7 col-md-8 col-sm-7 text-center text-sm-start mb-mobile"><span class="bytext color-gray-500 font-xs font-medium">by </span><a class="byAUthor color-gray-900 font-xs font-medium" href="{{ route('vendor.details',encrypt($product->user->id)) }}">{{ $product->user->name }}</a>
                                <div class="rating mt-5 d-inline-block mr-20"></div>
                                @if($avarageStarRating>0)
                                <div class="rating mt-5 d-inline-block mr-20">
                                    @for($star = 1; $star <= $avarageStarRating; $star++)

                                        <i class="fas fa-star" style="color: darkorange"></i>
                                    @endfor

                                    @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                                        <i class="fas fa-star" style="color: lightgrey"></i>
                                    @endfor
                                    <span class="font-xs color-gray-500 font-medium"> ({{$ratingCount}} reviews)</span>

                                </div>
                                @endif
                                <br>
                                <br>
                                <div class="sku-product d-inline-block"><span class="font-sm color-brand-3 font-medium">SKU : </span><span class="font-sm color-gray-500">{{$product->sku}}</span></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="summary-cart">
                                <div class="border-bottom mb-10">
                                    <div class="row">
                                    <div class="col-6"><span class="font-md-bold color-gray-500">Min Order</span></div>
                                    <div class="col-6 text-end">
                                        <h4>{{ $product->order_min_quantity }} {{ $product->product_form }}</h4>
                                    </div>
                                    </div>
                                </div>
                                <div class="border-bottom mb-10">
                                <div class="row">
                                    <div class="col-3"><span class="font-md-bold color-gray-500">Shipping</span></div>
                                    <div class="col-9 text-end" >
                                    <h4>To be negotiated</h4>
                                    </div>
                                </div>
                                </div>
                                <div class="mb-10">
                                <div class="row">
                                    <div class="col-6"><span class="font-md-bold color-gray-500">Total</span></div>
                                    <div class="col-6 text-end">
                                        <h4 id="totalPrice">${{ number_format($product->product_regular_price * $product->order_min_quantity, 2) }}</h4>
                                    </div>
                                </div>
                                </div>
                                <div class="box-button"><a class="btn btn-buy" target="_blank" href="{{ URL('/chatify/'.$product->user->id)}}">Contact Supplier</a></div>
                            </div>
                        </div>
                    </div>
                    @if ($product->priceRanges->isEmpty())
                    @else
                    <div class="box-product-color">
                        <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">Whole Sale Price:</span></p>
                        <ul class="list-colors">
                            @foreach ($product->priceRanges as $priceRange)
                            <li>
                                <div class="item-list">
                                <div class="info-right">
                                    <h5 class="font-lg-bold color-gray-100" style="margin-bottom: 7px;">{{ $priceRange->min_quantity_range }} {{ $priceRange->selector_range }} {{ $priceRange->max_quantity_range }} ({{ $product->product_form }})</h5>

                                    @if (!empty( $priceRange->price_range))
                                        <p class="font-sm color-gray-500"
                                        style="font-size: 17px !important;
                                        color: black !important;
                                        line-height: 20px !important;
                                        font-weight: bold !important;">USD {{ $priceRange->price_range }}</p>
                                    @else
                                        <p class="font-sm color-gray-500"
                                            style="font-size: 17px !important;
                                            color: black !important;
                                            line-height: 20px !important;
                                            font-weight: bold !important;">Contact Us</p>
                                    @endif

                                </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @if ($product->attributes->isEmpty())
                    <div class="box-product-style-size mt-30">
                        <div class="row">
                            <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">Quantity:</span></p>
                            <br>
                            <br>
                            <div class="col-lg-8 col-md-12 mb-20">
                                    <ul class="list-attributes">
                                        <li class="attribute-item" title="Color">Quantity</li>
                                        <li class="attribute-item" title="Color"></li>
                                        <li class="attribute-item" title="Size"></li>
                                        <li class="attribute-item" title="Quantity">
                                            <input type="button" value="-"  class="qtyPlus btnItemUpdate" data-product_id="{{$product->id}}" onclick="changeQuantity(this, -1)" />
                                            <input type="text" name="quantity" value="0" class="quantity-input" style="width: 30px; text-align: center;" />
                                            <input type="button" value="+"  class="qtyMinus btnItemUpdate" data-product_id="{{$product->id}}" onclick="changeQuantity(this, 1)" />
                                        </li>
                                    </ul>
                            </div>
                            @if ($product->user->verified_vendor == 1)
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><img src="{{ asset('images/verified.png') }}" style="width: 100px"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @elseif ($product->user->platinum_vendor == 1)
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><img src="{{ asset('images/platinum.png') }}"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @else
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="box-product-style-size mt-30">
                        <div class="row">
                            <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">Variant:</span></p>
                            <br>
                            <div class="col-lg-8 col-md-12 mb-20">
                                @foreach ($product->attributes as $attribute)
                                    <ul class="list-attributes">
                                        <li class="attribute-item" title="Color">{{ $attribute->attributes_colour }}</li>
                                        <li class="attribute-item" title="Size">{{ $attribute->attributes_size }}</li>
                                        <li class="attribute-item" title="Price">$ {{ $attribute->attributes_price }}</li>
                                        <li class="attribute-item" title="Quantity">
                                            <input type="button" value="-"  class="qtyPlus btnItemUpdate" data-attribute_id="{{$attribute->id}}" data-attribute_price="{{$attribute->attributes_price}}" data-product_id="{{$product->id}}" onclick="changeQuantity(this, -1)" />
                                            <input type="text" name="quantity" value="0" class="quantity-input" style="width: 30px; text-align: center;" />
                                            <input type="button" value="+"  class="qtyMinus btnItemUpdate" data-attribute_id="{{$attribute->id}}" data-attribute_price="{{$attribute->attributes_price}}" data-product_id="{{$product->id}}" onclick="changeQuantity(this, 1)" />
                                        </li>
                                    </ul>
                                @endforeach
                            </div>
                            @if ($product->user->verified_vendor == 1)
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><img src="{{ asset('images/verified.png') }}" style="width: 100px"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @elseif ($product->user->platinum_vendor == 1)
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><img src="{{ asset('images/platinum.png') }}"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @else
                            <div class="col-lg-4 col-md-12 mb-20">
                                <div class="sidebar-ads">
                                    <div class="bg-electronic" style="padding-bottom: 50px !important"><span class="big-deal mb-5">Seller</span>
                                      <h6 class="font-25">{{ $product->user->name }}</h6>
                                      <br>
                                      <p class="font-16 color-brand-3"><img src="{{ asset('images/india_flag_icon.png') }}" style="width: 20px; height: 20px"></p>
                                      <p class="font-16 color-brand-3">Location: <span class=" mb-5">India</span></p>
                                    </div>
                                  </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                        <!-- Add the following HTML for the loading overlay -->
                        <div id="loading-overlay">
                            <div class="loading-spinner"></div>
                        </div>
                    <div class="buy-product mt-25">
                        <div class="box-quantity shipping_box">
                            <p style="color: red">Before Submit your request select quantity, Country & Your Affortable Shipping Amount</p>
                            <br>
                        <div class="button-buy">
                            <div class="col-lg-8 col-sm-12" style="margin-right: 5px" id="countryColumn">
                                <div class="form-group">
                                <select class="form-control font-sm select-style1 color-gray-700"  name="country">
                                    <option value="">Select shipping Country...</option>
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
                                </select>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="buy-product mt-25">
                    <div class="box-quantity">
                        <div class="button-buy">
                            <a class="btn btn-cart btn-request">Request an Order</a>
                            <a class="btn btn-buy" target="_blank" href="{{ URL('/chatify/'.$product->user->id)}}">Contact Supplier</a>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </form>
        <div class="border-bottom pt-30 mb-40"></div>
      </div>
    </section>
    <section class="section-box shop-template">
      <div class="container">
        <div class="pt-30 mb-10">
          <ul class="nav nav-tabs nav-tabs-product" role="tablist">
            <li><a class="active" href="#tab-description" data-bs-toggle="tab" role="tab" aria-controls="tab-description" aria-selected="true">Description</a></li>
            {{-- <li><a href="#tab-specification" data-bs-toggle="tab" role="tab" aria-controls="tab-specification" aria-selected="true">Specification</a></li> --}}
            {{-- <li><a href="#tab-additional" data-bs-toggle="tab" role="tab" aria-controls="tab-additional" aria-selected="true">Additional information</a></li> --}}
            <li><a href="#tab-reviews" data-bs-toggle="tab" role="tab" aria-controls="tab-reviews" aria-selected="true">Product Reviews</a></li>
            <li><a href="#tab-vendor" data-bs-toggle="tab" role="tab" aria-controls="tab-vendor" aria-selected="true">Supplier Info</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade active show" id="tab-description" role="tabpanel" aria-labelledby="tab-description">
              <div class="display-text-short">
                <p>{!! $product->product_description !!}</p>
              </div>
              {{-- <div class="mt-20 text-center"><a class="btn btn-border font-sm-bold pl-80 pr-80 btn-expand-more">More Details</a></div> --}}
            </div>
            <div class="tab-pane fade" id="tab-reviews" role="tabpanel" aria-labelledby="tab-reviews">
              <div class="comments-area">
                <div class="row">
                  <div class="col-lg-6">
                    <h4 class="mb-30 title-question">Submit Your Review</h4>
                    <div class="review-form-wrapper">
                        <p class="mb-3">Your email address will not be published. Required
                            fields are marked *</p>
                        <form action="{{route('rating.store')}}" method="post" class="review-form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{$product->id}}" name="pro_id">
                            <div class="rating-container">
                                <label for="5-stars" class="star rating-label">Rate this product :</label>
                                <div class="star-rating">
                                  <input type="radio" id="5-stars" name="rating" value="5" />
                                  <label for="5-stars" class="star">&#9733;</label>
                                  <input type="radio" id="4-stars" name="rating" value="4" />
                                  <label for="4-stars" class="star">&#9733;</label>
                                  <input type="radio" id="3-stars" name="rating" value="3" />
                                  <label for="3-stars" class="star">&#9733;</label>
                                  <input type="radio" id="2-stars" name="rating" value="2" />
                                  <label for="2-stars" class="star">&#9733;</label>
                                  <input type="radio" id="1-star" name="rating" value="1" />
                                  <label for="1-star" class="star">&#9733;</label>
                                </div>
                            </div>
                            @error('rating')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                            <br>
                            <div>
                                <label class="form-label" for="rating">Select Image</label>
                                <input type="file" multiple name="image[]" class="form-control" id="customFile" />
                            </div>
                            <br>
                            <textarea cols="30" rows="6" placeholder="Write Your Review Here..."  class="form-control" id="review" name="review" required></textarea>
                            @error('review')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                            <br>
                            <button type="submit" class="btn btn-dark">Submit
                                Review</button>
                        </form>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <h4 class="mb-30 title-question">Customer reviews</h4>
                    @if(count($ratings)>0)
                      @foreach($ratings as $rating)
                      <div class="comment-list">
                        <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                          <div class="user justify-content-between d-flex">
                            <div class="thumb text-center"><a class="font-heading text-brand" href="#">{{$rating['users'] ['name']}}</a></div>
                            <div class="desc">
                              <div class="d-flex justify-content-between mb-10">
                                <div class="d-flex align-items-center"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating ['created_at']))}}</span></div>
                                <div class=" d-inline-block" style="margin-left: 10px">
                                  @for($star = 1; $star <= $rating['rating']; $star++)

                                  <i class="fas fa-star" style="color: darkorange"></i>
                                  @endfor

                                  @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                                  <i class="fas fa-star" style="color: lightgrey"></i>
                                  @endfor
                                </div>
                              </div>
                              <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endforeach
                      @else
                      <br>
                      <h4 class="alert-title text-center text-danger"><i class="fas fa-comments"></i> Reviews not found!</h4>
                    @endif
                    <div class="tab tab-nav-boxed tab-nav-outline tab-nav-center">
                        <!-- Modal HTML embedded directly into document -->
                        <div id="ex1" class="modal" style="margin-top: 100px;">
                            <div class="tab-content">
                                @if(count($AllRatings)>0)
                                    @foreach($AllRatings as $rating)
                                    <div class="comment-list">
                                        <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                                          <div class="user justify-content-between d-flex">
                                            <div class="thumb text-center"><a class="font-heading text-brand" href="#">{{$rating['users'] ['name']}}</a></div>
                                            <div class="desc">
                                              <div class="d-flex justify-content-between mb-10">
                                                <div class="d-flex align-items-center" style="margin-left: 10px"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating ['created_at']))}}</span></div>
                                                <div class=" d-inline-block" style="margin-left: 10px">
                                                  @for($star = 1; $star <= $rating['rating']; $star++)

                                                  <i class="fas fa-star" style="color: darkorange"></i>
                                                  @endfor

                                                  @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                                                  <i class="fas fa-star" style="color: lightgrey"></i>
                                                  @endfor
                                                </div>
                                              </div>
                                              <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                                              <div class="profile-ud-item">
                                                @if($rating->rating_image)
                                                    <div class="profile-ud wider">
                                                        @php($images = json_decode($rating->rating_image))
                                                        @foreach($images as $eachimage)
                                                            <img src="{{asset('images/rating/images/'.$eachimage)}}" class="img-fluid " alt="" style="height: 80px; width: 80px;"
                                                                 data-zoom-image="{{asset('images/rating/images/'.$eachimage)}}" width="400" height="400">
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    @endforeach
                                        <hr>
                                @else
                                    <br>
                                    <h4 class="alert-title text-center text-danger">
                                        <i class="fas fa-comments"></i> Reviews not found!</h4>
                                @endif
                            </div>
                            <a href="#" rel="modal:close">Close</a>
                        </div>

                        <br>
                        <!-- Link to open the modal -->
                        <div class="text-center">
                            <a href="#ex1"  class="btn btn-small btn-success btn-outline btn-ellipse"  rel="modal:open">All Reviews</a>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="tab-vendor" role="tabpanel" aria-labelledby="tab-vendor">
              <div class="vendor-logo d-flex mb-30"><img src="{{ asset('images/logo/' . $product->user->logo) }}" alt="" style="width: 100px; height: 40px;">

                <div class="vendor-name ml-15">
                  <h6 style="margin-bottom: 5px"><a href="{{ route('vendor.details',encrypt($product->user->id)) }}">{{ $product->user->name }}</a></h6>
                  <div class="product-rate-cover">
                    <div class="d-inline-block">
                        @if ($product->user->verified_vendor == 1)
                        <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                        @elseif ($product->user->platinum_vendor == 1)
                        <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                        @else
                        <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-right: 26px;">Seller</span>
                        @endif
                    </div>
                    @if(App\Models\VendoRating::where('rating_approval','=', 'Approved')
                  ->where('vendor_id',$product->user->id)->sum('rating'))
                  <?php
                  $relatedRatingSum = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                      ->where('vendor_id',$product->user->id)->sum('rating');
                  $relatedRatingCount = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                      ->where('vendor_id',$product->user->id)->count();

                  if ($relatedRatingCount>0){
                      $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                      $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                  }else{
                      $relatedAvarageStarRating = 0;
                      $relatedAvarageRating = 0;
                  }
                  ?>
                  <div class="rating">

                      @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                          <i class="fas fa-star" style="color: darkorange; font-size: 10px;"></i>
                      @endfor

                      @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                          <i class="fas fa-star" style="color: lightgrey; font-size: 10px;"></i>
                      @endfor

                      <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                  </div>
                  @else
                  <br>
                  <div>
                      <span href="#" class="rating-reviews">No Review</span>
                  </div>
                  @endif
                  </div>
                </div>
              </div>
              {{-- <ul class="contact-infor mb-50">
                <li><img src="assets/imgs/page/product/icon-location.svg" alt=""><strong>Address:</strong><span> {{ $product->user->address .' '.$product->user->city .' '.$product->user->country}}</span></li>
                <li><img src="assets/imgs/page/product/icon-contact.svg" alt=""><strong>Contact Seller:</strong><span> {{ $product->user->mobile }}</span></li>
              </ul> --}}
              <p class="font-sm color-gray-500 mb-15">
                {{ $product->user->description }}
              </p>
            </div>
            <div class="border-bottom pt-30 mb-50"></div>
            <h4 class="color-brand-3">Related Products</h4>
            <div class="row mt-20">
            @foreach ($related_products as $product)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card-grid-style-3">
                    <div class="card-grid-inner">
                        <div class="image-box"><a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}" alt="Ecom"></a></div>
                        <div class="info-right"><a class="font-xs color-gray-500" href="{{ encrypt($product->category_id) }}">{{ $product->category_name }}</a><br><a class="color-brand-3 font-sm-bold" href="{{ route('front.product.details',encrypt($product->id)) }}">{{$product->product_name}}</a>
                            @if(App\Models\Rating::where('rating_approval','=', 'Approved')
                            ->where('product_id',$product->id)->sum('rating'))
                            <?php
                            $relatedRatingSum = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->sum('rating');
                            $relatedRatingCount = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->count();

                            if ($relatedRatingCount>0){
                                $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                            }else{
                                $relatedAvarageStarRating = 0;
                                $relatedAvarageRating = 0;
                            }
                            ?>
                            <div class="rating">

                                @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                    <i class="fas fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fas fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="#" class="rating-reviews">No Review</span>
                            </div>
                            @endif
                        <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$ {{number_format($product->product_regular_price,2)}}</strong></div>
                        <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('front.product.details',encrypt($product->id)) }}">Details</a></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection


