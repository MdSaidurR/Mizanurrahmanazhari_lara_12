<?php
use App\Models\Video;
use App\Models\Category;
?>

@extends('front.layouts.app')

@section('content')

 <div style="margin-top: -50px; margin-bottom: 20px; ">
    <img src="{{ asset('front-img/watch_banner.png')}}" class="img-fluid" alt="mizan vai">
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            @if($latest_video)
                <div class="watch">
                    <!-- Add autoplay to YouTube link -->
                    <iframe class="responsive-iframe"
                            src="https://www.youtube.com/embed/{{ parse_url($latest_video->link, PHP_URL_PATH) }}?autoplay=1"
                            allow="autoplay; fullscreen"
                            allowfullscreen>
                    </iframe>
                </div>
            @else
                <p>No videos found.</p>
            @endif
        </div>

        <div class="col-md-4">
            <div class='title'>
                Latest <h3 class='latestTitle' style="float:right;"> {{$latest_count}} </h3>
            </div>

            <div id="overflowTest">
                <div class="row">
                    @if($show_video->isNotEmpty())
                        @foreach($show_video as $video)
                            @php
                                // Check if the video is the currently playing one
                                $isActive = $latest_video && $video->id == $latest_video->id;
                            @endphp
                            <div class="col-1">
                                {{$video->id}}
                            </div>
                            <div class="col-11">
                                <a href="{{ route('front.playing',[$video->id, $video->slug])}}">
                                    <div class="row g-1 mt-2 bg-light video-box {{ $isActive ? 'active-video' : '' }}">
                                        <div class="col-4 position-relative">
                                            <img src="{{ asset('/uploads/videoImg/'.$video->image)}}" class="img-fluid">
                                            @if($isActive)
                                                <div class="playing-indicator">▶ Playing...</div>
                                            @endif
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h5 class="card-title">{{$video->topic}}</h5>
                                                <p class="card-text">{{$video->title}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row  gx-2">

        @if($categories->isNotEmpty())
              @foreach($categories as $cate)
           @php
            $catVideoCount=\App\Models\Video::catVideoCount($cate->id)
            @endphp

            <div class="col-md-4 mt-2">
            <a href="{{ route('front.video-category',$cate->slug)}}">
              <div class="vimg">
                <img class="img-fluid" src="{{ asset('uploads/category/'.$cate->image)}}" alt="" >
                <div class="title">
                 {{$cate->name}}
                </div>
                <div class="description">
                  <p>Items: {{$catVideoCount}}</p>
                </div>
             </div>

            </a>
            </div>
          @endforeach
        @endif

  </div>




</div>

@endsection
