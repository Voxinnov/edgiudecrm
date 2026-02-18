
<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Lead Status Reports</li>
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
            <label>Select Agent</label>
            <select class="form-control" name="agentId" id="agentId">
              <option value="all">All</option>
              <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($agent->id); ?>" <?php if(isset($selected_agent) && $agent->id == $selected_agent): ?> selected <?php endif; ?>>
                  <?php echo e($agent->name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select List</label>
            <select class="form-control" name="listId" id="listId">
              <option value="all">All</option>
              <?php $__currentLoopData = $lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($list->id); ?>" <?php if(isset($selected_list) && $list->id == $selected_list): ?> selected <?php endif; ?>>
                  <?php echo e($list->list_name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Activity</label>
            <select class="form-control" name="activityId" id="activityId">
              <option value="all">All</option>
              <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($activity->id); ?>" <?php if(isset($selected_activity) && $activity->id == $selected_activity): ?> selected <?php endif; ?>>
                  <?php echo e($activity->activity_name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Lead Stage</label>
            <select class="form-control" name="stageId" id="stageId">
              <option value="all">All</option>
              <?php $__currentLoopData = $leadstages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leadstage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($leadstage->id); ?>" <?php if(isset($selected_stage) && $leadstage->id == $selected_stage): ?> selected <?php endif; ?>>
                  <?php echo e($leadstage->lead_stage); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label>Select Status</label>
            <select class="form-control" name="leadstatus" id="leadstatus">
              <option value="all" <?php echo e(isset($selected_status) && $selected_status === 'all' ? 'selected' : ''); ?>>All</option>
              <option value="Active" <?php echo e(isset($selected_status) && $selected_status === 'Active' ? 'selected' : ''); ?>>Active</option>
              <option value="Inactive" <?php echo e(isset($selected_status) && $selected_status === 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
          </select>

          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label for="search_date">Scheduled Date:</label>

            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
              <input type="text" class="form-control float-right" value="<?php echo e(isset($search_date)?$search_date:''); ?>" name="sdate" id="shdate">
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
              <input type="text" class="form-control float-right" value="<?php echo e(isset($createddateRange)?$createddateRange:''); ?>" name="createddateRange" id="createddateRange">
            </div>
            <!-- /.input group -->
          </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-3">
          <div class="form-group">
            <label for="search_query">Search by Keyword</label>
            <input type="text" name="search_query" id="search_query" value="<?php echo e(isset($search_query)?$search_query:''); ?>" class="form-control">
          </div>
        </div>
      </div>
      <div class="row p-0 pl-3 pr-3">
            <div class="col-12 d-flex justify-content-between">
                <!-- Align buttons to the start and end -->
                <div class="col-sm-6 col-lg-2 col-md-4 p-0">
                    <button class="form-control btn btn-dark" id="resetSearch">Reset</button>
                </div>
                <div class="d-flex justify-content-end align-items-center"  id="expDownload">
                    <button type="button" class="btn btn-primary">
                        <span class="fas fa-file-excel"></span>Download Report
                    </button>
                </div>
            </div>
        </div>
      <hr>
      <!-- /.card-header -->
    </div>
  </div>
</div>

</div>
</section>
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

  $(document).on('click','#expDownload',function(){
   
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
    // if (queryParams.length > 0) {
        var redirecturl = '/reports/lead-status/export?' + queryParams.join('&');
        window.location = redirecturl;
    // } else {
    //     window.location = '/listleads';
    // }
    
  });
  $('#resetSearch').click(function(){
    window.location = '/leadlist';
  });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/lead/leadexport.blade.php ENDPATH**/ ?>