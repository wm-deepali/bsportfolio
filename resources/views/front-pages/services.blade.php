@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
            ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Our Services</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Services 
            ============================================= -->
    <div class="services-inc-area carousel-shadow default-padding bg-gray">
        <div class="container">

            <div class="services-items">
                <div class="row">

                    @forelse($services as $service)

                        <div class="col-lg-4 mb-3">

                            <div class="item">

                                <div class="thumb">

                                    <img src="{{ asset('storage/' . $service->image) }}" class="service_img"
                                        alt="{{ $service->title }}">

                                    <div class="overlay">

                                        <a href="{{ route('service.details', $service->slug) }}">

                                            @if($service->icon)
                                                <i class="{{ $service->icon }}"></i>
                                            @endif

                                            <h4>{{ $service->title }}</h4>

                                        </a>

                                    </div>
                                </div>

                                <div class="info">

                                    <p>
                                        {{ $service->short_description }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-center">
                            <p>No Services Found.</p>
                        </div>

                    @endforelse

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- End Services -->

@endsection