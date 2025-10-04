@extends('front.layouts.app')

@section('content')

<div class="slider">
    <div id="demo" class="carousel slide" data-bs-ride="carousel">

        <!-- Dynamic Indicators/Dots -->
        <div class="carousel-indicators">
            @foreach($slider as $key => $item)
            <button type="button" data-bs-target="#demo" data-bs-slide-to="{{ $key }}"
                class="{{ $key == 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>

        <div class="carousel-inner">
            <!-- Dynamic Carousel Items -->
            @foreach($slider as $key => $item)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('uploads/gallery/'.$item->image) }}" class="img-fluid" style="width:100%"
                    alt="Slider Image">
            </div>
            @endforeach
        </div>

        <!-- Left and Right Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<!-- Highlights Section Area -->

<div class="highlightsBack">
    <div class="highlightsSection">
        <div class="row">
            <div class="col-md-2"></div>

            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-4">
                        <hr>
                    </div>
                    <div class="col-md-4">
                        <h5 class="section-title"> Highlights </h5>
                    </div>
                    <div class="col-md-4">
                        <hr>
                    </div>
                </div>
            </div>

            <div class="col-md-2"></div>
        </div>

    </div>


</div>

<section class="py-5">
    <div class="container-fluid container-xxl text-center">
        <div class="row g-3 mb-3">
            <!-- Category Item 1 -->
            <div class="col-md-4">
                <div class="row">
                        <div class="col-md-12">
                            <a href="{{ route('front.profile')}}">
                        <div class="category-card p-1 d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-star icon"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="mt-3">Achievements</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has achieved academic excellence and recognition in ...</p>
                            </div>
                        </div>
                            </a>
                    </div>
                </div>

                    <!-- Category Item 2 -->
                   <div class="row mt-3">
                    <div class="col-md-12">
                        <a href="{{ route('front.profile')}}">
                        <div class="category-card-2 text-center p-4 d-flex flex-column align-items-center">
                            <div class="icon-circle pt-3">
                                <i class="fas fa-hands-helping icon"></i>
                            </div>
                            <div class="text-center" style=" padding-top:7px; padding-bottom:7px;">
                                <h4 class="mt-3">Community Involvement</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has been actively involved in various community service and humanitarian projects. He has led a nationwide...</p>
                            </div>
                        </div>
                    </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="row g-3">
                    <!-- Category Item 3 -->
                <a href="{{ route('front.profile')}}">
                    <div class="col-md-12">
                        <div class="category-card p-1 d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-book icon"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="mt-3">Research Works</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has conducted research on various aspects of Islamic ...</p>
                            </div>
                        </div>
                    </div>
                </a>
                    <!-- Category Item 4 -->
                <a href="{{ route('front.profile')}}">
                    <div class="col-md-12">
                        <div class="category-card p-1 d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-file-pdf icon"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="mt-3">Publications</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has published academic articles on a wide range ...</p>
                            </div>
                        </div>
                    </div>
                </a>
                    <!-- Category Item 5 -->
                <a href="{{ route('front.profile')}}">
                    <div class="col-md-12">
                        <div class="category-card p-1 d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-microphone icon"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="mt-3">Media Coverage</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has participated in numerous TV channel programs as ...</p>
                            </div>
                        </div>
                    </div>
                </a>

                </div>
            </div>
            <!-- Category Item 6 -->
            <div class="col-md-4">
                <div class="row g-3">
                    <!-- Category Item 2 -->
                <a href="{{ route('front.profile')}}">
                    <div class="col-md-12">
                        <div class="category-card-2 text-center p-4 d-flex flex-column align-items-center">
                            <div class="icon-circle pt-2">
                                <i class="fas fa-trophy icon"></i>
                            </div>
                            <div class="text-center py-2">
                                <h4 class="mt-3">Awards And Recognition</h4>
                                <p class="text-muted" style="padding-bottom:5px;">Dr. Mizanur Rahman Azhari has received several awards and recognition for his academic achievements and contributions to the field of...</p>
                            </div>
                        </div>
                    </div>
                </a>
                  <!-- #region -->
                  <a href="{{ route('front.profile')}}">
                    <div class="col-md-12">
                        <div class="category-card p-1 d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-medal icon"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="mt-3">Accomplishments</h4>
                                <p class="text-muted">Dr. Mizanur Rahman Azhari has received several awards and recognition for...</p>
                            </div>
                        </div>
                    </div>
                  </a>

                </div>
            </div>
          </div>

            <div class="row g-3">
            <div class="col-md-6">
            <a href="{{ route('front.profile')}}">
                <div class="category-card p-1 d-flex align-items-center">
                    <div class="icon-circle">
                        <i class="fas fa-comment icon"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="mt-3">Speaking Engagements</h4>
                        <p class="text-muted">Dr. Mizanur Rahman Azhari has received several awards and recognition for his academic achievements and contributions to the field of Islamic..</p>
                    </div>
                </div>
            </a>
            </div>

            <!-- Category Item 4 -->

            <div class="col-md-6">
            <a href="{{ route('front.profile')}}">
                <div class="category-card p-1 d-flex align-items-center">
                    <div class="icon-circle">
                        <i class="fas fa-star icon"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="mt-3">Milestones</h4>
                        <p class="text-muted">Dr. Mizanur Rahman Azhari has received several awards and recognition for his academic achievements and contributions to the field of Islamic</p>
                    </div>
                </div>
            </a>
            </div>



    </div>

