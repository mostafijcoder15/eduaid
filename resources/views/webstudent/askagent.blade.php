
<style type="text/css">
.controls {
  display: inline-block;
}
div:not(#foo) > input[type='radio'],
div:not(#foo) > input[type='checkbox'] {
  opacity: 0;
  float: left;
  width: 1px;
}
div:not(#foo) > input[type='radio'] + label,
div:not(#foo) > input[type='checkbox'] + label {
  margin: 0 0.2em;
  clear: none;
  padding: 2px 15px;
  cursor: pointer;
  background: #f2f2f0;
  -webkit-border-radius: 3px;
  -moz-border-radius: 3px;
  border-radius: 3px;
  color: #7a7a69;
  font-weight: 700;
  text-transform: uppercase;
}

div:not(#foo) > input[type='radio']:checked + label,
div:not(#foo) > input[type='checkbox']:checked + label {
  background-image: url(radio.png);
    background: #28a745;
    color: #fff;
    font-weight: 900;
}

.control-label {
  margin-right: 10px;
  color: #000 !important;
}
.control-group {
  -webkit-border-radius: 4px;
  -moz-border-radius: 4px;
  border-radius: 4px;
  display: inline-block;
  overflow: hidden;
  width: auto;
}
input[type='radio']:checked + label.no{
    background: #eb2227 !important;
}
</style>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="row">
            <form action="{{route('askagent-procced')}}" enctype="multipart/form-data" method="post">
                {{ csrf_field() }}
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="cf-box">
                        <label for="category_select" style="color: #000;"> Category Select :</label>
                        <select name="category" id="category_select">
                            <option name="" value=""> -- Select Category --</option>
                            @foreach($categories as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="cf-box">
                        <label for="question" style="color: #000;"> Question :</label>
                        <textarea placeholder="Your Question*" id="question" name="question" required="" style="height:200px;"></textarea>
                    </div>
                </div>
                <!-- Attach file-->
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-3">
                            <p style="line-height: 2.2;">
                                File Upload :
                            </p>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-9">
                            <div class="cf-box">
                                <input type="file"  name="file">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-3">
                            <label class="control-label">Callback :</label>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-9">
                            <div class="control-group">
                                <div class="controls">
                                    <div class="cf-box">
                                        <input type="radio" name="callback" id="optionsRadios1" value="1" checked="checked">
                                        <label class="radio" for="optionsRadios1">
                                        Yes </label>
                                        <input type="radio" name="callback" id="optionsRadios2" value="0">
                                        <label class="radio no" for="optionsRadios2">
                                        No </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="cf-box">
                        <button id="submit" class="btn btn-success btn-lg float-right" name="submit">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>