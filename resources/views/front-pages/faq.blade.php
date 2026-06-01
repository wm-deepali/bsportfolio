@extends('layouts.app')


@section('content')


    <!-- Start Breadcrumb 
        ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Faq</h1>
                    <ul class="breadcrumb">
                        <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Faq</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Team
        ============================================= -->
    <div class="faq-area default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <!-- Start Faq -->
                    <div class="acd-items acd-arrow">
                        <div class="panel-group symb" id="accordion">

                            @foreach($faqs as $key => $faq)
                                <div class="panel panel-default">

                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#ac{{ $faq->id }}">

                                                {{ $faq->question }}
                                            </a>
                                        </h4>
                                    </div>

                                    <div id="ac{{ $faq->id }}" class="panel-collapse collapse {{ $key == 0 ? 'in' : '' }}">

                                        <div class="panel-body">
                                            {!! $faq->answer !!}
                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>
                    <!-- End Faq-->
                </div>
            </div>
        </div>
    </div>
    <!-- End Team -->

@endsection