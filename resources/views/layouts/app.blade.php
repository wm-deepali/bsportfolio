<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">

    <!-- ========== Page Title ========== -->
    <title>@yield('title', 'B.S. Portfolio Management')</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800;900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

    <!-- ========== Stylesheet ========== -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/flaticon-set.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/elegant-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.theme.default.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootsnav.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">

    <style>
        .blink-phone {
            display: inline-block;
            color: #ffeb3b;
            font-weight: bold;
            margin-left: 15px;
            font-size: 16px;
            animation: zoomPulse 1s infinite;
        }

        @keyframes zoomPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.15);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Preloader -->
    <div class="se-pre-con"></div>

    <!-- Header -->
    <!-- Start Header Top -->
    <div class="top-bar-area bg-dark one-line text-light">
        <div class="container">
            <div class="row">
                <div class="col-md-7 address-info">
                    <div class="info box">
                        <ul>
                            <li>
                                <i class="fas fa-map"></i>
                                278/53, Aishbagh Road, Lucknow - 226004, U.P, India |

                                <span class="blink-phone">
                                    Contact Us
                                    <i class="fa fa-mobile"></i> 9839900475
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="link text-right col-md-5">
                    <a href="{{ route('contact-us') }}">Contact</a>
                    <a href="#"><i class="fa fa-download"></i> Download Forms</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header Top -->


    <!-- Header -->
    <header id="home">

        <!-- Start Navigation -->
        <nav class="navbar navbar-default navbar-sticky bootsnav">

            <div class="container">

                <!-- Start Attribute Navigation -->
                <div class="attr-nav">
                    <ul>
                        <li class="quote-btn">
                            <a href="{{ route('contact-us') }}">Enquiry</a>
                        </li>
                    </ul>
                </div>
                <!-- End Attribute Navigation -->


                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>

                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('assets/img/bslogo.png') }}" class="logo" alt="Logo" width="180">
                    </a>
                </div>
                <!-- End Header Navigation -->


                <!-- Collect the nav links -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="#" data-out="#">

                        <li>
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                Home
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('about-us') }}">
                                About Us
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('services') }}">
                                Our Services
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('events') }}">
                                Events
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('fd.investment.calculator') }}">
                                FD Calculator
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('sip.calculator') }}">
                                SIP Calculator
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('gallery') }}">
                                Gallery
                            </a>
                        </li>

                    </ul>
                </div>

            </div>

        </nav>
        <!-- End Navigation -->

    </header>
    <!-- End Header -->

    <!-- Page Content -->
    @yield('content')

    <!-- Footer -->
    <!-- Start Footer -->
    <footer class="bg-dark">

        <div class="container">
            <div class="row">
                <div class="f-items default-padding">

                    <!-- About -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item">
                            <h4>About</h4>
                            <p>
                                B.S. Portfolio Management Services is one of the leading financial consulting firm
                                committed to overall growth and success of our clients.
                                Our approach is to help our clients to make smart decisions at every turn. As a
                                continuous learning and growing financial services firm we are committed to provide
                                value to our client we work with.
                            </p>
                            <div class="social">
                                <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End About -->


                    <!-- Services -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item link">
                            <h4>Services</h4>
                            <ul>

                                @foreach($headerServices as $service)

                                    <li>
                                        <a href="{{ route('service.details', $service->slug) }}">
                                            {{ $service->title }}
                                        </a>
                                    </li>

                                @endforeach

                            </ul>
                        </div>
                    </div>
                    <!-- End Services -->


                    <!-- Useful Links -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item link">
                            <h4>Useful Links</h4>
                            <ul>
                                <li>
                                    <a href="{{ route('blogs') }}">Our Blog</a>
                                </li>
                                <li>
                                    <a href="{{ route('faq') }}">Faq</a>
                                </li>
                                <li>
                                    <a href="{{ route('fd.investment.calculator') }}">FD Investment Calculator</a>
                                </li>
                                <li>
                                    <a href="{{ route('sip.calculator') }}">SIP Calculator</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Useful Links -->

                </div>
            </div>
        </div>


        <!-- Footer Bottom -->
        <div class="footer-bottom bg-dark text-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p>&copy; Copyright 2025 B.S. Portfolio Management. All Rights Reserved by
                            <a href="https://www.webmingo.com/" target="blank">Web Mingo IT Solutions Pvt. Ltd.</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Footer Bottom -->

    </footer>
    <!-- End Footer -->

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/equal-height.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/modernizr.custom.13711.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/progress-bar.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/count-to.js') }}"></script>
    <script src="{{ asset('assets/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootsnav.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    @stack('scripts')

</body>

</html>