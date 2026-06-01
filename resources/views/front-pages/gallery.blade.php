@extends('layouts.app')


@section('content')

 <!-- Start Breadcrumb -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Our Gallery</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Gallery</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Gallery -->
    <div class="services-inc-area carousel-shadow default-padding bg-gray">
        <div class="container">
            <div class="services-items">
                <div class="row">
                    <!-- Single Item -->
                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/demat.jpg') }}" data-lightbox="gallery" data-title="Demat Service">
                                    <img src="{{ asset('assets/img/services/demat.jpg') }}" class="service_img" alt="Demat">
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    
                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/about/expert.jpg') }}" data-lightbox="gallery" data-title="Expert Consultation">
                                    <img src="{{ asset('assets/img/about/expert.jpg') }}" class="service_img" alt="Expert">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/3.jpg') }}" data-lightbox="gallery" data-title="Financial Services">
                                    <img src="{{ asset('assets/img/services/3.jpg') }}" class="service_img" alt="Financial">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/5.jpg') }}" data-lightbox="gallery" data-title="Investment Planning">
                                    <img src="{{ asset('assets/img/services/5.jpg') }}" class="service_img" alt="Investment">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/Tax-Planning.jpg') }}" data-lightbox="gallery" data-title="Tax Planning">
                                    <img src="{{ asset('assets/img/services/Tax-Planning.jpg') }}" class="service_img" alt="Tax Planning">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/health.jpg') }}" data-lightbox="gallery" data-title="Health Insurance">
                                    <img src="{{ asset('assets/img/services/health.jpg') }}" class="service_img" alt="Health Insurance">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/life.jpg') }}" data-lightbox="gallery" data-title="Life Insurance">
                                    <img src="{{ asset('assets/img/services/life.jpg') }}" class="service_img" alt="Life Insurance">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/general.jpg') }}" data-lightbox="gallery" data-title="General Insurance">
                                    <img src="{{ asset('assets/img/services/general.jpg') }}" class="service_img" alt="General Insurance">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ asset('assets/img/services/real.jpg') }}" data-lightbox="gallery" data-title="Real Estate">
                                    <img src="{{ asset('assets/img/services/real.jpg') }}" class="service_img" alt="Real Estate">
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Gallery -->
     
@endsection