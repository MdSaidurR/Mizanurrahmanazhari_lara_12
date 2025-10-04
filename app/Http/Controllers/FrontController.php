<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Book;
use App\Models\Video;
use App\Models\Blog;
use App\Models\Media;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Event;
use App\Models\Highlights;
use App\Http\Controllers\Controller;

class FrontController extends Controller
{
    public function index(){

        $slider = Photo::where(["category"=>"Slider"])->orderBy('id', 'desc')->limit(3)->get();
        $light_left = Highlights::where(["category"=>"left"])->limit(3)->get();
        $light_right = Highlights::where(["category"=>"right"])->limit(3)->get();
        $light_down1 = Highlights::where(["id"=>"7"])->get();
        $light_down2 = Highlights::where(["id"=>"8"])->get();
        $light_down3 = Highlights::where(["id"=>"9"])->get();
        $questionlist = Highlights::where(["category"=>"question"])->limit(5)->get();

        $pages = Blog::where('status', 'Publish')->where(["category"=>"Blog"])->orderBy('id', 'desc')->limit(6)->get();
        $momento = Page::where(["category"=>"Momento"])->limit(3)->get();
        $features=Blog::where('status', 'Publish')->where(["category"=>"Feature"])->orderBy('id', 'desc')->limit(3)->get();
        $head=Photo::where(["category"=>"Headshots"])->limit(10)->get();
        $con=Photo::where(["category"=>"Conference"])->limit(18)->get();
        $travel=Photo::where(["category"=>"Travel"])->limit(18)->get();
        $convo=Photo::where(["category"=>"Convocation"])->limit(18)->get();
        $event=Photo::where(["category"=>"Events"])->limit(18)->get();
        $meetup=Photo::where(["category"=>"Meetup"])->limit(18)->get();
        $more=Photo::where(["category"=>"More"])->limit(18)->get();

        $meet=Photo::where(["category"=>"Meetup"])->get();
        $fastival=Photo::where(["category"=>"Events"])->get();
        $confa=Photo::where(["category"=>"Conference"])->get();
        $phdconvo=Photo::where(["category"=>"Convocation"])->get();
        $trav=Photo::where(["category"=>"Travel"])->get();
        $moresocial=Photo::where(["category"=>"More"])->get();


        $con1 = Photo::where('category', 'Conference') ->where('position', 'First')->get();
        $con2 = Photo::where(['category' => 'Conference', 'position' => 'Second'])->get();
        $con3 = Photo::where(['category' => 'Conference', 'position' => 'Third'])->get();
        $con4 = Photo::where(['category' => 'Conference', 'position' => 'Fourth'])->get();
        $con5 = Photo::where(['category' => 'Conference', 'position' => 'Fifth'])->get();
        $con6 = Photo::where(['category' => 'Conference', 'position' => 'Sixth'])->get();



        $convo4 = Photo::where(['category' => 'Convocation', 'position' => 'Fourth'])->get();
        $convo2 = Photo::where(['category' => 'Convocation', 'position' => 'Second'])->get();
        $convo3 = Photo::where(['category' => 'Convocation', 'position' => 'Third'])->get();
        $convo1 = Photo::where('category', 'Convocation') ->where('position', 'First')->get();
        $convo5 = Photo::where(['category' => 'Convocation', 'position' => 'Fifth'])->get();
        $convo6 = Photo::where(['category' => 'Convocation', 'position' => 'Sixth'])->get();

        $tra1 = Photo::where(['category' => 'Travel', 'position' => 'First'])->get();
        $tra2 = Photo::where(['category' => 'Travel', 'position' => 'Second'])->get();
        $tra3 = Photo::where(['category' => 'Travel', 'position' => 'Third'])->get();
        $tra4 = Photo::where(['category' => 'Travel', 'position' => 'Fourth'])->get();
        $tra5 = Photo::where(['category' => 'Travel', 'position' => 'Fifth'])->get();
        $tra6 = Photo::where(['category' => 'Travel', 'position' => 'Sixth'])->get();

        $meet1 = Photo::where(['category' => 'Meetup', 'position' => 'First'])->get();
        $meet2 = Photo::where(['category' => 'Meetup', 'position' => 'Second'])->get();
        $meet3 = Photo::where(['category' => 'Meetup', 'position' => 'Third'])->get();
        $meet4 = Photo::where(['category' => 'Meetup', 'position' => 'Fourth'])->get();
        $meet5 = Photo::where(['category' => 'Meetup', 'position' => 'Fifth'])->get();
        $meet6 = Photo::where(['category' => 'Meetup', 'position' => 'Sixth'])->get();

        $more1 = Photo::where(['category' => 'More', 'position' => 'First'])->get();
        $more2 = Photo::where(['category' => 'More', 'position' => 'Second'])->get();
        $more3 = Photo::where(['category' => 'More', 'position' => 'Third'])->get();
        $more4 = Photo::where(['category' => 'More', 'position' => 'Fourth'])->get();
        $more5 = Photo::where(['category' => 'More', 'position' => 'Fifth'])->get();
        $more6 = Photo::where(['category' => 'More', 'position' => 'Sixth'])->get();

        $more1 = Photo::where(['category' => 'More', 'position' => 'First'])->get();
        $more2 = Photo::where(['category' => 'More', 'position' => 'Second'])->get();
        $more3 = Photo::where(['category' => 'More', 'position' => 'Third'])->get();
        $more4 = Photo::where(['category' => 'More', 'position' => 'Fourth'])->get();
        $more5 = Photo::where(['category' => 'More', 'position' => 'Fifth'])->get();
        $more6 = Photo::where(['category' => 'More', 'position' => 'Sixth'])->get();

        $event1 = Photo::where(['category' => 'Events', 'position' => 'First'])->get();
        $event2 = Photo::where(['category' => 'Events', 'position' => 'Second'])->get();
        $event3 = Photo::where(['category' => 'Events', 'position' => 'Third'])->get();
        $event4 = Photo::where(['category' => 'Events', 'position' => 'Fourth'])->get();
        $event5 = Photo::where(['category' => 'Events', 'position' => 'Fifth'])->get();
        $event6 = Photo::where(['category' => 'Events', 'position' => 'Sixth'])->get();

        $korea = Photo::where(['category' => 'Momento', 'position' => 'Southkorea'])->get();
        $usa = Photo::where(['category' => 'Momento', 'position' => 'USA'])->get();
        $japan = Photo::where(['category' => 'Momento', 'position' => 'Japan'])->get();
        $malaysia = Photo::where(['category' => 'Momento', 'position' => 'Malaysia'])->get();


        $video = Video::orderBy('id', 'desc')->limit(6)->get();
        //$latestbook = Book::where('category', 'Publication')->orderBy('id', 'desc')->take(1)->get();
        $books = Book::where('category', 'Publication')->orderBy('id', 'desc')->limit(4)->get();
        $oictoday = Book::where('category', 'Feature')->limit(1)->get();

        $upcoming = Event::where('event_cate', 'Upcoming')->orderBy('id', 'desc')->limit(1)->get();
        $previous = Event::where('event_cate', 'Previous')->orderBy('id', 'desc')->limit(1)->get();
         return view('front.home',compact('pages','upcoming', 'previous','books','features','video','slider','light_left',
        'light_right','light_down1','light_down2','light_down3','questionlist','oictoday','momento','head','con','travel','convo',
        'event','meetup','more','meet','fastival','confa','phdconvo','trav','moresocial','con1','con2', 'con3', 'con4','con5','con6','convo1','convo2',
        'convo3','convo4','convo5','convo6','tra1','tra2','tra3','tra4','tra5','tra6','meet1','meet2','meet3','meet4','meet5','meet6','more1','more2'
        ,'more3','more4','more5','more6','event1','event2','event3','event4','event5','event6','korea','japan','usa','malaysia'));
}


public function watch(){
    $latest_video = Video::orderBy('id', 'desc')->first();
    $show_video = Video::orderBy('id', 'desc')->limit(50)->get();
    $latest_count = Video::count();
    $categories = Category::withCount('videos')->orderBy('id', 'desc')->get();

    return view('front.watch', compact('show_video', 'latest_count', 'categories', 'latest_video'));
}


