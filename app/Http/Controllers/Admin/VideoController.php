<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Video;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;



class VideoController extends Controller
{

    public function index(Request $request){
        $videos = Video::latest();
        if(!empty($request->get('keyword'))){
         $videos = $videos->where('title','like','%'.$request->get('keyword').'%');
        }

        $videos = $videos->paginate(30);

        return view('admin.video.list',compact('videos'));
    }


    public function create(){

        $categories = Category::select('id', 'name')->orderBy('name')->get();
        return view('admin.video.create', compact('categories'));

    }

    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:png,jpg,jpeg,avif,webp|max:2048',
        'topic' => 'required',
        'cate_id' => 'required|exists:categories,id',
        'author' => 'required',
        'status' => 'required|in:0,1',
        'title' => 'required',
        'link' => 'required',
        'videoSlug' => 'required|unique:videos'


    ]);

    $video = new Video();
    $video->topic = $request->topic;
    $video->cate_id = $request->cate_id;
    $video->author = $request->author;
    $video->status = $request->status;
    $video->title = $request->title;
    $video->link = $request->link;
    $video->videoSlug = $request->videoSlug;
    $video->description = $request->description;
    $video->created_by = auth()->id();

    if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $fileExtension = $image->extension();
                    $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                    $this->GenerateImage($image, $fileName);
                    $video->image = $fileName;
                }
    // Save video record
    $video->save();

    return redirect()->route('videos.index')->with('status', 'Video has been added successfully');
}

    public function edit($id){
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $video = Video::find($id);
        return view('admin.video.edit', compact('categories', 'video'));

       }

       public function update(Request $request, $id)
       {
           // Validate the incoming request data
           $request->validate([
               'image' => 'nullable|image|mimes:png,jpg,jpeg,avif,webp|max:2048',  // Image is now nullable for updates
               'topic' => 'required',
               'cate_id' => 'required|exists:categories,id',
               'author' => 'required',
               'status' => 'required|in:0,1',
               'title' => 'required',
               'link' => 'required',
               'videoSlug' => 'required|unique:videos,videoSlug,' . $request->id  // Allow the current video to keep its videoSlug
           ]);

           // Check if it's an update or create a new video
           $video = Video::findOrFail($id);

            if ($video->created_by !== auth()->id()) {
                   return redirect()->back()->with('error', 'Only the creator can update this record.');
                  }
           // Fill in the video attributes
           $video->topic = $request->topic;
           $video->cate_id = $request->cate_id;
           $video->author = $request->author;
           $video->status = $request->status;
           $video->title = $request->title;
           $video->link = $request->link;
           $video->videoSlug = $request->videoSlug;
           $video->description = $request->description;
           $video->updated_by = auth()->id();

            if ($request->hasFile('image')) {
                $oldPath = public_path('uploads/videoImg/' . $video->image);

               if (File::exists($oldPath)) {
                  File::delete($oldPath);
                 }

                $image = $request->file('image');
                $fileExtension = $image->extension();
                $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                $this->GenerateImage($image, $fileName);
                $video->image = $fileName;
            }


           $video->save();

           return redirect()->route('videos.index')->with('status', 'Video has been ' . ($request->id ? 'updated' : 'added') . ' successfully');
       }


    public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('uploads/videoImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [732, 411];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }

       public function destroy($id)
        {
            $video = Video::find($id);

            if ($video) {
                // Check if the file exists and delete it
                if (File::exists(public_path('uploads/videoImg') . '/' . $video->image)) {
                    File::delete(public_path('uploads/videoImg') . '/' . $video->image);
                }

                // Delete the video
                $video->delete();

                // Return JSON response with success message
                return response()->json(['status' => true, 'message' => 'Video has been deleted successfully']);
            }

            // In case the video isn't found
            return response()->json(['status' => false, 'message' => 'Video not found']);
        }


    public function show($id){
        $video = Video::find($id);
        return view('admin.video.show',compact('video'));
      }
}
