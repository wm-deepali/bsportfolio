@extends('layouts.app')

@section('title', 'Home')

@push('styles')
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            height: 85%;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            text-align: center;
            border-radius: 8px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
        }

        .modal img {
            max-width: 100%;
            border-radius: 5px;
        }

        .modal-content button {
            background: #0094f4;
            border: none;
            color: #fff;
            font-family: "Poppins", sans-serif;
            font-weight: 600;
            padding: 12px 30px;
            text-transform: uppercase;
        }

        @media (max-width: 540px) {
            .modal-content {
                width: 85%;
                height: 90%;
                overflow: auto;
            }
        }
    </style>
@endpush

@section('content')

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Request a Callback</h2>
            
            <form action="{{ route('callback.enquiry') }}" method="POST" class="contact-form">

                @csrf

                <input type="hidden" name="form_type" value="popup">

                <div class="col-md-12">
                    <div class="row">
                        <div class="form-group">
                            <input class="form-control" id="popup_name" name="name" placeholder="Name" type="text"
                                value="{{ old('name') }}">

                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" id="popup_email" name="email" placeholder="Email*" type="email"
                                value="{{ old('email') }}">

                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" id="popup_phone" name="phone" placeholder="Phone" type="text"
                                value="{{ old('phone') }}">

                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <select class="form-control" id="popup_country" name="country"
                                style="height: 50px;border-radius: 0px; box-shadow: none; border: 1px solid #e7e7e7;color: #555;">

                                <option value="">Select Country</option>

                                <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>
                                    India
                                </option>

                            </select>

                            @error('country')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <select class="form-control" id="popup_state" name="state"
                                style="height: 50px;border-radius: 0px; box-shadow: none; border: 1px solid #e7e7e7;color: #555;">

                                <option value="">Select State</option>

                                <option value="Uttar Pradesh" {{ old('state') == 'Uttar Pradesh' ? 'selected' : '' }}>
                                    Uttar Pradesh
                                </option>

                                <option value="Maharashtra" {{ old('state') == 'Maharashtra' ? 'selected' : '' }}>
                                    Maharashtra
                                </option>

                                <option value="Bihar" {{ old('state') == 'Bihar' ? 'selected' : '' }}>
                                    Bihar
                                </option>

                                <option value="Punjab" {{ old('state') == 'Punjab' ? 'selected' : '' }}>
                                    Punjab
                                </option>

                            </select>

                            @error('state')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <select class="form-control" id="popup_city" name="city"
                                style="height: 50px;border-radius: 0px; box-shadow: none; border: 1px solid #e7e7e7;color: #555;">

                                <option value="">Select City</option>

                                <option value="Lucknow" {{ old('city') == 'Lucknow' ? 'selected' : '' }}>
                                    Lucknow
                                </option>

                                <option value="Noida" {{ old('city') == 'Noida' ? 'selected' : '' }}>
                                    Noida
                                </option>

                                <option value="Kanpur" {{ old('city') == 'Kanpur' ? 'selected' : '' }}>
                                    Kanpur
                                </option>

                                <option value="Delhi" {{ old('city') == 'Delhi' ? 'selected' : '' }}>
                                    Delhi
                                </option>

                            </select>

                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="col-md-12">
                    <div class="row">
                        <div class="form-group comments">

                            <textarea class="form-control" id="popup_message" name="message"
                                placeholder="Tell Us About Project *">{{ old('message') }}</textarea>

                            @error('message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="row">
                        <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">
                        </div>

                        @error('g-recaptcha-response')
                            <span class="text-danger d-block mt-2">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12" style="margin-top: 10px;">
                    <div class="row">
                        <button type="submit">
                            Send Message
                            <i class="fa fa-paper-plane"></i>
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <!-- Start Banner 
                        ============================================= -->
    <div class="banner-area">
        <div id="bootcarousel" class="carousel slide animate_text" data-ride="carousel">
            <!-- Wrapper for slides -->
            <div class="carousel-inner heading-uppercase text-dark">
                <div class="item active bg-cover" style="background-image: url({{ asset('assets/img/banner/laptop.png') }});">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInLeft">B.S. PORTFOLIO HELPING YOU ACHIEVE
                                                FINANCIAL FREEDOM THROUGH SMART INVESTMENTS</h1>
                                            <p data-animation="animated slideInUp">
                                                B.S. Portfolio Management Services is a dedicated financial consulting firm
                                                committed to ensuring clients' holistic growth and long term success.
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md"
                                                href="about-us.html">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-cover" style="background-image: url({{ asset('assets/img/banner/coffi.jpg') }});">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInLeft">EXPERT MUTUAL FUND SOLUTIONS FOR A
                                                SECURE FUTURE</h1>
                                            <p data-animation="animated slideInUp">
                                                Transforming Your Financial Future Through Personalized Guidance and
                                                Strategic Planning.
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md"
                                                href="about-us.html">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- End Wrapper for slides -->

            <!-- Left and right controls -->
            <a class="left carousel-control" href="#bootcarousel" data-slide="prev">
                <i class="fa fa-angle-left"></i>
                <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" href="#bootcarousel" data-slide="next">
                <i class="fa fa-angle-right"></i>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
    <!-- End Banner -->


    <!-- Start Our About
                        ============================================= -->
    <div class="about-area full-width inc-shadow mt default-padding bottom-less">
        <div class="container">
            <div class="row">
                <!-- Start About -->
                <div class="about-content content-left">
                    <div class="col-md-6 info">
                        <h4>About Us</h4>
                        <h2>30+ years' of experience, We offer Expert and Professional Financial Services</h2>
                        <p>
                            For more than 30 years, we have been helping clients make confident financial decisions through
                            expert investment strategies,
                            personalized portfolio solutions,
                            and dedicated financial guidance focused on long-term success and wealth growth</p>

                        <a href="https://bsportfolio.com/new-html/about-us.html" class="btn btn-theme effect btn-md"
                            data-animation="animated slideInUp">Read More</a>
                        <a class="btn btn-md btn-contact" href="tel:919839900475"><i class="fas fa-phone"></i> +91
                            9839900475</a>
                    </div>
                    <div class="col-md-6 thumb">
                        <img src="{{ asset('assets/img/about/expert.jpg') }}" alt="Thumb">
                    </div>
                </div>
                <!-- End About -->

                <!-- Start Our Features -->
                <div class="col-md-12 text-center about-items">
                    <div class="row">
                        <!-- Single Item -->
                        <div class="col-md-3 col-sm-6 single-item">
                            <div class="item">
                                <a href="#">
                                    <i class="flaticon-fit"></i>
                                    <h5>Fast Process</h5>
                                </a>
                            </div>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="col-md-3 col-sm-6 single-item">
                            <div class="item">
                                <a href="#">
                                    <i class="flaticon-target"></i>
                                    <h5>Future Wealth</h5>
                                </a>
                            </div>
                        </div>
                        <!-- Single Item -->
                        <!-- End Single Item -->
                        <div class="col-md-3 col-sm-6 single-item">
                            <div class="item">
                                <a href="#">
                                    <i class="flaticon-chart"></i>
                                    <h5> financial Planning</h5>
                                </a>
                            </div>
                        </div>
                        <!-- End Single Item -->
                        <!-- Single Item -->
                        <div class="col-md-3 col-sm-6 single-item">
                            <div class="item">
                                <a href="#">
                                    <i class="flaticon-customer-service"></i>
                                    <h5>24/7 Live Support</h5>
                                </a>
                            </div>
                        </div>
                        <!-- End Single Item -->
                    </div>
                </div>
                <!-- End Our Features -->
            </div>
        </div>
    </div>
    <!-- End Our About -->

    <!-- Start Services 
                        ============================================= -->
    <div class="services-area default-padding text-light  bottom-less shadow dark bg-fixed"
        style="background-image: url({{ asset('assets/img/banner/bg.png') }});">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h2>Our Services</h2>
                        <p>
                            With a decade of experience, we prioritize your unique goals, ensuring a secure and prosperous
                            future.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="services-items text-center">

                    @forelse($services as $service)

                        <div class="col-md-4 col-sm-6 equal-height">
                            <div class="item">

                                @if($service->icon)
                                    <div class="icon">
                                        <i class="{{ $service->icon }}"></i>
                                    </div>
                                @endif

                                <div class="info">

                                    <h4>{{ $service->title }}</h4>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($service->short_description), 120) }}
                                    </p>

                                    <a href="{{ route('service.details', $service->slug) }}">
                                        Read More
                                        <i class="fas fa-angle-double-right"></i>
                                    </a>

                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="col-md-12">
                            <p>No services available.</p>
                        </div>

                    @endforelse

                </div>
            </div>

        </div>
    </div>
    <!-- End Services -->

    <!-- Start Call Back Form
                        ============================================= -->
    <div class="callback-area default-padding">

        <div class="container">
            <div class="row">
                <!-- Start Form -->
                <div class="col-md-6">
                    <div class="side-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="heading">
                        <h2>Request A Call Back</h2>

                    </div>
                    <form action="{{ route('callback.enquiry') }}" method="POST" class="contact-form">

    @csrf

    <input type="hidden" name="form_type" value="callback">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="form-group">
                                    <input class="form-control"
       id="callback_name"
       name="name"
       placeholder="Name"
       type="text"
       value="{{ old(session('form_type') == 'callback' ? 'name' : '') }}">

