<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\HighLightsController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\MailController;


Route::get('/',[FrontController::class,'timer'])->name('front.timer');
Route::get('/home',[FrontController::class,'index'])->name('front.home');
Route::post('/submit-form', [MailController::class, 'submitForm'])->name('submit.form');
Route::post('/quick-form', [MailController::class, 'quickForm'])->name('quick.form');

Route::get('/media-coverage',[FrontController::class,'media'])->name('front.media');
Route::get('/profile/milestones',[FrontController::class,'milestones'])->name('front.milestones');
Route::get('/profile',[FrontController::class,'mprofile'])->name('front.profile');
Route::get('/blog',[FrontController::class,'blog'])->name('front.blog');

Route::get('/events',[FrontController::class,'event'])->name('front.events');
Route::get('/contact',[FrontController::class,'contact'])->name('front.contact');
Route::get('/quote',[FrontController::class,'quote'])->name('front.quote');

Route::post('/store',[SubscriptionController::class,'store'])->name('subs.store');
Route::post('/store2',[SubscriptionController::class,'store'])->name('subs.store2');
Route::post('/booking',[BookingController::class,'booking_store'])->name('booking.store');

Route::get('/watch',[FrontController::class,'watch'])->name('front.watch');
Route::get('/watch/{id}/{slug}',[FrontController::class,'play_latest_video'])->name('front.playing');
Route::get('/category/{slug}',[FrontController::class,'videoCategory'])->name('front.category');

Route::get('category/{categorySlug}/video/{videoSlug}', [FrontController::class, 'playByCategory'])->name('category.playing');

