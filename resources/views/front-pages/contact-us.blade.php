@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
                        ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Contact Us</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Contact Area
                        ============================================= -->
    <div class="contact-area default-padding">
        <div class="container">
            <div class="row">
                <div class="contact-items bg-contain" style="background-image: url({{ asset('assets/img/map.svg') }});">
                    <div class="col-md-4 address">
                        <div class="address-items">
                            <ul class="info">
                                <li>
                                    <h4>Office Location</h4>
                                    <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
                                    <span>278/53, Aishbagh Road,
                                        Lucknow - 226004, U.P, India</span>
                                </li>
                                <!--  <li>
                                                        <h4>Ph.No:</h4>
                                                        <div class="icon"><i class="fas fa-phone"></i></div> 
                                                        <span>(+91)-9450095476</span>
                                                    </li> -->
                                <li>
                                    <h4>Mob.No:</h4>
                                    <div class="icon"><i class="fas fa-phone"></i></div>
                                    <span>
                                        <a href="tel:+919839900475">
                                            (+91)-9839900475
                                        </a>
                                    </span>
                                </li>
                                <li class="whatsapp-blink">
                                    <h4>WhatsApp:</h4>
                                    <div class="icon"><i class="fab fa-whatsapp"></i></div>
                                    <span>
                                        <a href="https://wa.me/919839900475" target="_blank">
                                            (+91)-9839900475
                                        </a>
                                    </span>
                                </li>
                                <li>
                                    <h4>Email</h4>
                                    <div class="icon"><i class="fas fa-envelope-open"></i> </div>
                                    <span>info@bsportfolio.com, Bspprtfolioluc@gmail.com</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-8 contact-form">
                        <h2>Let's talk about your idea</h2>
                        <p>
                            Connect with Us for Tailored Financial Solutions. Our dedicated team is ready to guide you
                            toward your financial goals and provide expert assistance across a spectrum of services.
                        </p>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('contact.enquiry') }}" method="POST" class="contact-form">
                            @csrf

                            <input type="hidden" name="event_id" value="{{ request('event_id') }}">


                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group">
                                        <input class="form-control" id="name" name="name" placeholder="Name" type="text"
                                            value="{{ old('name') }}">

                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" id="email" name="email" placeholder="Email*"
                                            type="email" value="{{ old('email') }}">

                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Phone" type="text"
                                            value="{{ old('phone') }}">

                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <select class="form-control" id="country" name="country"
                                            style="height:50px;border-radius:0;box-shadow:none;border:1px solid #e7e7e7;color:#555;">

                                            <option value="">Select Country</option>

                                            <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>
                                                India
                                            </option>

                                        </select>

                                        @error('country')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <select class="form-control" id="state" name="state"
                                            style="height:50px;border-radius:0;box-shadow:none;border:1px solid #e7e7e7;color:#555;">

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
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <select class="form-control" id="city" name="city"
                                            style="height:50px;border-radius:0;box-shadow:none;border:1px solid #e7e7e7;color:#555;">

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
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group comments">
                                        <textarea class="form-control" id="comments" name="message"
                                            placeholder="Tell Us About Project *">{{ old('message') }}</textarea>

                                        @error('message')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group">

                                        <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">
                                        </div>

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
                                    <button type="submit" name="submit" id="submit">
                                        Send Message <i class="fa fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Alert Message -->
                            <div class="col-md-12 alert-notification">
                                <div id="message" class="alert-msg"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Contact Area -->

    <!-- Start Google Maps 
                        ============================================= -->
    <div class="maps-area">
        <div class="container-full">
            <div class="row">
                <div class="google-maps">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3559.969462766886!2d80.91105897432233!3d26.84092356317411!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfdce94254e7d%3A0x17672f68ab3a3f30!2s278%2F54%2C%20Aishbagh%20Rd%2C%20Moti%20Nagar%2C%20Rajendra%20Nagar%2C%20Lucknow%2C%20Uttar%20Pradesh%20226005!5e0!3m2!1sen!2sin!4v1690826117036!5m2!1sen!2sin"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- End Google Maps -->


@endsection