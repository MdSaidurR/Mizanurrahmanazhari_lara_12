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
        <form action="" method="post" id="photoForm" name="photoForm">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="hidden" id="image_id" name="image_id" value="">
                                <label for="image">Image</label>
                                <div id="image" class="dropzone dz-clickable">
                                    <div class="dz-message needsclick">
                                        <br>Drop files here or click to upload.<br><br>

                                    </div>

                                </div>
                                <p></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="caption">Image Caption</label>
                                        <input type="text" name="caption" id="caption" class="form-control"
                                            placeholder="Enter Photo Caption">
                                        <p></p>
                                    </div>

                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category">Image Category</label>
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

                                        </select>
                                        <p></p>
                                    </div>

                                </div>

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
    $("#photoForm").submit(function(event) {
        event.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled', true);
        $.ajax({
            url: '{{ route("photos.store")}}',
            type: 'post',
            data: element.serializeArray(),
            dataType: 'json',
            success: function(response) {
                $("button[type=submit]").prop('disabled', false);
                if (response["status"] == true) {
                    window.location.href = "{{ route('photos.index')}}";
                    $("#caption").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");
                } else {
                    var errors = response['errors'];
                    if (errors['caption']) {
                        $("#caption").addClass('is-invalid')
                            .siblings('p')
                            .addClass('invalid-feedback').html(errors['caption']);
                    } else {
                        $("#caption").removeClass('is-invalid')
                            .siblings('p')
                            .removeClass('invalid-feedback').html("");
                    }
                }
            },
            error: function(jqXHR, exception) {
                console.log("Something went wrong")
            }
        });
    });
    // drop zone area
    Dropzone.autoDiscover = false;
    const dropzone = $("#image").dropzone({
        init: function() {
            this.on('addedfile', function(file) {
                if (this.files.length > 1) {
                    this.removeFile(this.files[0]);
                }
            });
        },
        url: "{{ route('temp-images.create') }}",
        maxFiles: 1,
        paramName: 'image',
        addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/jpg,image/png,image/gif",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(file, response) {
            $("#image_id").val(response.image_id);
            //console.log(response)
        }
    });
    const subcategories = {
        Slider: ['Carousel'],
        Conference: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Travel: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Convocation: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Meetup: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Events: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
        Headshots: ['Headshots'],
        More: ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'],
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