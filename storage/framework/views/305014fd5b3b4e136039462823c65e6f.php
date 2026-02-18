
<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>List Follow Ups</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">List Follow Ups</li>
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
                            <div class="col-8 col-sm-4 col-md-8 col-lg-8">
                                Filter Followups :
                            </div>
                            <div class="col-8 col-sm-4 col-md-4 col-lg-4">
                               <form id="filterForm" method="GET" action="<?php echo e(route('followups.export')); ?>">
                                    <!-- Add filter inputs -->
                                    <input type="hidden" name="fromDate" value="" id="fromDate">
                                    <input type="hidden" name="toDate" value="" id="toDate">
                                    <input type="hidden" name="searchWord" value="" id="searchWord">
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button type="button" class="btn btn-primary exportExcel">
                                            <span class="fas fa-file-excel"></span> Export to Excel
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                        <div class="row p-0 pl-3 pr-3 mt-3">
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label for="fromdate">From Date</label>
                                    <div class="input-group date" id="fromdate" data-target-input="nearest">
                                        <input type="text" name="from_date" placeholder="dd/mm/yy" id="from_date"
                                            value="<?php echo e(isset($from_date)?$from_date:''); ?>"
                                            class="form-control datetimepicker-input" data-target="#from_date"
                                            autocomplete="off">
                                        <div class="input-group-append" data-target="#fromdate"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label for="todate">To Date</label>
                                    <div class="input-group date" id="todate" data-target-input="nearest">
                                        <input type="text" name="to_date" placeholder="dd/mm/yy" id="to_date"
                                            value="<?php echo e(isset($to_date)?$to_date:''); ?>"
                                            class="form-control datetimepicker-input" data-target="#to_date"
                                            autocomplete="off">
                                        <div class="input-group-append" data-target="#todate"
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
                                        value="<?php echo e(isset($search_query)?$search_query:''); ?>" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-1 col-md-4">
                                <button class="form-control btn btn-danger mt-4" id="followupSearch">Search</button>
                            </div>
                            <div class="col-sm-6 col-lg-1 col-md-4">
                                <button class="form-control btn btn-dark mt-4" id="resetfollowupSearch">Reset</button>
                            </div>
                            <div id="error-message" style="color: red;"></div>
                        </div>
                        <hr>
                        <!-- /.card-header -->
                        <div class="card-body p-0 pl-3 pr-3">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Lead Name</th>
                                            <th>Lead Reference</th>
                                            <th>Activity</th>
                                            <th>Response</th>
                                            <th>conducted Date</th>
                                            <th>Continue Follow up?</th>
                                            <th>Next Followup date</th>
                                            <th>Remarks</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $followups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($data->lead->lead_name); ?></td>
                                            <td><?php echo e($data->lead->reference_number); ?></td>
                                            <td><?php echo e($data->activity->activity_name); ?></td>
                                            <td><?php echo e($data->response->response); ?></td>
                                            <td><?php echo e($data->conducted_date); ?></td>
                                            <td><?php echo e($data->followup); ?></td>
                                            <td><?php echo e($data->nextschedule_date); ?></td>
                                            <td><?php echo e($data->notes); ?></td>
                                            <td><a href="#" id="viewFolloup" info="<?php echo e($data); ?>" data-toggle="modal" data-target="#modal-viewFollowup" data-placement="top" title="View Followup"><i class="fa fa-eye"></i></a></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-5 ml-auto mr-4">
                            <div class="">
                                <?php echo e($followups->links('pagination::bootstrap-4')); ?>

                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>

        </div>
    </section>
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
<script>
$(function() {
    $(document).on('click','.exportExcel', function(){
        $('#fromDate').val($('#from_date').val());
        $('#toDate').val($('#to_date').val());
        $('#searchWord').val($('#search_query').val());
        $('#filterForm').submit();

    });
    $(document).on('click','#viewFolloup', function(){
        var data = JSON.parse($(this).attr('info'));
        console.log(data)
        var createdDate = new Date(data.lead.created_at);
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
                    <i class="fas fa-globe"></i> `+data.lead.lead_name+`
                    <small class="float-right">Lead Created On: `+formattedDate+`, By <strong>`+data.user.name+`</strong></small>
                </h4>
            </div>
        </div>
        <div class="row invoice-info m-3">
            <div class="col-sm-4 invoice-col">
            <b>Lead Info</b>
            <address>
                <small>Reference: `+data.lead.reference_number+`</small><br>
               
                Phone: `+data.lead.phone+`<br>
                Email: `+data.lead.email+`<br>
                Country:`+data.lead.country+`<br>
                State: `+data.lead.state+`<br>
                District: `+data.lead.district+`<br>
                Pincode: `+data.lead.pincode+`<br>
            </address>
            </div>
             <div class="col-sm-4 invoice-col">
                <b>Cource Info</b><br>
                <br>
                Course Looking For: `+data.lead.course_looking_for+`<br>
            </div>
            <div class="col-sm-4 invoice-col">
                <b>Cource Info</b><br>
                <br>
                Course Suggested: `+data.lead.course.course_name+`<br>
                Duration: `+data.lead.course.duration+`<br>
                Fees:`+data.lead.course.fees+`<br>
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
                <tr>
                    <td> `+data.activity.activity_name+`</td>
                    <td> `+data.response.response+`</td>
                    <td> `+conducted_date+`</td>
                    <td> `+data.followup+`</td>
                     <td> `+data.notes+`</td>
                    <td> `+formattedDate2+`</td>
                    
                </tr>
                </tbody>
            </table>
            </div>
        </div>
        </div>`;
        $('#modal-viewFollowup .modal-body').html(html);

    });
    $('#fromdate').datetimepicker({
        format: 'L'
    });
    $('#todate').datetimepicker({
        format: 'L'
    });
    $('#followupSearch').click(function(event) {
        $('#error-message').text('');
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        if (from_date || to_date) {
            if (!from_date || !to_date) {
                $('#error-message').text('Both date fields are required if one is filled.');
                return false; // Prevent form submission
            }
        }
        var search_query = $('#search_query').val();
        var queryParams = [];
        if (from_date) {
            queryParams.push('from_date=' + encodeURIComponent(from_date));
        }
        if (to_date) {
            queryParams.push('to_date=' + encodeURIComponent(to_date));
        }
        if (search_query) {
            queryParams.push('search_query=' + encodeURIComponent(search_query));
        }
        if (queryParams.length > 0) {
            var redirecturl = '/user/filterfollowups?' + queryParams.join('&');
            window.location = redirecturl;
        } else {
            window.location = '/user/followups';
        }

    });
    $('#resetfollowupSearch').click(function() {
        window.location = '/user/followups';
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/user/followups.blade.php ENDPATH**/ ?>