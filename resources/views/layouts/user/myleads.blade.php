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
                <div class="col-md-12">
                    <div class="card">
                        <div class="row p-0 pl-3 pr-3 mt-3">
                            <div class="col-sm-12 col-lg-8">
                                Filter Leads :
                            </div>

                        </div>
                        <div class="row p-0 pl-3 pr-3 mt-3">
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label>Select List</label>
                                    <select class="form-control" name="listId" id="listId">
                                        <option value="all">All</option>
                                        @foreach($lists as $list)
                                        <option value="{{ $list->id }}" @if(isset($selected_list) && $list->id ==
                                            $selected_list) selected @endif>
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
                                        <option value="{{ $activity->id }}" @if(isset($selected_activity) && $activity->
                                            id == $selected_activity) selected @endif>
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
                                        <option value="{{ $leadstage->id }}" @if(isset($selected_stage) && $leadstage->
                                            id == $selected_stage) selected @endif>
                                            {{ $leadstage->lead_stage }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label for="search_date">Scheduled Date</label>
                                    <div class="input-group date" id="search_date" data-target-input="nearest">
                                        <input type="text" name="sdate" placeholder="dd/mm/yy" id="shdate"
                                            value="{{isset($search_date)?$search_date:''}}"
                                            class="form-control datetimepicker-input" data-target="#shdate"
                                            autocomplete="off">
                                        <div class="input-group-append" data-target="#search_date"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label for="search_query">Search by Keyword</label>
                                    <input type="text" name="search_query" id="search_query"
                                        value="{{isset($search_query)?$search_query:''}}" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row p-0 pl-3 pr-3">
                            <div class="col-sm-12 col-lg-8">

                            </div>

                            <div class="col-sm-6 col-lg-2 col-md-4">
                                <button class="form-control btn btn-danger" id="leadSearch">Search</button>
                            </div>
                            <div class="col-sm-6 col-lg-2 col-md-4">
                                <button class="form-control btn btn-dark" id="resetleadSearch">Reset</button>
                            </div>

                        </div>
                        <hr>
                        <!-- /.card-header -->
                        <div class="card-body p-0 pl-3 pr-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped custom-table" id="leadtable">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Lead Name</th>
                                            <th>Email</th>
                                            <th>Phone Number</th>
                                            <th>Suggested Course</th>
                                             <th>Remarks</th>
                                            <th>Lead Stage</th>
                                            <th>Activity</th>
                                            <th>Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($leads as $lead)
                                        <tr>
                                            <td data-toggle="collapse" href="#collapseExample{{$loop->index}}"
                                                        role="button" aria-expanded="false"
                                                        aria-controls="collapseExample{{$loop->index}}">
                                               <div class="d-flex">
                                                  <i class="fas fa-chevron-down"></i>
                                                       <span>&nbsp;{{ $lead->id }}</span> <!-- Using the actual Lead ID -->
                                                </div>
                                            </td>
                                            <td>{{$lead->lead_name }}</td>
                                            <td>{{$lead->email}}</td>
                                            <td>{{$lead->phone}}</td>
                                            <td>{{$lead->course->course_name??NULL}}</td>
                                            <td>
                    @if($lead->followUps->isNotEmpty())
                        {{ $lead->followUps->first()->notes ?? 'No notes available' }}
                    @else
                        No follow-ups
                    @endif
                </td>
                                            <td>
                                                <!-- <label class="btn btn-dark btn-block changeLead" style="min-width:110px" >{{$lead->leadstage->lead_stage??'N/A'}}</label> -->
                                                <button disabled class="btn btn-dark btn-block changeLead"
                                                    style="min-width:110px" leadId="{{$lead->id}}"
                                                    leadstage_id="{{$lead->leadstage_id??''}}" data-toggle="modal"
                                                    data-target="#modal-changeLead" data-placement="top"
                                                    title="Change Lead Stage">{{$lead->leadstage->lead_stage??'N/A'}}</button>
                                            </td>
                                            <td>
                                                <button class="btn btn-success btn-block changeActivity"
                                                    style="min-width:110px" leadId="{{$lead->id}}"
                                                    activity_id="{{$lead->activity_id??''}}" data-toggle="modal"
                                                    data-target="#modal-changeActivity" data-placement="top"
                                                    title="Change Activity">{{$lead->activity->activity_name??'N/A'}}</button>
                                            </td>
                                            <td>
                                                <div>
                                                    <span>{{$lead->created_at->format('d/m/Y')}}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="/editlead/{{$lead->id}}" class="mr-2"><i
                                                            class="fas fa-edit"></i></a>
                                                    <a type="button" class="delete-lead mr-2"
                                                        data-url="{{ route('lead.deletelead', $lead->id) }}"><i
                                                            class="fas fa-trash-alt"></i></a>
                                                    <a type="button" class="tocustomer" title="Add To Customer"
                                                        data-url="{{ route('lead.changetocustomer', $lead->id) }}"><i
                                                            class="fas fa-user-plus"></i></a>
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
                                <input type="hidden" name="leadId" id="leadId" />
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
                                <input type="hidden" name="leadId" id="leadId" />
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
                                <input type="hidden" name="leadIdforstage" id="leadIdforstage" />
                                <label>Change Lead</label>
                                <select class="form-control" name="masschangestagedropdown"
                                    id="masschangestagedropdown">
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
                                <input type="hidden" name="leadId" id="leadId" />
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
<script>
$(document).ready(function() {
    // Handle row expansion
    $('[data-widget="expandable-table"]').on('click', function(event) {

        // Check if the click was in the second column
        var columnIndex = $(event.target).closest('td').index();
        alert(columnIndex)
        // Only handle expansion if the click was not in the second column
        if (columnIndex == 1) {

            var $row = $(this).closest('tr');
            $row.attr('aria-expanded', 'false');

        }
    });
});
$(function() {
    $('#search_date').datetimepicker({
        format: 'L'
    });
    $(".checkall").click(function() {
        $(".leadbox").prop('checked', $(this).prop('checked'));
    });

    $('.massagentsave').click(function() {
        if ($('.leadbox:checked').length > 0) {
            var lidagent = $('#massagentdropdown').val();
            var leadids = [];
            $('.leadbox').each(function() {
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
                    Swal.fire({
                        title: 'Success',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/user/leadlist';
                        }
                    });
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
                }
            });
        } else {
            Swal.fire('Please select at least one Lead.');
        }
    });
    $('.massleadstagesave').click(function() {
        if ($('.leadbox:checked').length > 0) {
            var lidstage = $('#masschangestagedropdown').val();
            var leadids = [];
            $('.leadbox').each(function() {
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
                    Swal.fire({
                        title: 'Success',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/user/leadlist';
                        }
                    });
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
                }
            });
        } else {
            Swal.fire('Please select at least one Lead.');
        }
    });
    $('.massactivitysave').click(function() {
        if ($('.leadbox:checked').length > 0) {
            var activities = $('#massactivitydropdown').val();
            var leadids = [];
            $('.leadbox').each(function() {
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
                    Swal.fire({
                        title: 'Success',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/user/leadlist';
                        }
                    });
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
                }
            });
        } else {
            Swal.fire('Please select at least one Lead.');
        }
    });
    $('#leadSearch').click(function() {
        var listId = $('#listId').val();
        var agentId = $('#agentId').val();
        var stageId = $('#stageId').val();
        var activityId = $('#activityId').val();
        var shdate = $('#shdate').val();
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
        if (search_query) {
            queryParams.push('search_query=' + encodeURIComponent(search_query));
        }
        if (queryParams.length > 0) {
            var redirecturl = '/leadsfilter?' + queryParams.join('&');
            window.location = redirecturl;
        } else {
            window.location = '/user/leadlist';
        }

    });
    $('#resetleadSearch').click(function() {
        window.location = '/user/leadlist';
    });
    $('.changeAgent').click(function() {
        agent = $(this).attr('agent');
        leadId = $(this).attr('leadId');
        if (agent != '')
            $('#changeagentId').val(agent);
        $('#leadId').val(leadId);
    });
    $('.changeLead').click(function() {
        $('#modal-changeLead').modal('show');
        stage = $(this).attr('leadstage_id');
        leadId = $(this).attr('leadId');
        if (stage)
            $('#changeleadId').val(stage);
        $('#leadId').val(leadId);
    });
    $('.changeActivity').click(function() {
        $('#modal-changeActivity').modal('show');
        activity_id = $(this).attr('activity_id');
        leadId = $(this).attr('leadId');
        if (activity_id)
            $('#changeactivityId').val(activity_id);
        $('#leadId').val(leadId);
    });
    $('.agentsave').click(function() {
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
                    Swal.fire({
                        title: 'Success',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/user/leadlist';
                        }
                    });
                },
                error: function(xhr) {
                    // Handle error
                    alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
                }
            });
        } else {
            alert('Please select a valid agent.');
        }
    });
    $('.leadsave').click(function() {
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
                Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/user/leadlist';
                    }
                });
            },
            error: function(xhr) {
                // Handle error
                alert('An error occurred: ' + xhr.status + ' ' + xhr.statusText);
            }
        });

    });
    $('.activitysave').click(function() {
        var changeactivityId = $('#changeactivityId').val();
        var leadId = $('#leadId').val();

        $.ajax({
            url: '/changeactivity',
            method: 'POST',
            data: {
                leadId: leadId,
                changeactivityId: changeactivityId,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
                Swal.fire({
                    title: 'Success',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href ='/user/leadlist';
                    }
                });
            },
            error: function(xhr) {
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
                $.ajax({
                    url: deleteUrl,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        ).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON
                            .message ? xhr.responseJSON.message :
                            'An error occurred while deleting the company.';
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
            $.ajax({
                url: deleteUrl,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire(
                        'Updated!',
                        response.message,
                        'success'
                    ).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message :
                        'An error occurred while deleting the company.';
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
document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent the row from expanding
    });
});
</script>
@endsection