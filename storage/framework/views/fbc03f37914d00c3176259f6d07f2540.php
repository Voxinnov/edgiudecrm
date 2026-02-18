
<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Scheduled Leads</h1>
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
            <div class="card-primary card-tabs">
                <ul class="nav nav-tabs" id="custom-tabs-lead-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-tabs-lead-today-tab" data-toggle="pill"
                            href="#custom-tabs-lead-today" role="tab" aria-controls="custom-tabs-lead-today"
                            aria-selected="true">Today's Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-lead-due-tab" actId="<?php echo e($activity->id); ?>" data-toggle="pill"
                            href="#custom-tabs-lead-due" role="tab" aria-controls="custom-tabs-lead-due"
                            aria-selected="false">Schedule on Dues</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-lead-advanced-tab" actId="<?php echo e($activity->id); ?>" data-toggle="pill"
                            href="#custom-tabs-lead-advanced" role="tab" aria-controls="custom-tabs-lead-advanced"
                            aria-selected="false">Advanced</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="custom-tabs-lead-today" role="tabpanel"
                    aria-labelledby="custom-tabs-lead-today-tab">
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body p-0 pl-3 pr-3">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped custom-table" id="leadtable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="width: 10px">#
                                                    </th>
                                                    <th>Lead Name</th>
                                                    <th>Email</th>
                                                    <th>Phone Number</th>
                                                    <th>Lead Stage</th>
                                                    <th>Activity</th>
                                                    <!-- <th>Next Schedule</th> -->
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td data-toggle="collapse" href="#collapseExample<?php echo e($loop->index); ?>"
                                                        role="button" aria-expanded="false"
                                                        aria-controls="collapseExample<?php echo e($loop->index); ?>">
                                                        <div class="d-flex">
                                                            <?php echo e($loop->iteration); ?>&nbsp;<i class="fas fa-chevron-down"></i>&nbsp;
                                                        </div>
                                                    </td>
                                                    <td><?php echo e($lead->lead_name); ?></td>
                                                    <td><?php echo e($lead->email); ?></td>
                                                    <td><?php echo e($lead->phone); ?></td>

                                                    <td>
                                                        <button disabled class="btn btn-dark btn-block changeLead"
                                                            style="min-width:70px" leadId="<?php echo e($lead->id); ?>"
                                                            leadstage_id="<?php echo e($lead->leadstage_id??''); ?>"
                                                            data-toggle="modal" data-target="#modal-changeLead"
                                                            data-placement="top"
                                                            title="Change Lead Stage"><?php echo e($lead->leadstage->lead_stage??'N/A'); ?></button>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-success btn-block addFollowUp"
                                                            style="min-width:70px" leadId="<?php echo e($lead->id); ?>" leadphone="<?php echo e($lead->phone); ?>"
                                                            activity_id="<?php echo e($lead->activity_id??''); ?>" data-toggle="modal"
                                                            data-target="#modal-addFollowUp" data-placement="top" data-templates='<?php echo json_encode($templates, 15, 512) ?>'
                                                            title="Add Follow Up"><?php echo e($lead->activity->activity_name??'N/A'); ?></button>
                                                    </td>
                                                    <!-- <td>
                                                        <div class="input-group date" id="search_date2"
                                                            data-target-input="nearest">
                                                            <input type="text" name="fromdate" placeholder="dd/mm/yy"
                                                                id="shdate"
                                                                value="<?php echo e(isset($search_date)?$search_date:''); ?>"
                                                                class="form-control datetimepicker-input"
                                                                data-target="#shdate" autocomplete="off">
                                                            <div class="input-group-append" data-target="#search_date2"
                                                                data-toggle="datetimepicker">
                                                                <div class="input-group-text"><i
                                                                        class="fa fa-calendar"></i></div>
                                                            </div>
                                                        </div>
                                                    </td> -->
                                                    <td>
                                                        <div class="d-flex">
                                                            <a href="/editlead/<?php echo e($lead->id); ?>" class="mr-2"><i
                                                                    class="fas fa-edit"></i></a>
                                                            <a type="button" class="delete-lead mr-2"
                                                                data-url="<?php echo e(route('lead.deletelead', $lead->id)); ?>"><i
                                                                    class="fas fa-trash-alt"></i></a>
                                                            <a type="button" class="tocustomer" title="Add To Customer"
                                                                data-url="<?php echo e(route('lead.changetocustomer', $lead->id)); ?>"><i
                                                                    class="fas fa-user-plus"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="collapse" id="collapseExample<?php echo e($loop->index); ?>">
                                                    <td colspan="11">
                                                    <div class="table-responsive">
                                                        <?php if($lead->followUps->isNotEmpty()): ?>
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
                                                                
                                                                <?php $__currentLoopData = $lead->followUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followUp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td><?php echo e($followUp->activity->activity_name); ?></td>
                                                                    <td><?php echo e($followUp->response->response); ?></td>
                                                                    <td><?php echo e($followUp->conducted_date); ?></td>
                                                                    <td><?php echo e($followUp->followup); ?></td>
                                                                    <td><?php echo e($followUp->nextschedule_date); ?></td>
                                                                </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <?php else: ?>
                                                        <p>No Followup Data</p>
                                                    <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="mt-5 ml-auto mr-4">
                                    <div class="">
                                        <?php echo e($leads->links('pagination::bootstrap-4')); ?>

                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show" id="custom-tabs-lead-due" role="tabpanel"
                    aria-labelledby="custom-tabs-lead-due-tab">
                    
                </div>

                <div class="tab-pane fade show" id="custom-tabs-lead-advanced" role="tabpanel"
                    aria-labelledby="custom-tabs-lead-advanced-tab">
                    
                </div>
            </div>


        </div>
    </section>
