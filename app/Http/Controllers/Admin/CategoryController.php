<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\TempImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class CategoryController extends Controller
{
    public function index(Request $request){
        $categories = Category::latest();
        if(!empty($request->get('keyword'))){
         $categories = $categories->where('name','like','%'.$request->get('keyword').'%');
        }

        $categories = $categories->paginate(10);

        return view('admin.category.list',compact('categories'));
    }

    public function create(){
      return view('admin.category.create');
    }

    public function store(Request $request){


        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,avif,webp|max:2048',
            'name' => 'required',
            'categorySlug' => 'required|unique:categories,categorySlug',
            'status' => 'required|string|in:Draft,Publish',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->categorySlug = $request->categorySlug;
        $category->status = $request->status;
        $category->created_by = auth()->id();

       if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $fileExtension = $image->extension();
                    $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                    $this->GenerateImage($image, $fileName);
                    $category->image = $fileName;
                }

        $category->save();
        return redirect()->route('categories.index')->with('status', 'Video has been added successfully');

    }


   public function edit($id){

    $category = Category::find($id);
     if(empty($category)){
        return redirect()->route('categories.index');
     }
    return view('admin.category.edit', compact('category'));
   }

   public function update(Request $request, $id){
    $request->validate([
        'image' => 'nullable|image|mimes:png,jpg,jpeg,avif,webp|max:2048',
        'name' => 'required',
        'categorySlug' => 'required|unique:categories,categorySlug,' . $request->id,
        'status' => 'required|string|in:Draft,Publish',
    ]);

    $category = Category::findOrFail($id);

    if ($category->created_by !== auth()->id())
         {
         return redirect()->back()->with('error', 'Only the creator can update this record.');
         }

    $category->name = $request->name;
    $category->categorySlug = $request->categorySlug;
    $category->status = $request->status;
    $category->updated_by = auth()->id();

    if ($request->hasFile('image')) {
                $oldPath = public_path('uploads/videoImg/' . $category->image);

               if (File::exists($oldPath)) {
                  File::delete($oldPath);
                 }

                $image = $request->file('image');
                $fileExtension = $image->extension();
                $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                $this->GenerateImage($image, $fileName);
                $category->image = $fileName;
            }
    $category->save();

    // Redirect with success message
    return redirect()->route('categories.index')->with('status', 'Category has been ' . ($request->id ? 'updated' : 'added'));
}


 public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('uploads/videoImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [480, 270];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }


   public function destroy($categoryId, Request $request){

    $category = Category::find($categoryId);

    if(empty($category)){
        $request->session()->flash('error','Category not found');
        return response()->json([
            'status'=>true,
            'message' => 'Category not found'
        ]);
     }

     File::delete(public_path().'/uploads/videoImg/'.$category->image);

     $category->delete();
     $request->session()->flash('success','Category delete successfully');

     return response()->json([
        'status'=>true,
        'message' => 'Category delete successfully'
    ]);
   }
}
