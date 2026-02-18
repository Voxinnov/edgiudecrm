@extends('admindashboard')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>List Leads</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">List Leads</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
      <div class="row">
  <div class="col-sm-12 col-md-12">
    <div class="card">
      <div class="row p-0 pl-3 pr-3 mt-3">
        <div class="col-sm-12 col-lg-8">
          Filter Leads :
        </div>
        
      </div>
      <div class="row p-0 pl-3 pr-3 mt-3">
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Agent</label>
            <select class="form-control" name="agentId" id="agentId">
              <option value="all">All</option>
              @foreach($agents as $agent)
                <option value="{{ $agent->id }}" @if(isset($selected_agent) && $agent->id == $selected_agent) selected @endif>
                  {{ $agent->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select List</label>
            <select class="form-control" name="listId" id="listId">
              <option value="all">All</option>
              @foreach($lists as $list)
                <option value="{{ $list->id }}" @if(isset($selected_list) && $list->id == $selected_list) selected @endif>
                  {{ $list->list_name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Activity</label>
            <select class="form-control" name="activityId" id="activityId">
              <option value="all">All</option>
              @foreach($activities as $activity)
                <option value="{{ $activity->id }}" @if(isset($selected_activity) && $activity->id == $selected_activity) selected @endif>
                  {{ $activity->activity_name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Lead Stage</label>
            <select class="form-control" name="stageId" id="stageId">
              <option value="all">All</option>
              @foreach($leadstages as $leadstage)
                <option value="{{ $leadstage->id }}" @if(isset($selected_stage) && $leadstage->id == $selected_stage) selected @endif>
                  {{ $leadstage->lead_stage }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Status</label>
            <select class="form-control" name="leadstatus" id="leadstatus">
              <option value="all" {{ isset($selected_status) && $selected_status === 'all' ? 'selected' : '' }}>All</option>
              <option value="Active" {{ isset($selected_status) && $selected_status === 'Active' ? 'selected' : '' }}>Active</option>
              <option value="Inactive" {{ isset($selected_status) && $selected_status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
              <option value="Lost" {{ isset($selected_status) && $selected_status === 'Lost' ? 'selected' : '' }}>Lost</option>
          </select>

          </div>
        </div>
        <!-- <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label for="search_date">Scheduled Date</label>
            <div class="input-group date" id="search_date" data-target-input="nearest">
            <input type="text" name="sdate" placeholder="dd/mm/yy" id="shdate" value="{{isset($search_date)?$search_date:''}}" class="form-control datetimepicker-input" data-target="#shdate" autocomplete="off">
            <div class="input-group-append" data-target="#search_date" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
          </div>
        </div> -->
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label for="search_date">Scheduled Date:</label>

            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
              <input type="text" class="form-control float-right" value="{{isset($search_date)?$search_date:''}}" name="sdate" id="shdate">
            </div>
            <!-- /.input group -->
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>created Date:</label>

            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
              <input type="text" class="form-control float-right" value="{{isset($createddateRange)?$createddateRange:''}}" name="createddateRange" id="createddateRange">
            </div>
            <!-- /.input group -->
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label for="search_query">Search by Keyword</label>
            <input type="text" name="search_query" id="search_query" value="{{isset($search_query)?$search_query:''}}" class="form-control">
          </div>
        </div>
      </div>
      <div class="row p-0 pl-3 pr-3">
        <div class="col-sm-12 col-lg-6">
          
        </div>
        
        <div class="col-6 col-sm-6 col-lg-2 col-md-4 mt-2">
          <button class="form-control btn btn-danger" id="leadSearch">Search</button>
        </div>
        <div class="col-6 col-sm-6 col-lg-2 col-md-4 mt-2">
          <button class="form-control btn btn-dark" id="resetleadSearch">Reset</button>
        </div>
        <div class="col-12 col-sm-6 col-lg-2 col-md-4 mt-2">
          <div class="btn-group" style="width:100%">
            <button type="button" class="btn btn-info">Mass Action</button>
            <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown">
              <span class="sr-only">Toggle Dropdown</span>
            </button>
            <div class="dropdown-menu" role="menu">
              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-changeAgentPopup" data-placement="top" title="Change Agent">Change Agent</a>
              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-changeActivityPopup" data-placement="top" title="Change Action">Change Activity</a>
              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-changeStagePopup" data-placement="top" title="Change Lead Stage">Change Lead Stage</a>
              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-changeStatusPopup" data-placement="top" title="Change Status">Change Status</a>
              <a class="dropdown-item massDelete" href="#" title="Delete Leads">Delete Leads</a>
            </div>
          </div>
        </div>
      </div>
      <hr>
      <!-- /.card-header -->
      <div class="card-body p-0 pl-3 pr-3">
        <div class="table-responsive">
        <table class="table table-bordered table-striped custom-table" id="leadtable">
          <thead class="thead-dark">
            <tr>
              <th style="width: 10px"><input type="checkbox" class="checkall" /></th>
              <th>Lead Name</th>
              <th>Email</th>
              <th>Phone Number</th>
              <th>Suggested Course</th>
              <th>Assigned Agent</th>
              <th>Lead Stage</th>
              <th>Activity</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($leads as $lead)
              <tr>
                <td>
                <div class="d-flex">
                <i class="fas fa-chevron-down" data-toggle="collapse" href="#collapseExample{{$loop->index}}" role="button" aria-expanded="false"
                     aria-controls="collapseExample{{$loop->index}}"></i>&nbsp;<input type="checkbox" id="checkboxPrimary1" class="leadbox" lead="{{$lead->id}}" />
                  <!-- <div>
                  <span>{{($leads->currentPage() - 1) * $leads->perPage() + $loop->index + 1}}</span>
                  </div> -->
                  </div>
                </td>
                <td>{{$lead->lead_name }}</td>
                <td>{{$lead->email}}</td>
                <td>{{$lead->phone}}</td>
                <td>{{$lead->course->course_name??NULL}}</td>
                <td>
                  <button class="btn btn-warning btn-block changeAgent" style="min-width:110px" leadId="{{$lead->id}}" agent="{{$lead->agentId??''}}" data-toggle="modal" data-target="#modal-changeAgent" data-placement="top" title="Change Agent">{{$lead->user->name??'N/A'}}</button>
                </td>
                <td>
                  <!-- <label class="btn btn-dark btn-block changeLead" style="min-width:110px" >{{$lead->leadstage->lead_stage??'N/A'}}</label> -->
                  <button class="btn btn-dark btn-block changeLead" style="min-width:110px" leadId="{{$lead->id}}" leadstage_id="{{$lead->leadstage_id??''}}" data-toggle="modal" data-target="#modal-changeLead" data-placement="top" title="Change Lead Stage">{{$lead->leadstage->lead_stage??'N/A'}}</button>
                </td>
                <td>
                  <button class="btn btn-success btn-block changeActivity" style="min-width:110px" leadId="{{$lead->id}}" activity_id="{{$lead->activity_id??''}}" data-toggle="modal" data-target="#modal-changeActivity" data-placement="top" title="Change Activity">{{$lead->activity->activity_name??'N/A'}}</button>
                </td>
                <td>
                <button class="badge  {{ $lead->status == 'Active' ? 'badge-dark' : 'badge-danger' }} changestatus"  leadId="{{$lead->id}}" status="{{ $lead->status}}" data-toggle="modal" data-target="#modal-changeStatus" data-placement="top" title="Change Status">
                    {{ $lead->status }}
                </button>
                </td>
                <td>
                  <div class="d-flex">
                  <a href="/editlead/{{$lead->id}}" class="mr-2"><i class="fas fa-edit"></i></a>
                  <a type="button" class="delete-lead mr-2" data-url="{{ route('lead.deletelead', $lead->id) }}"><i class="fas fa-trash-alt"></i></a>
                  <a type="button" class="tocustomer mr-2" title="Add To Customer" data-url="{{ route('lead.changetocustomer', $lead->id) }}"><i class="fas fa-user-plus"></i></a>
                  <a href="#" id="viewFolloup" info="{{$lead}}" data-toggle="modal" data-target="#modal-viewFollowup" title="View Followup"><i class="fa fa-eye"></i></a>  
                </div>
                </td>
              </tr>
              <tr class="collapse" id="collapseExample{{$loop->index}}">
                <td colspan="11">
                <div class="table-responsive">
                    @if($lead->followUps->isNotEmpty())
                      <table class="table">
                          <thead>
                              <tr>
                                  <th>Activity</th>
                                  <th>Response</th>
                                  <th>conducted Date</th>
                                  <th>Continue Follow up?</th>
                                  <th>Next Followup date</th>
                                  <th>View</th>
                              </tr>
                          </thead>
                          <tbody>
                            
                              @foreach ($lead->followUps as $followUp)
                              <tr>
                                  <td>{{$followUp->activity->activity_name}}</td>
                                  <td>{{$followUp->response->response}}</td>
                                  <td>{{$followUp->conducted_date}}</td>
                                  <td>{{$followUp->followup}}</td>
                                  <td>{{$followUp->nextschedule_date}}</td>
                                  <td><i class="fa fa-eye"></i></td>
                              </tr>
                              @endforeach
                          </tbody>
                      </table>
                      @else
                    <p>No Followup Data</p>
                      @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        </div>
      </div>
      <div class="mt-5 ml-auto mr-4">
        <div class="">
          {{ $leads->links('pagination::bootstrap-4') }}
        </div>
      </div>
      <!-- /.card-body -->
    </div>
  </div>
</div>

</div>
</section>
</div>
<div class="modal fade" id="modal-changeAgent">
   
    <form id="changeAgentForm" method="POST" action="{{route('lead.changeagent')}}">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Agent</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Agent</label>
                        <select class="form-control" name="changeagentId" id="changeagentId">
                        <option value="">Not Assigned</option>
                          @foreach($agents as $agent)
                          <option value="{{ $agent->id }}">
                              {{ $agent->name }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="agentsave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeLead">
   
    <form id="changeLeadForm" method="POST" action="{{route('lead.changelead')}}">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Lead Stage</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Lead</label>
                        <select class="form-control" name="changeleadId" id="changeleadId">
                        <option value="">Not Assigned</option>
                          @foreach($leadstages as $lead)
                          <option value="{{ $lead->id }}">
                              {{ $lead->lead_stage }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="leadsave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeActivity">
   
    <form id="changactivityForm" method="POST" action="{{route('lead.changeactivity')}}">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Activity</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Activity</label>
                        <select class="form-control" name="changeactivityId" id="changeactivityId">
                        <option value="">Not Assigned</option>
                          @foreach($activities as $activity)
                          <option value="{{ $activity->id }}">
                              {{ $activity->activity_name }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="activitysave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeStatus">
   
    <form id="changeStatusForm" method="POST" action="{{route('lead.changestatus')}}">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Status</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Status</label>
                        <select class="form-control" name="changeStatus" id="changeStatus">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Lost">Lost</option>
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="statusSave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeAgentPopup">
   
    <form id="changeAgentPopupForm" method="POST" action="">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Agent</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="lidagent" id="lidagent"/>
                    <label>Change Agent</label>
                        <select class="form-control" name="massagentdropdown" id="massagentdropdown">
                        <option value="">Not Assigned</option>
                          @foreach($agents as $agent)
                          <option value="{{ $agent->id }}">
                              {{ $agent->name }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="massagentsave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeStagePopup">
   
    <form id="changeStageFormPopup" method="POST" action="">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Lead Stage</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadIdforstage" id="leadIdforstage"/>
                    <label>Change Lead</label>
                        <select class="form-control" name="masschangestagedropdown" id="masschangestagedropdown">
                        <option value="">Not Assigned</option>
                          @foreach($leadstages as $lead)
                          <option value="{{ $lead->id }}">
                              {{ $lead->lead_stage }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="massleadstagesave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-changeActivityPopup">
   
    <form id="changactivityPopupForm" method="POST" action="">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Activity</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Activity</label>
                        <select class="form-control" name="massactivitydropdown" id="massactivitydropdown">
                        <option value="">Not Assigned</option>
                          @foreach($activities as $activity)
                          <option value="{{ $activity->id }}">
                              {{ $activity->activity_name }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="massactivitysave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<div class="modal fade" id="modal-viewFollowup">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">View Followup</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="modal-changeStatusPopup">
   
    <form id="changactivityPopupForm" method="POST" action="">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Status</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                 <div class="col-lg-8">
                    <div class="form-group">
                      <input type="hidden" name="leadId" id="leadId"/>
                    <label>Change Status</label>
                       <select class="form-control" name="massStatusDropdown" id="massStatusDropdown">
                        <option value="Active">Active</option>
                          <option value="Inactive">Inactive</option>
                        </select>
                      </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="massstatussave btn btn-primary">Save</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<script>
$(function () {
  $('input[name="createddateRange"]').daterangepicker({
      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Clear'
      }
  });

  $('input[name="createddateRange"]').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
  });

  $('input[name="createddateRange"]').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });
  $('input[name="sdate"]').daterangepicker({
      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Clear'
      }
  });

  $('input[name="sdate"]').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
  });

  $('input[name="sdate"]').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });
  // $('#search_date').datetimepicker({
  //       format: 'L'
  //   });
  $(".checkall").click(function () {
      $(".leadbox").prop('checked', $(this).prop('checked'));
  });

  $('.massagentsave').click(function() {
    if ($('.leadbox:checked').length > 0) {
      $(".loader-div").show();
      var lidagent  = $('#massagentdropdown').val();
      var leadids = [];
      $('.leadbox').each(function(){
        var $this = $(this);
        if ($this.is(':checked')) {
          leadids.push($this.attr('lead'));
        }
      });
      $.ajax({
            url: '/changemassagent',
            method: 'POST',
            data: {
              leadids: leadids,
              lidagent: lidagent,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
      Swal.fire('Please select at least one Lead.');
    }
  });
  $('.massleadstagesave').click(function() {
    if ($('.leadbox:checked').length > 0) {
      $(".loader-div").show();
      var lidstage  = $('#masschangestagedropdown').val();
      var leadids = [];
      $('.leadbox').each(function(){
        var $this = $(this);
        if ($this.is(':checked')) {
          leadids.push($this.attr('lead'));
        }
      });
      $.ajax({
            url: '/changemasslead',
            method: 'POST',
            data: {
              leadids: leadids,
              lidstage: lidstage,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
      Swal.fire('Please select at least one Lead.');
    }
  });
  $('.massactivitysave').click(function() {
    if ($('.leadbox:checked').length > 0) {
      $(".loader-div").show();
      var activities  = $('#massactivitydropdown').val();
      var leadids = [];
      $('.leadbox').each(function(){
        var $this = $(this);
        if ($this.is(':checked')) {
          leadids.push($this.attr('lead'));
        }
      });
      $.ajax({
            url: '/changemassactivity',
            method: 'POST',
            data: {
              leadids: leadids,
              activities: activities,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
      Swal.fire('Please select at least one Lead.');
    }
  });
  $('.massstatussave ').click(function() {
    if ($('.leadbox:checked').length > 0) {
      $(".loader-div").show();
      var status  = $('#massStatusDropdown').val();
      var leadids = [];
      $('.leadbox').each(function(){
        var $this = $(this);
        if ($this.is(':checked')) {
          leadids.push($this.attr('lead'));
        }
      });
      $.ajax({
            url: '/changemassstatus',
            method: 'POST',
            data: {
              leadids: leadids,
              status: status,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
      Swal.fire('Please select at least one Lead.');
    }
  });
  $('#leadSearch').click(function(){
    $(".loader-div").show();
    var listId = $('#listId').val();
    var agentId = $('#agentId').val();
    var stageId = $('#stageId').val();
    var activityId = $('#activityId').val();
    var shdate = $('#shdate').val();
    var leadstatus = $('#leadstatus').val();
    var createddateRange = $('#createddateRange').val();

    var search_query = $('#search_query').val();
    var queryParams = [];
    if (shdate) {
        queryParams.push('shdate=' + encodeURIComponent(shdate));
    }
    if (listId && listId !== "all") {
        queryParams.push('listId=' + encodeURIComponent(listId));
    }
    if (agentId && agentId !== "all") {
        queryParams.push('agentId=' + encodeURIComponent(agentId));
    }
    if (stageId && stageId !== "all") {
        queryParams.push('stageId=' + encodeURIComponent(stageId));
    }
    if (activityId && activityId !== "all") {
        queryParams.push('activityId=' + encodeURIComponent(activityId));
    }
    if (leadstatus && leadstatus !== "all") {
        queryParams.push('leadstatus=' + encodeURIComponent(leadstatus));
    }
    if (createddateRange && createddateRange !== "all") {
        queryParams.push('createddateRange=' + encodeURIComponent(createddateRange));
    }
    if (search_query) {
        queryParams.push('search_query=' + encodeURIComponent(search_query));
    }
    if (queryParams.length > 0) {
      $(".loader-div").hide();
        var redirecturl = '/leadsfilter?' + queryParams.join('&');
        window.location = redirecturl;
    } else {
      $(".loader-div").hide();
        window.location = '/listleads';
    }
    
  });
  $('#resetleadSearch').click(function(){
    window.location = '/listleads';
  });
  $('.changeAgent').click(function(){
    agent=$(this).attr('agent');
    leadId=$(this).attr('leadId');
    if(agent!='')
    $('#changeagentId').val(agent);
    $('#leadId').val(leadId);
  });
  $('.massDelete ').click(function() {
    if ($('.leadbox:checked').length > 0) {
      var leadids = [];
      $('.leadbox').each(function(){
        var $this = $(this);
        if ($this.is(':checked')) {
          leadids.push($this.attr('lead'));
        }
      });
      Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $(".loader-div").show();
            $.ajax({
                url: '/massdelete',
                method: 'POST',
                data: {
                  leadids: leadids,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                  $(".loader-div").hide();
                    Swal.fire({
                          title: 'Success',
                          text: response.message,
                          icon: 'success',
                          confirmButtonText: 'OK'
                      }).then((result) => {
                          if (result.isConfirmed) {
                              window.location.href = response.redirecturl; // Redirect to the desired page
                          }
                      });
                  },
                  error: function(xhr) {
                    $(".loader-div").hide();
                      // Handle error
                      alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
                  }
                
            });
        }
     });
    } else {
      $(".loader-div").hide();
      Swal.fire('Please select at least one Lead.');
    }
  });
  $('.changestatus').click(function(){
    status=$(this).attr('status');
    leadId=$(this).attr('leadId');
    if(status!='')
    $('#changeStatus').val(status);
    $('#leadId').val(leadId);
  });
  $('.changeLead').click(function(){
    stage=$(this).attr('leadstage_id');
    leadId=$(this).attr('leadId');
    if(stage)
    $('#changeleadId').val(stage);
    $('#leadId').val(leadId);
  });
  $('.changeActivity').click(function(){
    activity_id=$(this).attr('activity_id');
    leadId=$(this).attr('leadId');
    if(activity_id)
    $('#changeactivityId').val(activity_id);
    $('#leadId').val(leadId);
  });
  $('.agentsave').click(function(){
    $(".loader-div").show();
    var changeagentId = $('#changeagentId').val();
    var leadId = $('#leadId').val();

    if (leadId && (changeagentId && changeagentId !== "")) {
        $.ajax({
            url: '/changeagent',
            method: 'POST',
            data: {
                leadId: leadId,
                changeagentId: changeagentId,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
                // Handle error
                $(".loader-div").hide();
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
        alert('Please select a valid agent.');
    }
});
$('.statusSave').click(function(){
    var status = $('#changeStatus').val();
    var leadId = $('#leadId').val();

    if (leadId && (status && status !== "")) {
      $(".loader-div").show();
        $.ajax({
            url:  $(this).closest('.modal').find('form').attr('action'),
            method: 'POST',
            data: {
                leadId: leadId,
                status: status,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    } else {
      $(".loader-div").hide();
        alert('Please select a valid Status.');
    }
});
$('.leadsave').click(function(){
  $(".loader-div").show();
    var changeleadId = $('#changeleadId').val();
    var leadId = $('#leadId').val();

        $.ajax({
            url: '/changelead',
            method: 'POST',
            data: {
                leadId: leadId,
                changeleadId: changeleadId,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    
});
$('.activitysave').click(function(){
    var changeactivityId = $('#changeactivityId').val();
    var leadId = $('#leadId').val();
    $(".loader-div").show();
        $.ajax({
            url: '/changeactivity',
            method: 'POST',
            data: {
                leadId: leadId,
                changeactivityId: changeactivityId,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              $(".loader-div").hide();
              Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirecturl; // Redirect to the desired page
                    }
                });
            },
            error: function(xhr) {
              $(".loader-div").hide();
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });
    
});
$('.delete-lead').on('click', function() {
        var deleteUrl = $(this).data('url');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
              $(".loader-div").show();
                $.ajax({
                    url: deleteUrl,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                      $(".loader-div").hide();
                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        ).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                      $(".loader-div").hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while deleting the company.';
                        Swal.fire(
                            'Error!',
                            errorMessage,
                            'error'
                        );
                    }
                    
                });
            }
        });
    });
    
});
$('.tocustomer').on('click', function() {
        var deleteUrl = $(this).data('url');
        Swal.fire({
            title: 'Are you sure?',
            text: "You are going to add this lead as a customer!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Proceed!'
        }).then((result) => {
            if (result.isConfirmed) {
              $(".loader-div").show();
                $.ajax({
                    url: deleteUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                      $(".loader-div").hide();
                        Swal.fire(
                            'Updated!',
                            response.message,
                            'success'
                        ).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                      $(".loader-div").hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while deleting the company.';
                        Swal.fire(
                            'Error!',
                            errorMessage,
                            'error'
                        );
                    }
                    
                });
            }
        });
});
$(document).on('click','#viewFolloup', function(){
  function formatDate(dateString) {
        const date = new Date(dateString);
        const month = date.getMonth() + 1; // Months are zero-based
        const day = date.getDate();
        const year = date.getFullYear();
        return `${month}/${day}/${year}`;
    }
        var data = JSON.parse($(this).attr('info'));
        console.log(data)
        let followUpsHtml = '';
        data.follow_ups.forEach(res => {
            followUpsHtml += `
                <tr>
                    <td>${res.activity.activity_name}</td>
                    <td>${res.response.response}</td>
                    <td>${formatDate(res.conducted_date)}</td>
                    <td>${res.followup}</td>
                    <td>${res.notes}</td>
                    <td>${formatDate(res.nextschedule_date)}</td>
                </tr>
            `;
        });
        var createdDate = new Date(data.created_at);
        var month = createdDate.getMonth() + 1; // Months are zero-based
        var day = createdDate.getDate();
        var year = createdDate.getFullYear();
        var formattedDate = `${month}/${day}/${year}`;

        var conducted_date = new Date(data.conducted_date);
        var month = conducted_date.getMonth() + 1; // Months are zero-based
        var day = conducted_date.getDate();
        var year = conducted_date.getFullYear();
        var formattedDate1 = `${month}/${day}/${year}`;

        var nextschedule_date = new Date(data.nextschedule_date);
        var month = nextschedule_date.getMonth() + 1; // Months are zero-based
        var day = nextschedule_date.getDate();
        var year = nextschedule_date.getFullYear();
        var formattedDate2 = `${month}/${day}/${year}`;
        var html = `<div class="invoice p-3 mb-3">
        <div class="row">
            <div class="col-12">
                <h4>
                    <i class="fas fa-globe"></i> `+data.lead_name+`
                    <small class="float-right">Lead Created On: `+formattedDate+`, By <strong>`+data.user.name+`</strong></small>
                </h4>
            </div>
        </div>
        <div class="row invoice-info m-3">
            <div class="col-sm-4 invoice-col">
            <b>Lead Info</b>
            <address>
                <small>Reference: `+data.reference_number+`</small><br>
               
                Phone: `+data.phone+`<br>
                Email: `+data.email+`<br>
                Country:`+data.country+`<br>
                State: `+data.state+`<br>
                District: `+data.district+`<br>
                Pincode: `+data.pincode+`<br>
            </address>
            </div>
             <div class="col-sm-4 invoice-col">
                <b>Cource looking For</b><br>
                <br>
                Course Looking For: `+(data.course_looking_for ? data.course_looking_for : 'N/A')+`<br>
            </div>
            <div class="col-sm-4 invoice-col">
                <b>Suggested Cource Info</b><br>
                <br>
                Course Suggested: `+(data.course ? data.course.course_name : 'N/A')+`<br>
                Duration: `+(data.course ? data.course.duration : 'N/A')+`<br>
                Fees:`+(data.course ? data.course.fees : 'N/A')+`<br>
            </div>
        </div>
        <div class="row">
            <div class="col-12 table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Activity</th>
                    <th>Response</th>
                    <th>Conducted On</th>
                    <th>Need Follow Up</th>
                    <th>Remarks</th>
                    <th>Next schedule</th>
                </tr>
                </thead>
                <tbody> 
                ${followUpsHtml}
                </tbody>
            </table>
            </div>
        </div>
        </div>`;
        $('#modal-viewFollowup .modal-body').html(html);

    });
</script>
@endsection