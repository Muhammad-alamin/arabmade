<!-- sidebar @s -->
<div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <br>
        <div class="nk-sidebar-brand">
            <a href="javascript:void(0)" class="logo-link nk-sidebar-logo">
                <img class="text-center" src="{{asset('assets/vendor_logo.png')}}" style="width: 180px">
            </a>
        </div>
        <div class="nk-menu-trigger mr-n2">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
        </div>
    </div><!-- .nk-sidebar-element -->
    <div class="nk-sidebar-element">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="nk-menu-item">
                        <a href="{{route('seller.dashboard')}}" class="nk-menu-link" @if(request()->routeIs('seller.dashboard')) active @endif>
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard-fill"></em></span>
                            <span class="nk-menu-text">Dashboard</span>
                        </a>
                    </li>
                    <?php
                        $verified_seller = DB::table('users')->where('id', auth()->user()->id)->first();
                    ?>
                    @if (!empty($verified_seller->verified_vendor) || !empty($verified_seller->platinum_vendor))
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-package-fill"></em></span>
                            <span class="nk-menu-text">Product</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('seller.products.create') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Create Product</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{ route('seller.products.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Product List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    @endif
                    <li class="nk-menu-item">
                        <a href="{{ URL('/chatify')}}" target="_blank" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-chat-fill"></em></span>
                            <span class="nk-menu-text">Chat Box</span>
                        </a>
                    </li>

                    <li class="nk-menu-item">
                        <a href="{{ route('seller.invoice.product.list') }}" target="_blank" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-clipboad-check-fill"></em></span>
                            <span class="nk-menu-text">Create an Invoice</span>
                        </a>
                    </li>
                    <li class="nk-menu-item">
                        <a href="{{ route('request.order.list') }}" target="_blank" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-clipboad-check-fill"></em></span>
                            <span class="nk-menu-text">Order Request</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting-fill"></em></span>
                            <span class="nk-menu-text">Account Setting</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('seller.profile.information')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">General Setting</span>
                                </a>
                            </li>
                            <?php
                            $user_id = DB::table('verifications')->where('user_id',auth()->user()->id)->first();
                            ?>
                            @if (empty($user_id))
                            <li class="nk-menu-item">
                                <a href="{{route('seller.Account-info.verification.create')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Verify Account</span>
                                </a>
                            </li>
                            @endif
                            <li class="nk-menu-item">
                                <a href="{{route('seller.Account-info.verification.index')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Approved Verify list</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting-fill"></em></span>
                            <span class="nk-menu-text">RFQ Section</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('seller.rfq')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">RFQ List</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('seller.bid.list')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Bidding List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('vendor.order.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-bag-fill"></em></span>
                            <span class="nk-menu-text">Orders</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-wallet"></em></span>
                            <span class="nk-menu-text">Withdraw</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.payout.info')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Pay out info</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.withdrawl.create')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Withdraw request</span>
                                </a>
                            </li>

                            <li class="nk-menu-item">
                                <a href="{{route('vendor.withdrawl.index')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Withdraw</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                </ul><!-- .nk-menu -->
            </div><!-- .nk-sidebar-menu -->
        </div><!-- .nk-sidebar-content -->
    </div><!-- .nk-sidebar-element -->
</div>
<!-- sidebar @e -->

