<?php

namespace App\Http\Controllers\Admin;
use App\Models\Event;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class EventController extends Controller
{
    public function index(Request $request){
        $events = Event::latest();
        if(!empty($request->get('keyword'))){
         $events = $events->where('title','like','%'.$request->get('keyword').'%');
        }

        $events = $events->paginate(10);

        return view('admin.event.list',compact('events'));
    }

    public function create()
    {
       return view ('admin.event.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
        'event_date' => 'nullable|date',
        'time' => 'nullable|string',
        'event_cate' => 'required|string|in:Previous,Upcoming',
        'link' => 'nullable|string',
        'vanue' => 'required|string|max:255',
        'title' => 'required|string|max:255',
        'slug' => 'required|string|unique:events,slug',
        'status' => 'required|string|in:Draft,Publish',
        'description' => 'nullable|string'
    ]);

    // Query Builder to save to the database
    $event = new Event();
    $event->event_date = $request->event_date;
    $event->time = $request->time;
    $event->event_cate = $request->event_cate;
    $event->link = $request->link;
    $event->vanue = $request->vanue;
    $event->title = $request->title;
    $event->slug = $request->slug;
    $event->status = $request->status;
    $event->description = $request->description;
    $event->created_by = auth()->id();

    if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $fileExtension = $image->extension();
            $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
            $this->GenerateImage($image, $fileName);
            $event->image = $fileName;
        }

    // Save the event record
    $event->save();

    return redirect()->route('events.index')->with('status', 'Event has been added successfully');
}

public function edit($id){
    $event = Event::find($id);
    return view('admin.event.edit',compact('event') );

   }

   public function update(Request $request, $id)
        {
            $request->validate([
                'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'event_date' => 'nullable|date',
                'time' => 'nullable|string',
                'event_cate' => 'required|string|in:Previous,Upcoming',
                'link' => 'nullable|string',
                'vanue' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'slug' => 'required|unique:events,slug,' . $request->id,
                'status' => 'required|string|in:Draft,Publish',
                'description' => 'nullable|string'
            ]);

            // Query Builder to save to the database
            $event = Event::findOrFail($id);

                if ($event->created_by !== auth()->id())
                {
                return redirect()->back()->with('error', 'Only the creator can update this record.');
                }

            $event->event_date = $request->event_date;
            $event->time = $request->time;
            $event->event_cate = $request->event_cate;
            $event->link = $request->link;
            $event->vanue = $request->vanue;
            $event->title = $request->title;
            $event->slug = $request->slug;
            $event->status = $request->status;
            $event->description = $request->description;
            $event->updated_by = auth()->id();

            // Handle the uploaded image file
            if ($request->hasFile('image')) {
                $oldPath = public_path('uploads/eventschedule/' . $event->image);

                if (File::exists($oldPath))
                    {
                    File::delete($oldPath);
                    }

                    $image = $request->file('image');
                    $fileExtension = $image->extension();
                    $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                    $this->GenerateImage($image, $fileName);
                    $event->image = $fileName;
                    }

            $event->save();

            return redirect()->route('events.index')->with('status', 'Event has been updated successfully');
        }

    public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('uploads/eventschedule');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [1200, 800];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }

 public function updateStatus($id)
        {
            $event = Event::find($id);

            if ($event) {

                $event->status = 'Draft';
                $event->save();

                return response()->json(['status' => true, 'message' => 'Event has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Book is not found']);
        }


public function show($id){
    $event = Event::find($id);
    return view('admin.event.show',compact('event'));
  }



}
