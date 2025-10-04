@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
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

        <form action="{{ route('categories.update', $category->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$category->id}} />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Name"
                                    value="{{ $category->name}}">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="categorySlug">Slug</label>
                                <input type="text" name="categorySlug" id="categorySlug"
                                    class="form-control @error('categorySlug') is-invalid @enderror"
                                    placeholder="categorySlug" value="{{ $category->categorySlug}}" readonly>
                                @error('categorySlug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                        </div>

                        <div class="col-md-6">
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

                            @if(!empty($category->image))
                            <div>
                                <img width="100" src="{{ asset('uploads/videoImg/'.$category->image)}}" alt="">
                            </div>
                            @endif

                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>Choose status</option>
                                    <option value="Publish"
                                        {{ old('status') == 'Publish' || (isset($category) && $category->status == 'Publish') ? 'selected' : '' }}>
                                        Publish</option>
                                    <option value="Draft"
                                        {{ old('status') == 'Draft' || (isset($category) && $category->status == 'Draft') ? 'selected' : '' }}>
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
                </div>
            </div>
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
    <script>
    $(function() {
        $("input[name='name']").on("change", function() {
            $("input[name='categorySlug']").val(StringToSlug($(this).val()));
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
