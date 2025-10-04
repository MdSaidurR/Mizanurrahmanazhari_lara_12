<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BlogController extends Controller
{
    public function index(Request $request){
        $blogs = Blog::latest();
        if(!empty($request->get('keyword'))){
         $blogs = $blogs->where('title','like','%'.$request->get('keyword').'%');
        }

        $blogs = $blogs->paginate(30);

        return view('admin.blog.list',compact('blogs'));
    }

     public function create(){
        return view('admin.blog.create');

    }

    public function store(Request $request)
        {
            $request->validate([
                'image'      => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'author'     => 'required|string',
                'category'     => 'required|string',
                'title'      => 'required|string|max:255',
                'subtitle'   => 'nullable|string|max:1200',
                'slug'       => 'required|unique:blogs,slug',
                'inputDate'  => 'required|date',
                'content'    => 'required|string',
                'status'     => 'required|string|in:Draft,Publish'
            ]);

            // Handle content and embedded base64 images
            $content = $request->content;

             $dom = new \DomDocument();
            libxml_use_internal_errors(true);
            $dom->loadHtml(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();

            $images = $dom->getElementsByTagName('img');
            foreach ($images as $index => $img) {
                $src = $img->getAttribute('src');
                if (strpos($src, 'data:image') === 0) {
                    list($type, $data) = explode(';', $src);
                    list(, $data) = explode(',', $data);
                    $imageData = base64_decode($data);

                    $imageName = 'desc_' . time() . '_' . $index . '.png';
                    $uploadPath = '/uploads/BlogImg/' . $imageName;
                    $fullPath = public_path($uploadPath);

                    file_put_contents($fullPath, $imageData);
                    $img->setAttribute('src', $uploadPath);
                }
            }

            $content = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');


            // Create a new Blog instance
            $blog = new Blog();
            $blog->author     = $request->author;
            $blog->category     = $request->category;
            $blog->title      = $request->title;
            $blog->subtitle   = $request->subtitle;
            $blog->slug       = $request->slug;
            $blog->inputDate  = $request->inputDate;
            $blog->content    = $content;
            $blog->status     = $request->status;
            $blog->created_by = auth()->id();

            if ($request->hasFile('image'))
                {
                    $image = $request->file('image');
                    $fileExtension = $image->extension();
                    $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                    $this->GenerateImage($image, $fileName);
                    $blog->image = $fileName;
                        }

            $blog->save();

            return redirect()->route('blog.index')->with('status', 'Blog post has been added successfully');
        }

public function edit($id){
    $blog = Blog::find($id);
    return view('admin.blog.edit', compact( 'blog'));

   }

   public function update(Request $request, $id)
        {
            $request->validate([
                'image'      => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'author'     => 'required|string',
                'category'     => 'required|string',
                'title'      => 'required|string|max:255',
                'subtitle'   => 'nullable|string|max:1200',
                'slug' => 'required|unique:blogs,slug,'. $request->id,
                'inputDate'  => 'required|date',
                'content'    => 'required|string',
                'status'     => 'required|string|in:Draft,Publish'
            ]);

            $blog = blog::findOrFail($id);

            if ($blog->created_by !== auth()->id())
                {
                return redirect()->back()->with('error', 'Only the creator can update this record.');
                }
                $oldContent = $blog->content;
                $newContent = $request->content;

                // Parse new description and save base64 images
                $dom = new \DomDocument();
                libxml_use_internal_errors(true);
                $dom->loadHtml(mb_convert_encoding($newContent, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
                libxml_clear_errors();

                $images = $dom->getElementsByTagName('img');
                $usedImagePaths = [];

                foreach ($images as $index => $img) {
                    $src = $img->getAttribute('src');
                    if (strpos($src, 'data:image') === 0) {
                        list($type, $data) = explode(';', $src);
                        list(, $data) = explode(',', $data);
                        $imageData = base64_decode($data);

                        $imageName = 'desc_' . time() . '_' . $index . '.png';
                        $uploadPath = '/uploads/blogImg/' . $imageName;
                        $fullPath = public_path($uploadPath);

                        file_put_contents($fullPath, $imageData);
                        $img->setAttribute('src', $uploadPath);
                        $usedImagePaths[] = $uploadPath;
                    } else {
                        $usedImagePaths[] = $src;
                    }
                }

                $updatedContent = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');

                // Delete unused images from old description
                $this->deleteUnusedDescriptionImages($oldContent, $usedImagePaths);

            // Create a new Blog record

            $blog->author = $request->author;
            $blog->category = $request->category;
            $blog->status = $request->status;
            $blog->title = $request->title;
            $blog->subtitle = $request->subtitle;
            $blog->slug = $request->slug;
            $blog->inputDate = $request->inputDate;
            $blog->content = $updatedContent;
            $blog->updated_by = auth()->id();

             if ($request->hasFile('image')) {
                $oldPath = public_path('uploads/blogImg/' . $blog->image);

               if (File::exists($oldPath)) {
                  File::delete($oldPath);
                 }

                $image = $request->file('image');
                $fileExtension = $image->extension();
                $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                $this->GenerateImage($image, $fileName);
                $blog->image = $fileName;
            }

            // Save the blog post
            $blog->save();

            // Redirect to the blog index page with success message
            return redirect()->route('blog.index')->with('status', 'Blog post has been updated successfully');
        }



   public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('uploads/blogImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [1200, 800];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }

    private function deleteUnusedDescriptionImages($oldContent, $newImagePaths = [])
        {
            $dom = new \DomDocument();
            libxml_use_internal_errors(true);
            $dom->loadHtml(mb_convert_encoding($oldContent, 'HTML-ENTITIES', 'UTF-8'));
            libxml_clear_errors();

            $images = $dom->getElementsByTagName('img');

            foreach ($images as $img) {
                $src = $img->getAttribute('src');
                $fullPath = public_path($src);
                if (strpos($src, 'uploads/blogImg/') !== false && !in_array($src, $newImagePaths)) {
                    if (\File::exists($fullPath)) {
                        \File::delete($fullPath);
                    }
                }
            }
        }

    public function show($id){
        $blog = blog::find($id);
        return view('admin.blog.show',compact('blog'));
      }

    public function updateStatus($id)
        {
            $blog = Blog::find($id);

            if ($blog) {

                $blog->status = 'Draft';
                $blog->save();

                return response()->json(['status' => true, 'message' => 'News has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'News is not found']);
        }

}
