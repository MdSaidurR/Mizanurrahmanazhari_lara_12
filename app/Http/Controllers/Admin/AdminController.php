<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Media;
use App\Models\Category;
use App\Models\Video;

class AdminController extends Controller
{
    public function index(){
        $totalBlog = Blog::count();
        $totalVideo = Video::count();
        $totalCategory = Category::count();
        $totalNews = Media::count();
        return view('dashboard',compact('totalBlog','totalVideo', 'totalCategory','totalNews'));
    }
}
