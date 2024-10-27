 <!-- footer start -->
 <footer class="footer-light">
    <section class="section-b-space light-layout">
        <div class="container">
            <div class="row footer-theme partition-f">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-title footer-mobile-title">
                        <h4>about</h4>
                    </div>
                    <?php
                        $header_contents = DB::table('header_contents')->first();
                    ?>
                    <div class="footer-contant">
                        <div class="col">
                            <div class="sub-title">
                                <div class="footer-title">
                                    <h4>@lang('public.store_information')</h4>
                                </div>
                                <div class="footer-contant">
                                    <ul class="contact-list">
                                        @if (isset($header_contents->address))
                                            @if (app()->getLocale() == 'arab')
                                                <li><i class="fa fa-map-marker"></i>{{ $header_contents->address_arabic }}</li>
                                            @else
                                                <li><i class="fa fa-map-marker"></i>{{ $header_contents->address }}</li>
                                            @endif
                                        @endif
                                            <li>
                                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $header_contents->phone) }}" target="_blank" class="whatsapp-button1">
                                                    <img src="{{ asset('front/assets/images/whatsapp-icon.png')}}" alt="WhatsApp" style="width: 16px; height: 16px; margin-right: 5px;">
                                                    Chat with us on WhatsApp
                                                </a>
                                            </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <style>
                        .whatsapp-button1 {
                            color: #fff;
                            background-color: #25D366;
                            padding: 10px 15px;
                            border-radius: 5px;
                            text-decoration: none;
                            font-weight: bold;
                            display: inline-flex;
                            align-items: center;
                        }

                        .whatsapp-button1 i {
                            margin-right: 5px;
                        }

                        </style>
                        {{-- <div class="footer-social">
                            <ul>
                                <li><a href="#"><i class="fa fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa fa-rss" aria-hidden="true"></i></a></li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
                <?php
                    $parentCategories = DB::table('parent_footers')->limit(3)->get();
                ?>
                 @if (!empty($parentCategories))
                    @foreach ($parentCategories as $parentCategory)
                        <div class="col offset-xl-1">
                            <div class="sub-title">
                                <div class="footer-title">
                                    @if (app()->getLocale() == 'arab')
                                    <h4>{{ $parentCategory->parent_footer_name_arabic }}</h4>
                                    @else
                                    <h4>{{ $parentCategory->parent_footer_name }}</h4>
                                    @endif
                                </div>
                                <?php
                                    $childCategories = DB::table('child_footers')->where('parent_footer_id',$parentCategory->id)->get();
                                ?>
                                <div class="footer-contant">
                                    <ul>
                                        @if (!empty($childCategories))
                                            @foreach ($childCategories as $childCategory)
                                                @if (app()->getLocale() == 'arab')
                                                <li><a href="{{ route('information', encrypt($childCategory->id)) }}">{{ $childCategory->child_footer_name_arabic }}</a></li>
                                                @else
                                                <li><a href="{{ route('information', encrypt($childCategory->id)) }}">{{ $childCategory->child_footer_name }}</a></li>
                                                @endif
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    <div class="sub-footer">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-6 col-sm-12">
                    <div class="footer-end">
                        <p><i class="fa fa-copyright" aria-hidden="true"></i> <script>document.write(new Date().getFullYear());</script> @lang('public.footer_line')</p>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6 col-sm-12">
                    <div class="payment-card-bottom">
                        <ul>
                            <li>
                                <a href="#"><img src="../assets/images/icon/visa.png" alt=""></a>
                            </li>
                            <li>
                                <a href="#"><img src="../assets/images/icon/mastercard.png" alt=""></a>
                            </li>
                            <li>
                                <a href="#"><img src="../assets/images/icon/paypal.png" alt=""></a>
                            </li>
                            <li>
                                <a href="#"><img src="../assets/images/icon/american-express.png" alt=""></a>
                            </li>
                            <li>
                                <a href="#"><img src="../assets/images/icon/discover.png" alt=""></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer end -->


<!-- Floating WhatsApp Button -->
<a href="https://wa.me/16463166970" class="whatsapp-button" target="_blank">
    <img src="{{asset('front/assets/images/whatsapp-icon.png')}}" alt="WhatsApp" />
</a>

<!-- Add this CSS to style the floating button -->
<style>
.whatsapp-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366; /* WhatsApp green color */
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    padding: 10px;
    z-index: 1000;
}

.whatsapp-button img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}
</style>
