@extends('front.layouts.app')

@section('content')
<div style="margin-top: -50px; margin-bottom: 20px; ">
    <img class="card-img-top" src="{{ asset('front-img/watch.jpg') }}" alt="Watch Cover Photo">
</div>

<div class="container-fluid container-xxl">
    <div class="row">
        <!-- Video Player Section -->
        <div class="col-md-8">
            @if($video)
                <div class="watch">
                    <!-- Embed the video (assuming it's a YouTube link) with autoplay -->
                    <iframe class="responsive-iframe"
                            src="https://www.youtube.com/embed/{{ parse_url($video->link, PHP_URL_PATH) }}?autoplay=1"
                            allow="autoplay; fullscreen"
                            allowfullscreen>
                    </iframe>
                </div>
            @else
                <p>No video found to play.</p>
            @endif
        </div>

        <!-- Sidebar: Videos List -->
        <div class="col-md-4">
            <div class="latestTitle">
                {{ $category->name }}
            </div>

            <div id="overflowTest">
                <div class="row">
                    @if($videos->isNotEmpty())
                        @foreach($videos as $item)
                            @php
                                // Check if the video is currently selected
                                $isActive = $video && $item->id == $video->id;
                            @endphp

                            <div class="col-1">
                                {{$loop->iteration}}
                            </div>

                            <div class="col-11">
                                <a href="{{ route('category.playing', [$category->categorySlug, $item->videoSlug]) }}">
                                    <div class="row g-1 mt-2 bg-light video-box {{ $isActive ? 'active-video' : '' }}">
                                        <div class="col-4 position-relative">
                                            <img src="{{ asset('/uploads/videoImg/'.$item->image)}}" class="img-fluid">

                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $item->title }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p>No active videos found in this category.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="row g-3 nav_margin">
        @if($videocatepage->isNotEmpty())
            @foreach($videocatepage as $cate)
                @php
                    $catVideoCount = \App\Models\Video::where('cate_id', $cate->id)->where('status', '1')->count();
                @endphp
                <div class="col-md-4 mt-2">
                    <a href="{{ route('front.category', $cate->categorySlug) }}">
                        <div class="vimg">
                            <img class="card-img-top" src="{{ asset('uploads/videoImg/'.$cate->image) }}" alt="Category Image">
                            <div class="title pt-2">{{ $cate->name }}</div>
                            <div class="category-description"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        @else
            <p>No categories found.</p>
        @endif
    </div>
</div>

@endsection
