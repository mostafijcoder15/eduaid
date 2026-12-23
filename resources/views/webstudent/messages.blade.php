<style>
.text-red{
    color: #eb2227;
}
</style>
<section class="task-list current">
    <div class="row">
    	<div class="col-md-12">
            <div class="about-tab">
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist" style="box-shadow: none; margin: 0px;">
                        <a class="nav-item nav-link active" id="nav-mission-tab" data-toggle="tab" href="#nav-mission" role="tab" aria-controls="nav-mission" aria-selected="true">Messages</a>
                        <a class="nav-item nav-link" id="nav-values-tab" data-toggle="tab" href="#nav-values" role="tab" aria-controls="nav-values" aria-selected="false">Create New</a>
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade active show" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                        <div class="about-tab-box">
                            <div class="bd-accordion">
                                <div id="accordion">
                                    @if(count($messages)>0)
                                        @foreach ($messages as $row)
                                        <div class="card">
                                            <div class="card-header">
                                              <h5 class="mb-0">
                                                <a class="btn btn-link collapsed" href="{{url('/web-profile/inbox/conversation')}}/{{$row->id}}">
                                                  {{$row->subject}}
                                                </a>
                                              </h5>
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                    <span class="text-red">No Messages Found!</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="nav-values" role="tabpanel" aria-labelledby="nav-values-tab">
                        <div class="about-tab-box">
                            <div class="row">
                                <div class="col-12">
                                    <div class="question-form-area" style="padding: 15px 0 38px;">
                                        {!!Form::open(array('route'=>'web-student-conversation-store','id'=>'cf','method'=>'POST'))!!}
                                            <div class="row">
                                                <div class="col-lg-12 col-sm-12 col-12">
                                                    <div class="cf-box">
                                                        <input type="text" placeholder="Subject" id="subject" name="subject" required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-sm-12 col-12">
                                                    <div class="cf-box">
                                                        <textarea class="contact-textarea" placeholder="Message" id="message" name="message"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-sm-12 col-12">
                                                    <div class="cf-box">
                                                        <button id="submit" class="cont-submit btn-contact" name="submit">SEND MESSAGE</button>
                                                    </div>
                                                </div>
                                            </div>
                                        {!!Form::close()!!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    	</div>
    </div>
</section>
<script type="text/javascript">

</script>

