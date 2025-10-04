@extends('front.layouts.app-intro')

@section('content')

  <div class="intro-coverphoto">
    <img src="{{ asset('front-img/about.png')}}" class="img-fluid" alt="mizan vai">
  </div>

   <div class="row gx-0">


     <section class="about-section padding-tb shape-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="lab-item">
                        <div class="lab-inner">
                            <div class="lab-content">
                                 <div class="header-title text-start m-0">
                                    <h5 class="title2" style="color:#39BFF8;">About Shaykh</h5>
                                    <h2 class="mb-0 title"> Dr. Mizanur Rahman Azhari</h2>
                                </div>
                                <h5 class="my-2 title1">Researcher, Author & Islamic Scholar</h5>

                               <div class="description mt-4"> <p>Shaykh Dr. Mizanur Rahman Azhari is a renowned Islamic scholar and public speaker, recognized for his profound knowledge and engaging lectures. He completed his PhD and MPhil in Islamic Revealed Knowledge and Human Sciences at the International Islamic University Malaysia, following a B.A. with honors from Al-Azhar University in Egypt. His lectures, particularly popular among the youth in Bangladesh, have drawn massive audiences, often exceeding a million attendees. In addition to public speaking, Dr. Azhari has co-hosted Islamic talk shows on prominent Bangladeshi TV channels and published academic articles on topics such as human behavior in the Qur’an and Islamic perspectives on Total Quality Management. He has also delivered over 500 lectures internationally in countries like Egypt, Malaysia, Qatar, USA, Korea, Singapore, South Africa and many more.</p>


                               </div>
                                <a href="#" class="lab-btn mt-4">For any inquiries</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="lab-item">
                        <div class="lab-inner">
                            <div class="lab-thumb">
                                <div class="img-grp">
                                    <div class="about-circle-wrapper">
                                        <div class="about-circle-2">

                                        </div>
                                        <div class="about-circle"></div>
                                    </div>
                                    <div class="about-fg-img">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                            <div class="lab-thumb">
                                <img src="{{ asset('front-img/feature/01.png')}}" class="img-fluid" alt="mizan vai">
                            </div>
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
                            <div class="lab-thumb">
                              <img src="{{ asset('front-img/feature/01.png')}}" class="img-fluid" alt="mizan vai">
                            </div>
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
                            <div class="lab-thumb">
                              <img src="{{ asset('front-img/feature/01.png')}}" class="img-fluid" alt="mizan vai">
                            </div>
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
                            <div class="lab-thumb">
                                <img src="{{ asset('front-img/feature/01.png')}}" class="img-fluid" alt="mizan vai">
                            </div>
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
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header-title">
                        <h5 class="title2">Published Books</h5>
                        <div class="title1 mb-4">Explore the Scholarly Works of Dr. Mizanur Rahman Azhari</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="row justify-content-center pb-10">
                        <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                            <div class="card text-center border-none team-item-1">
                                <div class="lab-inner">
                                    <div class="lab-thumb">
                                        <img src="{{ asset('front-img/book/1.jpeg')}}"  alt="product">
                                    </div>

                                    <div class="lab-content mt-2">
                                        <a href="#">
                                            <h6 class="card-title mb-0">ম্যাসেজ</h6>
                                        </a>
                                        <p class="card-text mb-3">আধুনিক মননে দ্বীনের ছোঁয়া</p>
                                       <div class="bookShop">
                                             <a href="" target="_blank"> <h6>Buy Now </h6></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                         <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                            <div class="card text-center border-none team-item-1">
                                <div class="lab-inner">
                                    <div class="lab-thumb">
                                        <img src="{{ asset('front-img/book/2.jpeg')}}"  alt="product">
                                    </div>

                                    <div class="lab-content mt-2">
                                        <a href="#">
                                            <h6 class="card-title mb-0">আহ্বান</h6>
                                        </a>
                                        <p class="card-text mb-3">আধুনিক মননে আলোর পরশ</p>
                                       <div class="bookShop">
                                             <a href="" target="_blank"> <h6>Buy Now </h6></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                            <div class="card text-center border-none team-item-1">
                                <div class="lab-inner">
                                    <div class="lab-thumb">
                                        <img src="{{ asset('front-img/book/3.jpeg')}}"  alt="product">
                                    </div>

                                    <div class="lab-content mt-2">
                                        <a href="#">
                                            <h6 class="card-title mb-0">রিফ্লেকশন ফ্রম সূরা ইউসুফ</h6>
                                        </a>
                                        <p class="card-text mb-3">স্বপ্ন-ষড়যন্ত্র-দাসত্ব-দুর্ভিক্ষ-রাজত্ব</p>
                                       <div class="bookShop">
                                             <a href="" target="_blank"> <h6>Buy Now </h6></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                            <div class="card text-center border-none team-item-1">
                                <div class="lab-inner">
                                    <div class="lab-thumb">
                                        <img src="{{ asset('front-img/book/3.jpeg')}}"  alt="product">
                                    </div>

                                    <div class="lab-content mt-2">
                                        <a href="#">
                                            <h6 class="card-title mb-0">রিফ্লেকশন ফ্রম সূরা ইউসুফ</h6>
                                        </a>
                                        <p class="card-text mb-3">স্বপ্ন-ষড়যন্ত্র-দাসত্ব-দুর্ভিক্ষ-রাজত্ব</p>
                                       <div class="bookShop">
                                             <a href="" target="_blank"> <h6>Buy Now </h6></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
             <img class="img-fluid oic-img" src="{{ asset('uploads/book/'.$book->image)}}">
           </div>
           <div class="col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000">
              <div class="oictodayFeature">

         <h5 class="featureTitle"> {{ $book->title}}</h5>


          <p class="featureDes">{!! $book->shortDes !!}</p>

        <a href="{{ $book->link}}" target="_blank"> <span  class="grab"> GRAP A COPY<i class="fa fa-arrow-right"></i></span></a>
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
    <!-- Qoute Section end Here -->

    <!-- Faith section start here -->
    <section class="faith-section padding-tb shape-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                   <div class="text-center mb-4">
                        <h5 class="title2">NOTABLE ACHIEVEMENTS</h5>
                        <div class="title1">Highlighting the Key Milestones in Dr. Mizanur Rahman Azhari's Journey</div>
                   </div>
                </div>
                <div class="col-12">

                </div>
            </div>
        </div>
    </section>
    <!-- Faith section end here -->

  </div>



@endsection
