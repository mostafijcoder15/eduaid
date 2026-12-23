
<style type="text/css">
  .badge-info, .label-info {
    background-color: #30a096;
    font-size: 16px;
}
</style>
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
                <a class="btn btn-primary md-form-control waves-effect pull-right add_more_employment" style="color:#fff;" href="#">
                    <i class="ion-plus"></i> Employment Details
                </a>
            </div>
            
        </div>
    </div>
 

    <div class="col-md-12">
        <div class="card"> 
            <div id="employment" style="display: none"> 
            <div class="row m-b-10">
                <div class="col-md-12 m-b-5"> 

            @if(count($employment) > 0) 
                <span class="badge badge-info">Employment Details</span>
                  <hr>

                <table class="table table-bordered">
                    <thead class="table-danger">
                         <tr>
                            <th>Designation</th>
                            <th>Department</th> 
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Company</th> 
                         </tr>
                      </thead>
                      <tbody>
                       @foreach($employment as $row)
                          <tr>
                              <td>{{ $row->designation }}</td>
                              <td>{{ $row->job_category_department }}</td>
                              <td>{{ date('d/m/Y', strtotime($row->start_date))}}</td> 
                              <td>{{ date('d/m/Y', strtotime($row->end_date)) }}</td>
                              <td>{{ $row->company }}</td> 
                          </tr>
                        @endforeach
                         
                      </tbody>
                </table>
               @endif 

                <br>
            @if(!empty($spouse_employment)) 
                <span class="badge badge-info">Spouse Employment Details</span>
                <hr>

                <table class="table table-bordered">
                    <thead class="table-danger">
                         <tr>
                            <th>Designation</th>
                            <th>Department</th> 
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Company</th> 
                         </tr>
                      </thead>
                      <tbody>
                        
                          <tr>
                              <td>{{ $spouse_employment->designation }}</td>
                              <td>{{ $spouse_employment->job_category_department }}</td>
                              <td>{{ date('d/m/Y', strtotime($spouse_employment->start_date))}}</td> 
                              <td>{{ date('d/m/Y', strtotime($spouse_employment->end_date)) }}</td>
                              <td>{{ $spouse_employment->company }}</td> 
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
      $('.add_more_employment').on('click',function(e){
        e.preventDefault();
        $('#employment').toggle();
    });
</script>


 