@extends('admin.layout.master')
 
@section('content')

    <div class="card-block">
        @if ($message = Session::get('success'))
            <div class="alert alert-success" style="margin-top: 2%" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <p style="color:#fff">{{ $message }}</p>
            </div>
        @endif
        <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
            <thead>
            <tr>
                <th class="text-center">SL.</th>
                <th class="text-center">Lead Details</th>
                <th class="text-center">Name</th>
                <th class="text-center">Phone</th>
                <th class="text-center">email</th>
                <th class="text-center">Assigned User</th>

                <th class="text-center">Created At</th>
                <th class="text-center">Status</th>

            </tr>
            </thead>
            <tbody>
            @foreach($students as $i=>$row)

                <tr>
                    <td style="font-size:12px">
                        {{ ++$i }}
                    </td>


                    <td><a href="/crm/lead-details/{{ $row->slug }}">{{ $row->slug }}</a></td>
                    <td>{{ $row->first_name }}</td>
                    <td>{{ $row->phone }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->source_id }}</td>
                    <td>{{ $row->created_at }}</td>
                    <td>{{ $row->status_id }}</td>







                </tr>
            @endforeach
            </tbody>
        </table>
    </div>


@endsection
