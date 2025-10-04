@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">VIDEO LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('videos.create')}}" class="btn btn-primary">ADD VIDEO</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <div class="card">
            <form action="" method="get">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onClick="window.location.href='{{ route("videos.index")}}'"
                            class="btn btn-danger btn-sm">Reset</button>
                    </div>
                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword')}}" type="text" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default form-control">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-body table-responsive p-0">
                @if(Session::has('status'))
                <div class="alert alert-dismissible fade show bg-primary" role="alert">
                    {{Session::get('status')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                @endif
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Created By</th>
                            <th>Edited By</th>
                            <th>Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($videos->isNotEmpty())
                        @foreach($videos as $video)
                        <tr>
                            <td>{{ $video->id }}</td>
                             <td><img src="{{ asset('/uploads/videoImg/' . $video->image) }}" class="img-fluid" alt="" width="50"></td>
                            <td>{{ $video->title }}</td>
                            <td>{{ $video->author }}</td>

                            <td>
                                @if($video->categories)
                                <!-- Check if category exists -->
                                {{ $video->categories->name }}
                                @else
                                Category not found
                                @endif
                            </td>
                            <td>{{ $video->creator->name }}</td>
                            <td>{{ $video->editor?->name?? 'N/A' }}</td>

                            <td>
                                @if( $video->status == 1)
                                <svg class="text-success-500 h-6 w-6 text-success" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0
                                                 11-18 0 9 9 0 0118 0z"></path>
                                </svg>

                                @else
                                <svg class="text-danger h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('videos.show',$video->id)}}" title='View Details'
                                    data-toggle='tooltip'><span class='fa fa-eye'></span></a>

                                <a href="{{ route('videos.edit',$video->id)}}" title='Update Record'
                                    data-toggle='tooltip'><span class='fa fa-edit'></span></a>

                                <a href="#" onClick="deleteVideo({{ $video->id }})" class="text-danger w-4 h-4 mr-1">
                                    <span class="fa fa-trash"></span>
                                </a>

                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="5"> Records Not Found</td>
                        </tr>
                        @endif

                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $videos->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection

@section('customJs')

<script>
    function deleteVideo(id) {
        var url = '{{ route("videos.delete", "ID") }}';
        var newUrl = url.replace("ID", id);
        if (confirm("Are you sure you want to delete")) {
            $.ajax({
                url: newUrl,
                type: 'DELETE',
                data: {},
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        alert(response
                            .message);
                        setTimeout(function() {
                            window.location.href = "{{ route('videos.index') }}";
                        }, 1000);
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert("There was an error processing the request.");
                }
            });
        }
    }
</script>

@endsection
