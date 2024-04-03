
<footer class="footer">
    <div class="footer-1">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 width-25 mb-30">
            <h4 class="mb-30 color-gray-1000">Contact</h4>
            <?php
                $header_contents = DB::table('header_contents')->first();
            ?>
            @if (isset($header_contents->address))
            <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Address:</strong> {{ $header_contents->address }}</div>
            @endif
            @if (isset($header_contents->phone))
            <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Phone:</strong> {{ $header_contents->phone }}</div>
            @endif
            @if (isset($header_contents->email))
            <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">E-mail:</strong> {{ $header_contents->email }}</div>
            @endif
            <ul class="menu-footer">
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
            {{-- <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Hours:</strong> 8:00 - 17:00, Mon - Sat</div> --}}
            <div class="mt-30">
                <a class="icon-socials icon-facebook" href="https://www.facebook.com/Kraftyee"></a>
                <a class="icon-socials icon-instagram" href="https://www.instagram.com/kraftyeeofficial/"></a>
            </div>
          </div>
          <?php
                $parentCategories = DB::table('parent_footers')->limit(3)->get();
            ?>
            @if (!empty($parentCategories))
                @foreach ($parentCategories as $parentCategory)
                    <div class="col-lg-4 width-20 mb-30">
                        <h4 class="mb-30 color-gray-1000">{{ $parentCategory->parent_footer_name }}</h4>
                        <?php
                            $childCategories = DB::table('child_footers')->where('parent_footer_id',$parentCategory->id)->get();
                        ?>
                        <ul class="menu-footer">
                        @if (!empty($childCategories))
                            @foreach ($childCategories as $childCategory)
                                <li><a href="{{ route('information', encrypt($childCategory->id)) }}">{{ $childCategory->child_footer_name }}</a></li>
                            @endforeach
                        @endif
                        </ul>
                    </div>
                @endforeach
            @endif
        </div>
      </div>
    </div>
    <div class="footer-2">
      <div class="container">
        <div class="footer-bottom mt-20">
          <div class="row">
            <div class="col-lg-6 col-md-12 text-center text-lg-start"><span class="color-gray-900 font-sm">Copyright &copy; <script>document.write(new Date().getFullYear());</script> Kraftyee Marketplace. All rights reserved.</span></div>
            <div class="col-lg-6 col-md-12 text-center text-lg-end">
              {{-- <ul class="menu-bottom">
                <li><a class="font-sm color-gray-900" href="page-term.html">Conditions of Use</a></li>
                <li><a class="font-sm color-gray-900" href="page-term.html">Privacy Notice</a></li>
                <li><a class="font-sm color-gray-900" href="page-careers.html">Interest-Based Ads</a></li>
              </ul> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
