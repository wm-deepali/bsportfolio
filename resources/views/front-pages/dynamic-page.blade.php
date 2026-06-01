@extends('layouts.app')

@section('content')

<!-- Start Breadcrumb -->
<div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
     style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <h1>{{ $page->title }}</h1>

                <ul class="breadcrumb">
                    <li>
                        <a href="{{ url('/') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="active">{{ $page->title }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumb -->

<div class="default-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                {!! $page->content !!}

            </div>
        </div>
    </div>
</div>

@endsection