@error('name')
    @if(session('form_type') == 'callback')
        <span class="text-danger">{{ $message }}</span>
    @endif
@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                  <input class="form-control"
       id="callback_email"
       name="email"
       placeholder="Email*"
       type="email"
       value="{{ old(session('form_type') == 'callback' ? 'email' : '') }}">

@error('email')
    @if(session('form_type') == 'callback')
        <span class="text-danger">{{ $message }}</span>
    @endif
@enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                  <input class="form-control"
       id="callback_phone"
       name="phone"
       placeholder="Phone"
       type="text"
       value="{{ old(session('form_type') == 'callback' ? 'phone' : '') }}">

@error('phone')
    @if(session('form_type') == 'callback')
        <span class="text-danger">{{ $message }}</span>
    @endif
@enderror
                                </div>
                            </div>
                        </div>

                        <div class="g-recaptcha"
     data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">
</div>

@if(session('form_type') == 'callback')
    @error('g-recaptcha-response')
        <span class="text-danger">
            {{ $message }}
        </span>
    @enderror
@endif

                        <div class="col-md-12" style="margin-top: 10px;">
                            <div class="row">
                                <button type="submit" name="submit" id="submit">
                                    Submit
                                </button>
                            </div>
                        </div>
                        <!-- Alert Message -->
                        <div class="col-md-12 alert-notification">
                            <div id="message" class="alert-msg"></div>
                        </div>
                    </form>
                </div>
                <!-- End Form -->
                <!-- Start Thumb -->
                <div class="col-md-6 thumb">
                    <img src="{{ asset('assets/img/about/6.png') }}" alt="Thumb">
                </div>
                <!-- End Thumb -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')

    <script>
        window.onload = function () {
            document.getElementById("myModal").style.display = "block";
        };

        document.querySelector(".close-btn").addEventListener("click", function () {
            document.getElementById("myModal").style.display = "none";
        });

        window.onclick = function (event) {
            let modal = document.getElementById("myModal");

            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    </script>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
   @if($errors->any())

    @if(session('form_type') == 'popup')

        <script>

            document.getElementById("myModal").style.display = "block";

        </script>

    @else

        <script>

            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: '{{ $errors->first() }}',
                confirmButtonText: 'OK'
            });

        </script>

    @endif

@endif
@endpush