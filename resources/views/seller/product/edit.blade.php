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
                                                                <select class="form-select form-control form-control-lg" name="product_form" id="productForm" data-search="on">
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

