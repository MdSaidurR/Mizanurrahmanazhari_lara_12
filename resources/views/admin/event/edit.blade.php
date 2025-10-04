@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">Add New Schedule</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('events.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">

         @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                 {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('events.update', $event->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$event->id}} />
            <!-- Add CSRF token -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="image">Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            @if(!empty($event->image))
                            <div>
                                <img width="100" src="{{ asset('main/public/uploads/eventschedule/'.$event->image)}}" alt="">
                            </div>
                            @endif

                        </div>

                        <!-- Event Date -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="event_date">Event Date <span class="tf-color-1">*</span></label>
                                <input type="date" name="event_date" id="event_date"
                                    class="form-control @error('event_date') is-invalid @enderror" value="{{$event->event_date}}">
                                @error('event_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="time">Time <span class="tf-color-1">*</span></label>
                                <input type="text" name="time"
                                    class="form-control @error('time') is-invalid @enderror" value="{{$event->time}}">
                                @error('time')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="event_cate">Event Category <span class="tf-color-1">*</span></label>
                                <select name="event_cate" id="event_cate"
                                    class="form-control @error('event_cate') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="Previous"
                                        {{ (old('event_cate', $event->event_cate ?? '') == 'Previous') ? 'selected' : '' }}>
                                        Previous
                                    </option>
                                    <option value="Upcoming"
                                        {{ (old('event_cate', $event->event_cate ?? '') == 'Upcoming') ? 'selected' : '' }}>
                                        Upcoming
                                    </option>
                                </select>

                                @error('event_cate')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Venue -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="vanue">Venue Address <span class="tf-color-1">*</span></label>
                                <input type="text" name="vanue" id="vanue"
                                    class="form-control @error('vanue') is-invalid @enderror" value="{{$event->vanue}}"
                                    placeholder="Enter Venue">
                                @error('vanue')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title">Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{$event->title}}"
                                    placeholder="Enter Title">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="tf-color-1">*</span></label>
                                <input type="text" readonly name="slug" id="slug"
                                    class="form-control @error('slug') is-invalid @enderror" value="{{$event->slug}}"
                                    placeholder="Slug">
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="link">Video Link </label>
                                <input type="text" name="link" id="link"
                                    class="form-control @error('link') is-invalid @enderror" value="{{$event->link}}"
                                    placeholder="Enter Video Link">
                                @error('link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <div class="mb-3">
                                    <label for="status">Status <span class="tf-color-1">*</span></label>
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror">
                                        <option value="" disabled selected>Choose status</option>
                                        <option value="Publish"
                                            {{ old('status') == 'Publish' || (isset($event) && $event->status == 'Publish') ? 'selected' : '' }}>
                                            Publish</option>
                                        <option value="Draft"
                                            {{ old('status') == 'Draft' || (isset($event) && $event->status == 'Draft') ? 'selected' : '' }}>
                                            Draft</option>
                                    </select>

                                    @error('status')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Description</label>
                                <textarea class="form-control summernote" id="summernote" name="description"  rows="3"
                                    placeholder="Enter Description">{{$event->description}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('events.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='title']").on("change", function() {
        $("input[name='slug']").val(StringToSlug($(this).val()));
    });
});

function StringToSlug(Text) {
    return Text
        // Remove punctuation marks and special characters except letters, digits, and spaces
        .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")
        // Replace spaces between words with a hyphen
        .replace(/\s+/g, "-")
        // Remove leading hyphens if any
        .replace(/^-+/, "")
        // Remove trailing hyphens if any
        .replace(/-+$/, "")
        // Convert to lowercase (doesn't affect Bangla but handles English)
        .toLowerCase();
}
</script>
@endsection
