<?php
use App\Models\Video;
use App\Models\Category;
?>
@extends('front.layouts.app')

@section('content')
<div class="coverPhoto">
   <img class="card-img-top" src="{{ asset('front-img/watch.jpg')}}" alt="Watch Cover Photo" >
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="watch">
                <iframe class="responsive-iframe"
                        src="https://www.youtube.com/embed/{{ parse_url($play->link, PHP_URL_PATH) }}?autoplay=1"
                        allow="autoplay; fullscreen"
                        allowfullscreen>
                </iframe>
            </div>
        </div>

        <div class="col-md-4">
            <div class='latestTitle'>
                Latest <h3 class='latestTitle' style="float:right;"> {{$latest_count}} </h3>
            </div>

            <div id="overflowTest">
                <div class="row">
                    @if($show_video->isNotEmpty())
                        @foreach($show_video as $video)
                            @php
                                // Check if this video is the one currently playing
                                $isActive = $video->id == $play->id;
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
        <img class="img-fluid" src="{{ asset('/uploads/category/'.$cate->image)}}" alt="" >
        <div style="color:blue !important; font-family: 'Montserreat',Sans-Serif !important;font-weight:700;font-size:16px !important;text-decoration: none !important ;margin-top:5px; padding-bottom:1px;">
         {{$cate->name}}
        </div>
        <div style="color:#404040 !important;font-family: 'Montserreat',Sans-Serif !important;font-weight:600;font-size:14px !important;text-decoration: none !important ;margin-top:5px; padding-bottom:1px;">
          Items: {{$catVideoCount}}
        </div>
     </div>

    </a>
    </div>
  @endforeach
@endif

</div>


@endsection
