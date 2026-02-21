 <header class="header-v3">
        <!-- Header desktop -->
        <div class="container-menu-desktop trans-03">
            <div class="wrap-menu-desktop">
                <nav class="limiter-menu-desktop p-l-45">

                    <!-- Logo desktop -->
<a href="{{ route('home') }}" class="logo" style="color:#ffffff; font-weight:700; letter-spacing:3px; text-transform:uppercase; text-decoration:none;" class="logo">
                        {{-- <img src="site/images/icons/logo-01.png" alt="IMG-LOGO"> --}}
                        TRISHULA
                    </a>

                    <!-- Menu desktop -->
                    <div class="menu-desktop">
                        <ul class="main-menu">
                            {{-- <li>
                                <a href="index.html">Home</a>
                                <ul class="sub-menu">
                                    <li><a href="site/index.html">Homepage 1</a></li>
                                    <li><a href="site/home-02.html">Homepage 2</a></li>
                                    <li><a href="site/home-03.html">Homepage 3</a></li>
                                </ul>
                            </li> --}}

                             <li>
                                <a href="{{ route('shop') }}">SHOP</a>
                            </li>


                            <li>
                                <a href="{{ route('about') }}">ABOUT</a>
                            </li>
{{-- 
                            <li class="label1" data-label1="hot">
                                <a href="site/shoping-cart.html">BLOG</a>
                            </li> --}}

                            <li>
                                <a href="site/blog.html">TAILOR</a>
                            </li>

                            <li>
                                <a href="site/about.html">UPCOMING SHOWS</a>
                            </li>

                            <li>
                                <a href="{{ route('contact') }}">GET IN TOUCH</a>
                            </li>
                    </div>

                    <!-- Icon header -->
                    <div class="wrap-icon-header flex-w flex-r-m h-full">
                        <div class="flex-c-m h-full p-r-25 bor6">
                            <div class="icon-header-item cl0 hov-cl1 trans-04 p-lr-11 icon-header-noti js-show-cart"
                                data-notify="2">
                                <i class="zmdi zmdi-shopping-cart"></i>
                            </div>
                        </div>

                        <div class="flex-c-m h-full p-lr-19">
                            <div class="icon-header-item cl0 hov-cl1 trans-04 p-lr-11 js-show-sidebar">
                                <i class="zmdi zmdi-menu"></i>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Header Mobile -->
        <div class="wrap-header-mobile">
            <!-- Logo moblie -->
            <div class="logo-mobile">
                <a href="site/index.html"><img src="site/images/icons/logo-01.png" alt="IMG-LOGO"></a>
            </div>

            <!-- Icon header -->
            <div class="wrap-icon-header flex-w flex-r-m h-full m-r-15">
                <div class="flex-c-m h-full p-r-5">
                    <div class="icon-header-item cl2 hov-cl1 trans-04 p-lr-11 icon-header-noti js-show-cart"
                        data-notify="2">
                        <i class="zmdi zmdi-shopping-cart"></i>
                    </div>
                </div>
            </div>

            <!-- Button show menu -->
            <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div class="menu-mobile">
            <ul class="main-menu-m">
                {{-- <li>
                    <a href="index.html">Home</a>
                    <ul class="sub-menu-m">
                        <li><a href="site/index.html">Homepage 1</a></li>
                        <li><a href="site/home-02.html">Homepage 2</a></li>
                        <li><a href="site/home-03.html">Homepage 3</a></li>
                    </ul>
                    <span class="arrow-main-menu-m">
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                    </span>
                </li> --}}

                
                <li>
                    <a href="{{ route('shop') }}">SHOP</a>
                </li>

                <li>
                    <a href="{{ route('about') }}">ABOUT</a>
                </li>

                {{-- <li>
                    <a href="site/shoping-cart.html" class="label1 rs1" data-label1="hot">BLOG</a>
                </li> --}}

                <li>
                    <a href="blog.html">TAILOR</a>
                </li>

                <li>
                    <a href="site/about.html">UPCOMING SHOWS</a>
                </li>

                <li>
                    <a href="{{ route('contact') }}">GET IN TOUCH</a>
                </li>
            </ul>
        </div>

        <!-- Modal Search -->
        <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
            <button class="flex-c-m btn-hide-modal-search trans-04">
                <i class="zmdi zmdi-close"></i>
            </button>

            <form class="container-search-header">
                <div class="wrap-search-header">
                    <input class="plh0" type="text" name="search" placeholder="Search...">

                    <button class="flex-c-m trans-04">
                        <i class="zmdi zmdi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </header>
