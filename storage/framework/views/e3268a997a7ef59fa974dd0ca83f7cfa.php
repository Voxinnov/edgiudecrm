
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
                        <li class="breadcrumb-item active"><?php echo e($subhead); ?></li>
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
                                Filter Dates :
                            </div>

                        </div>
                        <div class="row p-0 pl-3 pr-3 mt-3">
                          <div class="col-lg-5">
                          <input type="hidden" name="reporturl" id="reporturl">
                              <div class="form-group">
                                  <label for="fromDate">From Date</label>
                                  <div class="input-group date" id="fromDate"
                                      data-target-input="nearest">
                                      <input type="text" name="from_Date" id="from_Date" value=""
                                          class="form-control datetimepicker-input"
                                          data-target="#from_Date">
                                      <div class="input-group-append"
                                          data-target="#fromDate"
                                          data-toggle="datetimepicker">
                                          <div class="input-group-text"><i
                                                  class="fa fa-calendar"></i>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div class="col-lg-5">
                              <div class="form-group">
                                  <label for="toDate">To Date</label>
                                  <div class="input-group date" id="toDate"
                                      data-target-input="nearest">
                                      <input type="text" name="to_Date" id="to_Date" value=""
                                          class="form-control datetimepicker-input"
                                          data-target="#to_Date">
                                      <div class="input-group-append"
                                          data-target="#toDate"
                                          data-toggle="datetimepicker">
                                          <div class="input-group-text"><i
                                                  class="fa fa-calendar"></i>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <?php if($data): ?>
                          <div class="col-lg-5">
                              <div class="form-group">
                                    <label for="toDate">Select Agent</label>
                                    <select class="form-control" name="agentId" id="agentId">
                                        <option value="">Select</option>
                                        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($res->id); ?>">
                                            <?php echo e($res->name); ?>

                                        </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                              </div>
                          </div>
                          <?php endif; ?>
                        </div>
                        <div class="row p-0 pl-3 pr-3">
                            <div class="col-12 d-flex justify-content-between">
                                <!-- Align buttons to the start and end -->
                                <div class="col-sm-6 col-lg-2 col-md-4 p-0">
                                    <button class="form-control btn btn-dark" id="resetSearch">Reset</button>
                                </div>
                                <div class="d-flex justify-content-end align-items-center">
                                    <button type="button" class="btn btn-primary" url="<?php echo e($url); ?>" id="reportDownload">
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
$(function() {
  $('#fromDate').datetimepicker({
        format: 'L'
    });
    $('#toDate').datetimepicker({
        format: 'L'
    });
    $(document).on('click', '#reportDownload', function() {
        var queryParams = [];
        url = $(this).attr('url');
        var to_Date = $('#to_Date').val();
        var from_Date = $('#from_Date').val();
        var agentId = $('#agentId').val();

        if (to_Date) {
            queryParams.push('to_date=' + encodeURIComponent(to_Date));
        }
       
        if (from_Date) {
            queryParams.push('start_date=' + encodeURIComponent(from_Date));
        }
        if (agentId) {
            queryParams.push('agentId=' + encodeURIComponent(agentId));
        }
        var excelurl = url + '?' + queryParams.join('&');;
        window.location = excelurl;

    });

});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/reports/datefilter.blade.php ENDPATH**/ ?>