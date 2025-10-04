@extends('admin.layouts.app')

@section('content')
 
<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Video Details</h1>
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
						<div class="container">
						
					 <iframe class="responsive-iframe" src="{{$video->link}}" title="YouTube video player" 
						frameborder="0" allow="accelerometer; autoplay; 
						clipboard-write; encrypted-media; gyroscope; picture-in-picture;
						 web-share" allowfullscreen></iframe>

						</div>
						
						<div>
					@if(!empty($video->image))
                       <div>
                          <img class="img-fluid" src="{{ asset('uploads/news-img/'.$video->image)}}" alt="" >
                       </div>
                     @endif
					</div>
                        <div class="topTitle mb-20">
                       Video Title: {{$video->title}}
                        </div>

						<div class="topTitle mb-20">
                       Category : {{$video->category}}
                        </div>

						 <div class="newsDescription">
                        Short Description: {!! $video->description !!}
                         </div>
                        
					</div>
					<!-- /.card -->
				</section><br>
				
@endsection

@section('customJs')
 


@endsection

