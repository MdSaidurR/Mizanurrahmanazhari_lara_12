@extends('front.layouts.app-intro')

@section('content')

  <div class="intro-coverphoto">
    <img src="{{ asset('front-img/about.png')}}" class="img-fluid" alt="mizan vai">
  </div>

     <section class="about-section padding-tb shape-1">
    <div class="container">
        <div class="row">
           <div class="col-lg-6 order-2 order-lg-1">

                            <div class="header-title text-start m-0">
                                <h5 class="title2" style="color:#39BFF8;">About Shaykh</h5>
                                <h2 class="mb-0 title"> Dr. Mizanur Rahman Azhari</h2>
                            </div>
                            <h5 class="my-2 title1">Researcher, Author & Islamic Scholar</h5>

                            <div class="description mt-4" style="text-align: justify;">
                                <p> Shaykh Dr. Mizanur Rahman Azhari is a prominent Islamic scholar, public intellectual
                                    and inspirational
                                    speaker. He is known for his in-depth understanding of Islamic knowledge and
                                    outstanding oratory skills.
                                    His scholarship and outreach efforts have made a profound impact both in Bangladesh
                                    and internationally,
                                    particularly among the youth.</p>

                                <p> Dr. Azhari holds a PhD and MPhil in Islamic Revealed Knowledge and Heritage from the
                                    International
                                    Islamic University Malaysia (IIUM) and a Bachelor of Arts with Honours from the
                                    prestigious Al-Azhar
                                    University in Egypt. In recognition of his academic roots at Al-Azhar, he is widely
                                    known by the
                                    title “Azhari”; a post-nominal honorific affectionately used by both his peers and
                                    the public.</p>

                                <p> He is the Founder and Chairman of the Hasanah Foundation, a unique and visionary
                                    initiative that aims
                                    to bring transformative change to society by nurturing future leaders through a
                                    robust Islamic educational
                                    system, rigorous academic and intellectual development, and impactful social welfare
                                    programs. Through
                                    the Hasanah Foundation, Dr. Azhari aspires to produce a generation that adheres to
                                    the ethos and values
                                    of Islam and is equipped to lead with wisdom, compassion and integrity.</p>

                            </div>

            </div>
             <div class="col-lg-6 order-1 order-lg-2 mb-4 mb-lg-0">
                <div class="lab-item">
                    <div class="lab-inner">
                        <div class="lab-thumb">
                            <div class="img-grp">
                                <div class="about-circle-wrapper">
                                    <div class="about-circle-2">

                                    </div>
                                    <div class="about-circle"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="description" style="text-align: justify;">
                    <p> With a strong presence on social media platforms, Dr. Azhari regularly shares his thoughts,
                        reflections, lectures, and writings — reaching millions of people worldwide. His scholarly
                        discourse,
                        public lectures, and community engagement have inspired audiences toward moral reform, spiritual
                        enhancement, and intellectual advancement.</p>

                    <p> To date, Dr. Azhari has delivered more than 500 lectures nationally and internationally across
                        many countries including Egypt, Malaysia, Qatar, South Korea, Singapore, South Africa, Japan,
                        the United States, and others. His public talks and events in Bangladesh have drawn
                        exceptionally
                        large crowds; some exceeding one million attendees making him one of the most influential
                        Islamic
                        public figures in the country.</p>

                    <p> In addition to his da’wah work, Dr. Azhari has co-hosted Islamic talk shows on leading
                        Bangladeshi
                        television channels, authored several best-selling books, and published academic articles in
                        international peer-reviewed journals. His thought leadership has been featured as the cover
                        story in OIC Today Business & Investment Magazine and profiled in both national and
                        international media outlets.</p>

                    <p> Dr. Azhari’s influence spans generations, communities, and regions. He is particularly admired
                        for his inclusive and unifying approach, which promotes social harmony, interfaith understanding
                        and community cohesion. His ability to connect with diverse audiences regardless of age,
                        background, or ideology, makes him one of the most renown, respected and beloved voices
                        in contemporary Islamic discourse.</p>

                </div>
            </div>

        </div>
        <hr>
     </section>

     <section class="container" style="margin-top:20px;">

                <ul class="nav nav-pills" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="pill" href="#home">
                      <i class="bi bi-star"></i> <!-- Icon inside -->
                    </a>
                    <span>Achievements</span> <!-- Label below -->
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#menu1">
                      <i class="bi bi-people"></i> <!-- Icon inside -->
                    </a>
                    <span>Community</span> <!-- Label below -->
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#menu2">
                      <i class="bi bi-search"></i> <!-- Icon inside -->
                    </a>
                    <span>Research</span> <!-- Label below -->
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#menu3">
                      <i class="bi bi-book"></i> <!-- Icon inside -->
                    </a>
                    <span>Publications</span> <!-- Label below -->
                  </li>

                   <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#menu4">
                      <i class="bi bi-tv"></i> <!-- Icon inside -->
                    </a>
                    <span>Media</span> <!-- Label below -->
                  </li>

                   <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="pill" href="#menu5">
                      <i class="bi bi-trophy"></i> <!-- Icon inside -->
                    </a>
                    <span>Awards</span> <!-- Label below -->
                  </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content my-4 profile-tab bg-ash">
                  <div id="home" class="container  tab-pane active">
                    @php
                    $pro = $pro_mizan->find(1); // Replace $specific_id with the ID you're looking for
                    @endphp

                    @if($pro)
                    <h3 class="title">{{ $pro->title }}</h3>
                    <div class="description">
                       <p>{!! $pro->content !!}</p>
                    </div>
                    @else
                        <p>Content not found.</p>
                    @endif

                  </div>
                  <div id="menu1" class="container tab-pane fade">
                    @php
                    $pro = $pro_mizan->find(2); // Replace $specific_id with the ID you're looking for
                    @endphp

                    @if($pro)
                    <h3 class="title">{{ $pro->title }}</h3>
                    <div class="description">
                       <p>{!! $pro->content !!}</p>
                    </div>
                    @else
                        <p>Content not found.</p>
                    @endif
                  </div>
                  <div id="menu2" class="container tab-pane fade">
                    @php
                    $pro = $pro_mizan->find(3); // Replace $specific_id with the ID you're looking for
                    @endphp

                    @if($pro)
                    <h3 class="title">{{ $pro->title }}</h3>
                    <div class="description">
                       <p>{!! $pro->content !!}</p>
                    </div>
                    @else
                        <p>Content not found.</p>
                    @endif
                  </div>
                  <div id="menu3" class="container tab-pane fade">
                    @php
                    $pro = $pro_mizan->find(4); // Replace $specific_id with the ID you're looking for
                    @endphp

                    @if($pro)
                    <h3 class="title">{{ $pro->title }}</h3>
                    <div class="description">
                      <p>{!! $pro->content !!}</p>
                    </div>
                    @else
                        <p>Content not found.</p>
                    @endif
                  </div>
                  <div id="menu4" class="container tab-pane fade">
                    @php
                     $pro = $pro_mizan->find(5); // Replace $specific_id with the ID you're looking for
                        @endphp

                        @if($pro)
                        <h3 class="title">{{ $pro->title }}</h3>
                        <div class="description">
                           <p>{!! $pro->content !!}</p>
                        </div>
                        @else
                            <p>Content not found.</p>
                        @endif
                  </div>

                  <div id="menu5" class="container tab-pane fade">
                    @php
                    $pro = $pro_mizan->find(6); // Replace $specific_id with the ID you're looking for
                    @endphp

                    @if($pro)
                    <h3 class="title">{{ $pro->title }}</h3>
                    <div class="description">
                      <p>{!! $pro->content !!}</p>
                    </div>
                    @else
                        <p>Content not found.</p>
                    @endif

                  </div>
                </div>

     </section>


     <!-- Feature Section Start Here -->
    <section class="feature-section bg-ash padding-tb">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="lab-item feature-item text-xs-center">
                        <div class="lab-inner">
                             <i class="bi bi-mortarboard"></i>
                            <div class="lab-content">
                                <div class="title2" style="color:#39BFF8;">SSC & HSC</div>
                               <div class="description"> <p>Darunnajat Siddiqia Kamil Madrasah, Bangladesh
                                </p></div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="lab-item feature-item">
                        <div class="lab-inner">
                            <i class="bi bi-mortarboard"></i>
                            <div class="lab-content">
                                 <div class="title2" style="color:#39BFF8;">B.A. Hons</div>
                                 <div class="description"><p>The Department of Tafsir and Quranic Sciences from AlAzhar University</p></div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="lab-item feature-item">
                        <div class="lab-inner">
                            <i class="bi bi-mortarboard"></i>
                            <div class="lab-content">
                                 <div class="title2" style="color:#39BFF8;">Masters & MPhil</div>
                               <div class="description"> <p> In Islamic Revealed Knowledge & Human Science, from the International Islamic University Malaysia
                                </p></div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="lab-item feature-item">
                        <div class="lab-inner">
                            <i class="bi bi-mortarboard"></i>
                            <div class="lab-content">
                                <div class="title2" >PhD (Doctor of Philosophy)</div>
                                <div class="description"><p>In Islamic Revealed Knowledge & Human Science at the International Islamic University Malaysia
                                </p></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Feature Section End Here -->

      <!-- Team section start here -->
    <section class="team-section padding-tb">
        <div class="container-fluid container-xxl">
            <div class="row">
                <div class="col-12">
                    <div class="header-title">
                        <h5 class="title2">Published Books</h5>
                        <div class="title1 mb-4">Explore the Scholarly Works of Dr. Mizanur Rahman Azhari</div>
                    </div>
                </div>
                <div class="col-12">
                   <div class="row" style="margin-bottom: 20px;">
                       <div class="col-md-3"></div>
                       <div class="col-md-6">
                        <div class="card text-center border-none team-item-1">
                            <a href="https://www.rokomari.com/book/449989/eak-nozore-quran" target="_blank">
                            <div class="lab-inner">
                                <div class="lab-thumb">
                                    <img class="img-fluid" src="{{ asset('front-assets/img/ak.jpg')}}"></center>
                                </div>
                                <div class="lab-content mt-2">
                                    এক নজরে কুরআন।  প্রি-অর্ডার চলছে। অর্ডার করুন এখনই।  <div class="bookShop text-center">
                                        <a href="https://www.rokomari.com/book/449989/eak-nozore-quran" target="_blank">
                                            <h6 class="buynow">Buy Now </h6>
                                        </a>
                                </div>
                            </div>
                        </div>
                        </a>
                       </div>
                       </div>
                       <div class="col-md-3"></div>
                   </div>

                    <div class="row justify-content-center pb-10">
                     @if($mi_book->isNotEmpty())
                        @foreach($mi_book as $book)
                        <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                            <div class="card text-center border-none team-item-1">
                                <a href="{{ $book->link}}" target="_blank">
                                <div class="lab-inner">
                                    <div class="lab-thumb">
                                        <img class="img-fluid" src="{{ asset('/uploads/bookImg/'.$book->image)}}">
                                    </div>
                                    <div class="lab-content mt-2">

                                        <h6 class="bookTitle mb-0"> {{ $book->title}}</h6>

                                        <p class="bookDes mb-2"> {!! $book->shortDes !!}</p>
                                       <div class="bookShop">
                                             <a href="{{ $book->link}}" target="_blank"> <h6>Buy Now </h6></a>
                                        </div>
                                    </div>
                                </div>
                             </a>
                            </div>
                        </div>
                        @endforeach
                       @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Team section end here -->

    <div class="oictodayBack">
<div class="oictoday">
    <div class="row">
      <div class="col-xxl-3  col-xl-3"></div>

      <div class="col-xxl-6  col-xl-6 col-lg-12 col-md-12 ">
        <div class="row gx-5">
         @if($oictoday->isNotEmpty())
        @foreach($oictoday as $book)
           <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000">
             <img class="img-fluid oic-img" src="{{ asset('uploads/bookImg/'.$book->image)}}">
           </div>
           <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000">
              <div class="oictodayFeature pb-3">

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


@endsection
