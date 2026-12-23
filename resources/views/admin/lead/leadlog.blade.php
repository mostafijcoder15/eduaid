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
				<th class="text-center">Lead ID</th>
				<th class="text-center">Service</th>
				<th class="text-center">Service Status</th>

				<th class="text-center">Assigned User</th>

				<th class="text-center">Created At</th>


			</tr>
			</thead>
			<tbody>
			@foreach($leadlog as $i=>$row)

				<tr>
					<td style="font-size:12px">
						{{ ++$i }}
					</td>


		<td>{{ $row->lead_id }}</td>
					<td>{{ $row->service_id }}</td>
					<td>{{ $row->services_status }}</td>
					<td>{{ $row->assigned_user }}</td>
					<td>{{ $row->created_at }}</td>







				</tr>
			@endforeach
			</tbody>
		</table>
	</div>


@endsection
