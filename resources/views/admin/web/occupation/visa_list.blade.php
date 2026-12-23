@foreach($list as $i => $row)
    <div class="form-group row">
        <div class="col-md-2">
            <label for="chkcustom" class="form-control-label">{{$row['state']}}</label>
            <input type="hidden" name="state_id[]" value="{{$row['state_id']}}">
        </div>
        <div class="col-md-10">
            @foreach($row['visa_list'] as $j => $visalist)
                <h6>{{$visalist['parent']}}</h6>
                @foreach($visalist['childs'] as $k => $child)
                    <label class="custom-control custom-checkbox">
                        <input type="checkbox" name="visatype_id_{{$i}}[]" class="custom-control-input" value="{{$child->id}}">
                        <span class="custom-control-indicator"></span>
                        <span class="custom-control-description">{{$child->name}}</span>
                    </label>
                    <br>
                @endforeach
                <br>
            @endforeach
        </div>
    </div>

@endforeach

