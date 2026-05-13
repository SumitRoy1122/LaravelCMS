@extends('layouts.app')
@section('content')
<section class="section">
        <div class="container-fluid">
          <!-- ========== title-wrapper start ========== -->
          <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>{{ __('Add New') }}</h2>
                </div>
              </div>
              <!-- end col -->
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="#0">{{ __('Add New') }}</a>
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- ========== title-wrapper end ========== -->
	          <div class="row">
		            <div class="col-lg-9">
			                <div class="card-style mb-30">
			                  <div class="input-style-1">
			                    <label>Page Title</label>
			                    <input type="text" placeholder="Page Title" name="pagetitle" />
			                  </div>
			                  <!-- end input -->
			                  <div class="input-style-2">
			                    <textarea class="addContentEditor" name="pagedescription"></textarea>
			                  </div>
			                </div>
			                <div class="mb-30 float-end">
			                	<a href="{{url('metas/add-meta-fields')}}" class="actionbyajax" data-title="Add Fields For The Page">Add Meta Fields</a>
			                </div>
	              	</div>
	              	<div class="col-lg-3">
	              		<div class="card-style mb-30">
	              			<div class="select-style-1">
	              				<label>Add A Custom Template</label>
	              				<div class="select-position">
									<select name="customTemplate">
										<option value="">Select Template</option>
										@if(!empty($customes) && count($customes))
											@foreach($customes as $customTemplate)
												<option value="{{$customTemplate->getFilename()}}">{{$customTemplate->getFilename()}}</option>
											@endforeach
										@endif
									</select>
								</div>
	              			</div>
	              		</div>

	              		<div class="card-style mb-30">
	              			<div class="select-style-1">
	              				<label>Status</label>
	              				<div class="select-position">
									<select name="customTemplate">
										<option value="">Select Status</option>
										@if(!empty($status) && count($status))
											@foreach($status as $pageStatus)
												<option value="{{$pageStatus}}">{{$pageStatus}}</option>
											@endforeach
										@endif
									</select>
								</div>
	              			</div>
	              		</div>

	              		<div class="card-style mb-30">
	              			<div class="select-style-1">
	              				<label>Form</label>
	              				<div class="select-position">
									<select name="customTemplate">
										<option value="">Select Form</option>
										@if(!empty($getForm) && count($getForm))
											@foreach($getForm as $forms)
												<option value="{{$forms->id}}">{{$forms->formName}}</option>
											@endforeach
										@endif
									</select>
								</div>
	              			</div>
	              		</div>
	              	</div>
	          </div>
        </div>
        <!-- end container -->
</section>
@endsection