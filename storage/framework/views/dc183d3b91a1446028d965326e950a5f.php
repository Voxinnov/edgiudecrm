<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Leads</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Edit Leads</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-gray">
              <div class="card-header">
                <h3 class="card-title">Edit Lead</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <div class="card-primary card-tabs">
              
                  <div class="tab-content">
                    <form id="addLead" action="<?php echo e(route('lead.updatelead',$lead_info->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="card-body">
                        <div class="row mt-2">
                        <div class="col-lg-12"><h3>Lead Info</h3> <hr/></div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="lead_name">Lead Name</label>
                                    <input type="text" name="lead_name" class="form-control" value="<?php echo e(!empty($lead_info['lead_name']) ? $lead_info['lead_name'] : ''); ?>" id="lead_name" placeholder="Enter Name">
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="email">Email address</label>
                                    <input type="email" name="email" class="form-control emailValid" value="<?php echo e(!empty($lead_info['email']) ? $lead_info['email'] : ''); ?>" id="email" placeholder="Enter Email">
                                    <span class="error-message-email" style="color: red"></span>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" name="phone" class="form-control mobValid" value="<?php echo e(!empty($lead_info['phone']) ? $lead_info['phone'] : ''); ?>" id="phone" placeholder="Phone number">
                                        <span class="error-message-mob text-danger"></span>
                                      </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="alternate_phone">Alternate Phone Number</label>
                                        <input type="text" name="alternate_phone" class="form-control mobValid" value="<?php echo e(!empty($lead_info['alternate_phone']) ? $lead_info['alternate_phone'] : ''); ?>" id="alternate_phone" placeholder="Alternate number">
                                        <span class="error-message-mob text-danger"></span>
                                      </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="address1">Address 1</label>
                                        <input type="text" name="address1" class="form-control"
                                            value="<?php echo e(!empty($lead_info['address1']) ? $lead_info['address1'] : ''); ?>"
                                            id="address1" placeholder="Enter Address">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="address2">Address 2</label>
                                        <input type="text" name="address2" class="form-control"
                                            value="<?php echo e(!empty($lead_info['address2']) ? $lead_info['address2'] : ''); ?>"
                                            id="address2" placeholder="Enter Address">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="country">Country</label>
                                        <input type="text" name="country" class="form-control" value="<?php echo e(!empty($lead_info['country']) ? $lead_info['country'] : ''); ?>" id="country" placeholder="Enter Country">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="state">State</label>
                                      <input type="text" name="state" class="form-control" value="<?php echo e(!empty($lead_info['state']) ? $lead_info['state'] : ''); ?>" id="state" placeholder="Enter State">
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="district">District</label>
                                      <input type="text" name="district" class="form-control" value="<?php echo e(!empty($lead_info['district']) ? $lead_info['district'] : ''); ?>" id="district" placeholder="Enter district">
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="pincode">Pincode</label>
                                      <input type="text" name="pincode" class="form-control" value="<?php echo e(!empty($lead_info['pincode']) ? $lead_info['pincode'] : ''); ?>" id="pincode" placeholder="Enter Pincode">
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <!-- <label for="source">Source</label>
                                      <input type="text" name="source" class="form-control" value="<?php echo e(!empty($lead_info['source']) ? $lead_info['source'] : ''); ?>" id="source" placeholder="Enter Source"> -->
                                      <label for="source">Source</label>
                                      <select class="form-control" name="source">
                                          <option value="">Select</option>
                                          <option value="website" <?php if($lead_info->source == 'website'): ?> selected <?php endif; ?>>Website</option>
                                          <option value="social_media" <?php if($lead_info->source == 'social_media'): ?> selected <?php endif; ?>>Social Media</option>
                                          <option value="email_campaigns" <?php if($lead_info->source == 'email_campaigns'): ?> selected <?php endif; ?>>Email Campaigns</option>
                                          <option value="google_ads" <?php if($lead_info->source == 'google_ads'): ?> selected <?php endif; ?>>Google Ads</option>
                                          <option value="referral" <?php if($lead_info->source == 'referral'): ?> selected <?php endif; ?>>Referral </option>
                                          <option value="other" <?php if($lead_info->source == 'other'): ?> selected <?php endif; ?>>Other</option>
                                      </select>
                                    </div>
                              </div>
                            </div>
                          <div class="row mt-4">
                          <div class="col-lg-12"><h3>Course Info</h3> <hr/></div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label>Select Agent</label>
                                      <select class="form-control" name="agentId" id="agentId">
                                      <option value="">All</option>
                                          <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <option value="<?php echo e($agent->id); ?>" <?php if($lead_info->agentId == $agent->id): ?> selected <?php endif; ?>>
                                              <?php echo e($agent->name); ?>

                                          </option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label>Select List</label>
                                      <select class="form-control" name="listId" id="listId">
                                      <option value="">All</option>
                                          <?php $__currentLoopData = $lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <option value="<?php echo e($list->id); ?>" <?php if($lead_info->listId == $list->id): ?> selected <?php endif; ?>>
                                              <?php echo e($list->list_name); ?>

                                          </option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label>Select Activity</label>
                                      <select class="form-control" name="activity" id="activity">
                                      <option value="">Select</option>
                                          <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <option value="<?php echo e($activity->id); ?>" <?php if($lead_info->activity_id == $activity->id): ?> selected <?php endif; ?>>
                                              <?php echo e($activity->activity_name); ?>

                                          </option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <div class="form-group">
                                      <label>Lead Stage</label>
                                      <select class="form-control" name="lead_stage" id="lead_stage">
                                      <option value="">Select</option>
                                          <?php $__currentLoopData = $leadstages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <option value="<?php echo e($stage->id); ?>" <?php if($lead_info->leadstage_id == $stage->id): ?> selected <?php endif; ?>>
                                              <?php echo e($stage->lead_stage); ?>

                                          </option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                  </div>
                              </div>
                            </div>
                            
                            <div class="row mt-4">
                            <div class="col-lg-12"><h3>Lead Schedule Info</h3> <hr/></div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="course_looking_for">Course Looking For</label>
                                    <!-- <select class="form-control" name="course_looking_for">
                                      <option value="">Select</option>
                                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>" <?php echo e($lead_info->course_looking_for == $course->id ? 'selected' : ''); ?>>
                                              <?php echo e($course->course_name); ?>

                                        </option>                                        
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select> -->
                                    <input type="text" name="course_looking_for" class="form-control" value="<?php echo e(!empty($lead_info['course_looking_for']) ? $lead_info['course_looking_for'] : ''); ?>" id="course_looking_for" placeholder="Enter Course">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="course_suggested">Cource Suggested</label>
                                    <select class="form-control" name="course_suggested">
                                      <option value="">Select</option>
                                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>" <?php echo e($lead_info->course_suggested == $course->id ? 'selected' : ''); ?>>
                                            <?php echo e($course->course_name); ?>

                                        </option>                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <!-- <input type="text" name="course_suggested" class="form-control" value="<?php echo e(!empty($lead_info['course_suggested']) ? $lead_info['course_suggested'] : ''); ?>" id="course_suggested" placeholder="Enter Suggested Course"> -->
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="course_suggested">College</label>
                                    <select class="form-control" name="college_id">
                                      <option value="">Select</option>
                                        <?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($college->id); ?>" <?php echo e($lead_info->college_id == $college->id ? 'selected' : ''); ?>><?php echo e($college->college_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="course_suggested">University</label>
                                    <select class="form-control" name="university_id">
                                      <option value="">Select</option>
                                        <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($university->id); ?>" <?php echo e($lead_info->university_id == $university->id ? 'selected' : ''); ?>><?php echo e($university->university_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                      </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                             <div class="form-group">
                                <label for="scheduled_date">Schedule Date</label>
                                <div class="input-group date" id="scheduled_date" data-target-input="nearest">
                                <input type="text" name="sdate" id="sdate" value="<?php echo e(isset($lead_info['scheduled_date']) ? date('m/d/Y', strtotime($lead_info['scheduled_date'])) : ''); ?>" class="form-control datetimepicker-input" data-target="#sdate">
                                <div class="input-group-append" data-target="#scheduled_date" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                             </div>
                           </div>
                          </div>
                        </div>
                        <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>
                    </form> 
                </div>
              <!-- /.card -->
            </div>
              
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- jQuery -->

