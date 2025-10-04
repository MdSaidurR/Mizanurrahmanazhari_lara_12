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
        <form action="{{ route('photos.update', $photo->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$photo->id}} />
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-3 ">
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

                            @if(!empty($photo->image))
                            <div>
                                <img width="100" src="{{ asset('uploads/gallery2/'.$photo->image)}}" alt="">
                            </div>
                            @endif

                        </div>

                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="caption">Image Caption</label>
                                <input type="text" name="caption" id="caption"
                                    class="form-control @error('caption') is-invalid @enderror"
                                    value="{{ $photo->caption}}" placeholder="Enter Photo Caption">
                                <p></p>
                            </div>

                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category">Image Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="..">Select</option>
                                    <option {{($photo->category == "Slider") ? 'selected': ''}} value="Slider">
                                        Slider</option>
                                    <option {{($photo->category == "Conference") ? 'selected': ''}} value="Conference">
                                        Conference</option>
                                    <option {{($photo->category == "Travel") ? 'selected': ''}} value="Travel">
                                        Travel</option>
                                    <option {{($photo->category == "Convocation") ? 'selected': ''}}
                                        value="Convocation">Convocation</option>
                                    <option {{($photo->category == "Meetup") ? 'selected': ''}} value="Meetup">
                                        Meetup</option>
                                    <option {{($photo->category == "Events") ? 'selected': ''}} value="Events">
                                        Events</option>
                                    <option {{($photo->category == "Headshots") ? 'selected': ''}} value="Headshots">
                                        Headshots</option>
                                    <option {{($photo->category == "More") ? 'selected': ''}} value="More">More
                                    </option>
                                    <option {{($photo->category == "Momento") ? 'selected': ''}} value="Momento">Momento
                                    </option>

                                </select>
                                <p></p>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="position">Position</label>
                                        <select name="position" id="position" class="form-control">
                                            <option value="..">Select Category First</option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>Choose status</option>
                                    <option value="Publish"
                                        {{ old('status') == 'Publish' || (isset($photo) && $photo->status == 'Publish') ? 'selected' : '' }}>
                                        Publish</option>
                                    <option value="Draft"
                                        {{ old('status') == 'Draft' || (isset($photo) && $photo->status == 'Draft') ? 'selected' : '' }}>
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
    // Function to populate the Position dropdown
    function updatePositionDropdown(category, selectedPosition) {
        const positionSelect = document.getElementById('position');
        positionSelect.innerHTML = '';
        const defaultOption = document.createElement('option');
        defaultOption.value = '..';
        defaultOption.textContent = 'Select Position';
        positionSelect.appendChild(defaultOption);
        if (category && subcategories[category]) {
            const positions = subcategories[category];
            positions.forEach(function(position) {
                const option = document.createElement('option');
                option.value = position;
                option.textContent = position;
                if (position === selectedPosition) {
                    option.selected = true;
                }
                positionSelect.appendChild(option);
            });
        }
    }
    document.getElementById('category').addEventListener('change', function() {
        const category = this.value;
        const selectedPosition = '{{ $photo->position }}';
        updatePositionDropdown(category, selectedPosition);
    });
    window.addEventListener('DOMContentLoaded', function() {
        const selectedCategory = document.getElementById('category').value;
        const selectedPosition = '{{ $photo->position }}';
        updatePositionDropdown(selectedCategory, selectedPosition);
    });
</script>
@endsection
