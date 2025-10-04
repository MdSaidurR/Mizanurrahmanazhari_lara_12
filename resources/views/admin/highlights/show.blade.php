@extends('admin.layouts.app')

@section('content')
 
<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Highlights Details</h1>
							</div>
							<div class="col-sm-6 text-right">
                            <a href="{{ route('highlights.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">

					<!-- Default box -->
					<div class="container-fluid">
					
	
                        <div class="topTitle mb-20">
                        {{$high->title}}
                        </div>

						 <div class="newsDescription">
                         {!! $high->content !!}
                         </div>
                        
					</div>
					<!-- /.card -->
				</section>
				
@endsection

@section('customJs')
 


@endsection

