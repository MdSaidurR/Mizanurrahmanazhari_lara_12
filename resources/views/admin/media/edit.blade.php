@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">Edit Media News</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('media.index') }}" class="btn btn-primary">Back</a>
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
        <form action="{{ route('media.update', $media->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$media->id}} />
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
                            @if(!empty($media->image))
                            <div>
                                <img width="100" src="{{ asset('main/public/uploads/mediaImg/'.$media->image)}}" alt="">
                            </div>
                            @endif

                        </div>

                        <div class="col-md-8 ">
                            <div class="mb-3">
                                <label for="title">New Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{$media->title}}"
                                    placeholder="Enter News Title">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12 ">
                            <div class="mb-3">
                                <label for="title">New SubTitle <span class="tf-color-1">*</span></label>
                                <textarea class="form-control @error('subtitle') is-invalid @enderror" name="subtitle" rows="3"
                                    placeholder="Enter Description">{{$media->subtitle}}</textarea>
                                @error('subtitle')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link">News Link <span class="tf-color-1">*</span></label>
                                <input type="text" name="link" id="link"
                                    class="form-control @error('link') is-invalid @enderror" value="{{$media->link}}"
                                    placeholder="Enter Video Link">
                                @error('link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2 ">
                            <div class="mb-3">
                                <label for="name">Media Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{$media->name}}"
                                    placeholder="Enter Video Topic">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="status"
                                    class="form-control @error('category') is-invalid @enderror">
                                    <option value="" disabled selected>Choose Category</option>
                                    <option value="Local"
                                        {{ old('category') == 'Local' || (isset($media) && $media->category == 'Local') ? 'selected' : '' }}>
                                        Local</option>
                                    <option value="International"
                                        {{ old('category') == 'International' || (isset($media) && $media->category == 'International') ? 'selected' : '' }}>
                                        International</option>

                                </select>

                                @error('category')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="mb-3">
                                <div class="mb-3">
                                    <label for="status">Status <span class="tf-color-1">*</span></label>
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror">
                                        <option value="" disabled selected>Choose status</option>
                                        <option value="Publish"
                                            {{ old('status') == 'Publish' || (isset($media) && $media->status == 'Publish') ? 'selected' : '' }}>
                                            Publish</option>
                                        <option value="Draft"
                                            {{ old('status') == 'Draft' || (isset($media) && $media->status == 'Draft') ? 'selected' : '' }}>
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
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('media.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>

        </form>
    </div>
</section>
@endsection
