<div class="panel-body">
    @if (\Session::has('successPayment'))
        <div class="alert alert-success">

            <h3>{!! \Session::get('successPayment') !!}</h3>
            @php
                if(Session::has('successPayment')){
                    Session::forget('successPayment');
                }
            @endphp
        </div>
    @endif
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="single-pricing @if($student->current_plan == 6){{'active'}}@endif">
                <div class="top">
                    <h2 class="name">Standard</h2>
                </div>
                <div class="price">
                    <h2 class="tag"><small>AUD</small><span>79</span></h2>
                </div>
                <div class="bottom">
                    <ul class="feature">
                        <li>1-on-1 Consultation</li>
                        <li>Obtaining Letter of Offer*</li>
                        <li>Obtaining COE*</li>
                        <li>Processing Visa application</li>
                    </ul>
                    <div class="buy">
                        @if($student->current_plan == 6)
                        <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="button" style="background: #eb2227; color: #fff;">Current Plan (Get Invoice)</a>
                        @else
                        <a class="button" href="{{ url('/web-payment-proceed/6') }}">Buy This Plan</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="single-pricing @if($student->current_plan == 8){{'active'}}@endif">
                <div class="top">
                    <h2 class="name">Standard</h2>
                </div>
                <div class="price">
                    <h2 class="tag"><small>AUD</small><span>99+</span></h2>
                </div>
                <div class="bottom">
                    <ul class="feature">
                        <li>1-on-1 Consultation with Immigration Consultant</li>
                        <li>Visa Application to Partner/Family members to join Student</li>
                        <li>Processing Visa application</li>
                        <li>Renewal of Student Visa</li>
                        <li>Application to Temp Graduate Visa (sub 485)</li>
                        <li>Overall advice on all relevant visa matters</li>
                    </ul>
                    <div class="buy">
                        @if($student->current_plan == 8)
                        <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="button" style="background: #eb2227; color: #fff;">Current Plan (Get Invoice)</a>
                        @else
                        <a class="button" href="{{ url('/web-payment-proceed/8') }}">Buy This Plan</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        setTimeout(function () {
            migration_package();
        },1000);
    });
    function migration_package() {
        var max = 0;
        $('.single-pricing .feature').each(function(){
            var curr = parseInt($(this).css('height'));
            if(curr > max){
                max = curr;
            }
        });
        $('.single-pricing .feature').css('height',max);
    }
</script>