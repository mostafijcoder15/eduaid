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
 
<div class="col-md-4">  
    @if($lead_service)
        <div class="card">
            <div class="card-header" style="padding: 14px">
                <h5 class="card-header-text">{{ $lead_service->service->name }}</h5>
            </div>
            <div class="card-block" style="padding: 12px">  
                {!! $lead_service->service->description !!}
            </div>
            <div class="card-footer">
                <a class="btn btn-primary btn-sm md-form-control waves-effect pull-right" style="color:#fff;" href="{{ url('crm/lead_details_by_service') }}/{{ $lead->slug }}/{{ $lead_service->service_id }}">Details</a>
            </div>
        </div> 
    @endif
</div>
 
 