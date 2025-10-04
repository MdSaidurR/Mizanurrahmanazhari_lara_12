<!DOCTYPE html>
<html lang="en">
<head>
  <title>Mizanur Rahman Azhari Official Website</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('front-assets/img/favicon.ico') }}">
  <link rel="apple-touch-icon" href="{{ asset('front-assets/img/favicon.png') }}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lity/2.4.1/lity.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Satisfy&display=swap"
      rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"/>
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lity/2.4.1/lity.min.js" ></script>

  <link rel="stylesheet" href="{{ asset('front-assets/css/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{ asset('front-assets/css/owl.theme.default.min.css')}}">
  <link rel="stylesheet" href="{{ asset('front-assets/css/main.css')}}">
  <link rel="stylesheet" href="{{ asset('front-assets/css/theme/style.css')}}">

   <!-- for CountDown -->
   <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/moment-timezone@0.5.42/moment-timezone.min.js"></script>

  <style>


div.oictodayBack {
  width:100%;
height:100%;
background: url("{{asset('front-img/oicback.jpg')}}");
background-size:cover;
}


.about-section .lab-item .lab-inner .lab-thumb .img-grp {
  position: relative;
  background-image: url("{{asset('front-img/01.png')}}");
  background-size: cover;

  margin: 0 auto;
}

  .qoute-section {
  background: url("{{asset('front-img/qoute/bg.jpg')}}");
  background-position: center;
  background-size: cover;
  position: relative;
  overflow: hidden;
}

@media (min-width: 1200px) {
  .shape-1::after {
    position: absolute;
     background: url("{{asset('front-img/shape/01.png')}}");
    background-repeat: no-repeat;
    z-index: -3;
    height: 100%;
    width: 100%;
    top: 0;
    left: 0;
    content: "";
  }
}

@media (min-width: 1200px) {
  .shape-3::after {
    position: absolute;
    background-image: url("{{asset('front-img/shape/03.png')}}");
    background-repeat: no-repeat;
    background-position: bottom left;
    background-size: contain;
    z-index: -3;
    height: 100%;
    width: 70%;
    bottom: 0;
    left: 0;
    content: "";
  }
}




.pattern-2::after {
  background-image:  url("{{asset('front-img/shape/pattern-2.png')}}");
  background-position: center;
  background-size: cover;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  content: "";
  opacity: 0.3;
}

div.footer {
            width: 100%;
            height: 100%;
            background: url("{{asset('front-img/oicback.jpg')}}");
            background-size: cover;
        }

  </style>
</head>
<body>

    <div class="deskTopVersion" style="width:100%;">
        <div class="row topNavBar">
            <div class=" col-xxl-2  col-xl-2 col-lg-2"></div>
            <div class="col-xxl-3  col-xl-3 col-lg-3" style="padding-top:14px; margin-left:-15px;">
                <ul id="menu">
                    <li><a href="https://www.facebook.com/mizanurrahmanazhariofficial" target="_blank"><i
                                class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://www.youtube.com/@DrMizanurRahmanAzhariChannel" target="_blank"><i
                                class="fab fa-youtube"></i></a></li>
                    <li><a href="https://twitter.com/AzhariTweets" target="_blank"><i class="fas fa-times"></i></a>
                    </li>
                    <li><a href="https://www.instagram.com/dr.mizanur.rahman.azhari/" target="_blank"><i
                                class="fab fa-instagram"></i></a></li>
                    <li><a href="https://www.tiktok.com/@mizanurrahmanazhari?_t=ZS-8tDlCiRUdya&_r=1" target="_blank"><i class="fab fa-tiktok"></i></a></li>
                    <li><a href="https://t.me/MizanurRahmanAzhariTelegram" target="_blank"><i class="fab fa-telegram-plane"></i></a></li>
                </ul>
            </div>

            <div class="col-xxl-5  col-xl-5 col-lg-5" style="margin-top:8px;margin-left:-25px;">
                <div class=" title1 mt-2">
                    <marquee direction="left">
                        পর্যায়ক্রমে সকল ইবতেদায়ী মাদরাসা জাতীয়করণের সিদ্ধান্তকে স্বাগত জানাই  || পারস্পরিক শ্রদ্ধাবোধ এবং সৌজন্যবোধে তৈরি হোক ঐক্যের সেতু বন্ধন। কমে আসুক দূরত্ব। মজবুত হোক সম্প্রীতি।
                    </marquee>

                </div>
            </div>

            <div class=" col-xxl-2  col-xl-2 col-lg-2"></div>
        </div>
    </div>

