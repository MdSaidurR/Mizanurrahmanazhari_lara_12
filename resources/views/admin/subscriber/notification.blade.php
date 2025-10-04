@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle"> Send Notification to Subscriber</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('subscriber.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">

       @if(Session::has('status'))
        <div class="alert alert-dismissible fade show bg-primary" role="alert">
            {{Session::get('status')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

    <form action="{{ route('notification.email') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-body">
            <div class="row">

                <!-- Subject Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="subject">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" id="subject"
                            class="form-control @error('subject') is-invalid @enderror"
                            placeholder="Enter subject" value="{{ old('subject') }}">
                        @error('subject')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Email Body -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="email_body">Message <span class="text-danger">*</span></label>
                        <textarea name="email_body" id="summernote"
                            class="summernote form-control @error('email_body') is-invalid @enderror"
                            rows="10">{{ old('email_body') }}</textarea>
                        @error('email_body')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="py-4">
        <button type="submit" class="btn btn-primary">Send</button>
        <a href="{{ route('subscriber.list') }}" class="btn btn-outline-dark ms-3">Cancel</a>
    </div>
</form>
    </div>
    <!-- /.card -->
</section>
@endsection
