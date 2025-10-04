@extends('front.layouts.app')

@section('content')

<div class="intro-coverphoto">
    <img src="{{ asset('front-img/blog_banner.png')}}" class="img-fluid" alt="mizan vai">
</div>

<div class="container mt-2">
    <div class="row">

        <div class="col-md-3">
            @if($secondColNews->isNotEmpty())
            @foreach($secondColNews as $media)
           <div class="row" {{ $loop->iteration > 1 ? "style=margin-top:12px;" : '' }}>
                <div class="col-md-12">
                    <a href="{{ $media->link }}" target="_blank">
                        <div class="card p-0 shadow">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                            <div class="blog-body">
                                <h4 class="title pt-0">{!! Illuminate\Support\Str::of($media->title)->limit(60) !!} </h4>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            @endforeach
            @endif

        </div>

        <div class="col-md-6">
            <div class="row">
                @if($firstColNews->isNotEmpty())
                @foreach($firstColNews as $media)
                <div class="col-md-12">
                    <a href="{{ $media->link }}" target="_blank">
                        <div class="card p-0 shadow">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                            <div class="blog-body">
                                <h4 class="title pt-0">{{ $media->title }}</h4>
                                <p>{{ \Illuminate\Support\Str::words($media->subtitle, 40, '...') }}</p>

                            </div>

                        </div>
                    </a>
                </div>
                @endforeach
                @endif
            </div>

        </div>

        <div class="col-md-3" style="height:100%;">

            <div class="text-center mb-2">
                <h4 class="title nav_margin"> Latest Post</h4>
            </div>

            @if($LatestNews->isNotEmpty())
            @foreach($LatestNews as $media)
            <a href="{{ $media->link }}" target="_blank">
                <div class="shadow mb-2">
                    <div class="row gx-2">

                        <div class="col-5">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                        </div>
                        <div class="col-7">
                            <div class="card-body">
                                <h5 class="midea_title ">{!! Illuminate\Support\Str::of($media->title)->limit(59) !!}</h5>

                            </div>
                        </div>
                    </div>
                </div>
            </a>

            @endforeach
            @endif

        </div>

    </div>

   <hr>

    <div class="row">

        <div class="col-md-3">

            @if($thirdColNews->isNotEmpty())
            @foreach($thirdColNews as $media)
            <div class="row {{ $loop->iteration > 1 ? 'mt-2' : '' }}">
                <div class="col-md-12">
                    <a href="{{ $media->link }}" target="_blank">
                        <div class="card p-0 shadow">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                            <div class="blog-body">
                                <h4 class="title pt-0">{{ $media->title }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            @endforeach
            @endif

        </div>

        <div class="col-md-6">
            <div class="background mb-4">
                @if($fourthNews->isNotEmpty())
                @foreach($fourthNews as $media)
                <a href="{{ $media->link }}" target="_blank">
                    <div class="row">
                        <div class="col-md-4">
                            <h4 class="title mt-2">{{ $media->title }}</h4>
                            <p>{{ \Illuminate\Support\Str::words($media->subtitle, 15, '...') }}</p>
                        </div>

                        <div class="col-md-8">
                            <div class='vertical-news'>
                                <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid"
                                    alt="mizan vai">
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
                @endif
            </div>

            @if($fifthNews->isNotEmpty())
            @foreach($fifthNews as $media)

            <a href="{{ $media->link }}" target="_blank">
                <div class="shadow mb-2">
                    <div class="row gx-2">

                        <div class="col-3">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                        </div>
                        <div class="col-9">
                            <div class="card-body">
                                <h4 class="title pt-2 ">{{ $media->title }}</h4>
                                <p>{{ \Illuminate\Support\Str::words($media->subtitle, 7, '...') }}</p>

                            </div>
                        </div>
                    </div>
                </div>
            </a>

            @endforeach
            @endif

        </div>

        <div class="col-md-3">
            @if($sixthNews->isNotEmpty())
            @foreach($sixthNews as $media)
            <div class="row {{ $loop->iteration > 1 ? 'mt-2' : '' }}">
                <div class="col-md-12">
                    <a href="{{ $media->link }}" target="_blank">
                        <div class="card p-0 shadow">
                            <img src="{{ asset('uploads/mediaImg/'.$media->image) }}" class="img-fluid" alt="mizan vai">
                            <div class="blog-body">
                                <h4 class="title pt-0">{!! Illuminate\Support\Str::of($media->title)->limit(40) !!}</h4>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            @endforeach
            @endif

        </div>

    </div>

    <div class="text-center promo my-4">VIDEO</div>

    <div class="row gx-3">

        <div class="col-md-6">
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/LcDHb2wk6v8?si=dpDznsh5yRGdc30x"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>

        <div class="col-md-6">

            <div class="row gx-3">

                <div class="col-md-6">
                    <div class="video-container">
                        <iframe width="560" height="315"
                            src="https://www.youtube.com/embed/LcDHb2wk6v8?si=m41A6Fp3BhtzVHSf"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="video-container">
                        <iframe width="560" height="315"
                            src="https://www.youtube.com/embed/qdoaOLlIwgA?si=inM_byYYPohieszD"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="row gx-3 mt-3">
                <div class="col-md-6">
                    <div class="video-container">
                        <iframe width="560" height="315"
                            src="https://www.youtube.com/embed/A2KkPU0aKbM?si=JE5wM7r4EOYAqF6K"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="video-container">
                        <iframe width="560" height="315"
                            src="https://www.youtube.com/embed/mCLY0dqT4Ls?si=RQonZpLlu-5VwoE3"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="row mt-3 gx-3">

        <div class="col-md-4">
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/shFdZEjPBZQ?si=IlKLx8E3ETWFSvD-"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>

        <div class="col-md-4">
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/Flbnx_-iqt8?si=loCKwG43n_WS9KOZ"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>

        <div class="col-md-4">
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/9IdBNgIm1k4?si=EC_Llkj67QAJhri_"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>

    </div>

</div>

@endsection