<div  class="webName">

  <h1 class="mizanVai">Dr. Mizanur Rahman Azhari</h1>
<br>

</div>

<!-- Desktop Navigation Section Area -->
<div class="row">
     <div class=" col-xxl-2  col-xl-2"></div>
      <div class="col-xxl-8  col-xl-8 col-lg-12 col-md-12">
     <nav class="navbar navbar-expand-lg  navPosition bg-light">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="{{ asset('front-img/logo.png')}}" class="img-fluid" style="max-height:35px;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
       <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('/') ? 'active':'';}}" href="{{route('front.home')}}">HOME</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('profile') ? 'active':'';}}"
                href="{{route('front.profile')}}">PROFILE</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('blog') ? 'active':'';}}" href="{{route('front.blog')}}">BLOGS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('watch') ? 'active':'';}}" href="{{route('front.watch')}}">WATCH</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::is('media-coverage') ? 'active':'';}}" href="{{route('front.media')}}">MEDIA COVERAGE</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::is('events') ? 'active':'';}}" href="{{route('front.events')}}">EVENT</a>
        </li>



        <li class="nav-item">
          <a class="nav-link {{ Request::is('contact') ? 'active':'';}}" href="{{route('front.contact')}}">CONTACT</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
</div>

     <div class=" col-xxl-2  col-xl-2"></div>
  </div>



<!-- Carousel Slider Area -->
<main>
 @yield('content')
</main>


<div class="footer">
    <div class="footerTop">
      <div class="container-fluid container-xxl">
        <div class="row">
            <div class="col-xxl-12  col-xl-12 col-lg-12 col-md-12">
                <div class="card" style="padding:40px 20px 40px 20px; border-radius:50px;">
                    <div class="row gx-2">
                        <div class="col-md-4">

                            <div class="logo-container">
                                <img src="{{ asset('front-img/logo-2.png')}}" class="img-fluid">
                            </div>

                        </div>

                        <div class="col-md-4">
                            <h4 class="footerTitle">Contact Info</h4>

                            <div class="row gx-1 mt-3">
                                <div class="col-3">
                                    <i class="fas fa-home" aria-hidden="true"></i>
                                </div>
                                <div class="col-9">
                                    <div class="address">
                                        <h5 class="contactTitle">Our Location</h5>
                                        <p class="card-text">99 S.t Jomlo Park Pekanbaru
                                            28292. Malaysia.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row gx-1 mt-3">
                                <div class="col-3">
                                    <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                                </div>
                                <div class="col-9">
                                    <div class="address">
                                        <h5 class="contactTitle">Phone Number</h5>
                                        <p class="card-text">+62)81 414 257 9980</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row gx-1" style="margin-top:32px;">
                                <div class="col-3">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                </div>
                                <div class="col-9">
                                    <div class="address">
                                        <h5 class="contactTitle">Email Address</h5>
                                        <p class="card-text">Contact@DrMizanurRahman

                                            Azhari.com</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="margin-top:21px;">
                                <div class="col-12">
                                    <div class="footerSoIcon text-center">
                                        <ul id="menu" class="px-4">
                                            <li><a href="https://www.facebook.com/mizanurrahmanazhariofficial"
                                                    target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.youtube.com/@DrMizanurRahmanAzhariChannel"
                                                    target="_blank"><i class="fab fa-youtube"></i></a></li>
                                            <li><a href="https://twitter.com/AzhariTweets" target="_blank"><i
                                                        class="fas fa-times"></i></a>
                                            </li>
                                            <li><a href="https://www.instagram.com/dr.mizanur.rahman.azhari/"
                                                    target="_blank"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="https://www.tiktok.com/@mizanurrahmanazhari?_t=ZS-8tDlCiRUdya&_r=1"
                                                    target="_blank"><i class="fab fa-tiktok"></i></a></li>
                                            <li><a href="https://t.me/MizanurRahmanAzhariTelegram" target="_blank"><i
                                                        class="fab fa-telegram-plane"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>

                         <div class="col-md-4">
                                <h4 class="footerTitle">Quick Contact</h4>

                                <form id="quickForm" action="{{ route('quick.form') }}" method="POST">
                                    @csrf
                                    <div class="mt-3">

                                        <input type="text" class="form-control" id="name" placeholder="Name" name="name"
                                            required>

                                    </div>

                                    <div class="mt-3">
                                        <input type="text" class="form-control" id="email" placeholder="Email"
                                            name="email" required>

                                    </div>

                                    <div class="mt-3">
                                        <input type="text" class="form-control" id="subject" placeholder="Subject"
                                            name="subject" required>

                                    </div>

                                    <div class="mt-3">
                                        <textarea class="form-control" id="message" name="message" rows="3"
                                            placeholder="Comment goes here" required></textarea>

                                    </div>

                                    <input class="btn btn-primary" type="submit" value="Submit" style="margin-top:19px;">

                                </form>
                                <script>
                                   $(document).ready(function() {
                                        $('#quickForm').submit(function(e) {
                                            e.preventDefault();

                                            var formData = $(this).serialize();

                                            $.ajax({
                                                url: $(this).attr('action'),
                                                method: 'POST',
                                                data: formData,
                                                success: function(response) {

                                                    if(response.success) {
                                                        alert(response.message);
                                                        $('#quickForm')[0].reset();
                                                    }
                                                },
                                                error: function(xhr, status, error) {
                                                    // Handle errors here
                                                    alert("An error occurred: " + xhr.responseJSON.message);
                                                }
                                            });
                                        });
                                    });
                                </script>

                            </div>
                    </div>
                </div>
            </div>
        </div>
      </div>

    </div>

