@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">Upload New Video</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('videos.index') }}" class="btn btn-primary">Back</a>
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
        <form action="{{ route('videos.update', $video->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$video->id}} />
            <!-- Add CSRF token -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 ">
                            <div class="mb-3">
                                <label for="topic">Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            @if(!empty($video->image))
                            <div>
                                <img width="100" src="{{ asset('uploads/videoImg/'.$video->image)}}" alt="">
                            </div>
                            @endif

                        </div>

                        <div class="col-md-4 ">
                            <div class="mb-3">
                                <label for="topic">Video Topic <span class="tf-color-1">*</span></label>
                                <input type="text" name="topic" id="topic"
                                    class="form-control @error('topic') is-invalid @enderror" value="{{$video->topic}}"
                                    placeholder="Enter Video Topic">
                                @error('topic')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="mb-3">
                                <label for="cate_id">Category <span class="tf-color-1">*</span></label>
                                <select name="cate_id" id="cate_id"
                                    class="form-control @error('cate_id') is-invalid @enderror">
                                    <option value="">Choose category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (old('cate_id') == $category->id) || ($video->cate_id == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('cate_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="author">Author <span class="tf-color-1">*</span></label>
                                <input type="text" name="author" id="author"
                                    class="form-control @error('author') is-invalid @enderror" value="{{$video->author}}""
                                    placeholder=" Enter Author Name">
                                @error('author')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>Choose status</option>
                                    <option value="1"
                                        {{ old('status') == '1' || (isset($video) && $video->status == '1') ? 'selected' : '' }}>
                                        Action</option>
                                    <option value="0"
                                        {{ old('status') == '0' || (isset($video) && $video->status == '0') ? 'selected' : '' }}>
                                        Block</option>
                                </select>

                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title">Video Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{$video->title}}""
                                    placeholder=" Enter Video Title">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="link">Video Link <span class="tf-color-1">*</span></label>
                                <input type="text" name="link" id="link"
                                    class="form-control @error('link') is-invalid @enderror" value="{{$video->link}}""
                                    placeholder=" Enter Video Link">
                                @error('link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="videoSlug">videoSlug <span class="tf-color-1">*</span></label>
                                <input type="text" readonly name="videoSlug" id="videoSlug"
                                    class="form-control @error('videoSlug') is-invalid @enderror" value="{{$video->videoSlug}}""
                                    placeholder=" videoSlug">
                                @error('videoSlug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Short Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3"
                                    placeholder="Enter short Description for Topic">{{$video->description}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('videos.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>

        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='title']").on("change", function() {
        $("input[name='videoSlug']").val(StringTovideoSlug($(this).val()));
    });
});

function StringTovideoSlug(Text) {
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
