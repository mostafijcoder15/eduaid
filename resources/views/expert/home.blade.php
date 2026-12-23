@extends('expert.layout.master')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" style="padding-left: 15px; margin-top: 15px;">
                            <h5 class="card-header-text notice-head">Questions</h5>
                            <hr>
                            <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap">
                              <thead>
                                 <tr>
                                    <th class="text-center">SL.</th>
                                    <th class="text-center">Question</th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Call Back</th>
                                    <th class="text-center">File</th>
                                    <th class="text-center">Customer name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 @foreach($questions as $i=>$row)
                                    <tr>
                                      <td class="text-center">
                                        {{ ++$i }}
                                      </td>
                                      <td class="text-center">
                                        {{ $row->question }}
                                      </td>
                                      <td class="text-center">
                                        {{ $row->category_data->name }}
                                      </td>
                                      <td class="text-center">
                                        @if($row->callback == 0)
                                          <span class="label label-danger">No</span>
                                        @else
                                          <span class="label label-success">Yes</span>
                                        @endif
                                      </td>
                                      <td class="text-center">
                                        @if($row->file == null)
                                          <span class="label label-danger">None</span>
                                        @else
                                          <a href="{{ asset('/user_question_files') }}/{{$row->file}}" target="_blank">Attach file</a>
                                        @endif
                                      </td>

                                      <td class="text-center">
                                          {{$row->user->name}}
                                      </td>

                                      <td class="text-center">
                                        @if($row->answer == null)
                                          <span class="label label-danger">Not Answered</span>
                                        @else
                                          <span class="label label-success">Answered</span>
                                        @endif
                                      </td>

                                      <td class="text-center">
                                        <a class="btn btn-info waves-effect waves-light" style="font-size: 10px" href="{{ route('question-edit', $row->id) }}">Answer</a>
                                      </td>

                                    </tr>
                                 @endforeach
                              </tbody>
                           </table>
                        </div>
                    </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
