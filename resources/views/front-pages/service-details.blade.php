@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
                ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>{{ $service->title }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">{{ $service->title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start 404 
                ============================================= -->
    <div class="services-single-area default-padding">
        <div class="container">
            <div class="row">
                <div class="services-content col-md-8">
                    <img src="{{ asset('storage/' . $service->image) }}" style="width:100%;" class="img-responsive"
                        alt="{{ $service->title }}">

                    <div class="info">

                        <h2>{{ $service->title }}</h2>

                        {!! $service->content !!}

                    </div>
                </div>
                <div class="sidebar col-md-4">
                    <!-- Single Item -->
                    <div class="sidebar-item link">
                        <div class="title">
                            <h4>Other Services</h4>
                        </div>
                        <ul>

                            @foreach($otherServices as $otherService)

                                <li>

                                    <a href="{{ route('service.details', $otherService->slug) }}">

                                        {{ $otherService->title }}

                                    </a>

                                </li>

                            @endforeach

                        </ul>
                    </div>
                    <!-- End Single Item -->

                    <!-- Start Register 
                ============================================= -->
                    <div class="sidebar-item">
                        <form action="{{ route('service.enquiry') }}" method="POST" id="register-form"
                            class="white-popup-block">
                            @csrf
                            <div class="col-md-12">
                                <h4>Send us a message</h4>
                                @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                           <input
    class="form-control"
    placeholder="Username*"
    type="text"
    name="name"
    value="{{ old('name') }}"
    required>

@error('name')
    <small class="text-danger">{{ $message }}</small>
@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <input
    class="form-control"
    placeholder="Email*"
    type="email"
    name="email"
    value="{{ old('email') }}"
    required>

@error('email')
    <small class="text-danger">{{ $message }}</small>
@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                          <input
    class="form-control"
    placeholder="Mobile No.*"
    type="text"
    name="phone"
    value="{{ old('phone') }}"
    required>

@error('phone')
    <small class="text-danger">{{ $message }}</small>
@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <textarea
    class="form-control"
    placeholder="Write a message*"
    name="message">{{ old('message') }}</textarea>

@error('message')
    <small class="text-danger">{{ $message }}</small>
@enderror
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <div class="col-md-12">
    <div class="row">
        <div class="form-group">

            <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">

            @error('g-recaptcha-response')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>
    </div>
</div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <button type="submit">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- End Register Area -->

                </div>
            </div>
        </div>
    </div>
    <!-- End 404 -->

@endsection