@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h3 class="listTitle">EDIT VIDEO</h3>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('videos.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">
                     <form action="" method="post" id="videoForm" name="videoForm">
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
    
                                        </div>

                                        @if(!empty($video->image))
                                         <div>
                                            <img width="100" src="{{ asset('uploads/video/'.$video->image)}}" alt="" >
                                         </div>
                                        @endif

                                    </div>

                                   <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="topic">Video Topic</label>
                                            <input type="text" name="topic" id="topic" class="form-control" value="{{ $video->topic}}" placeholder="Enter Video Topic">
                                            <p></p>
                                        </div>  
                                      </div>

                                      <div class="col-md-12">
                                      <div class="mb-3">
                                            <label for="category">Category</label>
                                            <select  name="category" id="category" class="form-control" >
                                               <option value="..">Select</option>
                                               <option {{($video->category == "Khutbah") ? 'selected': ''}} value="Khutbah">Khutbah</option>
                                               <option {{($video->category == "Lecture") ? 'selected': ''}} value="Lecture">Lecture</option>
                                               <option {{($video->category == "Documentaries") ? 'selected': ''}} value="Documentaries">Documentaries</option>
                                               <option {{($video->category == "Muslim") ? 'selected': ''}} value="Muslim">Confident Muslim</option>
                                               <option {{($video->category == "Series") ? 'selected': ''}} value="Series">Series</option>

                                            </select>

                                        </div> 
                                      </div>
                                    
                                    </div>  
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="author">Author</label>
                                            <input type="text" name="author" id="author" class="form-control" value="{{ $video->author}}" placeholder="Input Author">
                                            <p></p>
                                        </div>   
                                      </div>


                                      <div class="col-md-6">
                                      <div class="mb-3">
                                            <label for="status">Status</label>
                                            <select  name="status" id="status" class="form-control" >
                                               <option value="..">Select</option>
                                                <option {{($video->status == 1) ? 'selected': ''}} value="1">Action</option>
                                                <option {{($video->status == 0) ? 'selected': ''}} value="0">Block</option>
                                            </select>

                                        </div>
                                      </div>

                                     <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="title">Video Title</label>
                                            <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="{{ $video->title}}">
                                            <p></p>
                                        </div>
                                       
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="link">Video Link</label>
                                            <input type="text" name="link" id="link" class="form-control" value="{{ $video->link}}" placeholder="Enter Video Link">
                                            <p></p>
                                        </div>
                                       
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="slug">Slug</label>
                                            <input type="text"  name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ $video->slug}}">
                                            <p></p>
                                        </div>
                                       
                                    </div>

                                <div class="col-md-12">
                                 <div class="mb-3">
                                   <label for="description">Short Description</label>
                                   <textarea name="description" id="summernote" class="summernote"  cols="30" rows="10">{!! $video->description !!}</textarea>
                                  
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
					<!-- /.card -->
				</section>          
    @endsection

@section('customJs')

<script>
    
    $("#videoForm").submit(function(event){
        event.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled',true);
        $.ajax({

            url:'{{ route("videos.update",$video->id)}}',
            type:'put',
            data: element.serializeArray(),
            dataType:'json',
            success:function(response){
                $("button[type=submit]").prop('disabled',false);
                if(response["status"] == true){

                   window.location.href="{{ route('videos.index')}}";

                   $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                    $("#link").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                    $("#slug").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                } else{
                    if(response['notFound'] == true){
                     window.location.href="{{ route('videos.index')}}";   
                    }
     
                var errors = response['errors'];
                if(errors['title']){
                    $("#title").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback').html(errors['title']);

                }else{
                 
                    $("#title").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                }

                if(errors['link']){
                    $("#link").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback').html(errors['link']);

                }else{
                 
                    $("#link").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                }

                if(errors['slug']){
                    $("#slug").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback').html(errors['slug']);
                }else{
                 
                 $("#slug").removeClass('is-invalid')
                 .siblings('p')
                 .removeClass('invalid-feedback').html("");

             }

                }     

            },error: function(jqXHR, exception){
                console.log("Something went wrong")
            }
        });
    });

// slug generator   

$("#title").change(function(){
    element = $(this);
    $("button[type=submit]").prop('disabled',true);
    $.ajax({

url:'{{ route("getSlug")}}',
type:'get',
data: {title: element.val()},
dataType:'json',
success:function(response){
 $("button[type=submit]").prop('disabled',false);
   if(response["status"] == true){
     $("#slug").val(response["slug"]);
   }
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
    url:  "{{ route('temp-images.create') }}",
    maxFiles: 1,
    paramName: 'image',
    addRemoveLinks: true,
    acceptedFiles: "image/jpeg,image/jpg,image/png,image/gif",
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }, success: function(file, response){
       $("#image_id").val(response.image_id);
        //console.log(response)
    }
});

</script>
@endsection