</section>

<div class="oictodayBack">
    <div class="container-fluid container-xxl" style="padding-top:30px; padding-bottom: 30px;">
        <div class="row" style="he">


            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                <div class="row socialheight">

                    <div class="col-md-12">
                        <a href="https://www.facebook.com/mizanurrahmanazhariofficial" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/facebook.png')}}" class="img-fluid" alt="facebook Image" style="max-height:80px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3 socialMediaName">Facebook</h4>
                                <p class="text-muted socialMediaPara">Follow and like  Official Facebook Page for the latest updates!</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-3">7.4M+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                        </a>
                    </div>


                    <div class="col-md-12 mt-3">
                        <a href="https://www.tiktok.com/@mizanurrahmanazhari?_t=ZS-8tDlCiRUdya&_r=1" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/tiktok.png')}}" class="img-fluid" alt="Tiktok Image" style="max-height:80px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3">Tiktok</h4>
                                <p class="text-muted">Catch the latest trends and updates—follow our official TikTok today!</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-3">1.1M+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                      </a>
                    </div>
                     <div class="col-md-12 mt-3">
                        <a href="https://www.instagram.com/dr.mizanur.rahman.azhari/" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/Instagram.png')}}" class="img-fluid" alt="Instagram Image" style="max-height:50px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3">Instagram</h4>
                                <p class="text-muted">Stay connected! Follow our Instagram for updates and exclusive moments!</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-3">300K+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                        </a>
                    </div>
                </div>

            </div>

            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                <center> <img src="{{ asset('front-img/h1.png')}}" class="img-fluid mt-3" alt="Highlights Image"></center>
            </div>

            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                <div class="row socialheight">
                    <div class="col-md-12">
                        <a href="https://www.youtube.com/@DrMizanurRahmanAzhariChannel" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/youtube.png')}}" class="img-fluid" alt="Youtube Image" style="max-height:80px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3">Youtube</h4>
                                <p class="text-muted">Don’t miss out—like, subscribe, and hit the bell on our YouTube channel!</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-3">3.1M+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-12 mt-3">
                        <a href="https://twitter.com/AzhariTweets" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/twitter.png')}}" class="img-fluid" alt="twitter Image" style="max-height:80px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3">Twitter</h4>
                                <p class="text-muted">Stay updated—follow our official Twitter account for real-time news and insights!</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-3">108k+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-12 mt-3">
                    <a href="https://t.me/MizanurRahmanAzhariTelegram" target="_blank">
                        <div class="category-card  d-flex align-items-center">
                            <div>
                                <img src="{{ asset('front-img/telegram.png')}}" class="img-fluid" alt="Telegram Image" style="max-height:80px;">
                            </div>
                            <div class="ml-3" style="border-right:1px solid #b2b2b2;">
                                <h4 class="mt-3">Telegram</h4>
                                <p class="text-muted">Stay connected! Follow and join our official Telegram channel for exciting content</p>
                            </div>

                            <div class="numberMedia px-4">
                                <h4 class="mt-1">100+</h4>
                                <p class="text-muted">Subscribe</p>
                            </div>
                        </div>
                    </a>
                    </div>

                </div>
            </div>


        </div>
    </div>
</div>



<!-- Upcoming Event Section Area -->

<div class="upcomingEvent">
    <div class="row">
        <div class="col-md-2"></div>

        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">
                    <hr>
                </div>
                <div class="col-md-4">
                    <h5 class="section-title"> Events </h5>
                </div>
                <div class="col-md-4">
                    <hr>
                </div>
            </div>
        </div>

        <div class="col-md-2"></div>
    </div>

</div>

