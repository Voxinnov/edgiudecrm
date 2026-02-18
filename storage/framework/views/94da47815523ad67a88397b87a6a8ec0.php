<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Customer</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Customer</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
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
                <h3 class="card-title"><?php echo e(!empty($customer_info) ? 'Update Customer' : 'Add Customer'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($customer_info)): ?>
                  <form id="customerForm" method="POST" action="<?php echo e(route('usercreatedcustomer.update', $customer_info->id)); ?>" autocomplete="true">
              <?php else: ?>
                  <form id="customerForm" method="POST" action="<?php echo e(route('usercreatedcustomer.store')); ?>" autocomplete="true">
              <?php endif; ?>
              <?php echo csrf_field(); ?>
                <input type="hidden" name="edit_list_id" value="<?php echo e(!empty($customer_info) ? $customer_info['id'] : ''); ?>"/>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="customer_name">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" value="<?php echo e(!empty($customer_info['customer_name']) ? $customer_info['customer_name'] : ''); ?>" id="customer_name" placeholder="Enter Customer Name">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="customer_email">Email address</label>
                                <input type="email" name="customer_email" class="form-control emailValid" value="<?php echo e(!empty($customer_info['customer_email']) ? $customer_info['customer_email'] : ''); ?>" id="customer_email" placeholder="Enter email" autocomplete="new-email">
                                <span class="error-message-email" style="color: red"></span>
                              </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="customer_phone">Phone Number</label>
                                <input type="text" name="customer_phone" class="form-control mobValid" value="<?php echo e(!empty($customer_info['customer_phone']) ? $customer_info['customer_phone'] : ''); ?>" id="customer_phone" placeholder="Phone number">
                                <span class="error-message-mob text-danger"></span>
                              </div>
                        </div>
                        
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="course_admitted">Select Course</label>
                                <select class="form-control" name="course_admitted" id="course_admitted">
                                <option value="">Select...</option>
                                  <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <option value="<?php echo e($course->id); ?>" <?php echo e(!empty($customer_info)&&$course->id == $customer_info->course_admitted ? 'selected' : ''); ?>><?php echo e($course->course_name); ?></option>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="college_admitted">Select College</label>
                                <select class="form-control" name="college_admitted" id="college_admitted">
                                <option value="">Select...</option>
                                  <?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <option value="<?php echo e($college->id); ?>" <?php echo e(!empty($customer_info)&&$college->id == $customer_info->college_admitted ? 'selected' : ''); ?>><?php echo e($college->college_name); ?></option>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="university_admitted">Select University</label>
                                <select class="form-control" name="university_admitted" id="university_admitted">
                                <option value="">Select...</option>
                                  <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <option value="<?php echo e($university->id); ?>" <?php echo e(!empty($customer_info)&&$university->id == $customer_info->university_admitted ? 'selected' : ''); ?>><?php echo e($university->university_name); ?></option>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="fee_paid">Fees Paid</label>
                                <input type="text" name="fee_paid" class="form-control" value="<?php echo e(!empty($customer_info['fee_paid']) ? $customer_info['fee_paid'] : ''); ?>" id="fee_paid" placeholder="Enter Fees Paid">
                            </div>
                        </div>
                    </div>
                    <h4 class='mt-3'>Permanent Address</h4>
                    <div class="row">
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_address1">Address1</label>
                                <input type="text" name="p_address1" class="form-control" value="<?php echo e(!empty($customer_info['p_address1']) ? $customer_info['p_address1'] : ''); ?>" id="p_address1" placeholder="Address1">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_address2">Address2</label>
                                <input type="text" name="p_address2" class="form-control" value="<?php echo e(!empty($customer_info['p_address2']) ? $customer_info['p_address2'] : ''); ?>" id="p_address2" placeholder="Address2">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_city">City</label>
                                <input type="text" name="p_city" class="form-control" value="<?php echo e(!empty($customer_info['p_city']) ? $customer_info['p_city'] : ''); ?>" id="p_city" placeholder="City">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_state">State</label>
                                <input type="text" name="p_state" class="form-control" value="<?php echo e(!empty($customer_info['p_state']) ? $customer_info['p_state'] : ''); ?>" id="p_state" placeholder="State">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_country">Country</label>
                                <input type="text" name="p_country" class="form-control" value="<?php echo e(!empty($customer_info['p_country']) ? $customer_info['p_country'] : ''); ?>" id="p_country" placeholder="Country">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="p_pincode">Pin Code</label>
                                <input type="text" name="p_pincode" class="form-control" value="<?php echo e(!empty($customer_info['p_pincode']) ? $customer_info['p_pincode'] : ''); ?>" id="p_pincode" placeholder="Pin code">
                            </div>
                        </div>
                    </div>
                    <h4 class='mt-3'>Communication Address</h4>
                    <div class="row">
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_address1">Address1</label>
                                <input type="text" name="c_address1" class="form-control" value="<?php echo e(!empty($customer_info['c_address1']) ? $customer_info['c_address1'] : ''); ?>" id="c_address1" placeholder="Address1">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_address2">Address2</label>
                                <input type="text" name="c_address2" class="form-control" value="<?php echo e(!empty($customer_info['c_address2']) ? $customer_info['c_address2'] : ''); ?>" id="c_address2" placeholder="Address2">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_city">City</label>
                                <input type="text" name="c_city" class="form-control" value="<?php echo e(!empty($customer_info['c_city']) ? $customer_info['c_city'] : ''); ?>" id="c_city" placeholder="City">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_state">State</label>
                                <input type="text" name="c_state" class="form-control" value="<?php echo e(!empty($customer_info['c_state']) ? $customer_info['c_state'] : ''); ?>" id="c_state" placeholder="State">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_country">Country</label>
                                <input type="text" name="c_country" class="form-control" value="<?php echo e(!empty($customer_info['c_country']) ? $customer_info['c_country'] : ''); ?>" id="c_country" placeholder="Country">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label for="c_pincode">Pin Code</label>
                                <input type="text" name="c_pincode" class="form-control" value="<?php echo e(!empty($customer_info['c_pincode']) ? $customer_info['c_pincode'] : ''); ?>" id="c_pincode" placeholder="Pin code">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <?php if(!empty($customer_info)): ?>
                  <button type="submit" class="btn btn-primary">Update</button>
                  <?php else: ?>
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <?php endif; ?>
                  
                </div>
              </form>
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
 
  $(document).on("submit", "#customerForm", function() {
          var e = this;
          $('.error-message').remove();
          $(".loader-div").hide();
          $(this).find("[type='submit']").html("Saving...");
  
          $.ajax({
              url: $(this).attr('action'),
              data: $(this).serialize(),
              type: "POST",
              dataType: 'json',
              success: function (response) {
                
                if (response.status) {
                    window.location = response.redirecturl;
                }

              },
              error: function(xhr) {
                  $(".loader-div").hide();
                    $(e).find("[type='submit']").html("Submit").prop('disabled', false);
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            var inputField = $('[name=' + field + ']');
                            inputField.after('<span class="error-message text-danger">' + messages[0] + '</span>');
                        });
                    } else {
                        alert('An unexpected error occurred: ' + xhr.responseJSON.message);
                    }
                }
          });
  
          return false;
      });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/user/addcustomer.blade.php ENDPATH**/ ?>