</div>
<div class="modal fade" id="modal-addFollowUp">

    <form id="followUp" method="POST" action="<?php echo e(route('followup.followups')); ?>">
        <?php echo csrf_field(); ?>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Activity - <?php echo e($activity->activity_name); ?> </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                    <?php if( $activity->activity_name == "Whatsapp"): ?>
                            <div class="col-lg-5 mt-2">
                                <div class="form-group">
                                    <label for="message">Template</label>
                                    <select class="form-control" name="template_name" id="template_name">
                                        
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-5 mt-4">
                                <div class="form-group">
                                    <label for="message">Contact via Whatsapp</label>
                                    <button type="button" class="btn btn-success" id="whatsappBtn"><i class="fab fa-whatsapp"></i>Send Message</button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if( $activity->activity_name == "Call"): ?>
                            <div class="col-lg-5 mt-2">
                                <div class="form-group">
                                    <label for="message">Contact via Call</label>
                                    <button type="button" class="btn btn-primary" id="callBtn"><i class="fas fa-phone-alt"></i>Call</button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-5 mt-2">
                            <div class="form-group">
                                <label>Activity Date & Time</label>
                                <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#reservationdatetime" name="conducted_date" required />
                                    <div class="input-group-append" data-target="#reservationdatetime"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 mt-2">
                            <div class="form-group">
                                <input type="hidden" name="leadid" id="modalLeadid" />
                                <input type="hidden" name="leadphone" id="leadphone" />
                                <input type="hidden" name="activity_id" value="<?php echo e($activity->id); ?>" />
                                <label>Response</label>
                                <select class="form-control" name="response" id="response">
                                    <?php $__currentLoopData = $responses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $response): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($response->id); ?>">
                                        <?php echo e($response->response); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-5 mt-2">
                            <div class="form-group">
                                <label>Lead Stage</label>
                                <select class="form-control" name="stage" id="stage">
                                    <?php $__currentLoopData = $leadstages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($stage->id); ?>">
                                        <?php echo e($stage->lead_stage); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-5 mt-2">
                            <div class="form-group">
                                <label>Notes</label>
                                <textarea class="form-control" name="notes" id="notes">

                                </textarea>
                            </div>
                        </div>
                        <div class="col-lg-5 mt-2">
                            <div class="form-group">
                                <label>Do you want to followup this lead?</label>
                                <div class="form-check form-check-inline ml-4">
                                    <input class="form-check-input" type="radio" id="inlineradio1" checked value="Yes" name="followup">
                                    <label class="form-check-label" for="inlineradio1">Yes</label>&nbsp;
                                    <input class="form-check-input ml-4" type="radio" id="inlineradio2" value="No" name="followup">
                                    <label class="form-check-label" for="inlineradio2">No</label>
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-5 mt-2 followup_div">
                            <div class="form-group">
                                <label>Next Scheduled Date</label>
                                <div class="input-group date" id="nextscheduledate" data-target-input="nearest">
                                    <input type="text" required class="form-control datetimepicker-input nextscheduledate" name="nextscheduledate"
                                        data-target="#nextscheduledate" />
                                    <div class="input-group-append" data-target="#nextscheduledate"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                    <hr />
                    <!-- <div class="row">
                        <?php $__currentLoopData = $activitYfields->fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-group col-lg-5">
                           
                            <label><?php echo e($field->label); ?></label>
                            <?php if($field->field_type == 'text'): ?>
                            <input type="text" class="form-control" name="fields[<?php echo e($key); ?>]['value']">
                            <input type="hidden" class="form-control" name="fields[<?php echo e($key); ?>]['field_type']" value="<?php echo e($field->field_type); ?>">
                            <?php elseif($field->field_type == 'number'): ?>
                            <input type="text" class="form-control" name="fields[<?php echo e($key); ?>]['value']">
                            <input type="hidden" class="form-control" name="fields[<?php echo e($key); ?>]['field_type']" value="<?php echo e($field->field_type); ?>">
                            <?php elseif($field->field_type == 'select'): ?>
                            <select class="form-control" name="fields[<?php echo e($key); ?>]['value']">
                            <input type="hidden" class="form-control" name="fields[<?php echo e($key); ?>]['field_type']" value="<?php echo e($field->field_type); ?>">
                                <?php $__currentLoopData = json_decode($field->options); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($option); ?>"><?php echo e($option); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php elseif($field->field_type == 'checkbox'): ?>
                            <input type="hidden" class="form-control" name="fields[<?php echo e($key); ?>]['field_type']" value="<?php echo e($field->field_type); ?>">
                            <?php $__currentLoopData = json_decode($field->options); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fields[<?php echo e($key); ?>]['value'][]"
                                    value="<?php echo e($option); ?>">
                                <label class="form-check-label"><?php echo e($option); ?></label>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php elseif($field->field_type == 'radio'): ?>
                            <div class="d-flex">
                            <input type="hidden" class="form-control" name="fields[<?php echo e($key); ?>]['field_type']" value="<?php echo e($field->field_type); ?>">
                                <?php $__currentLoopData = json_decode($field->options); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="form-check mr-4">

                                    <div> <input class="form-check-input" type="radio" name="fields[<?php echo e($key); ?>]['value'][]"
                                            value="<?php echo e($option); ?>"></div>
                                    <label class="form-check-label"><?php echo e($option); ?></label>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div> -->
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<script>
$(function() {
    $('#reservationdatetime').datetimepicker({
        icons: {
            time: 'far fa-clock'
        },
        minDate: moment().startOf('day')
    });
    $('#nextscheduledate').datetimepicker({
        format: 'L',
        minDate: moment().startOf('day')
    });
    $('input[name="followup"]').on('change', function() {
        if ($(this).val() === 'yes' && $(this).is(':checked')) {
            $('.nextscheduledate').attr('required', true);
            $('.followup_div').show();
        } else {
            $('.followup_div').hide();
            $('.nextscheduledate').removeAttr('required');
        }
    });
    $('#search_date,#search_date1,#search_date2').datetimepicker({
        format: 'L'
    });
    $(document).on('click','.addFollowUp',function() {
        var lead = $(this).attr('leadid');
        var leadphone = $(this).attr('leadphone');
        $('#leadphone').val(leadphone);
        $('#modalLeadid').val(lead);
        let templates = $(this).data('templates');
        $('#template_name').empty();
        $('#template_name').append('<option value="">Select Template</option>');
        if (templates && templates.length > 0) {
            templates.forEach(function(template) {
                $('#template_name').append(
                    `<option value="${template.id}" message="${template.message}">${template.name}</option>`
                );
            });
        }
    });
    $(document).ready(function() {
        $('#whatsappBtn').click(function() {
            var phone = $("#leadphone").val(); 
            var selectedOption = $('#template_name option:selected');
            var msg = selectedOption.attr('message');
            if (msg) {
                var message = encodeURIComponent(msg);
                var whatsappURL = 'https://wa.me/' + phone + '?text=' + message;

                if (phone) {
                    window.open(whatsappURL, '_blank');
                } else {
                    Swal.fire("Please enter a valid phone number.");
                }
            } else {
                Swal.fire("Please select a template.");
            }
        });
        $('#callBtn').click(function() {
            var phone = $("#leadphone").val();

            if (phone) {
                // Create the tel link
                var callLink = 'tel:' + phone;

                // Open the link to initiate the call
                window.location.href = callLink;
            } else {
                Swal.fire("Please enter a valid phone number.");
            }
        });
    });
    $(".checkall").click(function() {
        $(".leadbox").prop('checked', $(this).prop('checked'));
    });
    $(document).on("submit", "#followUp", function() {
          var e = this;
          $(".loader-div").show();
          $(this).find("[type='submit']").html("Saving...");
  
          $.ajax({
              url: $(this).attr('action'),
              data: $(this).serialize(),
              type: "POST",
              dataType: 'json',
              success: function (response) {
                $(".loader-div").hide();
                if (response.status) {
                    window.location = response.redirecturl;
                }

              }
          });
  
          return false;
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
            window.location = '/listleads';
        }

    });
    $('#resetleadSearch').click(function() {
        window.location = '/listleads';
    });

    $('.changeLead').click(function() {
        stage = $(this).attr('leadstage_id');
        leadId = $(this).attr('leadId');
        if (stage)
            $('#changeleadId').val(stage);
        $('#leadId').val(leadId);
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
                        window.location.href = response
                            .redirecturl; // Redirect to the desired page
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
$(document).on("click", "#custom-tabs-lead-due-tab", function() {
    $(".loader-div").show();
    var actId = $(this).attr('actId');
    var url = '<?php echo e(route('activity.dueleads', ':id')); ?>'.replace(':id', actId);

    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            $(".loader-div").hide();
            $('#custom-tabs-lead-due').html(response);
            // Bind pagination links after initial content is loaded
            bindPaginationLinks();
        },
        error: function(xhr) {
            console.error('An error occurred:', xhr);
        }
    });
});

