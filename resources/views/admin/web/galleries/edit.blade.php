@extends('admin.layout.master')
  @push('styles')
  <style type="text/css" media="screen">
     #advanced-table_wrapper{
        margin-top: 2%;
     }
     .alert alert-success p{
        color:#fff;
     }
     .switchery-small small{
          background-color: rgb(255, 255, 255) !important;
     }   
     .cus {
        position: absolute;
        right: 20px;
     }
     
  </style>
  @endpush
@section('content')

<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>Revinr WEB</h4>
            {{-- -- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
               <li class="breadcrumb-item">
                  <a href="{{ url('/home') }}">
                     <i class="icofont icofont-home"></i>
                  </a>
               </li>
               <li class="breadcrumb-item">
                  <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
               </li>
            </ol> --}}
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-12">
         <div class="card">
            <div class="row">
                <div class="col-md-6">
                    
                </div>
            </div>
            <div class="card-block breadcrumb-icon-block">
               <ul id="breadcrumb-triangle">
                  <li>
                     <a href="{{ url('/home') }}">
                        <span class="icofont icofont-home"> </span>
                     </a>
                  </li>
                  
                  <li>
                     <a href="{{ route('web-galleries') }}">
                        <span class="icofont icofont-double-right"> </span> 
                       Gallery
                     </a>
                  </li>
                  <li>
                     <a href="#">
                        <span class="icofont icofont-double-right"> </span> 
                        {{ $gallery->title }}
                     </a>
                  </li>
               </ul>
               
            </div>
         </div>
      </div>
   </div>
  <div class="card" style="padding: 20px;">
    <h5>{{ $gallery->title }}</h5>
    <br/>
    <br/>
     
    <form action="{{ route('web-galleries-update',[$gallery->id]) }}" method="post">
        {{ csrf_field() }}
        <div class="row">
          <div class="col-md-12">
            {{--Select Country --}}
            <div class="row">
              <div class="col-md-6">
                 <div class="md-input-wrapper">
                    <input type="text" name="title" class="md-form-control" required="required" value="{{ $gallery->title }}">
                    <label>Title <small class="text-info">*</small></label>
                    <span class="md-line"></span>
                    </div>
              </div>
               <div class="col-md-6">
                 <div class="md-input-wrapper">
                    <input type="text" name="video_id" class="md-form-control" required="required" value="{{ $gallery->file }}">
                    <label>Youtube Video ID <small class="text-info">*</small></label>
                    <span class="md-line"></span>
                    </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                {{--Meta Kewword--}}
                <div class="md-input-wrapper">
                  <input type="text" name="description" class="md-form-control" required="required" style="height: 150px;" value="{{ $gallery->description }}">
                  <label>Description</label>
                  <span class="md-line"></span>
                </div>
              </div>
             
            </div>
          </div>

          <div class="col-md-12">
            <div class="md-input-wrapper text-right">
              <input type="reset" class="btn btn-warning md-form-control btn-md" value="Reset" style="margin-right: 10px;">
              <input type="submit" class="btn btn-success md-form-control btn-md" value="Update" >
            </div>
          </div>

        </div>
    </form>
  </div>
</div>


@push('js')

@endpush
@endsection