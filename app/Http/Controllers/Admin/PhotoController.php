<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Photo;
use Illuminate\Http\Request;
use Carbon\Carbon;


class PhotoController extends Controller
{
    public function index(Request $request){
        $photos = Photo::latest();
        if(!empty($request->get('keyword'))){
         $photos = $photos->where('caption','like','%'.$request->get('keyword').'%');
        }

        $photos = $photos->paginate(30);

        return view('admin.photo.list',compact('photos'));
    }


    public function create(){
        return view('admin.photo.create');

    }


    public function store(Request $request)
{
    // Validate incoming request
    $request->validate([
        'image' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        'caption' => 'required',
        'category' => 'required',
        'position' => 'required',
        'status' => 'required|string|in:Draft,Publish',
    ]);

    // Create a new photo record
    $photo = new Photo();
    $photo->caption = $request->caption;
    $photo->category = $request->category;
    $photo->position = $request->position;
    $photo->status = $request->status;
    $photo->created_by = auth()->id();

    // Handle the image upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $file_name = Carbon::now()->timestamp . '.' . $image->extension();
        $destinationPath = public_path('uploads/gallery');
        $image->move($destinationPath, $file_name);
        $photo->image = $file_name;
    }

    $photo->save();

    return redirect()->route('photos.index')->with('status', 'Photo has been added successfully');
}


    public function edit($id){

        $photo = Photo::find($id);


        return view('admin.photo.edit', [
            'photo' => $photo
        ]);
       }

    public function update(Request $request, $id)
        {
            $request->validate([
                'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
                'caption' => 'required',
                'category' => 'required',
                'position' => 'required',
                'status' => 'required|string|in:Draft,Publish',
            ]);

            // Find or create the photo
            $photo = Photo::findOrFail($id);

            if ($photo->created_by !== auth()->id())
                {
                return redirect()->back()->with('error', 'Only the creator can update this record.');
                }

            // Set fields
            $photo->caption = $request->caption;
            $photo->category = $request->category;
            $photo->position = $request->position;
            $photo->status = $request->status;
            $photo->updated_by = auth()->id();

            // Handle the image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $file_extension = $image->getClientOriginalExtension(); // use getClientOriginalExtension()
                $file_name = Carbon::now()->timestamp . '.' . $file_extension;

                // If updating, delete the old image first
                if ($photo->image) {
                    $old_image_path = public_path('uploads/gallery/' . $photo->image);
                    if (File::exists($old_image_path)) {
                        File::delete($old_image_path);  // Delete the old image
                    }
                }

                // Move the new image
                $image->move(public_path('uploads/gallery'), $file_name);

                // Save the image name
                $photo->image = $file_name;
            }

            // Save the photo
            $photo->save();

            // Redirect with success message
            return redirect()->route('photos.index')->with('status', 'Photo has been ' . ($request->id ? 'updated' : 'added') . ' successfully');
        }



public function destroy($id)
{
    // Find the photo by ID
    $photo = Photo::find($id);

    if ($photo) {
        if (File::exists(public_path('uploads/gallery') . '/' . $photo->image)) {
            File::delete(public_path('uploads/gallery') . '/' . $photo->image);
        }

        $photo->delete();

        return response()->json([
            'status' => true,
            'message' => 'Photo has been deleted successfully'
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Photo not found'
    ]);
}

 public function updateStatus($id)
        {
            $photo = Photo::find($id);

            if ($photo) {

                $photo->status = 'Draft';
                $photo->save();

                return response()->json(['status' => true, 'message' => 'Media has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'News is not found']);
        }



    public function show($id){
      $photo = Photo::find($id);
      return view('admin.photo.show',compact('photo'));
    }

}
