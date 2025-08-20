<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pay Mob</title>
    <meta charset="utf-8"/>
    <link rel="icon" href="assets/media/logos/PayMob_Favicon.png" sizes="128x128">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css"/>
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css"/>
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="build/css/intlTelInput.css"/>
    <link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="build/css/demo.css"/>
    <link rel="stylesheet" href="assets/css/transfer.css"/>

    <style>
        #kt_header_user_menu_toggle {
            display: none;
        }

        /* Media query for screens less than 990px */
        @media (max-width: 990px) {
            /* Display the user menu when the screen size is less than 990px */
            #kt_header_user_menu_toggle {
                display: block;
            }
        }
    </style>
</head>
<!--end::Head-->
<body id="kt_app_body" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true"
      data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
      class="app-default">
<!--begin::Theme mode setup on page load-->
<script>var defaultThemeMode = "light";
    var themeMode;
    if (document.documentElement) {
        if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
            themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
        } else {
            if (localStorage.getItem("data-bs-theme") !== null) {
                themeMode = localStorage.getItem("data-bs-theme");
            } else {
                themeMode = defaultThemeMode;
            }
        }
        if (themeMode === "system") {
            themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-bs-theme", themeMode);
    }</script>
<!--end::Theme mode setup on page load-->
<!--begin::App-->
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <!--begin::Header-->
    <!--begin::Header container-->
    <div class="app-container container-xxl d-flex align-items-stretch justify-content-between"
         id="kt_app_header_container">
        <!--begin::Header wrapper-->
        <div class="app-header-wrapper d-flex flex-grow-1 align-items-stretch justify-content-between"
             id="kt_app_header_wrapper">
            <!--begin::Menu wrapper-->
            <div class="app-header-menu app-header-mobile-drawer align-items-start align-items-lg-center w-100"
                 data-kt-drawer="true" data-kt-drawer-name="app-header-menu"
                 data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                 data-kt-drawer-width="250px" data-kt-drawer-direction="end"
                 data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true"
                 data-kt-swapper-mode="{default: 'append', lg: 'prepend'}"
                 data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                <!--begin::Menu-->
                <div
                    class="menu menu-rounded menu-column menu-lg-row menu-active-bg menu-state-primary menu-title-gray-700 menu-arrow-gray-400 menu-bullet-gray-400 my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
                    id="#kt_header_menu" data-kt-menu="true">
                    <!--begin:Menu item-->

                    <!--end:Menu item-->
                    <!--begin:Menu item-->

                    <!--end:Menu item-->
                    <!--begin:Menu item-->

                    <!--end:Menu item-->
                    <!--begin:Menu item-->

                    <!--end:Menu item-->
                </div>
                <!--end::Menu-->
            </div>
            <!--end::Menu wrapper-->
            <!--begin::Logo wrapper-->
            <div class="d-flex align-items-center">
                <!--begin::Logo wrapper-->
                <div class="btn btn-icon btn-color-gray-600 btn-active-color-primary ms-n3 me-2 d-flex d-lg-none"
                     id="kt_app_sidebar_toggle">
                    <i class="ki-outline ki-abstract-14 fs-2"></i>
                </div>
                <!--end::Logo wrapper-->
                <!--begin::Logo image-->
                <a href="{{route('user.dashboard')}}" class="d-flex d-lg-none">
                    <img alt="Logo" src="assets/media/logos/PayMob.png" width="100" height="70"
                         class="theme-light-show"/>
                    <img alt="Logo" src="assets/media/logos/PayMob.png"
                         class="h-20px h-lg-25px theme-dark-show"/>
                </a>
                <!--end::Logo image-->
            </div>
            <!--end::Logo wrapper-->
            <!--begin::Navbar-->
            <div class="app-navbar flex-shrink-0">
                <!--begin::Chat-->

                <!--end::Chat-->
                <!--begin::Header menu mobile toggle-->

                <!--end::Header menu mobile toggle-->
            </div>
            <!--end::Navbar-->
        </div>
        <!--end::Header wrapper-->
    </div>
    <!--end::Header container-->
    <!--end::Header-->
    <!--begin::Page-->
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <!--begin::Header-->
        <div id="kt_app_header" style="height: 2.35rem;" class="app-header" data-kt-sticky="true"
             data-kt-sticky-activate-="true" data-kt-sticky-name="app-header-sticky"
             data-kt-sticky-offset="{default: '200px', lg: '300px'}">
            <!--begin::Header container-->
            <!--end::Header container-->
        </div>
        <!--end::Header-->
        <!--begin::Wrapper-->
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <!--begin::Sidebar-->
            <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true"
                 data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}"
                 data-kt-drawer-overlay="true" data-kt-drawer-width="275px" data-kt-drawer-direction="start"
                 data-kt-drawer-toggle="#kt_app_sidebar_toggle">
                <!--begin::Logo-->
                <div class="d-flex flex-stack px-4 px-lg-6 py-3 py-lg-8" id="kt_app_sidebar_logo">
                    <!--begin::Logo image-->
                    <a href="{{route('user.dashboard')}}">
                        <img alt="Logo" src="assets/media/logos/PayMob.png" width="200" height="100"
                             class="theme-light-show"/>
                        <img alt="Logo" src="assets/media/logos/PayMob.png"
                             class="h-20px h-lg-25px theme-dark-show"/>
                    </a>
                    <!--end::Logo image-->
                    <!--begin::User menu-->
                    <div class="ms-3">
                        <!--begin::Menu wrapper-->
                        <div class="cursor-pointer position-relative symbol symbol-circle symbol-40px"
                             data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                             data-kt-menu-placement="bottom-end">
                            @if(auth()->check() && !empty(auth()->user()->profile_picture))
                                <img src="{{ asset('/public/ProfilePicture/'.$users->profile_picture) }}" alt="user"/>
                            @else
                                <img src="{{ url('upload/no_image.jpg') }}" alt="Failed to load"
                                     class="avatar-md rounded-circle">
                            @endif
                            <div
                                class="position-absolute rounded-circle bg-success start-100 top-100 h-8px w-8px ms-n3 mt-n3">
                            </div>
                        </div>
                        <!--begin::User account menu-->
                        <div
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
                            data-kt-menu="true">
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <div class="menu-content d-flex align-items-center px-3">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-50px me-5">
                                        @if(auth()->check() && !empty(auth()->user()->profile_picture))
                                            <img src="{{ asset('/public/ProfilePicture/'.$users->profile_picture) }}"
                                                 alt="user"/>
                                        @else
                                            <img src="{{ url('upload/no_image.jpg') }}" alt="Failed to load"
                                                 class="avatar-md rounded-circle">
                                        @endif
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::Username-->
                                    <div class="d-flex flex-column">
                                        <div class="fw-bold d-flex align-items-center fs-5">{{auth()->user()->name}}
                                            <span
                                                class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">{{auth()->user()->type }}</span>
                                        </div>
                                        <a href="#"
                                           class="fw-semibold text-muted text-hover-primary fs-7">{{auth()->user()->email}}</a>
                                    </div>
                                    <!--end::Username-->
                                </div>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu separator-->
                            <div class="separator my-2"></div>
                            <!--end::Menu separator-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-5">
                                <a href="{{route('user.profile')}}" class="menu-link px-5">My
                                    Profile</a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-5">
                                <a href="{{route('user.transfer.history')}}" class="menu-link px-5">My
                                    Statements</a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu separator-->
                            <div class="separator my-2"></div>
                            <!--end::Menu separator-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                                 data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
                                <a href="#" class="menu-link px-5">
										<span class="menu-title position-relative">Mode
											<span class="ms-5 position-absolute translate-middle-y top-50 end-0">
												<i class="ki-outline ki-night-day theme-light-show fs-2"></i>
												<i class="ki-outline ki-moon theme-dark-show fs-2"></i>
											</span></span>
                                </a>
                                <!--begin::Menu-->
                                <div
                                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px"
                                    data-kt-menu="true" data-kt-element="theme-mode-menu">
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode"
                                           data-kt-value="light">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-night-day fs-2"></i>
												</span>
                                            <span class="menu-title">Light</span>
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode"
                                           data-kt-value="dark">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-moon fs-2"></i>
												</span>
                                            <span class="menu-title">Dark</span>
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode"
                                           data-kt-value="system">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-screen fs-2"></i>
												</span>
                                            <span class="menu-title">System</span>
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu-->
                            </div>
                            <!--end::Menu item-->
                            <div class="menu-item px-5">
                                <a href="{{route('logout')}}"
                                   class="menu-link px-5">Sign Out</a>
                            </div>
                            <!--end::Menu item-->
                        </div>
                        <!--end::User account menu-->
                        <!--end::Menu wrapper-->
                    </div>
                    <!--end::User menu-->
                </div>
                <!--end::Logo-->
                <!--begin::Sidebar nav-->
                <div class="flex-column-fluid px-4 px-lg-8 py-4" id="kt_app_sidebar_nav">
                    <!--begin::Nav wrapper-->
                    <div class="d-flex mb-3 mb-lg-6 mb-5">
                        <!--begin::Stat-->
                        <div class="min-w-100px w-100 py-2 px-1">
                            <!--begin::Date-->
                            <!--end::Date-->
                            <!--begin::Label-->
                            <div class="fs-2 fw-bold    ">
                                <button  data-bs-toggle="modal" data-bs-target="#kt_modal_purchase_balance" class="btn btn-primary">Purchase Balance</button>
                            </div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                    </div>
                    <div id="kt_app_sidebar_nav_wrapper" class="d-flex flex-column hover-scroll-y pe-4 me-n4"
                         data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                         data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                         data-kt-scroll-wrappers="#kt_app_sidebar, #kt_app_sidebar_nav" data-kt-scroll-offset="5px">
                        <!--begin::Progress-->
                        <!--end::Progress-->
                        <!--begin::Stats-->
                        <div class="d-flex mb-3 mb-lg-6">
                            <!--begin::Stat-->
                            <div
                                class="border border-gray-300 border-dashed rounded min-w-100px w-100 py-2 px-4 me-6">
                                <!--begin::Date-->
                                <span class="fs-6 text-gray-500 fw-bold">Budget</span>
                                <!--end::Date-->
                                <!--begin::Label-->
                                @if ($users->wallet !== null && $users->wallet->balance !== null)
                                    <div class="fs-2 fw-bold text-success">{{$users->wallet->balance}} EUR</div>
                                @endif
                                <!--end::Label-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-100px w-100 py-2 px-4">
                                <!--begin::Date-->
                                <span class="fs-6 text-gray-500 fw-bold">Spent</span>
                                <!--end::Date-->
                                <!--begin::Label-->
                                <div class="fs-2 fw-bold text-danger">{{$users->transactions->sum('transfer_amount')}}
                                    EUR
                                </div>
                                <!--end::Label-->
                            </div>
                            <!--end::Stat-->
                        </div>
                        <!--end::Stats-->

                        <!--begin::Links-->
                        <div class="mb-6">
                            <!--begin::Title-->
                            <h3 class="text-gray-800 fw-bold mb-8">Services</h3>
                            <!--end::Title-->
                            <!--begin::Row-->
                            <div class="row row-cols-3" data-kt-buttons="true"
                                 data-kt-buttons-target="[data-kt-button]">
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="{{route('user.dashboard')}}"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-security-check fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Dashboard</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="{{route('user.transfer')}}"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="fa-solid fa-money-bill-transfer"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Transfer</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="{{route('user.transfer.history')}}"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-wifi-square fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Transfer History</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="http://omio.sjv.io/aliricarica"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-chart-line-up-2 fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Ticketing</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>

                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="https://www.booking.com/hotel/it/villa-w-h.en.html?aid=2404842&no_rooms=1&group_adults=2"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-geolocation fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Hotel Booking</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="{{route('user.ulilitiesbill')}}"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-abstract-28 fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">Utility Bills</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <div class="col mb-4">
                                    <!--begin::Link-->
                                    <a href="{{route('user.BalanceHistory')}}"
                                       class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200"
                                       data-kt-button="true">
                                        <!--begin::Icon-->
                                        <span class="mb-2">
												<i class="ki-outline ki-chart-line-up-2 fs-1"></i>
											</span>
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                        <span class="fs-7 fw-bold">History</span>
                                        <!--end::Label-->
                                    </a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Col-->
                                <!--@if(\Illuminate\Support\Facades\Auth::user()->type==='Agent')-->
                                <!--<div class="col mb-4">-->
                                    <!--begin::Link-->
                                <!--    <a href="{{ route('user.add.sub.agent') }}" class="btn btn-icon btn-outline btn-bg-light btn-active-light-primary btn-flex flex-column flex-center w-lg-90px h-lg-90px w-70px h-70px border-gray-200" data-kt-button="true">-->
                                        <!--begin::Icon-->
                                <!--        <span class="mb-2">-->
                                <!--            <i class="fas fa-user fs-1"></i>-->
                                <!--        </span>-->
                                        <!--end::Icon-->
                                        <!--begin::Label-->
                                <!--        <span class="fs-7 fw-bold">Add SubAgent</span>-->
                                        <!--end::Label-->
                                <!--    </a>-->
                                    <!--end::Link-->
                                <!--</div>-->
                                <!--@endif-->
                            </div>
                            <!--end::Row-->
                        </div>
                        <!--end::Links-->
                    </div>
                    <!--end::Nav wrapper-->
                </div>
                <!--end::Sidebar nav-->
            </div>
            <!--end::Sidebar-->
            <!--begin::Main-->
            @yield('main')
            <!--end:::Main-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Page-->
    <!--begin::Modal - Update password-->
    <div class="modal fade" id="kt_modal_purchase_balance" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bold">Pay Amount Through Paypal</h2>
                    <!--end::Modal title-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form action="{{route('payment')}}" id="kt_modal_update_password_form" class="form" method="post" action="">
                        @csrf
                        <div class="fv-row mb-10">
                            <label class="required form-label fs-6 mb-2">Amount</label>
                            <input class="form-control form-control-lg form-control-solid"
                                   type="text" placeholder="Enter Amount" name="amount" autocomplete="off" required/>
                        </div>
                        <!--end::Input group=-->
                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button class="btn btn-light me-3" data-kt-users-modal-action="close">
                                Discard
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span class="indicator-label">Submit</span>
                                <span class="indicator-progress">Please wait...
																<span
                                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - Update password-->
</div>
<!--end::App-->
</script>
<!--begin::Javascript-->
<script>var hostUrl = "assets/";</script>
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="assets/plugins/global/plugins.bundle.js"></script>
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
<script src="assets/js/scripts.bundle.js"></script>
<!--end::Global Javascript Bundle-->
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used for this page only)-->
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>
<script src="assets/js/custom/utilities/modals/upgrade-plan.js"></script>
<script src="assets/js/custom/utilities/modals/users-search.js"></script>

<!--end::Custom Javascript-->
<!--end::Javascript-->
</body>
<!--end::Body-->

</html>
