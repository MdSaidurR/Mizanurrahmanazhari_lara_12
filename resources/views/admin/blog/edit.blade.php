@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">UPDATE BLOG</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('blog.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
         @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                 {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form action="{{ route('blog.update', $blog->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$blog->id}} />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Field -->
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

                            @if(!empty($blog->image))
                            <div>
                                <img width="100" src="{{ asset('uploads/blogImg/'.$blog->image)}}" alt="">
                            </div>
                            @endif
                        </div>

                        <!-- Author Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="author">Author</label>
                                <input type="text" name="author" id="author"
                                    class="form-control @error('author') is-invalid @enderror"
                                    placeholder="Input Author" value="{{$blog->author}}">
                                @error('author')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="category" id="category"
                                    class="form-control @error('category') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="Blog"
                                        {{ old('category') == 'Blog' || (isset($blog) && $blog->category == 'Blog') ? 'selected' : '' }}>
                                        Blog</option>
                                    <option value="Feature"
                                        {{ old('category') == 'Feature' || (isset($blog) && $blog->category == 'Feature') ? 'selected' : '' }}>
                                        Feature
                                    </option>

                                </select>
                                @error('category')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>Choose status</option>
                                    <option value="Publish"
                                        {{ old('status') == 'Publish' || (isset($blog) && $blog->status == 'Publish') ? 'selected' : '' }}>
                                        Publish</option>
                                    <option value="Draft"
                                        {{ old('status') == 'Draft' || (isset($blog) && $blog->status == 'Draft') ? 'selected' : '' }}>
                                        Draft</option>
                                </select>

                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Input Title"
                                    value="{{$blog->title}}">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Subtitle Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="subtitle">Subtitle</label>
                                <input type="text" name="subtitle" id="subtitle"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    placeholder="Input Subtitle" value="{{$blog->subtitle}}">
                                @error('subtitle')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug"
                                    class="form-control @error('slug') is-invalid @enderror" placeholder="Slug"
                                    value="{{$blog->slug}}">
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                         <div class="col-md-3">
                            <div class="mb-3">
                                <label for="date">Upload Date</label>
                                <input type="date" name="inputDate" id="inputDate"
                                    class="form-control @error('inputDate') is-invalid @enderror" placeholder="Date"
                                    value="{{$blog->inputDate}}">
                                @error('inputDate')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Content Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="content">Content</label>
                                <textarea name="content" id="summernote"
                                    class="summernote form-control @error('content') is-invalid @enderror"
                                    rows="10">{{$blog->content}}</textarea>
                                @error('content')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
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
