<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MediaController extends Controller
{

    public function index(Request $request){
        $media = Media::latest();
        if(!empty($request->get('keyword'))){
         $media = $media->where('name','like','%'.$request->get('keyword').'%');
        }

        $media = $media->paginate(30);

        return view('admin.media.list',compact('media'));
    }

    public function create(){

        return view('admin.media.create');

    }


    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
        'title' => 'required',
        'subtitle' => 'required',
        'category' => 'required',
        'name' => 'required',
        'link' => 'required',
        'status' => 'required|string|in:Draft,Publish',

    ]);

    // Query Builder to save Database
    $media = new Media();
    $media->title = $request->title;
    $media->subtitle = $request->subtitle;
    $media->category = $request->category;
    $media->name = $request->name;
    $media->link = $request->link;
    $media->status = $request->status;
    $media->created_by = auth()->id();

    if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $fileExtension = $image->extension();
            $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
            $this->GenerateImage($image, $fileName);
            $media->image = $fileName;
        }
    $media->save();

    return redirect()->route('media.index')->with('status', 'Media has been added successfully');
}

public function edit($id){
    $media = Media::find($id);
    return view('admin.media.edit', compact( 'media'));

   }

public function update(Request $request, $id)
{
    // Validate the incoming request data
    $request->validate([
        'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        'title' => 'required',
        'subtitle' => 'required',
        'category' => 'required',
        'name' => 'required',
        'link' => 'required',
        'status' => 'required|string|in:Draft,Publish',
    ]);

    // Check if it's an update or create a new video

    $media = Media::findOrFail($id);

    if ($media->created_by !== auth()->id())
         {
         return redirect()->back()->with('error', 'Only the creator can update this record.');
         }

    // Fill in the video attributes
    $media->title = $request->title;
    $media->subtitle = $request->subtitle;
    $media->category = $request->category;
    $media->name = $request->name;
    $media->link = $request->link;
    $media->status = $request->status;
    $media->updated_by = auth()->id();

    // Handle the image upload (if provided)
    if ($request->hasFile('image')) {
        $oldPath = public_path('uploads/mediaImg/' . $media->image);

        if (File::exists($oldPath))
            {
            File::delete($oldPath);
            }

            $image = $request->file('image');
            $fileExtension = $image->extension();
            $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
            $this->GenerateImage($image, $fileName);
             $media->image = $fileName;
            }


         $media->save();
    return redirect()->route('media.index')->with('status', 'Media has been updated successfully');
}


    public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('uploads/videoImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [1024, 578];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }


    public function destroy($id)
       {
           $media = Media::find($id);

           if ($media) {
               // Check if the file exists and delete it
               if (File::exists(public_path('uploads/mediaImg') . '/' . $media->image)) {
                   File::delete(public_path('uploads/mediaImg') . '/' . $media->image);
               }

               // Delete the video
               $media->delete();

               // Return JSON response with success message
               return response()->json(['status' => true, 'message' => 'Media has been deleted successfully']);
           }

           // In case the video isn't found
           return response()->json(['status' => false, 'message' => 'Media not found']);
       }
    public function updateStatus($id)
        {
            $media = Media::find($id);

            if ($media) {

                $media->status = 'Draft';
                $media->save();

                return response()->json(['status' => true, 'message' => 'Media has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'News is not found']);
        }


}