<!-- Session Section Area -->


<div class="footerDown">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
           <div style="margin-top:200px; padding-left: 20px; padding-right: 20px;">
                <div class="row">
                    <div class="col-md-3"></div>

                    <div class="col-md-6">
                        <form action="{{ route('subs.store') }}" method="POST" id="subscribeForm">
                            @csrf
                            <div class="email-subscribe-container">
                                <input name="email"  type="email" placeholder=" Subscribe for weekly updates by entering your email " required />
                                <button>Subscribe</button>
                            </div>
                        </form>

                        <script>
                            $(document).ready(function() {
                                $('#subscribeForm').submit(function(e) {
                                    e.preventDefault(); // Prevent default page reload

                                    var formData = $(this).serialize(); // Serialize form data

                                    $.ajax({
                                        url: $(this).attr('action'),  // Use the form's action URL
                                        method: 'POST',
                                        data: formData,
                                        dataType: 'json', // Ensure JSON response handling
                                        success: function(response) {
                                            if (response.success) {
                                                alert(response.message); // Show success message
                                                $('#subscribeForm')[0].reset(); // Reset form fields
                                            }
                                        },
                                        error: function(xhr) {
                                            let errorMessage = "An error occurred. Please try again.";

                                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                                errorMessage = xhr.responseJSON.message;
                                            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                let errors = xhr.responseJSON.errors;
                                                errorMessage = Object.values(errors).flat().join('\n'); // Display validation errors
                                            }

                                            alert(errorMessage); // Show error message
                                        }
                                    });
                                });
                            });
                        </script>
                    </div>
                    <div class="col-md-3"></div>
                </div>

            </div>
            <hr style="color:white;">
            <div class="mt-2 mb-4">
                <p class="copy-text"> © 2025. All rights reserved Dr. Mizanur Rahman Azhari | Crafted by Team
                    Azhari</p>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div>
</div>
</div>
</div>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>

  <script>

         $(document).ready(function(){
            $("#form-select").on('change',function(){
                $(".data").hide()
                $("#" + $(this).val()).fadeIn(700);
            }).change();
          });
     </script>


<script src="{{ asset('front-assets/js/theme/jquery.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/fontawesome.min.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/swiper.min.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/functions.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/lightcase.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/isotope.pkgd.min.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/circularProgressBar.min.js')}}"></script>
<script src="{{ asset('front-assets/js/theme/waypoints.min.js')}}"></script>


</body>
</html>



