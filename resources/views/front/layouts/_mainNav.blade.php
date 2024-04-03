
<header class="header sticky-bar">
    <div class="container">
      <div class="main-header">
        <div class="header-left">
            <?php
                $header_contents = DB::table('header_contents')->first();
            ?>
            @if (isset($header_contents->logo))
                <div class="header-logo"><a class="d-flex" href="{{ route('home') }}"><img alt="Ecom" src="{{asset($header_contents->logo)}}" style="height: 80px;"></a></div>
            @endif
          <div class="header-search">
            <div class="box-header-search">
                <form class="form-search" method="post" action="{{ route('front.product.search') }}" id="searchForm">
                  @csrf <!-- Include CSRF token for security -->
                  <div class="box-keysearch">
                    <input class="form-control font-xs" type="text" name="product_search" id="product_search" value="{{ request('product_search') }}" placeholder="Search for items">
                  </div>
                </form>
              </div>
          </div>
          <div class="header-nav">
            <nav class="nav-main-menu d-none d-xl-block">
              <ul class="main-menu">
                <li class=""><a class="active" href="{{ route('home') }}">Home</a>
                </li>
                <li class=""><a href="{{ route('front.shop') }}">Shop</a>
                </li>
                <li class=""><a href="{{route('seller.create')}}">Become an Seller</a>
                </li>
                <li class=""><a href="{{ route('all.vendors') }}">All Supplier</a>
                </li>
                <li class=""><a href="{{ route('front.rfq.create') }}">RFQ</a>
                </li>
              </ul>
            </nav>
            <div class="burger-icon burger-icon-white"><span class="burger-icon-top"></span><span class="burger-icon-mid"></span><span class="burger-icon-bottom"></span></div>
          </div>
            @if (Route::has('login'))
            @auth()
            <div class="header-shop">
                <div class="d-inline-block box-dropdown-cart" ><span class="font-lg icon-list icon-account"style="padding-left: 30px">{{ Str::limit(auth()->user()->name,8) }}</span>
                <div class="dropdown-account">
                    <ul>
                    @if (auth()->user()->role_as == 'admin')
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    @elseif (auth()->user()->role_as == 'vendor')
                    <li><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
                    @else
                    <li><a href="{{ route('front.orders') }}">Dashboard</a></li>
                    @endif
                    <li><a href="{{ route('front.order.request') }}">Order Request</a></li>
                    <li><a href="{{ route('front.orders') }}">My Orders</a></li>
                    <li><a href="{{ route('front.rfq') }}">My RFQ</a></li>
                    <li><a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}">Setting</a></li>
                    <li>
                        <a class="" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                            <em class="icon ni ni-signout"></em><span></span>Sign out
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    </ul>
                </div>
                </div>
                {{-- <div class="d-inline-block box-dropdown-cart"><span class="font-lg icon-list"></span> --}}

                {{-- </div><a class="font-lg icon-list "><span></span></a> --}}
            </div>
            @else
            <a href="{{ route('login') }}" class="" style="margin-right: 40px;"><i
                class="w-icon-account"></i>Sign In
            </a>
            @endauth
            @endif


            @if(auth()->check())
            @if(Route::has('login'))
                @if(auth()->user()->role_as == 'admin')
                    {{-- <a href="{{route('admin.dashboard')}}"><span>Dashboard</span></a> --}}
                @elseif(auth()->user()->role_as == 'vendor')
                    {{-- <a href="{{route('vendor.dashboard')}}"><em class="icon ni ni-signout"></em><span>Dashboard</span></a> --}}
                @endif
            @endif
            @endif
        </div>
      </div>
    </div>
  </header>
