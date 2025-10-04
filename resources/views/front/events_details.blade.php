@extends('front.layouts.app-intro')

@section('content')
  
   <div class="intro-coverphoto">
    <img src="{{ asset('front-img/events/banner.png')}}" class="img-fluid" alt="mizan vai">
  </div>



    <section class="event-section padding-tb padding-b shape-4">
        <div class="container">
         
              <div class="event-content tri-shape-2 pattern-2">
              <div class="row">
                   <div class="col-md-6">
                  
                        
                                <img src="{{ asset('front-img/events/1.jpg')}}" class="img-fluid" alt="mizan vai">
                           
                      </div>
                       <div class="col-md-6">
                            <div class="event-top-content">
                                <div class="event-top-content-wrapper">
                                    <p class="title"><a href="#">Helping Hands For Poor People
                                            Marriage Event</a> </p>
                                    <div class="date-count-wrapper">
                                        <ul class="lab-ul event-date">
                                            <li><i class="icofont-calendar"></i> <span>December 24,2021</span></li>
                                            <li><i class="icofont-location-pin"></i> <span>New York AK United
                                                    States</span></li>
                                        </ul>
                                        <ul class="lab-ul event-count" data-date="July 05, 2021 21:14:01">
                                            <li>
                                                <span class="dayl">34</span>
                                                <div class="count-text">Days</div>
                                            </li>
                                            <li>
                                                <span class="hourl">09</span>
                                                <div class="count-text">Hours</div>
                                            </li>
                                            <li>
                                                <span class="minutel">32</span>
                                                <div class="count-text">Muni</div>
                                            </li>
                                            <li>
                                                <span class="secondl">32</span>
                                                <div class="count-text">Seco</div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                          
                            <a href="" class="btn btn-warning"> Details</a>
                        </div>

                     </div>
                     
                    </div>

                </div>

    </section>



<div class="container">

    <div class="row">

       <div class="col-md-4">
            <div class="card p-0 shadow">
              <img src="{{ asset('front-img/events/1.jpg')}}" class="img-fluid" alt="mizan vai">
             <div class="event_body px-3 pt-2">
               <h4 class="title">The Role of Quran and Sunnah in Everyday Life</h4>
               <h5 class="description">  <i class="fa fa-calendar"></i> December 24,2021</h5>

               <h5 class="description"> <i class="fa fa-map-marker"> </i> New York AK United States</h5>
              
            </div>
           
            </div>
       </div>

        <div class="col-md-4">
            <div class="card p-0 shadow">
              <img src="{{ asset('front-img/events/4.jpg')}}" class="img-fluid" alt="mizan vai">
             <div class="event_body px-3 pt-2">
               <h4 class="title">The Role of Quran and Sunnah in Everyday Life</h4>
               <h5 class="description">  <i class="fa fa-calendar"></i> December 24,2021</h5>

               <h5 class="description"> <i class="fa fa-map-marker"> </i> New York AK United States</h5>
              
            </div>
           
            </div>
       </div>

        <div class="col-md-4">
            <div class="card p-0 shadow">
              <img src="{{ asset('front-img/events/5.jpg')}}" class="img-fluid" alt="mizan vai">
             <div class="event_body px-3 pt-2">
               <h4 class="title">The Role of Quran and Sunnah in Everyday Life</h4>
               <h5 class="description">  <i class="fa fa-calendar"></i> December 24,2021</h5>

               <h5 class="description"> <i class="fa fa-map-marker"> </i> New York AK United States</h5>
              
            </div>
           
            </div>
       </div>

    </div>

   <div class="upcomingEvent">
   <div class="row">
      

      <div class="col-md-12">
         <div class="row">
          <div class="col-md-4"><hr></div>
            <div class="col-md-4">
             <h5 class="title_for_event text-center"> Previous Events </h5>
            </div>
        <div class="col-md-4"><hr></div>
        </div>
      </div>

      
   </div>
 
</div>