function bindPaginationLinks() {
    $(document).on("click", "#custom-tabs-lead-due .pagination a", function(event) {
        event.preventDefault(); // Prevent the default link behavior

        var url = $(this).attr('href'); // Get the href attribute from the clicked pagination link

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                $('#custom-tabs-lead-due').html(response); // Update the container with new content
                bindPaginationLinks(); // Re-bind pagination links after loading new content
            },
            error: function(xhr) {
                console.error('An error occurred:', xhr);
            }
        });
    });
}
$(document).on("click", "#custom-tabs-lead-advanced-tab", function() {
    $(".loader-div").show();
    var actId = $(this).attr('actId');
    var url = '<?php echo e(route('activity.advancedleads', ':id')); ?>'.replace(':id', actId);

    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            $(".loader-div").hide();
            $('#custom-tabs-lead-advanced').html(response);
            // Bind pagination links after initial content is loaded
            bindPaginationLinks1();
        },
        error: function(xhr) {
            console.error('An error occurred:', xhr);
        }
    });
});

function bindPaginationLinks1() {
    $(document).on("click", "#custom-tabs-lead-advanced-tab .pagination a", function(event) {
        event.preventDefault(); // Prevent the default link behavior

        var url = $(this).attr('href'); // Get the href attribute from the clicked pagination link

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                $('#custom-tabs-lead-advanced').html(response); // Update the container with new content
                bindPaginationLinks1(); // Re-bind pagination links after loading new content
            },
            error: function(xhr) {
                console.error('An error occurred:', xhr);
            }
        });
    });
}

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
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/user/activitylead.blade.php ENDPATH**/ ?>