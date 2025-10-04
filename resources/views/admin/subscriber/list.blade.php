@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">SUBSCRIBERS LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('subscriber.notice')}}" class="btn btn-primary">Send Notification</a>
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
                        <button type="button" onClick="window.location.href='{{ route('subscriber.list') }}'"
                            class="btn btn-danger btn-sm">Reset</button>
                    </div>


                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword')}}" type="text" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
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

                            <th>Name</th>
                            <th>Email</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if($subscribers->isNotEmpty())
                        @foreach($subscribers as $subscriber)
                        <tr>
                            <td>{{ $subscriber->id }}</td>

                             <td>{{ $subscriber->name }}</td>

                            <td>{{ $subscriber->email }}</td>


                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="text-center">Records Not Found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="card-footer clearfix">
                {{ $subscribers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection
