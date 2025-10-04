<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Highlights;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HighLightsController extends Controller
{
    public function index(Request $request){
        $highlights = Highlights::latest();
        if(!empty($request->get('keyword'))){
         $highlights = $highlights->where('title','like','%'.$request->get('keyword').'%');
        }

        $highlights = $highlights->paginate(30);

        return view('admin.highlights.list',compact('highlights'));
    }



    public function create(){
        return view('admin.highlights.create');

    }

     public function store(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required',
            'status' => 'required|string|in:Draft,Publish',
            'slug' => 'required|unique:highlights',
            'content' => 'required|string',

        ]);


     // Query Builder to save Database

        $high = new Highlights();
        $high->title = $request->title;
        $high->author = $request->author;
        $high->category = $request->category;
        $high->status = $request->status;
        $high->slug = $request->slug;
        $high->content = $request->content;
        $high->created_by = auth()->id();
        $high->save();

        return redirect()->route('highlights.index')->with('status', 'Highlights has been added successfully');

    }


public function edit($id){

        $high = Highlights::find($id);

         if($high == null){
            session()->flash('error','Page not found');
            return redirect()->route('highlights.index');
         }

        return view('admin.highlights.edit', [
            'high' => $high
        ]);
       }


       public function update(Request $request, $id)
       {

           $high = Highlights::findOrFail($id);

            if ($high->created_by !== auth()->id())
                {
                return redirect()->back()->with('error', 'Only the creator can update this record.');
                }

           $request->validate([
               'title' => 'required|string|max:255',
               'author' => 'required|string|max:255',
               'category' => 'required',
               'status' => 'required|string|in:Draft,Publish',
               'slug' => 'required|unique:highlights,slug,' . $high->id,
               'content' => 'required|string',
           ]);

           $high->title = $request->title;
           $high->author = $request->author;
           $high->category = $request->category;
           $high->status = $request->status;
           $high->slug = $request->slug;
           $high->content = $request->content;
           $high->updated_by = auth()->id();

           $high->save();

           return redirect()->route('highlights.index')->with('status', 'Highlights has been updated successfully');
       }



 public function destroy($id){
        $high = Highlights::find($id);

        if($high == null){
            session()->flash('error','Page not found');
            return response()->json([
                'status'=>true,

            ]);
           }
        $high->delete();

        $message = 'Highlights Delete successfully';
        session()->flash('success',$message);

        return response()->json([
            'status' => true,
            'message' => $message
        ]);

    }

    public function show($id){
      $high = Highlights::find($id);
      return view('admin.highlights.show',compact('high'));
    }

    public function updateStatus($id)
        {
            $high = Highlights::find($id);

            if ($high) {

                $high->status = 'Draft';
                $high->save();

                return response()->json(['status' => true, 'message' => 'Event has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Book is not found']);
        }



}
