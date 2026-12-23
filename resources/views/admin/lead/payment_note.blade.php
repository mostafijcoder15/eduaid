 <table class="table table-bordered"> 
    <thead style="background: #ddd;">
        <tr>
            <th width="5%">Sl</th>
            <th>Note</th>
            <th>Created By</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody style="background: #f9f5f5;">
    	@foreach($notes as $key => $row)
        <tr>
            <td width="5%">{{ ++$key }}</td>
            <td>{{ $row->note }}</td>
            <td>{{ $row->user->name ?? '' }}</td>
            <td>{{ date('d-M-Y', strtotime($row->created_at)) }}</td>
        </tr>
        @endforeach
    </tbody>
</table> 