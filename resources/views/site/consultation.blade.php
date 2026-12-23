<div class="sdsw-free sd-sidebar-widget">
    <h2 class="title">Free Consultation</h2>
    {!!Form::open(array('route'=>'free-consultation','id'=>'consultation','method'=>'POST','enctype'=>'multipart/form-data'))!!}
        <div class="sdsw-free-input-box">
            <input type="hidden"  id="lead_url" name="lead_url" value="{{ url()->current()}}">
            <input type="text" placeholder="Your Name" name="name" required="">
        </div>
        <div class="sdsw-free-input-box">
            <input type="email" placeholder="Your Email Address" name="email" required="">
        </div>
        <div class="sdsw-free-input-box">
            <input type="text" placeholder="Your Mobile Number" name="mobile" required="">
        </div>
        <div class="sdsw-free-input-box">
            <select name="service_id" class="form-control" style="height: 40px;font-size: 13px;">
                <option disabled="" selected="">Service</option>
                <option value="4"> Business Migration</option>
                <option value="3"> Skilled Migration</option>
                option
            </select>
        </div>
        <div class="sdsw-free-input-box">
            <textarea placeholder="How can we help?" name="details" required=""></textarea>
        </div> 
        <!--<div class="sdsw-free-input-box">-->
        <!--    <p style="font-size: 14px;">Attach Resume:</p> -->
        <!--    <input type="file" name="file" style="width: 100%;">-->
        <!--</div>-->
        <div class="sdsw-free-input-box">  
            {!! NoCaptcha::display() !!} 
            <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
           @if ($errors->has('g-recaptcha-response'))
                <span class="help-block">
                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                </span>
            @endif              
        </div>
        <div class="sdsw-free-input-box">
            <input type="submit" value="send">
        </div>
    {!!Form::close()!!}
</div>

@push('js')
 {!! NoCaptcha::renderJs() !!}
 <script type="text/javascript">
      $(document).ready(function () { 
  

        $("#consultation").validate({

             ignore: ".ignore",

            rules: {
                email: {
                    required: true,
                    email: true,
                },
                name: {
                    required: true,
                },

                service_id: {
                    required: true,
                },

                mobile: {
                    required: true,
                },

                details: {
                    required: true,
                },

                hiddenRecaptcha: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            } 
 
            },
            messages: {
                email: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                name: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                service_id: {
                    required: "<span style='color:red'>Service  is required</span>",
                },

                mobile: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                }, 

                details: {
                    required: "<span style='color:red'>How can we help?  is required</span>",
                }, 

                hiddenRecaptcha: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        });

        $.validator.addMethod("phonenumber", function(value, element) {
            return this.optional(element) ||/[0-9 -()+]+$/.test(value);
        }); 
        
    });
 </script>

 @endpush