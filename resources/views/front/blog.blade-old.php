@extends('front.layouts.app')

@section('content')
  
  <div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.jpg')}}" class="img-fluid" alt="mizan vai">
  </div>
  <div class="container">

  <div class="row gx-3">
      
      @if($blogshow->isNotEmpty())
       @foreach($blogshow as $page)

         <div class="col-md-6 mt-4"> 
          <div class="blog-card">
             <img class="card-img-top" src="{{ asset('uploads/blog/'.$page->image)}}" alt="" >
             <div class="blog-body">
               <h4 class="blog-title"> {{$page->title}}</h4>
               <h6 class="blog-des"> {!! Illuminate\Support\Str::of ($page->subtitle)->words(50) !!} </h6>

               <a href="{{ route('front.show',[$page->id, $page->slug])}}"> <p class="read-more"> + READ MORE</p></a>
                <div class="line"></div>
             <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($page->created_at)->format('F d, Y') }}
               <span class="card-author"> <i class="fa fa-pencil" aria-hidden="true"></i> : {{$page->author}}</span>
             
            </div>
           
            </div>
         </div>
         @endforeach
      @endif

      </div>
    </div>
  



@endsection