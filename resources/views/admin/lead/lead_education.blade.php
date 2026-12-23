<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s13 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-success sk waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d13" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
                <a href="#!" class="btn btn-danger waves-effect dk" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
 
 
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-primary md-form-control waves-effect pull-right add_more_academic" style="color:#fff;" href="#">
                    <i class="ion-plus"></i> Academic Details
                </a>
            </div>
            
        </div>
    </div>
 

    <div class="col-md-12">
        <div class="card"> 
            <div id="academic" style="display: none"> 
            <div class="row m-b-10">
                <div class="col-md-12 m-b-5"> 

            @if(!empty($academicDetails)) 
                <span class="badge badge-info">Academic Details</span>
                  <hr>

                <table class="table table-bordered">
                    <thead class="table-danger">
                         <tr>
                            <th>Subject</th>
                            <th>Education Name</th>
                            <th>University</th>
                            <th>Education Level</th>
                            <th>Result</th>
                            <th>Passing Year</th> 
                         </tr>
                      </thead>
                      <tbody>

                        @foreach($academicDetails as $row)
                        
                          <tr>
                              <td>{{ $row->subject }}</td>
                              <td>{{ $row->edu_name }}</td>
                              <td>{{ $row->university ? $row->university->name :''}}</td>
                              <td>
                                 @if($row->level_id==1)  
                                   <span>Diploma or Trade</span> 
                                 @endif
                                 @if($row->level_id==2)  
                                   <span>level_id least A Bachelor Degree</span> 
                                 @endif
                                 @if($row->level_id==3)  
                                   <span>level_id</span> 
                                 @endif
                                 @if($row->level_id==4)  
                                   <span>Masters</span> 
                                 @endif

                              </td>
                              <td>{{ $row->result }}</td>
                              <td>{{ $row->paasing_year }}</td>
                               
                          </tr>
                          @endforeach
                         
                      </tbody>
                </table>
               @endif 

                <br>
            @if(!empty($spouse_academic_details)) 
                <span class="badge badge-info">Spouse Academic Details</span>
                  <hr>

                <table class="table table-bordered">
                    <thead class="table-danger">
                         <tr>
                            <th>Subject</th>
                            <th>Education Name</th>
                            <th>University</th>
                            <th>Education Level</th>
                            <th>Result</th>
                            <th>Passing Year</th> 
                         </tr>
                      </thead>
                      <tbody>
                        
                          <tr>
                              <td>{{ $spouse_academic_details->subject }}</td>
                              <td>{{ $spouse_academic_details->edu_name }}</td>
                              <td>{{ $spouse_academic_details->university ? $spouse_academic_details->university->name :''}}</td>
                              <td>
                                 @if($spouse_academic_details->level_id==1)  
                                   <span>Diploma or Trade</span> 
                                 @endif
                                 @if($spouse_academic_details->level_id==2)  
                                   <span>level_id least A Bachelor Degree</span> 
                                 @endif
                                 @if($spouse_academic_details->level_id==3)  
                                   <span>level_id</span> 
                                 @endif
                                 @if($spouse_academic_details->level_id==4)  
                                   <span>Masters</span> 
                                 @endif

                              </td>
                              <td>{{ $spouse_academic_details->result }}</td>
                              <td>{{ $spouse_academic_details->paasing_year }}</td>
                               
                          </tr>
                         
                      </tbody>
                </table>
            @endif
                </div>
               </div>  
            </div> 
        </div>
    </div>
{{-- @endif --}}


<script type="text/javascript">
      $('.add_more_academic').on('click',function(e){
        e.preventDefault();
        $('#academic').toggle();
    });
</script>


 