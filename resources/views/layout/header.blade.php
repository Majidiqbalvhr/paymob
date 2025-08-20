<!doctype html>
<html lang="en">


<!-- Mirrored from tbilisiexpat.com/index-6.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 04 Oct 2023 08:12:18 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="msapplication-TileColor" content="#0E0E0E">
    <meta name="template-color" content="#0E0E0E">
    <meta name="msapplication-config" content="browserconfig.xml">
    <meta name="description" content="Index page">
    <meta name="keywords" content="index, page">
    <meta name="author" content="">
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/template/PayMob_Favicon.png">
    <title>PayMob - Phone Recharge, Flight Booking, Online Vouchers</title>
    <link href="assets/css/app.2afad0c.bundle.css" rel="stylesheet">
     <script defer="defer" src="assets/js/app.40ee121.bundle.js"></script>

</head>

<body>
<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="text-center">
                <div class="loader"></div>
            </div>
        </div>
    </div>
</div>
<header class="header sticky-bar">
    <div class="container">
        <div class="main-header">
            <div class="header-left">
                <div class="header-logo"><a class="d-flex" href="index.html"><img alt="Agon"
                                                                                  src="assets/imgs/template/PayMob.png" style="max-width: 20%;"></a></div>
                <div class="header-nav">
                    <nav class="nav-main-menu d-none d-xl-block">
                        <ul class="main-menu">
                            <li ><a class="active" href="#">Home</a>
                            </li>
                            <li><a href="#">About</a>
                            </li>
                            <li><a href="#">Company</a>
                            </li>
                            @php
                                $user =App\Models\User::where('id', auth()->id())->with('roles')->first();
                            @endphp
                            @if ($user)
                                @if ($user->hasRole('Agent') || $user->hasRole('SubAgent'))
                                    <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                                @elseif($user->hasRole('Admin') || $user->hasRole('SuperAdmin') )
                                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                @endif
                                @else
                                <li><a href="{{ route('login') }}">Login</a></li>
                            @endif

                        </ul>
                    </nav>
                    <div class="burger-icon burger-icon-white"><span class="burger-icon-top"></span><span
                            class="burger-icon-mid"></span><span class="burger-icon-bottom"></span></div>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
    <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
            <div class="perfect-scroll">
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav>
                        <ul class="mobile-menu font-heading">
                            <li><a class="active" href="index.html">Home</a>
                            </li>
                            <li ><a href="page-about-1.html">About</a>

                            </li>
                            <li><a href="page-service-1.html">Company</a>
                            </li>
                            @auth <li><a href="{{route('user.dashboard')}}">Dashboard</a> @else <li><a href="{{route('login')}}">Login</a> @endauth </li>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@yield('main')
<footer class="footer mt-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 width-20 mb-30">
                <h4 class="text-heading-5">Contact</h4>
                <div class="mt-20 text-body-text color-gray-600 mb-20">Apha Techno Square Block 10</div>
                <div class="mt-20 text-body-text color-gray-600">(239) 555-0108</div>
                <div class="text-body-text color-gray-600">backend@soft.co</div>
            </div>
        </div>
        <div class="footer-bottom mt-20">
            <div class="row">
                <div class="col-md-6"><span class="color-gray-400 text-body-lead"></span><a
                        class="text-body-text color-gray-400 ml-50" href="page-terms.html"></a><a
                        class="text-body-text color-gray-400 ml-50" href="page-terms.html"></a><a
                        class="text-body-text color-gray-400 ml-50" href="page-terms.html"></a></div>
                <div class="col-md-6 text-center text-lg-end text-md-end">
                    <div class="footer-social"><a href="https://www.tiktok.com/@simakviaggi" ><svg style="height: 56px;padding-bottom: 23px;" xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 512 512"><path d="M256 0C114.615 0 0 114.615 0 256s114.615 256 256 256 256-114.615 256-256S397.385 0 256 0Zm129.62 232.382c-27.184 0-53.634-8.822-74-23.75l-.162 101.5a92.457 92.457 0 1 1-80.178-91.721v49.845a43.657 43.657 0 1 0 31.288 41.876V109.333h51.275a71.773 71.773 0 0 0 71.774 71.773Z" fill="#338A92" class="fill-000000"/></svg></a>
                    <a class="icon-socials icon-facebook" href="https://www.facebook.com/M.SimakALI/" target="_blank"></a><a class="icon-socials icon-instagram" href="https://instagram.com/simakbutt?igshid=OGQ5ZDc2ODk2ZA==" target="_blank"></a
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="assets/js/vendors/modernizr-3.6.0.min.js"></script>
<script src="assets/js/vendors/jquery-3.6.0.min.js"></script>
<script src="assets/js/vendors/bootstrap.bundle.min.js"></script>
<script src="assets/js/vendors/waypoints.js"></script>
<script src="assets/js/vendors/wow.js"></script>
<script src="assets/js/vendors/magnific-popup.js"></script>
<script src="assets/js/vendors/select2.min.js"></script>
<script src="assets/js/vendors/isotope.js"></script>
<script src="assets/js/vendors/scrollup.js"></script>
<script src="assets/js/vendors/counterup.js"></script>
<script src="assets/js/vendors/slick.js"></script>
<script src="assets/js/vendors/jquery.elevatezoom.js"></script>
<script src="assets/js/vendors/swiper-bundle.min.js"></script>
<script src="assets/js/vendors/noUISlider.js"></script>
<script src="assets/js/vendors/slider.js"></script>
<script src="assets/js/mainc619.js?v=1.0"></script>
</body>
</html>