 public function play_latest_video($id){
    $play = Video::find($id); // Fetch the video with the given ID
    $show_video = Video::orderBy('created_at', 'desc')->limit(50)->get(); // Get the 8 most recent videos
    $latest_count = Video::count(); // Get the total count of videos
    $categories = Category::withCount('videos')->orderBy('id', 'desc')->get();
    return view('front.playing', compact('play', 'show_video', 'latest_count', 'categories'));
}


public function playByCategory($categorySlug, $videoSlug)
{
    $category = Category::where('categorySlug', $categorySlug)->first();

    if (!$category) {
        return redirect('front.watch')->with('status', 'Category not found');
    }

    $video = Video::where('cate_id', $category->id)
                  ->where('videoSlug', $videoSlug)
                  ->where('status', '1')  // Only active videos
                  ->first();

    if (!$video) {
        return redirect()->route('front.watch')->with('status', 'Video not found');
    }

    $videos = Video::where('cate_id', $category->id)
        ->where('status', '1')
        ->orderBy('id', 'desc')
        ->get();

    $videoCount = $videos->count();

    $videocatepage = Category::withCount('videos')->orderBy('id', 'desc')->get();
    return view('front.playCateVideo', compact('category', 'videocatepage', 'videos', 'videoCount', 'video'));
}


public function videoCategory($categorySlug)
{
    $category = Category::where('categorySlug', $categorySlug)->first(); // Fetch category by slug

    if (!$category) {
        return redirect('front.watch')->with('status', 'Category not found');
    }

    $latest_cate_video = Video::where('cate_id', $category->id)
        ->orderBy('id', 'desc')
        ->first();

    $videos = Video::where('cate_id', $category->id)
        ->where('status', '1')
        ->orderBy('id', 'desc')
        ->get();

    $videoCount = $videos->count();

    $videocatepage = Category::withCount('videos')->orderBy('id', 'desc')->get();

    return view('front.video-category', compact('category', 'videocatepage', 'videos', 'videoCount', 'latest_cate_video'));
}



public function contact(){
    return view('front.contact');

}

public function event(){

        $nearest = Event::where('status', 'Publish')-> where(["event_cate"=>"Upcoming"])->orderBy('id', 'asc')->limit(1)->get();
        $eventschedule = Event::where('status', 'Publish')->where(["event_cate"=>"Previous"])->orderBy('id', 'desc')->limit(15)->get();

        return view('front.events',compact('eventschedule','nearest'));

  }


public function blog(){
    $blogshow = Blog::where('status', 'Publish')->where(["category"=>"Blog"])->orderBy('id', 'desc')->get();
     $show_video_blog = Video::orderBy('id', 'desc')->limit(8)->get();
     $blog_img=Photo::where(["category"=>"Events"])->limit(9)->get();
     $art_blog=Blog::where('status', 'Publish')->where(["category"=>"Feature"])->orderBy('id', 'desc')->limit(3)->get();
    return view('front.blog',compact('blogshow','show_video_blog','blog_img','art_blog'));


}

public function show($slug){
    $blog = Blog::find($slug);
    $art=Blog::where('status', 'Publish')->where(["category"=>"Feature"])->orderBy('id', 'desc')->limit(3)->get();
    $blog_details = Blog::where(["category"=>"Blog"])->get();
    return view('front.show',compact('blog','art','blog_details'));
  }

public function media(){
    $LatestNews = Media::where('status', 'Publish')->orderBy('id', 'desc')->limit(7)->get();
    $firstColNews = Media::where('status', 'Publish')->orderBy('id', 'desc')->take(1)->get();
    $secondColNews = Media::where('status', 'Publish')->orderBy('id', 'desc')->skip(1)->take(2)->get();
    $thirdColNews = Media::where('status', 'Publish')->where('category', 'Local')->orderBy('id', 'desc')->skip(3)->take(2)->get();
    $fourthNews = Media::where('status', 'Publish')->where('category', 'Local')->orderBy('id', 'desc')->skip(5)->take(1)->get();
    $fifthNews = Media::where('status', 'Publish')->where('category', 'Local')->orderBy('id', 'desc')->skip(6)->take(3)->get();
    $sixthNews = Media::where('status', 'Publish')->where('category', 'Local')->orderBy('id', 'desc')->skip(9)->take(2)->get();
    $seventhNews = Media::where('status', 'Publish')->where('category', 'International')->orderBy('id', 'desc')->skip(12)->take(1)->get();
    $eightNews = Media::where('status', 'Publish')->where('category', 'International')->orderBy('id', 'desc')->skip(13)->take(4)->get();


    return view('front.media-coverage',compact('LatestNews','firstColNews', 'secondColNews','thirdColNews',
    'fourthNews','fifthNews','sixthNews','seventhNews','eightNews'));

}

public function timer(){

    return view('front.timer');

}

public function milestones(){
    $pages = Page::where(["category"=>"milestone"])->limit(10)->get();
    return view('front.milestones',compact('pages'));

}

public function mprofile(){
    $oictoday = Book::where(["id"=>"4"])->get();
    $intro = Page::where(["category"=>"introduction"])->limit(10)->get();
     $pro_mizan = Highlights::where(["category"=>"Profile"])->limit(6)->get();
     $mi_book = Book::where('category', 'Publication')->limit(4)->get();
    return view('front.profile',compact('intro','oictoday', 'pro_mizan','mi_book'));

}


public function quote(){

    return view('front.quote');

}











}
