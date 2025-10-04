<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\TempImage;

class PagesController extends Controller
{
    public function index(Request $request){
        $pages = Page::latest();
        if(!empty($request->get('keyword'))){
         $pages = $pages->where('title','like','%'.$request->get('keyword').'%');
        }

        $pages = $pages->paginate(10);

        return view('admin.article.list',compact('pages'));
    }

    public function create(){
        return view('admin.article.create');

    }

    public function store(Request $request)
{
    // Validate the request inputs
    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'slug' => 'required|unique:pages'
    ]);

    // Return validation errors if any
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Get the content from the request
    $content = $request->content;

    // Create a new DOMDocument instance
    $dom = new \DomDocument();

    // Load HTML content, ensuring UTF-8 encoding for proper handling of non-Latin characters (e.g., Bengali)
    $dom->loadHtml(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    // Get all imageFile tags
    $imageFile = $dom->getElementsByTagName('imageFile');

    // Iterate through each image tag and process the base64 encoded image
    foreach ($imageFile as $item => $image) {
        // Get the image source (base64 encoded)
        $data = $image->getAttribute('src');

        // Ensure the data exists before proceeding
        if ($data) {
            list($type, $data) = explode(';', $data);
            list(, $data) = explode(',', $data);

            // Decode the base64 data
            $imageData = base64_decode($data);

            // Generate a unique image name based on time and item index
            $imageName = "/upload/" . time() . $item . '.png';

            // Define the path to save the image
            $path = public_path() . $imageName;

            // Save the image to the specified path
            file_put_contents($path, $imageData);

            // Remove the old src attribute and set the new one
            $image->removeAttribute('src');
            $image->setAttribute('src', $imageName);
        }
    }

    // Convert the DOM content back to HTML with UTF-8 encoding
    $content = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');

    // Query Builder to save the page data to the database
    $page = new Page();
    $page->author = $request->author;
    $page->category = $request->category;
    $page->status = $request->status;
    $page->title = $request->title;
    $page->subtitle = $request->subtitle;
    $page->slug = $request->slug;
    $page->content = $content;
    $page->save();

    // Handle the image upload (from temp image)
    if (!empty($request->image_id)) {
        // Find the temporary image by its ID
        $tempImage = TempImage::find($request->image_id);

        // Ensure the image exists
        if ($tempImage) {
            // Get the file extension
            $extArray = explode('.', $tempImage->name);
            $ext = end($extArray);

            // Generate a new image name based on the page ID
            $newImageName = $page->id . '.' . $ext;

            // Define the source and destination paths
            $sourcePath = public_path() . '/temp/' . $tempImage->name;
            $destinationPath = public_path() . '/uploads/blog/' . $newImageName;

            // Copy the temporary image to the permanent location
            File::copy($sourcePath, $destinationPath);

            // Update the page's image field with the new image name
            $page->image = $newImageName;
            $page->save();
        }
    }

    // Set a success message and return a JSON response
    $message = 'Page Added successfully';
    session()->flash('success', $message);

    return response()->json([
        'status' => true,
        'message' => $message
    ]);
}

    public function edit($id){

        $page = Page::find($id);

         if($page == null){
            session()->flash('error','Page not found');
            return redirect()->route('pages.index');
         }

        return view('admin.article.edit', [
            'page' => $page
        ]);
       }



       public function update(Request $request, $id)
       {
           // Find the page by ID
           $page = Page::find($id);

           // If page not found, return an error message
           if ($page == null) {
               session()->flash('error', 'Page not found');
               return response()->json([
                   'status' => false,
                   'message' => 'Page not found'
               ]);
           }

           // Validate incoming request
           $validator = Validator::make($request->all(), [
               'title' => 'required',
               'slug' => 'required|unique:pages,slug,' . $page->id . ',id',
           ]);

           // Return validation errors if any
           if ($validator->fails()) {
               return response()->json([
                   'status' => false,
                   'errors' => $validator->errors()
               ]);
           }

           // Process the content (handle base64 images)
           $content = $request->content;
           $dom = new \DomDocument();

           // Load HTML content with UTF-8 encoding to handle non-Latin characters
           $dom->loadHtml(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
           $imageFile = $dom->getElementsByTagName('imageFile');

           // Iterate over imageFile elements and handle base64 image data
           foreach ($imageFile as $item => $image) {
               $data = $image->getAttribute('src');
               if ($data) {
                   list($type, $data) = explode(';', $data);
                   list(, $data) = explode(',', $data);
                   $imageData = base64_decode($data);

                   // Generate a unique image name based on time and item index
                   $imageName = "/upload/" . time() . $item . '.png';
                   $path = public_path() . $imageName;

                   // Save the image to the server
                   file_put_contents($path, $imageData);

                   // Update the src attribute with the new image path
                   $image->removeAttribute('src');
                   $image->setAttribute('src', $imageName);
               }
           }

           // Convert the DOM back to HTML with UTF-8 encoding
           $content = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');

           // Save the updated page data to the database
           $page->author = $request->author;
           $page->category = $request->category;
           $page->status = $request->status;
           $page->title = $request->title;
           $page->subtitle = $request->subtitle;
           $page->slug = $request->slug;
           $page->content = $content;
           $page->save();

           // Handle the image upload (from temp image)
           if (!empty($request->image_id)) {
               $tempImage = TempImage::find($request->image_id);

               if ($tempImage) {
                   // Extract the extension of the temporary image
                   $extArray = explode('.', $tempImage->name);
                   $ext = last($extArray);

                   // Generate a new image name based on the page ID
                   $newImageName = $page->id . '.' . $ext;

                   // Define source and destination paths
                   $sourcePath = public_path() . '/temp/' . $tempImage->name;
                   $destinationPath = public_path() . '/uploads/blog/' . $newImageName;

                   // Copy the image from temp to the permanent location
                   File::copy($sourcePath, $destinationPath);

                   // Update the page's image field with the new image name
                   $page->image = $newImageName;
                   $page->save();
               }
           }

           // Set a success message and return a JSON response
           $message = 'Page updated successfully';
           session()->flash('success', $message);

           return response()->json([
               'status' => true,
               'message' => $message
           ]);
       }

    public function destroy($id){
        $page = Page::find($id);

        if($page == null){
            session()->flash('error','Page not found');
            return response()->json([
                'status'=>true,

            ]);
           }
        $page->delete();

        $message = 'Article Delete successfully';
        session()->flash('success',$message);

        return response()->json([
            'status' => true,
            'message' => $message
        ]);

    }

    public function show($id){
      $page = Page::find($id);
      return view('admin.article.show',compact('page'));
    }
}
