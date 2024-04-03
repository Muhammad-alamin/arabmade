<!DOCTYPE html>
<html lang="en">
    @include('front.layouts._head')
  <body>
    {{-- <div id="preloader-active">
      <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
          <div class="text-center"><img class="mb-10" src="assets/imgs/template/favicon.svg" alt="Ecom">
            <div class="preloader-dots"></div>
          </div>
        </div>
      </div>
    </div> --}}
    @include('front.layouts._topNav')
    @include('front.layouts._mainNav')
    <div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
      <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
            <?php
                $header_contents = DB::table('header_contents')->first();
            ?>
            @if (isset($header_contents->logo))
                <div class="mobile-logo"><a class="d-flex" href="{{ route('home') }}"><img alt="Ecom" src="{{asset($header_contents->logo)}}" style="height: 80px;"></a></div>
            @endif
          <div class="perfect-scroll">
            <div class="mobile-menu-wrap mobile-header-border">
              <nav class="mt-15">
                <ul class="mobile-menu font-heading">
                    <li class=""><a class="active" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class=""><a href="{{ route('front.shop') }}">Shop</a>
                    </li>
                    <li class=""><a href="{{route('seller.create')}}">Become an Seller</a>
                    </li>
                    <li class=""><a href="{{ route('all.vendors') }}">All Supplier</a>
                    </li>
                    {{-- <li class=""><a href="Javascript:void(0)">Blog</a>
                    </li> --}}
                  </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
    @php
    $categories = DB::table('categories')->get();
    @endphp
    <div class="sidebar-left"><a class="btn btn-open" href="#"></a>
      <ul class="menu-texts menu-close">
        @foreach($categories as $category)
        <li class="has-children"><a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}"><span class="img-link"><img src="{{ asset($category->category_image) }}" alt="Ecom"></span><span class="text-link">{{ $category->category_name }}</span></a>
            @php
            $sub_cat = DB::table('parent_sub_categories')->where('parent_category_id',$category->id)->get();
            @endphp
            <ul class="sub-menu">
            @foreach($sub_cat as $each_cat)
            <li>
                <a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">
                    {{ $each_cat->sub_cat_name }}
                </a>
            </li>
            @endforeach
            </ul>
        </li>
        @endforeach
      </ul>
    </div>
    <div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
      <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
            <?php
            $header_contents = DB::table('header_contents')->first();
            ?>
            @if (isset($header_contents->logo))
                <div class="mobile-logo"><a class="d-flex" href="{{ route('home') }}"><img alt="Ecom" src="{{asset($header_contents->logo)}}" style="height: 80px;"></a></div>
            @endif
            <div class="perfect-scroll">
            <div class="mobile-menu-wrap mobile-header-border">
              <nav class="mt-15">
                <ul class="mobile-menu font-heading">
                    <li class=""><a class="active" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class=""><a href="{{ route('front.shop') }}">Shop</a>
                    </li>
                    <li class=""><a href="{{route('seller.create')}}">Become an Seller</a>
                    </li>
                    <li class=""><a href="{{ route('all.vendors') }}">All Supplier</a>
                    </li>
                    {{-- <li class=""><a href="Javascript:void(0)">Blog</a>
                    </li> --}}
                  </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
    @yield('content')
    {!! Toastr::message() !!}
    @include('front.layouts._footer')
    @include('front.layouts._jsScript')
  </body>
</html>
