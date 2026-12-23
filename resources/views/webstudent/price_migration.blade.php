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
            <div class="single-pricing @if($student->current_plan == 2){{'active'}}@endif">
                <div class="top">
                    
                    <h2 class="name">Standard</h2>
                </div>
                <div class="price">
                    <h2 class="tag"><small>AUD</small><span>99</span></h2>
                </div>
                <div class="bottom">
                    <ul class="feature">
                        <li>All Basic plus</li>
                        <li>Advice on all possible visa pathways</li>
                        <li>An indicative processing time</li>
                        <li> 4-email communications with Immigration Lawyer</li>
                        <li>An Advice letter</li>
                    </ul>
                    <div class="buy">
                        @if($student->current_plan == 2)
                        <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="button" style="background: #eb2227; color: #fff;">Current Plan (Get Invoice)</a>
                        @else
                        <a class="button" href="{{ url('/web-payment-proceed/2') }}">Buy This Plan</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="single-pricing @if($student->current_plan == 3){{'active'}}@endif">
                <div class="top">
                    <h2 class="name">Premium</h2>
                </div>
                <div class="price">
                    <h2 class="tag"><small>AUD</small><span>199</span></h2>
                </div>
                <div class="bottom">
                    <ul class="feature">
                        <li>All Standard plus</li>
                        <li>1-on-1 consultation with Immigration Lawyer*</li>
                        <li>Unlimited email communications*</li>
                        <li>Advice on any upcoming changes on visa policy*</li>
                        <li>Advice on any change on individual circumstance*</li>
                    </ul>
                    <div class="buy">
                        @if($student->current_plan == 3)
                        <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="button" style="background: #eb2227; color: #fff;">Current Plan (Get Invoice)</a>
                        @else
                        <a class="button" href="{{ url('/web-payment-proceed/3') }}">Buy This Plan</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="single-pricing @if($student->current_plan == 4){{'active'}}@endif">
                <div class="top">
                    <h2 class="name">Platinum</h2>
                </div>
                <div class="price">
                    <h2 class="tag"><small>AUD</small><span>399+</span></h2>
                </div>
                <div class="bottom">
                    <ul class="feature">
                        <li>All Premium plus</li>
                        <li>Handling all paper works</li>
                        <li>Skills assessment, State nomination, Visa lodgement</li>
                        <li>Unlimited access for consultation*</li>
                    </ul>
                    <div class="buy">
                        @if($student->current_plan == 4)
                        <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="button" style="background: #eb2227; color: #fff;">Current Plan (Get Invoice)</a>
                        @else
                        <a class="button" href="{{ url('/web-payment-proceed/4') }}">Buy This Plan</a>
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