<div class="event-device">

    <div class="row gy-3">

        <div class="col-xxl-6  col-xl-6 col-lg-12 col-md-12">
            <div class="desktopVersion">
                @if($upcoming->isNotEmpty())
                    @foreach($upcoming as $schedule)
                    <div class="row {{ $loop->iteration > 1 ? 'mt-2' : '' }}">
                        <div class="col-md-6 order-md-1 order-2">
                            <div class="upcoming-section-home">
                                <div class="title1 pb-2" style="color:#39BFF8;font-weight:bold;">UPCOMING EVENT</div>
                                <div class="upcoming-event-title">{{ $schedule->title }}</div>
                                <div class="cal">
                                    <i class="fas fa-calendar-check d-md-none"></i> {{ \Carbon\Carbon::parse($schedule->event_date)->format('d-m-Y') }} <i class="fas fa-calendar-check d-none d-md-inline"></i>
                                </div>

                                <i class="fas fa-map-marker-alt d-md-none"></i> {{ $schedule->vanue }} <i class="fas fa-map-marker-alt d-none d-md-inline"></i> <br>
                                <a href="">
                                    <button type="button" class="btn">Join Us</button>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6 order-md-2 order-1" data-aos="flip-left" data-aos-easing="ease-out-cubic"
                             data-aos-duration="2000">
                            <div class="con">
                                <img src="{{ asset('uploads/eventschedule/'.$schedule->image) }}" class="img-fluid" alt="Event Image">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

       <div class=" col-xxl-6  col-xl-6 col-lg-12 col-md-12">
            @if($previous->isNotEmpty())
            @foreach($previous as $schedule)
            <div class="row {{ $loop->iteration > 1 ? 'mt-2' : '' }}">

                <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000">
                    <div class="con">
                        <img src="{{ asset('uploads/eventschedule/'.$schedule->image) }}" class="img-fluid" alt="Event Image">

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="event">
                        <div class="title1 pb-2" style="color:#39BFF8;font-weight:bold;">PREVIOUS EVENT</div>
                        <div class="title">{{ $schedule->title }}</div>
                        <div class="cal">
                            <i class="fas fa-calendar-check"></i> {{ \Carbon\Carbon::parse($schedule->event_date)->format('d-m-Y') }}
                        </div>

                        <i class="fas fa-map-marker-alt"></i> {{ $schedule->vanue }}<br>
                        <a href="">
                            <button type="button" class="btn">Join Us</button>
                        </a>
                    </div>

                </div>

            </div>
            @endforeach
            @endif

        </div>

    </div>
</div>


<div class="azhari-code">
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-md-12">
                <div style="margin-top:50px;">
                    <div id="owl-four" class="azhari-code-carousel owl-carousel owl-theme">

                        <!-- Testimonial Item 1 -->
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{asset('front-img/quote/mq1.jpg')}}" alt="Azhari" class="d-block" style="width:100%; border-radius:10px;">
                            </div>
                            <div class="col-md-6 quote-card">
                                <div class="quote-text">
                                    <p style="padding-top:10px;">I urgently call for humanitarian aid and relief for the victims of the recent devastating floods in Bangladesh.
                                        This disaster has the potential to cause a severe humanitarian crisis. I strongly appeal to everyone to support our afflicted brothers
                                         and sisters in Feni, Lakshmipur, Noakhali, Cumilla, and other affected areas.</p>

                                </div>
                                <div class="author-name" style="margin-top:-20px;">
                                     Mizanur Rahman Azhari
                                </div>

                            </div>
                        </div>

                        <!-- Testimonial Item 2 -->
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{asset('front-img/quote/mq2.jpg')}}" alt="Azhari" class="d-block" style="width:100%; border-radius:10px;">
                            </div>
                            <div class="col-md-6 quote-card">
                                <div class="quote-text">
                                    <p style="padding-top:10px;"> I emphasizes the vital role of Bangladeshi expatriates and addresses them as "Remittance Fighters."</p>
                                </div>
                                <div class="author-name" style="margin-top:-20px;">
                                    Mizanur Rahman Azhari
                               </div>
                            </div>
                        </div>

                        <!-- Testimonial Item 3 -->
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{asset('front-img/quote/mq3.jpg')}}" alt="Azhari" class="d-block" style="width:100%; border-radius:10px;">
                            </div>
                            <div class="col-md-6 quote-card">
                                <div class="quote-text">
                                    <p style="padding-top:10px;">I call upon all Bangladeshis to ensure the safety and security of all religious and ethnic minorities.
                                        I also urge Bangladeshi students and youth to help safeguard and protect all places of worship belonging to
                                        religious minorities.</p>
                                </div>
                                <div class="author-name" style="margin-top:-20px;">
                                    Mizanur Rahman Azhari
                               </div>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{asset('front-img/quote/mq4.jpg')}}" alt="Azhari" class="d-block" style="width:100%; border-radius:10px;">
                            </div>
                            <div class="col-md-6 quote-card">
                                <div class="quote-text">
                                    <p style="padding-top:10px;"> I urges all Bangladeshis, regardless of their political, social, or religious affiliations,
                                         to work towards the common good. He calls on everyone to build bridges between different groups and communities,
                                         fostering unity and collaboration for a better Bangladesh.</p>
                                </div>
                                <div class="author-name" style="margin-top:-20px;">
                                    Mizanur Rahman Azhari
                               </div>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{asset('front-img/quote/mq5.jpg')}}" alt="Azhari" class="d-block" style="width:100%; border-radius:10px;">
                            </div>
                            <div class="col-md-6 quote-card">
                                <div class="quote-text">
                                    <p style="padding-top:10px;">I urge all Bangladeshis, regardless of their political, social, or religious affiliations, to work towards the common good.
                                        I call on everyone to build bridges between different groups and communities, fostering unity and collaboration for
                                        a better and brighter Bangladesh.</p>
                                </div>
                                <div class="author-name" style="margin-top:-20px;">
                                    Mizanur Rahman Azhari
                               </div>
                            </div>
                        </div>

                    </div>

                    <!-- Owl Carousel Initialization Script -->
                    <script>
                        $(document).ready(function () {
                            if ($('#owl-four').length !== 0) {
                                $('#owl-four').owlCarousel({
                                    loop: true,
                                    margin: 10,
                                    nav: false,
                                    dots: true,
                                    autoplay: true,
                                    autoplayTimeout: 5000, /* 5 seconds autoplay */
                                    responsive: {
                                        0: {
                                            items: 1
                                        },
                                        600: {
                                            items: 1
                                        },
                                        1000: {
                                            items: 2
                                        }
                                    }
                                });
                            }
                        });
                    </script>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Published Book Section Area -->

