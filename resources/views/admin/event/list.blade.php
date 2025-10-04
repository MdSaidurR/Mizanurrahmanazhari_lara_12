@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">EVENT SCHEDULE LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('events.create')}}" class="btn btn-primary">ADD NEW SCHEDULE</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
       @endif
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
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Vanue</th>
                            <th>Category</th>
                            <th>Event Date</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($events->isNotEmpty())
                        @foreach($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td><img src="{{ asset('/uploads/eventschedule/' . $event->image) }}" class="img-fluid" alt=""
                                    width="30"></td>
                            <td>{{ $event->title }}</td>
                            <td>{{ $event->vanue }}</td>
                            <td>{{ $event->event_cate }}</td>
                            <td>{{ $event->event_date }}</td>
                            <td>{{ $event->creator->name }}</td>
                            <td>{{ $event->editor?->name?? 'N/A' }}</td>
                            <td>
                                @if( $event->status == 'Publish')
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
                                <a href="{{ route('events.show',$event->id)}}" title='View Details'
                                    data-toggle='tooltip'><span class='fa fa-eye'></span></a>

                                <a href="{{ route('events.edit',$event->id)}}" title='Update Record'
                                    data-toggle='tooltip'><span class='fa fa-edit'></span></a>

                                <a href="#" onClick="changeStatusToDraft({{ $event->id }})" class="text-danger w-4 h-4 mr-1">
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
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection

@section('customJs')

<script>
    function changeStatusToDraft(id) {
        var url = '{{ route("events.updateStatus", "ID") }}';
        var newUrl = url.replace("ID", id);
        if (confirm("Are you sure you want to delete the post?")) {
            $.ajax({
                url: newUrl,
                type: 'PATCH',
                data: {
                    status: 'Draft'
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        alert(response.message);
                        setTimeout(function() {
                            window.location.href = "{{ route('events.index') }}";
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

