@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
            ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Events</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Events</li>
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
                    <div class="col-md-12">
                        <table class="table table-responsive table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Event Name</th>
                                    <th>Organiser</th>
                                    <th>Venue</th>
                                    <th>Timing</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($events as $event)

                                    <tr>
                                        <td>
                                            {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ $event->title }}
                                        </td>

                                        <td>
                                            {{ $event->organiser_name }}
                                        </td>

                                        <td>
                                            {{ $event->event_type == 'offline' ? $event->venue : 'Online Webinar' }}
                                        </td>

                                        <td>
                                            {{ date('h:i A', strtotime($event->start_time)) }}
                                            -
                                            {{ date('h:i A', strtotime($event->end_time)) }}
                                        </td>

                                        <td>
                                            <a href="{{ route('contact-us') }}?event_id={{ $event->id }}">
                                                <button
                                                    style="padding:5px 10px;border:none;background:#0094f4;color:#fff;border-radius:3px;">
                                                    I am Interested
                                                </button>
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No Events Found
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- End About -->
            </div>
        </div>
    </div>
    <!-- End Our About -->



@endsection