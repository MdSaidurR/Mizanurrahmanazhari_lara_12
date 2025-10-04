 
 $(document).ready(function() {

  if($('.owl-carousel1').length !==0){

     $('.owl-carousel1').owlCarousel({
    loop:true,
    margin:5,
    nav:false,
    autoplay:true,

    responsive:{
        0:{
            items:2
        },
        600:{
            items:3
        },
        1000:{
            items:4
        }
    }
});

  }

});
