<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\TempImage;

class NewsController extends Controller
{
    public function create(){
        return view('admin.news.create');
        
    }

    
    public function store(Request $request){
     
        $validator = Validator::make($request->all(),[
            'title'=> 'required',
            'category'=> 'required',
            'author'=> 'required',
            'status'=> 'required',
            'slug'=> 'required|unique:categories'
        ]);

        if($validator->fails()){
            return response()->json([
            'status' => false,
            'errors' => $validator->errors()
            ]);
        }

        $description = $request->description;

        $dom = new \DomDocument();

        $dom->loadHtml($content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
 
        $imageFile = $dom->getElementsByTagName('imageFile');
  
        foreach($imageFile as $item => $image)
        {
 
            $data = $img->getAttribute('src');
 
            list($type, $data) = explode(';', $data);
 
            list(, $data)      = explode(',', $data);
 
            $imgeData = base64_decode($data);
 
            $image_name= "/upload/" . time().$item.'.png';
 
            $path = public_path() . $image_name;
 
            file_put_contents($path, $imgeData);
            
            $image->removeAttribute('src');
 
            $image->setAttribute('src', $image_name);
         }
  
        $description = $dom->saveHTML();

        $news = new News();
        $news->title = $request->title;
        $news->subtitle = $request->subtitle;
        $news->category = $request->category;
        $news->author = $request->author;
        $news->status = $request->status;
        $page->slug = $request->slug;
        $page->description = $description;
        $page->save();

        if(!empty($request->image_id)){
            $tempImage = TempImage::find($request->image_id);
            $extArray = explode('.',$tempImage->name);
            $ext = last($extArray);
    
            $newImageName = $news->id.'.'.$ext;
            $sPath = public_path().'/temp/'.$tempImage->name;
            $dPath = public_path().'/uploads/category/'.$newImageName;
            File::copy($sPath, $dPath);
             
            // Generate Image Thumbnail
            // $dPath = public_path().'/uploads/category/thumb/'.$newImageName;
            //$img = Image::make($sPath);
            //$img->resize(100, 150);
           
            //$img->save($dPath);
    
            $page->image = $newImageName;
            $page->save();
           }

        $message = 'Page Added successfully';
        session()->flash('success',$message);

        return response()->json([
            'status' => true,
            'message' => $message
        ]);

       
       }
}