<div class="gallery-device">
<div class="row" >
  
 
  <div class=" col-xxl-12  col-xl-8 col-lg-12 col-md-12">
      
     <ul class="nav  justify-content-center" role="tablist">

    <li class="nav-item">
      <a class="nav-link active gallery" data-bs-toggle="pill" href="#random">Bangladesh</a>
    </li>

    <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">Malaysia</a>
    </li>

    <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">United State</a>
    </li>

    <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">Qatar</a>
    </li>

    <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">South Africa</a>
    </li>

     <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference"> South Korea</a>
    </li>

    <li class="nav-item">
      <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">Others</a>
    </li>

  </ul>

  <!-- Tab panes -->
  <div class="tab-content">

    <div id="random" class="tab-pane active"><br>
        <div class="row">
  <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
      <div class="row ">
        <div class=" col-md-12 col-6">
      
      @if($meet->isNotEmpty())
        @foreach($meet as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
               <img src="{{ asset('gallery/meetup.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-3"/>
      
           </a>

      </div>
       @endforeach
    @endif

        
        </div>
      <div class="col-md-12 col-6">
          @if($fastival->isNotEmpty())
        @foreach($fastival as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/img-gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
               <img src="{{ asset('gallery/adha.png')}}" class="w-100 shadow-1-strong img-fluid rounded"/>
      
           </a>

      </div>
       @endforeach
    @endif
      </div>
   </div> 
  </div>


  <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
      @if($confa->isNotEmpty())
        @foreach($confa as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/img-gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/conference.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-4" style="max-width:100%;" />

           </a>

      </div>
       @endforeach
    @endif
 </div>

  <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">
   
    @if($phdconvo->isNotEmpty())
        @foreach($phdconvo as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/convocation.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-3"/>

           </a>

      </div>
       @endforeach
    @endif
  

   <div class="row">
    <div class="col-5">
      @if($trav->isNotEmpty())
        @foreach($trav as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/travel.png')}}" class="shadow-1-strong img-fluid rounded" style="max-width:94%;" />
           </a>

      </div>
       @endforeach
    @endif
  </div>

    <div class="col-7">
      @if($moresocial->isNotEmpty())
        @foreach($moresocial as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/other.png')}}" class="img-fluid rounded mb-4"/>

           </a>

      </div>
       @endforeach
    @endif
   </div>
  </div>
</div>
<!-- Gallery -->

   </div>
    </div>
    

    <div id="conference" class="container tab-pane fade"><br>
        <div class="row">
  <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
      <div class="row ">
        <div class=" col-md-12 col-6">
      
      @if($meet->isNotEmpty())
        @foreach($meet as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
               <img src="{{ asset('gallery/meetup.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-3"/>
      
           </a>

      </div>
       @endforeach
    @endif

        
        </div>
      <div class="col-md-12 col-6">
          @if($fastival->isNotEmpty())
        @foreach($fastival as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/img-gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
               <img src="{{ asset('gallery/adha.png')}}" class="w-100 shadow-1-strong img-fluid rounded"/>
      
           </a>

      </div>
       @endforeach
    @endif
      </div>
   </div> 
  </div>


  <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
      @if($confa->isNotEmpty())
        @foreach($confa as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/img-gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/conference.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-4" style="max-width:100%;" />

           </a>

      </div>
       @endforeach
    @endif
 </div>

  <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">
   
    @if($phdconvo->isNotEmpty())
        @foreach($phdconvo as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/convocation.png')}}" class="w-100 shadow-1-strong img-fluid rounded mb-3"/>

           </a>

      </div>
       @endforeach
    @endif
  

   <div class="row">
    <div class="col-5">
      @if($trav->isNotEmpty())
        @foreach($trav as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/travel.png')}}" class="shadow-1-strong img-fluid rounded" style="max-width:94%;" />
           </a>

      </div>
       @endforeach
    @endif
  </div>

    <div class="col-7">
      @if($moresocial->isNotEmpty())
        @foreach($moresocial as $photo)
      <div class="photoGallery">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >

               <img src="{{ asset('gallery/other.png')}}" class="img-fluid rounded mb-4"/>

           </a>

      </div>
       @endforeach
    @endif
   </div>
  </div>
</div>
<!-- Gallery -->

   </div>
    </div>


    <div id="travel" class="container tab-pane fade"><br>

     <div class="row mb-4 gx-1">

         @if($travel->isNotEmpty())
        @foreach($travel as $photo)
       <div class="col-md-2 col-ms-6">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
                <img src="{{ asset('uploads/gallery/'.$photo->image)}}"  height="100%" width="100%" />
           </a>

       </div>
       @endforeach
    @endif

      </div>
    </div>

    <div id="convocation" class="container tab-pane fade"><br>

     <div class="row mb-4 gx-1">

         @if($convo->isNotEmpty())
        @foreach($convo as $photo)
       <div class="col-md-2 col-ms-6">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
                <img src="{{ asset('uploads/gallery/'.$photo->image)}}"  height="100%" width="100%" />
           </a>

       </div>
       @endforeach
    @endif

      </div>
    </div>

    <div id="meetup" class="container tab-pane fade"><br>

     <div class="row mb-4 gx-1">

         @if($meetup->isNotEmpty())
        @foreach($meetup as $photo)
       <div class="col-md-2 col-ms-6">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
                <img src="{{ asset('uploads/gallery/'.$photo->image)}}"  height="100%" width="100%" />
           </a>

       </div>
       @endforeach
    @endif

      </div>
    </div>

    <div id="events" class="container tab-pane fade"><br>

     <div class="row mb-4 gx-1">

         @if($event->isNotEmpty())
        @foreach($event as $photo)
       <div class="col-md-2 col-ms-6">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
                <img src="{{ asset('uploads/gallery/'.$photo->image)}}"  height="100%" width="100%" />
           </a>

       </div>
       @endforeach
    @endif

      </div>
    </div>

    <div id="more" class="container tab-pane fade"><br>

     <div class="row mb-4 gx-1">

         @if($more->isNotEmpty())
        @foreach($more as $photo)
       <div class="col-md-2 col-ms-6">
          <a href="{{ asset('uploads/gallery/'.$photo->image)}}" class="fancybox" data-fancybox="{{$photo->category}}" data-caption="{{$photo->caption}}" data-id="$photo->id" >
                <img src="{{ asset('uploads/gallery/'.$photo->image)}}"  height="100%" width="100%" />
           </a>

       </div>
       @endforeach
    @endif

      </div>
    </div>
  </div>

 </div>

</div>
</div>


  <div class="upcomingEvent">
   <div class="row">
      

      <div class="col-md-12">
         <div class="row">
          <div class="col-md-3"><hr></div>
            <div class="col-md-6">
             <h5 class="title_for_event text-center">Invite Dr. Azhari to Your Event </h5>
             <p class="text-center description">Submit the Form Below to Request Dr. Azhari’s Participation in Your Event</p>
            </div>
        <div class="col-md-3"><hr></div>
        </div>
      </div>

      
   </div>
 
</div>



 <div class="form">
    
     <div class="row">

      <div class="col-md-6">
       
          <input type="text" class="form-control"  id="name" placeholder="Name *" name="name">
      </div>

       <div class="col-md-6">
          <input type="text" class="form-control"  id="email" placeholder="Email *" name="email">
      </div>

       <div class="col-md-6 mt-3">
          <input type="text" class="form-control"  id="email" placeholder="Phone *" name="phone">
      </div>

       <div class="col-md-6 mt-3">
         <input type="text" class="form-control"  id="subject" placeholder="Subject *" name="subject">
      </div>

     </div>


   

     <div class="mt-2 mb-1">
       <textarea class="form-control" id="comment" name="text" rows="5" placeholder="Message *"></textarea>
        
      </div>

     <input class="btn btn-primary" type="submit" value="Submit">

     </div>



  
</div>

@endsection