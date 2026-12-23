<div class="row">
    <div class="col-lg-12">
        <h2 class="text-center">{{$occupation->anzseo}}: {{$occupation->title}}</h2>
    </div>           
</div>
<br/>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="about-tab">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-values-tab" data-toggle="tab" href="#nav-values" role="tab" aria-controls="nav-values" aria-selected="false">Details</a>
                    <a class="nav-item nav-link" id="nav-mission-tab" data-toggle="tab" href="#nav-mission" role="tab" aria-controls="nav-mission" aria-selected="true">Visa Option</a>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade active show" id="nav-values" role="tabpanel" aria-labelledby="nav-values-tab">
                    <div class="about-tab-box">
                        {!! $occupation->details !!}
                        <br>
                        <center>
                            <span class="btn btn-style-4 btn-lg margin_auto" id="know_more" style="cursor: pointer;">Need to know more</span>
                        </center>
                        <div class="row" id="know_more_div" style="display: none;">
                            <div class="col-lg-12 col-md-12">
                                <div class="question-form-area">
                                    <div class="cf-msg"></div>
                                    {!!Form::open(array('route'=>'occupation-more-details','id'=>'cf','method'=>'POST'))!!}
                                      <div class="row">
                                          <div class="col-lg-12 col-sm-12 col-xs-12">
                                              <div class="cf-box">
                                                  <input type="text" placeholder="Name" id="name" name="name" required="">
                                              </div>
                                              <div class="cf-box">
                                                  <input type="text" placeholder="Email" id="email" name="email" required="">       
                                              </div>
                                              <div class="cf-box">
                                                   <input type="text" placeholder="Mobile Number" id="mobile" name="mobile" required="">
                                              </div>
                                              <input type="hidden" name="occupation" value="{{$occupation->id}}">
                                          </div>
                                          <div class="col-lg-12 col-sm-12 col-xs-12">
                                              <div class="cf-box">
                                                  <button id="submit" class="btn btn-style-3" name="submit" style="cursor: pointer;">Subscribe</button>
                                              </div>
                                          </div>
                                      </div>
                                  {!!Form::close()!!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                    <div class="about-tab-box">
                        @if($occupation->notice !=='') <p>{!! $occupation->notice !!}</p> @endif
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th scope="col"></th>
                              @foreach($states as $col)
                              <th scope="col">{{$col->name}}</th>
                              @endforeach
                            </tr>
                          </thead>
                          <tbody>
                            @php
                              $count = 0;
                            @endphp

                            @foreach($visa_list as $row)
                                @php
                                    $check = 0;
                                    foreach($states as $test){
                                        if($state_occupation->check_state($row->id,$occupation->id,$test->id) == true){
                                            $check = 1;
                                        }
                                    }
                                @endphp

                                @if($check == 1)
                                    @php
                                        $count = $count+1;
                                    @endphp
                                <tr>
                                  <th scope="row">{{$row->name}}</th>
                                  @foreach($states as $col)
                                  <td class="text-center">
                                    @if($state_occupation->check_state($row->id,$occupation->id,$col->id) == true)
                                    <i class="fa fa-check"></i>
                                    @else
                                    <i class="fa fa-times"></i>
                                    @endif
                                  </td>
                                  @endforeach
                                </tr>
                                @endif
                            @endforeach
                        </table>
                        @if($count == 0)
                          <p>Currently this <b>occupation</b> is not available in any <b>state</b> or <b>territory</b>.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>   
</div>
<script type="text/javascript">
$('#know_more').on('click', function(){
    $('#know_more_div').show('slow');
});
</script>