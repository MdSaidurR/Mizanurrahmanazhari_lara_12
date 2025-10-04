@extends('front.layouts.app')

@section('content')

  <div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.jpg')}}" class="img-fluid" alt="mizan vai">
  </div>

   <div class="container mt-3">
  <div class="row">
  <div class="col-md-8">
    <div style="margin-bottom:30px;">
    @if(!empty($blog->image))
    <div >
        <img class="img-fluid" src="{{ asset('uploads/blogImg/'.$blog->image)}}" alt="">
    </div>
    @endif
    </div>
    <div class="blog-title mb-20">
        {{$blog->title}}
    </div>

    <div class="blog-details">
        {!! $blog->content !!}
    </div>

  </div>

  <div class="col-md-4">
        <div class="make-me-sticky">
            <aside class="ps-lg-4">

              <div class="widget widget-post">
                <div class="widget-header">
                  <h5>Recent Post</h5>
                </div>
                <ul class="lab-ul widget-wrapper">

                  @if($blog_details->isNotEmpty())
                @foreach($blog_details as $page)

                  <li class="d-flex flex-wrap justify-content-between">
                    <div class="post-thumb">
                      <a href="{{ route('front.show',[$page->id, $page->slug])}}"><img src="{{ asset('uploads/blogImg/'.$page->image)}}"
                          alt="product"></a>
                    </div>
                    <div class="post-content ps-4">
                      <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                        <h6>{{$page->title}}</h6>
                      </a>
                      <p>{{ \Carbon\Carbon::parse($page->inputDate)->format('F d, Y') }}</p>
                    </div>
                  </li>

                   @endforeach
                 @endif

                </ul>
              </div>
            </aside>
          </div>
        </div>


   </div>

   <center><p class="add" style="margin-top:20px;">Related Articles</p></center>

   <div class="row g-3">

              @if($art->isNotEmpty())
        @foreach($art as $page)

           <div class="col-md-4 mt-2">
               <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                    <div class="blog-card shadow card">
                        <img class="card-img-top" src="{{ asset('uploads/blogImg/'.$page->image)}}" alt="">
                        <div class="blog-body">
                            <h4 class="blog-title"> {{$page->title}}</h4>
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
