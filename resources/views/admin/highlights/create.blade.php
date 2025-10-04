@extends('admin.layouts.app')

@section('content')
<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h3 class="listTitle">CREATE NEW HIGHLIGHTS</h3>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('highlights.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">
                        <form action="{{ route('highlights.store') }}" method="post">
                            @csrf
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="title">Title</label>
                                                        <input type="text" name="title" id="title" class="form-control" placeholder="Input title" value="{{ old('title') }}">
                                                        @error('title')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="slug">Slug</label>
                                                        <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ old('slug') }}" readonly>
                                                        @error('slug')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="author">Author</label>
                                                        <input type="text" name="author" id="author" class="form-control" placeholder="Input Author" value="{{ old('author') }}">
                                                        @error('author')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="category">Category</label>
                                                        <select name="category" id="category" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Profile" {{ old('category') == 'Profile' ? 'selected' : '' }}>Profile</option>
                                                            <option value="question" {{ old('category') == 'question' ? 'selected' : '' }}>Question</option>
                                                        </select>
                                                        @error('category')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="status">Status</label>
                                                        <select name="status" id="status" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Publish" {{ old('status') == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                            <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                                        </select>
                                                        @error('status')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="content">Content</label>
                                                <textarea name="content" id="summernote" class="summernote" cols="30" rows="10">{{ old('content') }}</textarea>
                                                @error('content')
                                                    <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pb-5 pt-3">
                                <button type="submit" class="btn btn-primary">Create</button>
                                <a href="{{ route('highlights.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
