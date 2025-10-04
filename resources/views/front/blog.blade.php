@extends('front.layouts.app')

@section('content')

<div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.png')}}" class="img-fluid" alt="mizan vai">
</div>
<div class="container">

    <div class="row">

        <div class="col-md-8">

            <div class="row g-3">

                @if($blogshow->isNotEmpty())
                @foreach($blogshow as $page)

                <div class="col-md-12 mt-3">
                    <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                        <div class="blog-card shadow">
                            <img class="card-img-top" src="{{ asset('/uploads/blogImg/'.$page->image)}}" alt="">
                            <div class="blog-body">
                                <h4 class="blog-title"> {{$page->title}}</h4>
                                <h6 class="blog-des"> {!! Illuminate\Support\Str::of ($page->subtitle)->words(50) !!}
                                </h6>

                                <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                                    <p class="read-more"> + READ MORE</p>
                                </a>
                                <div class="line"></div>
                                <i class="fa fa-calendar"></i> <span class="card-date">
                                    {{ \Carbon\Carbon::parse($page->created_at)->format('F d, Y') }}</span>
                                <span class="card-author"> <i class="fas fa-pencil-alt" aria-hidden="true"></i> :
                                    {{$page->author}}</span>

                            </div>

                        </div>
                    </a>
                </div>
                @endforeach
                @endif

            </div>
        </div>

        <div class="col-md-4 mt-4">
            <div class="make-me-sticky">
                <aside class="ps-lg-4">

                    <div class="widget widget-post">
                        <div class="widget-header">
                            <h5 class="nav_margin">Recent Post</h5>
                        </div>
                        <ul class="lab-ul widget-wrapper">

                            @if($blogshow->isNotEmpty())
                            @foreach($blogshow as $page)

                            <li class="d-flex flex-wrap justify-content-between">
                                <div class="post-thumb">
                                    <a href="{{ route('front.show',[$page->id, $page->slug])}}"><img src="{{ asset('/uploads/blogImg/'.$page->image)}}"
                                            alt="product"></a>
                                </div>
                                <div class="post-content ps-4">
                                    <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                                        <h6>{{$page->title}}</h6>
                                    </a>
                                    <p>{{ \Carbon\Carbon::parse($page->created_at)->format('F d, Y') }}</p>
                                </div>
                            </li>

                            @endforeach
                            @endif

                        </ul>
                    </div>

                    <div class="widget widget-archive">
                        <div class="widget-header  mt-4">
                            <h5>Latest YouTube Video</h5>
                        </div>

                        <div class="row">
                            @if($show_video_blog->isNotEmpty())
                            @foreach($show_video_blog as $video)
                            <div class="col-1">
                                {{$loop->iteration}}
                            </div>
                            <div class="col-11">
                                <a href="{{ route('front.playing',[$video->id, $video->videoSlug])}}">
                                    <div class="row g-1 mt-3 bg-light" style="border-top: 1px solid #07acf2;">
                                        <div class="col-4">
                                            <img src="{{ asset('/uploads/videoImg/'.$video->image)}}" class="img-fluid">
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h5 class="card-title">{{$video->title}}</h5>

                                            </div>
                                        </div>
                                    </div>
                                </a>

                            </div>

                            @endforeach
                            @endif
                        </div>

                    </div>
                </aside>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-12">


        <p class="add" style="margin-top:50px;">Feature Articles</p>

        </div>

    </div>

    <div class="row g-3">

        @if($art_blog->isNotEmpty())
        @foreach($art_blog as $page)

        <div class="col-md-4 mt-2">
            <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                <div class="blog-card shadow card">
                    <img class="card-img-top" src="{{ asset('/uploads/blogImg/'.$page->image)}}" alt="">
                    <div class="blog-body">
                        <h4 class="blog-title"> {{ $page->title }}</h4>
                        <h6 class="blog-des"> {!! Illuminate\Support\Str::of ($page->subtitle)->words(20) !!} </h6>

                        <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                            <p class="read-more"> + READ MORE</p>
                        </a>
                        <div class="line"></div>
                        <i class="fa fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($page->inputDate)->format('F d, Y') }}
                        <span class="card-author"> <i class="fas fa-pencil-alt" aria-hidden="true"></i> :
                            {{$page->author}}</span>

                    </div>

                </div>
            </a>
        </div>
        @endforeach
        @endif

    </div>

</div>

@endsection