<!-- Page specific script -->
  <script>
$(function () {
  $('#scheduled_date').datetimepicker({
        format: 'L'
    });
  bsCustomFileInput.init();
  $('#addLead').validate({
    rules: {
        lead_name: {
        required: true,
      },
    },
    messages: {
        lead_name: {
        required: "Please upload file",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $(document).on("submit", "#addLead", function() {
      var e = this;
      $(".loader-div").show();
      $(this).find("[type='submit']").html("Saving...");

      $.ajax({
        url: $(this).attr('action'),
        data: new FormData(this),
        type: "POST",
        dataType: 'json',
        processData: false,  // Important for handling file uploads
        contentType: false,  // Important for handling file uploads
          success: function (response) {
            $(".loader-div").hide();
            if (response.status) {
              Swal.fire(response.message);
              window.location = response.redirecturl;
            }

          },
          error: function(jqXHR, textStatus, errorThrown) {
            $(".loader-div").hide();
            // Parse the JSON response from the server
            var response = jqXHR.responseJSON;

            // Check if the response has a message and alert it
            if (response && response.message) {
              
                Swal.fire(response.message);
            } else {
                // Fallback message
                Swal.fire('An error occurred. Please try again.');
            }
        }
      });
      return false;
  });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/lead/editlead.blade.php ENDPATH**/ ?>