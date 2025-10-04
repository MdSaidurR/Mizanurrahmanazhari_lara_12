@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>EDIT IMAGES</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('photos.index') }}" class="btn btn-primary">Back</a>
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
        <form action="{{ route('books.update', $book->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$book->id}} />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Upload Section -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image">Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">

                                @if(!empty($book->image))
                                <div>
                                    <img width="100" src="{{ asset('main/public/uploads/bookImg/'.$book->image)}}" alt="">
                                </div>
                                @endif

                            </div>
                        </div>

                        <!-- Book Title -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title">Book Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    placeholder="Enter Book Title" value="{{ old('title', $book->title) }}">

                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Link -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link">Link <span class="tf-color-1">*</span></label>
                                <input type="text" name="link" id="link"
                                    class="form-control @error('link') is-invalid @enderror"
                                    placeholder="Enter Book Links" value="{{ old('link', $book->link) }}">

                                @error('link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                    class="form-control @error('category') is-invalid @enderror">
                                    <option value="" disabled selected>Choose Category</option>
                                    <option value="Feature"
                                        {{ old('category') == 'Feature' || (isset($book) && $book->category == 'Feature') ? 'selected' : '' }}>
                                        OIC Feature</option>
                                    <option value="Publication"
                                        {{ old('category') == 'Publication' || (isset($book) && $book->category == 'Publication') ? 'selected' : '' }}>
                                        Publication</option>
                                </select>

                                @error('category')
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
                                            {{ old('status') == 'Publish' || (isset($book) && $book->status == 'Publish') ? 'selected' : '' }}>
                                            Publish</option>
                                        <option value="Draft"
                                            {{ old('status') == 'Draft' || (isset($book) && $book->status == 'Draft') ? 'selected' : '' }}>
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

                        <!-- Short Description -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="shortDes">Short Description <span class="tf-color-1">*</span></label>
                                <textarea name="shortDes" id="summernote"
                                    class="summernote form-control @error('shortDes') is-invalid @enderror" rows="3"
                                    placeholder="Enter short Description for Book">{{ old('shortDes', $book->shortDes) }}</textarea>

                                @error('shortDes')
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
                <a href="{{ route('books.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection
