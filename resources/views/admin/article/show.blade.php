@extends('admin.layouts.app')

@section('content')
 
<section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Article Details</h1>
							</div>
							<div class="col-sm-6 text-right">
                            <a href="{{ route('pages.index') }}" class="btn btn-primary">Back</a>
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
					 @if(!empty($page->image))
                       <div>
                          <img class="img-fluid" src="{{ asset('uploads/news-img/'.$page->image)}}" alt="" >
                       </div>
                     @endif
					</div>
                        <div class="topTitle mb-20">
                        {{$page->title}}
                        </div>

						<div class="subTitle mb-20">
                        {{$page->subtitle}}
                        </div>
						 <div class="newsDescription">
                         {!! $page->content !!}
                         </div>
                        
					</div>
					<!-- /.card -->
				</section>
				
@endsection

@section('customJs')
 


@endsection

