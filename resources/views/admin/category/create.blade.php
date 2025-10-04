@extends('admin.layouts.app')

@section('content')
<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Create Category</h1>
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
					<!-- Default box -->
					<div class="container-fluid">
                     <form action="{{route('categories.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" name="name" id="name" class="form-control  @error('name') is-invalid @enderror" value="{{old('name')}}" placeholder="Name">
                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
										</div>

									</div>
									<div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="categorySlug">Category Slug <span class="tf-color-1">*</span></label>
                                            <input type="text" readonly name="categorySlug" id="categorySlug"
                                                class="form-control @error('categorySlug') is-invalid @enderror" value="{{old('categorySlug')}}"
                                                placeholder="category Slug">
                                            @error('categorySlug')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>

									</div>

                                <div class="col-md-6">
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

                                </div>


                                    <div class="col-md-6">
										<div class="mb-3">
                                            <label for="status">Status <span class="tf-color-1">*</span></label>
                                            <select name="status" id="status"
                                                class="form-control @error('status') is-invalid @enderror">
                                                <option value="..">Select</option>
                                                <option value="Publish" {{ old('status') == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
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
							<button type="submit" class="btn btn-primary">Create</button>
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

            .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")

            .replace(/\s+/g, "-")

            .replace(/^-+/, "")

            .replace(/-+$/, "")

            .toLowerCase();
    }
    </script>
    @endsection