<div class="publishedBook">
    <div class="row">
        <div class="col-md-2"></div>

        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">
                    <hr>
                </div>
                <div class="col-md-4">
                    <h5 class="section-title"> Published Books </h5>
                </div>
                <div class="col-md-4">
                    <hr>
                </div>
            </div>
        </div>

        <div class="col-md-2"></div>
    </div>

</div>

<div class="book" style=" margin-top:-60px;">
<div class="container-fluid container-xxl">
    <div class="row">
        <div class=" col-xxl-12  col-xl-12 col-lg-12 col-md-12">

            <div class="row mb-3">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <div class="row">

                        <div class="col-md-12">
                            <div class="bookDesign">
                                <div class="booklayer-2">
                                    <center><img class="img-fluid" src="{{ asset('front-assets/img/ak.jpg')}}"></center>
                                </div>
                            </div>
                            <div class="bookTitle">
                                এক নজরে কুরআন।  প্রি-অর্ডার চলছে। অর্ডার করুন এখনই।  <div class="bookShop text-center">
                                    <a href="https://www.rokomari.com/book/449989/eak-nozore-quran" target="_blank">
                                        <h6 class="buynow">Buy Now </h6>
                                    </a>
                                </div>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>


            <div class="row">

                @if($books->isNotEmpty())
                @foreach($books as $book)
                <div class="col-md-3">
                    <div class="bookDesign">
                        <div class="booklayer-2">
                            <center><img class="img-fluid" src="{{ asset('uploads/bookImg/'.$book->image)}}"></center>
                        </div>
                    </div>
                    <div class="bookTitle">
                        {{ $book->title}}
                    </div>
                    <div class="bookDes">
                        {!! $book->shortDes !!}
                    </div>
                    <div class="bookShop text-center">
                        <a href="{{ $book->link}}" target="_blank">
                            <h6 class="buynow">Buy Now </h6>
                        </a>
                    </div>

                </div>
                @endforeach
                @endif

            </div>

            <hr style="margin-top:40px;margin-bottom:40px;">
        </div>
    </div>
  </div>
</div>

<!-- Featured Section  -->
<div class="oictodayBack">
    <div class="oictoday">
        <div class="row">
            <div class="col-xxl-3  col-xl-3"></div>

            <div class="col-xxl-6  col-xl-6 col-lg-12 col-md-12 ">
                <div class="row gx-5">
                    @if($oictoday->isNotEmpty())
                    @foreach($oictoday as $book)
                    <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic"
                        data-aos-duration="2000">
                        <img class="img-fluid oic-img" src="{{ asset('uploads/bookImg/'.$book->image)}}">
                    </div>
                    <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic"
                        data-aos-duration="2000">
                        <div class="oictodayFeature">

                            <h5 class="featureTitle"> {{ $book->title}}</h5>

                            <p class="featureDes">{!! $book->shortDes !!}</p>
                            <h5 class="featureSubTitle"> “ Sancity Of Islam In Business " </h5>

                            <a href="{{ $book->link}}" target="_blank">
                                <button type="button" class="btn">Grap a Copy</button>
                            </a>

                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            <div class="col-xxl-3  col-xl-3"></div>
        </div>
    </div>
</div>

<!-- Photo Gallery Section Area -->

<div class="upcomingEvent">
    <div class="row">
        <div class="col-md-2"></div>

        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">
                    <hr>
                </div>
                <div class="col-md-4">
                    <h5 class="section-title"> Photo Gallery </h5>
                </div>
                <div class="col-md-4">
                    <hr>
                </div>
            </div>
        </div>

        <div class="col-md-2"></div>
    </div>

</div>

