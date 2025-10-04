@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>UPLOAD IMAGES</h1>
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
        <form action="{{ route('photos.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="mb-3">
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
                        </div>

                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="caption">Image Caption <span class="tf-color-1">*</span></label>
                                <input type="text" name="caption" id="caption"
                                    class="form-control @error('caption') is-invalid @enderror"
                                    placeholder="Enter Photo Caption">
                                @error('caption')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category">Image Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category" class="form-control">
                                    <option value="..">Select</option>
                                    <option value="Slider">Slider</option>
                                    <option value="Conference">Conference</option>
                                    <option value="Travel">Travel</option>
                                    <option value="Convocation">Convocation</option>
                                    <option value="Meetup">Meetup</option>
                                    <option value="Events">Events</option>
                                    <option value="Headshots">Headshots</option>
                                    <option value="More">More</option>
                                    <option value="Momento">Momento</option>

                                </select>
                                <p></p>
                            </div>

                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="position">Position <span class="tf-color-1">*</span></label>
                                <select name="position" id="position" class="form-control">
                                    <option value="..">Select Category First</option>
                                </select>
                            </div>

                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="Publish" {{ old('status') == 'Publish' ? 'selected' : '' }}>Publish
                                    </option>
                                    <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft
                                    </option>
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
                <a href="{{ route('photos.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')

<script>
    const subcategories = {
        Slider: ['Carousel'],
        Conference: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Travel: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Convocation: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Meetup: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Events: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Headshots: ['Headshots'],
        More: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Momento: ['Japan', 'Southkorea', 'Malaysia', 'USA'],
    };
    document.getElementById('category').addEventListener('change', function() {
        const category = this.value;
        const subcategorySelect = document.getElementById('position');
        subcategorySelect.innerHTML = '';
        if (category && subcategories[category]) {
            const options = subcategories[category];
            options.forEach(function(position) {
                const option = document.createElement('option');
                option.value = position;
                option.textContent = position;
                subcategorySelect.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = '..';
            option.textContent = 'Select Subcategory';
            subcategorySelect.appendChild(option);
        }
    });
</script>
@endsection
