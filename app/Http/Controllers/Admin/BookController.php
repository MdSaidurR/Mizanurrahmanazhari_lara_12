<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;


class BookController extends Controller
{

    public function index(Request $request){
        $books = Book::latest();
        if(!empty($request->get('keyword'))){
         $books = $books->where('title','like','%'.$request->get('keyword').'%');
        }

        $books = $books->paginate(30);

        return view('admin.book.list',compact('books'));
    }


    public function create(){
        return view('admin.book.create');

    }

    public function store(Request $request)
{

    $request->validate([
        'image' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        'title' => 'required|string|max:255',
        'link' => 'required|url',
        'category' => 'required',
        'shortDes' => 'required|string|max:1000',
        'status' => 'required|string|in:Draft,Publish',
    ]);


    $book = new Book();
    $book->title = $request->title;
    $book->link = $request->link;
    $book->category = $request->category;
    $book->shortDes = $request->shortDes;
    $book->status = $request->status;
    $book->created_by = auth()->id();

    // Handle the image upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $file_name = time() . '.' . $image->extension();
        $destinationPath = public_path('uploads/bookImg');
        $image->move($destinationPath, $file_name);
        $book->image = $file_name;
    }

    $book->save();

    return redirect()->route('books.index')->with('status', 'Book has been added successfully!');
}

public function edit($id){

    $book = Book::find($id);
    return view('admin.book.edit',compact( 'book'));
   }



public function update(Request $request, $id)
{

    $request->validate([
        'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        'title' => 'required|string|max:255',
        'link' => 'required|url',
        'category' => 'required',
        'shortDes' => 'required|string|max:1000',
        'status' => 'required|string|in:Draft,Publish',
    ]);


    $book = Book::findOrFail($id);

   if ($book->created_by !== auth()->id())
         {
         return redirect()->back()->with('error', 'Only the creator can update this record.');
         }

    $book->title = $request->title;
    $book->link = $request->link;
    $book->category = $request->category;
    $book->shortDes = $request->shortDes;
    $book->status = $request->status;
    $book->updated_by = auth()->id();

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $file_extension = $image->getClientOriginalExtension();
        $file_name = Carbon::now()->timestamp . '.' . $file_extension;

        // Delete the old image if it exists
        if ($book->image) {
            $old_image_path = public_path('uploads/bookImg/' . $book->image);
            if (File::exists($old_image_path)) {
                File::delete($old_image_path);
            }
        }

        $image->move(public_path('uploads/bookImg'), $file_name);

        $book->image = $file_name;
    }

    $book->save();

    return redirect()->route('books.index')->with('status', 'Book has been updated successfully!');
}

 public function updateStatus($id)
        {
            $book = Book::find($id);

            if ($book) {

                $book->status = 'Draft';
                $book->save();

                return response()->json(['status' => true, 'message' => 'Book has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Book is not found']);
        }

}
