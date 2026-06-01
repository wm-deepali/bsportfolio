@extends('layouts.app')


@section('content')

    <!-- Start Breadcrumb 
            ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light"
        style="background-image: url({{ asset('assets/img/banner/23.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Blog Details</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="active">Blog Details</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
            ============================================= -->
    <div class="blog-area full-blog right-sidebar full-blog default-padding">
        <div class="container">
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <!-- Single Item -->
                        <div class="single-item item">
                            <div class="thumb">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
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
                                    {{ $blog->title }}
                                </h3>


                                <div class="mt-3">
                                    {!! $blog->content !!}
                                </div>

                                <div class="meta">
                                    <ul>
                                        <li>
                                            <i class="fas fa-calendar-alt"></i>
                                            {{ $blog->created_at->format('d M, Y') }}
                                        </li>
                                    </ul>
                                </div>

                            </div>

                        </div>
                        <!-- End Single Item -->
                    </div>
                    <!-- Start Sidebar -->
                    <div class="sidebar col-md-4">
                        <aside>
                            <div class="sidebar-item recent-post">
                                <div class="title">
                                    <h4>Recent Post</h4>
                                </div>
                                <ul>
                                    @foreach($recentBlogs as $recentBlog)
                                        <li>
                                            <div class="thumb">
                                                <a href="{{ route('blog.details', $recentBlog->slug) }}">
                                                    <img src="{{ asset('storage/' . $recentBlog->image) }}"
                                                        alt="{{ $recentBlog->title }}">
                                                </a>
                                            </div>

                                            <div class="info">
                                                <a href="{{ route('blog.details', $recentBlog->slug) }}">
                                                    {{ Str::limit($recentBlog->title, 50) }}
                                                </a>

                                                <div class="meta-title">
                                                    <span class="post-date">
                                                        {{ $recentBlog->created_at->format('d M, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                            </div>
                            <div class="sidebar-item social-sidebar">
                                <div class="title">
                                    <h4>follow us</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li class="facebook">
                                            <a href="#">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li class="twitter">
                                            <a href="#">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        </li>
                                        <li class="linkedin">
                                            <a href="#">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </aside>
                    </div>
                    <!-- End Start Sidebar -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->

@endsection