<!doctype html>
<html lang="en" class="pxp-root">
    
<!-- Mirrored from pixelprime.co/themes/jobster/ by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 16 Apr 2026 10:54:18 GMT -->
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

       <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">

<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap" rel="stylesheet">

<link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

        <title>Indigenous Jobs Hub Canada</title>
    </head>
    <body>
        <!-- <div class="pxp-preloader"><span>Loading...</span></div> -->

     
<header class="pxp-header fixed-top">
    <div class="pxp-container">
        <div class="pxp-header-container">

            <!-- Logo -->
            <div class="pxp-logo">
                <a href="{{ route('home') }}" class="pxp-animate">
                    <span style="color: var(--pxpMainColor)">I</span>ndigenous Jobs Hub Canada
                </a>
            </div>

            <!-- Mobile Navigation -->
            <div class="pxp-nav-trigger navbar d-xl-none flex-fill">
                <a role="button"
                   data-bs-toggle="offcanvas"
                   data-bs-target="#pxpMobileNav"
                   aria-controls="pxpMobileNav">
                    <div class="pxp-line-1"></div>
                    <div class="pxp-line-2"></div>
                    <div class="pxp-line-3"></div>
                </a>

                <div class="offcanvas offcanvas-start pxp-nav-mobile-container"
                     tabindex="-1"
                     id="pxpMobileNav">

                    <div class="offcanvas-header">
                        <div class="pxp-logo">
                            <a href="{{ route('home') }}" class="pxp-animate">
                                <span style="color: var(--pxpMainColor)">I</span>ndigenous Jobs Hub Canada
                            </a>
                        </div>

                        <button type="button"
                                class="btn-close text-reset"
                                data-bs-dismiss="offcanvas"
                                aria-label="Close">
                        </button>
                    </div>

                    <div class="offcanvas-body">
                        <nav class="pxp-nav-mobile">
                            <ul class="navbar-nav justify-content-end flex-grow-1">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('home') }}#featured-jobs">
                                        Find Jobs
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('home') }}#about-us">
                                        About Us
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('home') }}#contact-us">
                                        Contact Us
                                    </a>
                                </li>

                                <li class="nav-item mt-3">
                                    <a class="nav-link"
                                       href="{{ route('filament.employer.auth.login') }}">
                                        Employer Sign in
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link"
                                       href="{{ route('filament.jobseeker.auth.login') }}">
                                        Jobseeker Sign in
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link"
                                       href="{{ route('employer.register') }}">
                                        Employer Create Account
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link"
                                       href="{{ route('jobseeker.register') }}">
                                        Jobseeker Create Account
                                    </a>
                                </li>

                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="pxp-nav d-none d-xl-block">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#featured-jobs">Find Jobs</a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#about-us">About Us</a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#contact-us">Contact Us</a>
                    </li>
                </ul>
            </nav>

            <!-- Right Side Buttons -->
            <nav class="pxp-user-nav d-none d-sm-flex">

                <a href="{{ route('filament.employer.auth.login') }}"
                   class="btn rounded-pill pxp-nav-btn">
                    Post a Job
                </a>

                <!-- Sign In Dropdown -->
                <div class="dropdown">
                    <a class="btn rounded-pill pxp-user-nav-trigger pxp-on-light dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Sign in
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <h6 class="dropdown-header">Sign in to your account</h6>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('filament.employer.auth.login') }}">
                                Employer Login
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('filament.jobseeker.auth.login') }}">
                                Jobseeker Login
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <h6 class="dropdown-header">Create a new account</h6>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('employer.register') }}">
                                Employer Create Account
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('jobseeker.register') }}">
                                Jobseeker Create Account
                            </a>
                        </li>

                    </ul>
                </div>

            </nav>

        </div>
    </div>
</header>
