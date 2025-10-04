@extends('front.layouts.app')

@section('content')

 <div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.jpg')}}" class="img-fluid" alt="mizan vai">
  </div>

   <div class="container">
   <section class="testimonial-area">
  <div class="container">
    
    
      <div class="single-testimonial">
        
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book</p>
        <div class="client-info">
          <div class="client-video">
          <img src="{{ asset('front-img/logo.png')}}" class="img-fluid rounded-circle">
          </div>
          <div class="client-details">
            <h6>Yeasin Arafat</h6>
            <span>Designer, LLCG Team</span>
          </div>
        </div>

      </div>


    </div>
    
     
</section>
<br>
<section class="testimonial-area">
  <div class="container">
    
    
      <div class="single-testimonial">
        
        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book</p>
        <div class="client-info">
          <div class="client-video">
          <img src="{{ asset('front-img/logo.png')}}" class="img-fluid rounded-circle">
          </div>
          <div class="client-details">
            <h6>Yeasin Arafat</h6>
            <span>Designer, LLCG Team</span>
          </div>
        </div>

      </div>

      
    </div>
    
     
</section>

                  
   </div>            


@endsection