<div class="gallery-device">
   <div class="container-fluid container-xxl">
    <div class="row">

        <div class=" col-xxl-12  col-xl-12 col-lg-12 col-md-12">

            <ul class="nav  justify-content-center" role="tablist">

                <li class="nav-item">
                    <a class="nav-link active gallery" data-bs-toggle="pill" href="#random">Random</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#conference">Conference</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#travel">Travel</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#convocation">Convocation</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#meetup">Meetup</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#events">Events</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link gallery" data-bs-toggle="pill" href="#more">More</a>
                </li>

            </ul>

            <!-- Tab panes -->
            <div class="tab-content">

                <div id="random" class="tab-pane active"> <br>
                    <div class="row g-3">
                        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class="col-md-12 col-6">
                                    @if($meetup->isNotEmpty())
                                    @foreach($meetup as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 img-fluid"
                                                alt="{{ $photo->caption }}"/>
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}"/>
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($fastival->isNotEmpty())
                                    @foreach($fastival as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($confa->isNotEmpty())
                            @foreach($confa as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                    data-id="{{ $photo->id }}">
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                    data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">
                          <div class="row">
                            <div class=" col-xxl-12  col-xl-12 col-lg-12 col-md-12">
                            @if($phdconvo->isNotEmpty())
                            @foreach($phdconvo as $photo)
                            <div class="photoGallery">
                                @if($loop->first)
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="Convocation" data-caption="{{ $photo->caption }}"
                                    data-id="{{ $photo->id }}">
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="Convocation" data-caption="{{ $photo->caption }}"
                                    data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                            </div>
                          </div>

                            <div class="row mt-3 gx-3">
                                <div class="col-5">
                                    @if($trav->isNotEmpty())
                                    @foreach($trav as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">

                                    @if($moresocial->isNotEmpty())
                                    @foreach($moresocial as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif


                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>

                <div id="conference" class="container tab-pane fade"><br>
                    <div class="row g-3">
                        <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class="col-md-12 col-6">
                                    @if($con2->isNotEmpty())
                                    @foreach($con2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($con3->isNotEmpty())
                                    @foreach($con3 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($con1->isNotEmpty())
                            @foreach($con1 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">

                                    @if($con4->isNotEmpty())
                                    @foreach($con4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3">
                                <div class="col-5">
                                    @if($con5->isNotEmpty())
                                    @foreach($con5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($con6->isNotEmpty())
                                    @foreach($con6 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>

                <div id="travel" class="container tab-pane fade"><br>
                    <div class="row g-3">
                        <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class=" col-md-12 col-6">
                                    @if($tra5->isNotEmpty())
                                    @foreach($tra5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($tra2->isNotEmpty())
                                    @foreach($tra2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($tra3->isNotEmpty())
                            @foreach($tra3 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">

                                    @if($tra4->isNotEmpty())
                                    @foreach($tra4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3">
                                <div class="col-5">
                                    @if($tra1->isNotEmpty())
                                    @foreach($tra1 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($tra6->isNotEmpty())
                                    @foreach($tra6 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>

                </div>

                <div id="convocation" class="container tab-pane fade"><br>

                    <div class="row g-3">
                        <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class=" col-md-12 col-6">
                                    @if($convo2->isNotEmpty())
                                    @foreach($convo2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($convo4->isNotEmpty())
                                    @foreach($convo4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($convo3->isNotEmpty())
                            @foreach($convo3 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">

                                    @if($convo1->isNotEmpty())
                                    @foreach($convo1 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3 ">
                                <div class="col-5">
                                    @if($convo5->isNotEmpty())
                                    @foreach($convo5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($convo6->isNotEmpty())
                                    @foreach($convo6 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>

                <div id="meetup" class="container tab-pane fade"><br>

                    <div class="row g-3">
                        <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class=" col-md-12 col-6">
                                    @if($meet1->isNotEmpty())
                                    @foreach($meet1 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($meet2->isNotEmpty())
                                    @foreach($meet2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($meet3->isNotEmpty())
                            @foreach($meet3 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">

                                    @if($meet4->isNotEmpty())
                                    @foreach($meet4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3">
                                <div class="col-5">
                                    @if($meet5->isNotEmpty())
                                    @foreach($meet5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($meet6->isNotEmpty())
                                    @foreach($meet6 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>

                <div id="events" class="container tab-pane fade"><br>
                    <div class="row g-3">
                        <div class=" col-xxl-3  col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class=" col-md-12 col-6">
                                    @if($event2->isNotEmpty())
                                    @foreach($event2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($event1->isNotEmpty())
                                    @foreach($event1 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($event3->isNotEmpty())
                            @foreach($event3 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">
                                    @if($event4->isNotEmpty())
                                    @foreach($event4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3 ">
                                <div class="col-5">
                                    @if($event5->isNotEmpty())
                                    @foreach($event5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($event6->isNotEmpty())
                                    @foreach($event6 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>

                <div id="more" class="container tab-pane fade"><br>

                    <div class="row g-3">
                        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                            <div class="row">
                                <div class="col-md-12 col-6">
                                    @if($more6->isNotEmpty())
                                    @foreach($more6 as $photo)
                                    <div class="photoGallery">

                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                                <div class="col-md-12 col-6 mt-md-3">
                                    @if($more2->isNotEmpty())
                                    @foreach($more2 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" col-xxl-4  col-xl-4 col-lg-4 col-md-4">
                            @if($more3->isNotEmpty())
                            @foreach($more3 as $photo)
                            <div class="photoGallery">
                                <!-- Display the first photo initially -->
                                @if($loop->first)
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                        class="w-100 shadow-1-strong img-fluid rounded" alt="{{ $photo->caption }}" />
                                </a>
                                @else
                                <!-- Include all photos in the gallery, but hide them initially -->
                                <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                    data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                    data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                    <!-- The images are hidden initially, and only the first one is visible -->
                                    <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                        alt="{{ $photo->caption }}" />
                                </a>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <p>No photos available in this category.</p>
                            @endif
                        </div>

                        <div class=" col-xxl-5  col-xl-5 col-lg-5 col-md-5">

                            <div class="row ">

                                <div class="col-12">

                                    @if($more4->isNotEmpty())
                                    @foreach($more4 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                </div>
                            </div>

                            <div class="row mt-3 gx-3">
                                <div class="col-5">
                                    @if($more5->isNotEmpty())
                                    @foreach($more5 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>

                                <div class="col-7">
                                    @if($more1->isNotEmpty())
                                    @foreach($more1 as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}"
                                                class="w-100 shadow-1-strong img-fluid rounded"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('/uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->category }}-{{ $photo->position }}"
                                            data-caption="{{ $photo->caption }}" data-id="{{ $photo->id }}">
                                            <!-- The images are hidden initially, and only the first one is visible -->
                                            <img src="{{ asset('/uploads/gallery/' . $photo->image) }}" class="d-none"
                                                alt="{{ $photo->caption }}" />
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Gallery -->

                    </div>
                </div>
            </div>

        </div>

    </div>
    </div>
</div>

<!-- Momento Section Area -->

<div class="momento">

    <div style="background:rgba(0,0,0,0.8)!important;">
      <div class="container-fluid container-xxl">
        <div class="row">

            <div class=" col-xxl-12  col-xl-12 col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-8">
                        <div class="momentoTitle">
                            Momento
                        </div>
                        <div class="momentoDes">
                            Experience Dr. Mizanur Rahman Azhari’s journey through inspiring moments from his global lectures and events,
                             showcasing his dedication to knowledge, faith, and community.
                        </div>
                    </div>

                    <div class="col-md-2"></div>
                </div>

                <div class="row g-3">
                 <!-- #region -->
                 <div class="col-md-3 d-flex">
                    <div class="momento-padding w-100">
                            <div class="card">
                                    @if($malaysia->isNotEmpty())
                                    @foreach($malaysia as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 img-fluid"
                                                alt="{{ $photo->caption }}"/>
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}"/>
                                        </a>
                                        @endif
                                    </div>

                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                    <div class="momento-body">
                                        <h4 class="blog-title">Malaysia</h4>
                                        <p class="blog-des">Dr. Mizanur Rahman Azhari enriches Malaysians with lectures, strengthening Islamic knowledge and community bonds.</p>
                                    </div>

                            </div>
                    </div>
                </div>

                   <div class="col-md-3 d-flex">
                    <div class="momento-padding w-100">
                            <div class="card">
                                    @if($usa->isNotEmpty())
                                    @foreach($usa as $photo)
                                    <div class="photoGallery">
                                        <!-- Display the first photo initially -->
                                        @if($loop->first)
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 img-fluid"
                                                alt="{{ $photo->caption }}"/>
                                        </a>
                                        @else
                                        <!-- Include all photos in the gallery, but hide them initially -->
                                        <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                            data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                            data-id="{{ $photo->id }}">
                                            <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}"/>
                                        </a>
                                        @endif
                                    </div>

                                    @endforeach
                                    @else
                                    <p>No photos available in this category.</p>
                                    @endif

                                    <div class="momento-body">
                                        <h4 class="blog-title">USA</h4>
                                        <p class="blog-des">Dr. Azhari’s USA journey includes events and discussions, fostering Islamic knowledge and cross-cultural engagement among Muslims.</p>
                                    </div>

                            </div>
                    </div>
                </div>

                <div class="col-md-3 d-flex">
                    <div class="momento-padding w-100">
                                <div class="card">
                                        @if($korea->isNotEmpty())
                                        @foreach($korea as $photo)
                                        <div class="photoGallery">
                                            <!-- Display the first photo initially -->
                                            @if($loop->first)
                                            <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                                data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                                data-id="{{ $photo->id }}">
                                                <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 img-fluid"
                                                    alt="{{ $photo->caption }}"/>
                                            </a>
                                            @else
                                            <!-- Include all photos in the gallery, but hide them initially -->
                                            <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                                data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                                data-id="{{ $photo->id }}">
                                                <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}"/>
                                            </a>
                                            @endif
                                        </div>

                                        @endforeach
                                        @else
                                        <p>No photos available in this category.</p>
                                        @endif

                                        <div class="momento-body">
                                            <h4 class="blog-title">South Korea</h4>
                                            <p class="blog-des">In South Korea, Dr. Azhari connects with Muslims, sharing insights on faith, spirituality, and religious awareness.</p>
                                        </div>

                                </div>
                        </div>
                    </div>

                <div class="col-md-3 d-flex">
                    <div class="momento-padding w-100">
                                <div class="card">
                                        @if($japan->isNotEmpty())
                                        @foreach($japan as $photo)
                                        <div class="photoGallery">
                                            <!-- Display the first photo initially -->
                                            @if($loop->first)
                                            <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                                data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                                data-id="{{ $photo->id }}">
                                                <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="w-100 img-fluid"
                                                    alt="{{ $photo->caption }}"/>
                                            </a>
                                            @else
                                            <!-- Include all photos in the gallery, but hide them initially -->
                                            <a href="{{ asset('uploads/gallery/' . $photo->image) }}" class="fancybox"
                                                data-fancybox="photo-{{ $photo->position }}" data-caption="{{ $photo->caption }}"
                                                data-id="{{ $photo->id }}">
                                                <img src="{{ asset('uploads/gallery/' . $photo->image) }}" class="d-none" alt="{{ $photo->caption }}"/>
                                            </a>
                                            @endif
                                        </div>

                                        @endforeach
                                        @else
                                        <p>No photos available in this category.</p>
                                        @endif

                                        <div class="momento-body">
                                            <h4 class="blog-title">Japan</h4>
                                            <p class="blog-des">In Japan, Dr. Azhari inspires Muslims through lectures and gatherings, promoting faith, unity, and deeper Islamic understanding.</p>
                                        </div>

                                </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
     </div>
    </div>

</div>

<!-- Session Section Area -->

<!-- Headshots Section Area -->


<div class="headshot">
   <div class="container-fluid container-xxl">
    <div class="row">
        <div class="col-xxl-12  col-xl-12 col-lg-12 col-md-12">
            <div style="margin-top:50px;">
                <div class="row">
                    <div class="col-md-4">
                        <hr>
                    </div>
                    <div class="col-md-4">
                        <h5 class="headshotTitle">Headshots</h5>
                    </div>
                    <div class="col-md-4">
                        <hr>
                    </div>
                </div>
            </div>

            <div style="margin-top:10px; margin-bottom:20px;">
                <div class="row">
                    <div class="col-md-12">

                        <div id="owl-one" class="owl-carousel owl-theme">

                            @if($head->isNotEmpty())
                                @foreach($head as $photo)
                                    <div class="item image-container" style="background-color: #c7c6c5; border-radius:10px; position:relative; overflow:hidden;">

                                        <img src="{{ asset('/uploads/gallery/'.$photo->image) }}"
                                            alt="Headshots"
                                            class="d-block"
                                            style="width:100%; border-radius:10px;">

                                        <div class="hover-content">
                                            <a href="{{ asset('/uploads/gallery/'.$photo->image) }}"
                                            download="Mizanur Rahman Azhari"
                                            class="btn-hover">
                                                Download
                                            </a>
                                        </div>

                                    </div>
                                @endforeach
                            @endif

                        </div>

                        <script>
                            $(document).ready(function() {
                                if ($('#owl-one').length !== 0) {
                                    $('#owl-one').owlCarousel({
                                        loop: true,
                                        margin:18,
                                        nav: false,
                                        dots: true,
                                        autoplay: true,
                                        responsive: {
                                            0: {
                                                items: 2
                                            },
                                            600: {
                                                items: 3
                                            },
                                            1000: {
                                                items: 4
                                            }
                                        }
                                    });
                                }
                            });
                        </script>

                    </div>

                </div>
            </div>
        </div>
       </div>
    </div>
</div>

<!-- Blogs Section Area -->

<div class="blogSection">
<div class="container-fluid container-xxl">
    <div class="row">
        <div class="col-xxl-12  col-xl-12 col-lg-12 col-md-12">

            <div style="margin-top:60px; margin-bottom:30px;">
                <div class="row">
                    <div class="col-md-4">
                        <hr>
                    </div>
                    <div class="col-md-4">
                        <h5 class="headshotTitle">Latest Blogs</h5>
                    </div>
                    <div class="col-md-4">
                        <hr>
                    </div>
                </div>
            </div>

            <div class="row g-3">

                @if($pages->isNotEmpty())
                @foreach($pages as $page)

                <div class="col-md-4 mt-3">
                 <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                    <div class="blog-card shadow card">
                        <img class="card-img-top" src="{{ asset('/uploads/blogImg/'.$page->image)}}" alt="">
                        <div class="blog-body">
                            <h4 class="blog-title"> {{$page->title}}</h4>
                            <h6 class="blog-des"> {!! Illuminate\Support\Str::of ($page->subtitle)->words(45) !!} </h6>

                            <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                                <p class="read-more"> + READ MORE</p>
                            </a>
                            <div class="line"></div>
                            <i class="fa fa-calendar"></i>
                             <span class="card-date">
                            {{ \Carbon\Carbon::parse($page->inputDate)->format('M d, Y') }}
                            </span>
                            <span class="card-author"> <i class="fas fa-pencil-alt" aria-hidden="true"></i> :
                                {{$page->author}}</span>

                        </div>

                    </div>
                  </a>
                </div>
                @endforeach
                @endif

            </div>

            <!-- Feature Articles Section -->

            <div style="margin-top:60px; margin-bottom:30px;">
                <div class="row">
                    <div class="col-md-4">
                        <hr>
                    </div>
                    <div class="col-md-4">
                        <h5 class="headshotTitle">Feature Articles</h5>
                    </div>
                    <div class="col-md-4">
                        <hr>
                    </div>
                </div>
            </div>

            <div class="row g-3">

                @if($features->isNotEmpty())
                @foreach($features as $page)

                <div class="col-md-4 mt-2">
                <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                    <div class="blog-card shadow card">
                        <img class="card-img-top" src="{{ asset('/uploads/blogImg/'.$page->image)}}" alt="">
                        <div class="blog-body">
                            <h4 class="blog-title"> {!! Illuminate\Support\Str::of($page->title)->limit(35) !!}</h4>
                            <h6 class="blog-des"> {!! Illuminate\Support\Str::of ($page->subtitle)->words(20) !!} </h6>

                            <a href="{{ route('front.show',[$page->id, $page->slug])}}">
                                <p class="read-more"> + READ MORE</p>
                            </a>
                            <div class="line"></div>
                            <i class="fa fa-calendar"></i>
                            <span class="card-date">
                            {{ \Carbon\Carbon::parse($page->inputDate)->format('M d, Y') }}
                            </span>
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
    </div>
  </div>
</div>

<!-- Latest video Section Area -->
<!-- <div class="latestVideo"> -->

<div class="oictodayBack">
<div class="container-fluid container-xxl">
    <div class="row">
        <div class="col-xxl-12  col-xl-12 col-lg-12 col-md-12">
            <div style="margin-top:50px;">
                <div class="row">
                    <div class="col-md-4 col-3">
                        <hr style="color:#000;">
                    </div>

                    <div class="col-md-4 col-6">
                        <h5 class="latestVideoTitle">Latest Video</h5>
                    </div>

                    <div class="col-md-4 col-3">
                        <hr style="color:#000;">
                    </div>
                </div>

                <div class="row  g-3">
                    @if($video->isNotEmpty())
                    @foreach($video as $item)

                    <div class="col-md-4">
                        <div class="vimg">
                            <img class="card-img-top" src="{{ asset('/uploads/videoImg/'.$item->image) }}" alt="Video Thumbnail">
                            <a href="{{ $item->link }}" data-lity class="play-button">
                                <i class="fa fa-play"></i>
                            </a>
                        </div>

                    </div>
                    @endforeach
                    @endif

                </div>

            </div>
        </div>

        <div class="video-button">
            <center> <a href="{{route('front.watch')}}"><button type="button" class="btn">VIEW
                        MORE</button> </a></center>
        </div>
    </div>
  </div>

</div>

<div class="subscription mt-3">
    <div class="row">
        <div class=" col-xxl-2  col-xl-2"></div>

        <div class="col-xxl-8  col-xl-8 col-lg-12 col-md-12">

            <div class="row">
                <div class="col-md-6">
                    <div class="subs">
                     <h3 class="newsletter"> Subscribe To <br>Our Newsletter</h3>
                    </div>
                </div>

                <div class="col-md-6">
                    <p class="subs-des">Get weekly updates from my team directly to your inbox by subscribing to our
                        newsletter</p>

                    <form action="{{ route('subs.store2') }}" method="POST" id="subscribeForm2">
                        @csrf

                        <div class="email-subscribe-container">
                            <input name="email" id="email1" type="email" placeholder="Enter your email address here" required />
                            <button>Subscribe</button>
                        </div>


                    </form>
                    <script>
                        $(document).ready(function() {
                            $('#subscribeForm2').submit(function(e) {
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
                                            $('#subscribeForm2')[0].reset(); // Reset form fields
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
            </div>

        </div>

        <div class=" col-xxl-2  col-xl-2"></div>
    </div>

</div>

<div class="question">
<div class="container-fluid container-xxl">
    <div class="row">
        <div class="col-xxl-12  col-xl-12 col-lg-12 col-md-12">
            <div class="row">
                <div class="col-md-3">
                    <hr>
                </div>
                <div class="col-md-6">
                    <h5 class="headshotTitle">Frequently Asked Question</h5>
                </div>
                <div class="col-md-3">
                    <hr>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-8">

                    <div class="accordion" id="faqAccordion">

                        @foreach($questionlist as $ask)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq-heading-{{ $ask->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq-collapse-{{ $ask->id }}" aria-expanded="false"
                                    aria-controls="faq-collapse-{{ $ask->id }}">
                                    {{ $ask->title }}
                                </button>
                            </h2>

                            <div id="faq-collapse-{{ $ask->id }}" class="accordion-collapse collapse"
                                aria-labelledby="faq-heading-{{ $ask->id }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {!! $ask->content !!}
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>

                <div class="col-md-4">
                    <img src="{{ asset('front-img/q.png')}}" class="img-fluid">
                </div>
            </div>
        </div>

    </div>
 </div>
</div>

@endsection
