@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
            ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Blog</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
            ============================================= -->
    <div class="blog-area full-blog blog-standard full-blog default-padding">
        <div class="container">
            <div class="row">
                <div class="blog-items">

                    @forelse($blogs as $blog)
                        <div class="blog-content col-md-4">
                            <div class="single-item item">
                                <div class="thumb">
                                    <a href="{{ route('blog.details', $blog->slug) }}">
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                    </a>
                                    <span class="post-formats">
                                        <i class="fas fa-image"></i>
                                    </span>
                                </div>

                                <div class="info">
                                    @if($blog->tags)
                                        <div class="cats">
                                            @foreach(explode(',', $blog->tags) as $tag)
                                                <a href="#">{{ trim($tag) }}</a>
                                            @endforeach
                                        </div>
                                    @endif

                                    <h3>
                                        <a href="{{ route('blog.details', $blog->slug) }}">
                                            {{ $blog->title }}
                                        </a>
                                    </h3>

                                    <p>
                                        {{ $blog->short_description }}
                                    </p>

                                    <div class="meta">
                                        <ul>
                                            <li>
                                                <i class="fas fa-calendar-alt"></i>
                                                {{ $blog->created_at->format('d M, Y') }}
                                            </li>
                                        </ul>

                                        <a href="{{ route('blog.details', $blog->slug) }}">
                                            Read More
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>No blogs found.</p>
                        </div>
                    @endforelse

                </div>

                <div class="col-12 mt-4">
                    {{ $blogs->links() }}
                </div>

            </div>
        </div>
    </div>
    <!-- End Blog -->


@endsection