@extends('layouts.app')

@section('title', 'About Us - B.S. Portfolio Management')

@section('content')

    <!-- Start Breadcrumb 
        ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>About Us</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">About</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Our About
        ============================================= -->
    <div class="about-area inc-video default-padding">
        <div class="container">
            <div class="row">
                <!-- Start About -->
                <div class="about-content">
                    <div class="col-md-6 video-info">
                        <div class="thumb">
                            <img src="{{ asset('assets/img/about/expert.jpg') }}" alt="Thumb">
                        </div>
                    </div>
                    <div class="col-md-6 info">
                        <h4>About Us</h4>
                        <h2>30+ years' of experience, We offer Expert and Professional Financial Services.</h2>
                        <p>
                            For more than 30 years, we have been helping clients make confident financial decisions through
                            expert investment strategies,
                            personalized portfolio solutions, and dedicated financial guidance focused on long-term success
                            and wealth growth.</p>

                        <ul>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info">
                                    <span>Helpline</span> +91 9839900475
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- End About -->
            </div>
        </div>
    </div>
    <!-- End Our About -->

    <!-- Start Skill
        ============================================= -->
    <div class="skill-area bg-gray default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-6 info">
                    <h2>Why choose us?</h2>
                    <p>
                        Our unwavering commitment to excellence, personalized solutions, and client-centric approach sets us
                        apart in the financial management landscape.
                    </p>
                    <div class="skill-items">
                        <!-- Progress Bar Start -->
                        <div class="progress-box">
                            <p>Our team of seasoned financial experts takes the time to understand your unique financial
                                aspirations and challenges.</p>
                            <p>Stay ahead in the fast-paced financial world with our cutting-edge technology.</p>
                            <p>B.S. Portfolio Management keeps a vigilant eye on market trends, regulatory changes, and
                                economic developments, offering you valuable insights that drive well-informed decisions.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 tab-items">
                    <!-- Tab Nav -->
                    <ul class="nav nav-pills">
                        <li class="equal-height active">
                            <a data-toggle="tab" href="#tab1" aria-expanded="true">
                                <span>Our Mission</span>
                            </a>
                        </li>
                        <li class="equal-height">
                            <a data-toggle="tab" href="#tab2" aria-expanded="false">
                                <span>Our Reliability</span>
                            </a>
                        </li>
                        <li class="equal-height">
                            <a data-toggle="tab" href="#tab3" aria-expanded="false">
                                <span>Our Commitment</span>
                            </a>
                        </li>
                    </ul>
                    <!-- End Tab Nav -->
                    <!-- Start Tab Content -->
                    <div class="tab-content tab-content-info">
                        <div id="tab1" class="tab-pane fade active in">
                            <div class="info title">
                                <h3>Our Mission</h3>
                                <p>
                                    Our mission is to empower individuals and businesses with the knowledge, tools, and
                                    support they need to achieve financial well-being and success.
                                </p>
                            </div>
                        </div>
                        <div id="tab2" class="tab-pane fade">
                            <div class="info title">
                                <h3>Our Reliability</h3>
                                <p>
                                    With a proven track record of unwavering integrity and consistent performance, we have
                                    earned the trust of countless clients.
                                </p>
                            </div>
                        </div>
                        <div id="tab3" class="tab-pane fade">
                            <div class="info title">
                                <h3>Our Commitment</h3>
                                <p>
                                    Unwaveringly committed to your financial success, we pledge expertise, integrity, and
                                    personalized solutions.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Tab Content -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Skill -->

@endsection