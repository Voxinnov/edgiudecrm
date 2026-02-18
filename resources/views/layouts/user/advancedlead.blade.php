<div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row p-0 pl-3 pr-3 mt-3">
                                    <div class="col-sm-12 col-lg-8">
                                        Filter Leads :
                                    </div>

                                </div>
                                <div class="row p-0 pl-3 pr-3 mt-3">
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label>Select List</label>
                                            <select class="form-control" name="listId" id="listId">
                                                <option value="all">All</option>
                                                @foreach($lists as $list)
                                                <option value="{{ $list->id }}" @if(isset($selected_list) && $list->id
                                                    ==
                                                    $selected_list) selected @endif>
                                                    {{ $list->list_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label>Select Lead Stage</label>
                                            <select class="form-control" name="stageId" id="stageId">
                                                <option value="all">All</option>
                                                @foreach($leadstages as $leadstage)
                                                <option value="{{ $leadstage->id }}" @if(isset($selected_stage) &&
                                                    $leadstage->
                                                    id == $selected_stage) selected @endif>
                                                    {{ $leadstage->lead_stage }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label for="search_date">From Date</label>
                                            <div class="input-group date" id="search_date" data-target-input="nearest">
                                                <input type="text" name="fromdate" placeholder="dd/mm/yy" id="shdate"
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
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label for="search_date">To Date</label>
                                            <div class="input-group date" id="search_date1" data-target-input="nearest">
                                                <input type="text" name="todate" placeholder="dd/mm/yy" id="shdate"
                                                    value="{{isset($search_date)?$search_date:''}}"
                                                    class="form-control datetimepicker-input" data-target="#shdate"
                                                    autocomplete="off">
                                                <div class="input-group-append" data-target="#search_date1"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0 pl-3 pr-3 mt-3">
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
                                                    <th style="width: 10px">
                                                    </th>
                                                    <th>Lead Name</th>
                                                    <th>Email</th>
                                                    <th>Phone Number</th>
                                                    <th>Lead Stage</th>
                                                    <th>Activity</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($advanced_leads as $lead)
                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                    <td data-toggle="collapse" href="#collapseExample{{$loop->index}}"
                                                        role="button" aria-expanded="false"
                                                        aria-controls="collapseExample{{$loop->index}}">
                                                        <div class="d-flex">
                                                        {{$loop->iteration }}&nbsp;<i class="fas fa-chevron-down"></i>&nbsp;

                                                        </div>
                                                    </td>
                                                    <td>{{$lead->lead_name }}</td>
                                                    <td>{{$lead->email}}</td>
                                                    <td>{{$lead->phone}}</td>

                                                    <td>
                                                        <button disabled class="btn btn-dark btn-block changeLead"
                                                            style="min-width:110px" leadId="{{$lead->id}}"
                                                            leadstage_id="{{$lead->leadstage_id??''}}"
                                                            data-toggle="modal" data-target="#modal-changeLead"
                                                            data-placement="top"
                                                            title="Change Lead Stage">{{$lead->leadstage->lead_stage??'N/A'}}</button>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-success btn-block addFollowUp"
                                                            style="min-width:110px" leadId="{{$lead->id}}"
                                                            activity_id="{{$lead->activity_id??''}}" data-templates='@json($templates)' data-toggle="modal"
                                                            data-target="#modal-addFollowUp" data-placement="top"
                                                            title="Add Follow Ups">{{$lead->activity->activity_name??'N/A'}}</button>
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
                                                    </div>
                                                    
                                                    @else
                                                        <p>No Followup Data</p>
                                                    @endif
                                                    </td>
                                                </tr>
                                                
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="mt-5 ml-auto mr-4">
                                    <div class="">
                                    {{ $advanced_leads->appends(['id' => $id])->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div>