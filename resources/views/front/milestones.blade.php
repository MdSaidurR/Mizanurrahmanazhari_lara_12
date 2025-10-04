@extends('front.layouts.app')

@section('content')

 <div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.jpg')}}" class="img-fluid" alt="mizan vai">
  </div>


  <div class="container">
<div class="timeline-container" >
  <ul style="margin: 0; padding: 0; box-sizing: border-box; list-style: none;">

     @if($pages->isNotEmpty())
        @foreach($pages as $page)
    <li>
      <div>

      <small>{{$page->title}}</small>
       <img class="img-fluid" src="{{ asset('main/public/uploads/blog/'.$page->image)}}" alt="" >

        <p class="modalDes">  {!! $page->content !!}</p>
       </div>
    </li>

     @endforeach
       @endif


  </ul>
</div>
</div>





@endsection
