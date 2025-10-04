
@extends('front.layouts.app')

@section('content')
<div style="margin-top: -50px; margin-bottom: 20px; ">
   <img class="card-img-top" src="{{ asset('front-img/watch.jpg')}}" alt="Watch Cover Photo" >
</div>

<div class="container">
  <div class="row">
     <!-- Video Player Section -->
     <div class="col-md-8">
        <div class="watch">
            @if($play && parse_url($play->link, PHP_URL_PATH))
                <iframe class="responsive-iframe"
                        src="https://www.youtube.com/embed/{{ parse_url($play->link, PHP_URL_PATH) }}?autoplay=1"
                        allow="autoplay; fullscreen"
                        allowfullscreen>
                </iframe>
            @else
                <p>Video link is not valid or video not found.</p>
            @endif
        </div>
     </div>

     <!-- Latest Videos Section -->
     <div class="col-md-4">
        <div class="latestTitle">
            Latest Videos
        </div>

        <div id="overflowTest">
            <div class="row">
                @if($show_video->isNotEmpty())
                    @foreach($show_video as $video)
                     @php
                       $isActive = $video->id == $play->id;
                     @endphp
                       <div class="col-1">
                        {{$loop->iteration}}
                       </div>

                        <div class="col-11">
                            <a href="{{ route('front.playing', [$video->id, $video->videoSlug]) }}">
                                <div class="row g-1 mt-2 bg-light video-box {{ $isActive ? 'active-video' : '' }}">
                                    <div class="col-4 position-relative">
                                        <img src="{{ asset('uploads/videoImg/'.$video->image)}}" class="img-fluid">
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
                @else
                    <p>No videos available.</p>
                @endif
            </div>
        </div>
     </div>

     <!-- Categories Section -->
     <div class="row g-3">
        @foreach($categories as $cate)
        <div class="col-md-4 mt-2">
            <a href="{{ route('front.category', $cate->categorySlug) }}">
                <div class="vimg">
                    <img class="img-fluid" src="{{ asset('uploads/videoImg/'.$cate->image) }}" alt="">
                    <div class="title pt-2">{{ $cate->name }}</div>
                    <div class="description">

                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

  </div>
</div>

@endsection
