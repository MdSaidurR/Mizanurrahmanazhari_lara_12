@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Blog Details</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('blog.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">

    <!-- Default box -->
    <div class="container-fluid">

        <div>
            @if(!empty($blog->image))
            <div>
                <img class="img-fluid" src="{{ asset('main/public/uploads/blogImg/'.$blog->image)}}" alt="">
            </div>
            @endif
        </div>
        <div class="topTitle mb-20">
            {{$blog->title}}
        </div>

        <div class="topTitle mb-20">
            {{$blog->subtitle}}
        </div>

        <div class="topTitle mb-20">
            {{$blog->category}}
        </div>


        <div class="newsDescription">
            {!! $blog->content !!}
        </div>

    </div>
    <!-- /.card -->
</section>

@endsection