Route::get('/playCategory/topic/{slug}',[FrontController::class,'playByCategory'])->name('front.playCategory');
Route::get('/blog/{id}/{slug}',[FrontController::class,'show'])->name('front.show');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
        Route::get('/dashboard',[AdminController::class,'index'])->name('dashboard');

    // catagories route
        Route::get('/categories',[CategoryController::class,'index'])->name('categories.index');
        Route::get('/categories/create',[CategoryController::class,'create'])->name('categories.create');
        Route::post('/categories',[CategoryController::class,'store'])->name('categories.store');
        Route::get('/categories/{category}/edit',[CategoryController::class,'edit'])->name('categories.edit');
        Route::put('/categories/{category}',[CategoryController::class,'update'])->name('categories.update');
        Route::delete('/categories/{category}',[CategoryController::class,'destroy'])->name('categories.delete');

    // Video gallery Routes
        Route::get('/videoList',[VideoController::class,'index'])->name('videos.index');
        Route::get('/videos/create',[VideoController::class,'create'])->name('videos.create');
        Route::post('/videos',[VideoController::class,'store'])->name('videos.store');
        Route::get('/videos/{id}',[VideoController::class,'show'])->name('videos.show');
        Route::get('/videos/{video}/edit',[VideoController::class,'edit'])->name('videos.edit');
        Route::put('/videos/{video}',[VideoController::class,'update'])->name('videos.update');
        Route::delete('/videos/{video}',[VideoController::class,'destroy'])->name('videos.delete');

        // Media Routes
        Route::get('/media',[MediaController::class,'index'])->name('media.index');
        Route::get('/media/create',[MediaController::class,'create'])->name('media.create');
        Route::post('/media/store',[MediaController::class,'store'])->name('media.store');
        Route::get('/media/edit/{id}',[MediaController::class,'edit'])->name('media.edit');
        Route::put('/media/{id}',[MediaController::class,'update'])->name('media.update');
        Route::delete('/media/{id}',[MediaController::class,'destroy'])->name('media.delete');
        Route::patch('/media/{id}', [MediaController::class, 'updateStatus'])->name('media.updateStatus');

        // Article
        Route::get('/article',[PagesController::class,'index'])->name('pages.index');
        Route::get('/article/create',[PagesController::class,'create'])->name('pages.create');
        Route::post('/article',[PagesController::class,'store'])->name('pages.store');
        Route::get('/article/{id}',[PagesController::class,'show'])->name('pages.show');
        Route::get('/article/{page}/edit',[PagesController::class,'edit'])->name('pages.edit');
        Route::put('/article/{page}',[PagesController::class,'update'])->name('pages.update');
        Route::delete('/article/{page}',[PagesController::class,'destroy'])->name('pages.delete');

       //Blog

        Route::get('/blog-list',[BlogController::class,'index'])->name('blog.index');
        Route::get('/blog/create',[BlogController::class,'create'])->name('blog.create');
        Route::post('/blog',[BlogController::class,'store'])->name('blog.store');
        Route::get('/blogs/edit/{id}',[BlogController::class,'edit'])->name('blog.edit');
        Route::put('/blog/{id}',[BlogController::class,'update'])->name('blog.update');
        Route::get('/blog/{id}',[BlogController::class,'show'])->name('blog.show');
        Route::patch('/blog/{id}', [BlogController::class, 'updateStatus'])->name('blog.updateStatus');


        // Highlights
        Route::get('/highlights',[HighLightsController::class,'index'])->name('highlights.index');
       Route::get('/highlights/create',[HighLightsController::class,'create'])->name('highlights.create');
       Route::post('/highlights',[HighLightsController::class,'store'])->name('highlights.store');
       Route::get('/highlights/{id}',[HighLightsController::class,'show'])->name('highlights.show');
        Route::get('/highlights/{high}/edit',[HighLightsController::class,'edit'])->name('highlights.edit');
        Route::put('/highlights/{high}',[HighLightsController::class,'update'])->name('highlights.update');
       Route::patch('/highlights/{id}', [HighLightsController::class, 'updateStatus'])->name('highlights.updateStatus');

       //Event Schedule
      Route::get('/eventlist',[EventController::class,'index'])->name('events.index');
      Route::get('/events/create',[EventController::class,'create'])->name('events.create');
      Route::post('/events',[EventController::class,'store'])->name('events.store');
      Route::get('/events/{id}',[EventController::class,'show'])->name('events.show');
      Route::get('/events/{event}/edit',[EventController::class,'edit'])->name('events.edit');
      Route::put('/events/{event}',[EventController::class,'update'])->name('events.update');
      Route::patch('/events/{id}', [EventController::class, 'updateStatus'])->name('events.updateStatus');

      //Booking List
      Route::get('/bookinglist',[BookingController::class,'index'])->name('booking.index');
      Route::get('/booking/{id}',[BookingController::class,'show'])->name('booking.show');

        // Photo Gallery Routes
        Route::get('/photoList',[PhotoController::class,'index'])->name('photos.index');
        Route::get('/photos/create',[PhotoController::class,'create'])->name('photos.create');
        Route::post('/photos',[PhotoController::class,'store'])->name('photos.store');
        Route::get('/photos/{id}',[PhotoController::class,'show'])->name('photos.show');
        Route::get('/photos/{photo}/edit',[PhotoController::class,'edit'])->name('photos.edit');
        Route::put('/photos/{photo}',[PhotoController::class,'update'])->name('photos.update');
        Route::patch('/photos/{id}', [PhotoController::class, 'updateStatus'])->name('photos.updateStatus');

        // Books Routes
        Route::get('/bookList',[BookController::class,'index'])->name('books.index');
        Route::get('/books/create',[BookController::class,'create'])->name('books.create');
        Route::post('/books',[BookController::class,'store'])->name('books.store');
        Route::get('/books/edit/{id}',[BookController::class,'edit'])->name('books.edit');
        Route::put('/books/update/{id}',[BookController::class,'update'])->name('books.update');
        Route::patch('/books/{id}', [BookController::class, 'updateStatus'])->name('books.updateStatus');

        Route::get('/subscriber-list', [SubscriptionController::class, 'index'])->name('subscriber.list');
        Route::get('/notification', [SubscriptionController::class, 'notification'])->name('subscriber.notice');
        Route::post('/notification/send-email', [SubscriptionController::class, 'sendEmail'])->name('notification.email');
});
