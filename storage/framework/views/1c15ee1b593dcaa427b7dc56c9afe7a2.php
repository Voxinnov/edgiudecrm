<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add College</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><?php echo e(isset($college_info) ? 'Update College' : 'Add College'); ?></li>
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
                <h3 class="card-title"><?php echo e(isset($college_info) ? 'Update College' : 'Add College'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($college_info)): ?>
              <form id="collegeForm" method="POST" action="<?php echo e(route('college.update',$college_info->id)); ?>">
              <?php else: ?>
              <form id="collegeForm" method="POST" action="<?php echo e(route('college.store')); ?>">
              <?php endif; ?>
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="college_name">College Name</label>
                                <input type="text" name="college_name" value="<?php echo e(!empty($college_info['college_name']) ? $college_info['college_name'] : ''); ?>" class="form-control" id="college_name" placeholder="Enter College">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" name="country" value="<?php echo e(!empty($college_info['country']) ? $college_info['country'] : ''); ?>" class="form-control" id="country" placeholder="Enter Country">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" name="state" value="<?php echo e(!empty($college_info['state']) ? $college_info['state'] : ''); ?>" class="form-control" id="state" placeholder="Enter State">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" name="city" value="<?php echo e(!empty($college_info['city']) ? $college_info['city'] : ''); ?>" class="form-control" id="city" placeholder="Enter City">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="street">Street</label>
                                <input type="text" name="street" value="<?php echo e(!empty($college_info['street']) ? $college_info['street'] : ''); ?>" class="form-control" id="street" placeholder="Enter Street">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="v">Zip Code</label>
                                <input type="text" name="postal_code" value="<?php echo e(!empty($college_info['postal_code']) ? $college_info['postal_code'] : ''); ?>" class="form-control" id="postal_code" placeholder="Enter Zip Code">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" name="email" value="<?php echo e(!empty($college_info['email']) ? $college_info['email'] : ''); ?>" class="form-control validEmail" id="email" placeholder="Enter Email">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Phone Number</label>
                                <input type="text" name="phone" value="<?php echo e(!empty($college_info['phone']) ? $college_info['phone'] : ''); ?>" class="form-control mobValid" id="phone" placeholder="Enter Phone Number">
                                <span class="error-message-mob text-danger"></span>
                              </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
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
$(function () {
  
  $(document).on("submit", "#collegeForm", function() {
          var e = this;
          $('.error-message').remove();
          $(this).find("[type='submit']").html("Saving...");
          $(".loader-div").show();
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

              },
              error: function(xhr) {
                $(".loader-div").hide();
                  $(e).find("[type='submit']").html("Submit").prop('disabled', false);
                  if (xhr.status === 422) {
                      var errors = xhr.responseJSON.errors;
                      $.each(errors, function(field, messages) {
                          var inputField = $('[name=' + field + ']');
                          inputField.after('<span class="error-message text-danger error-message-mob">' + messages[0] + '</span>');
                      });
                  } else {
                      alert('An unexpected error occurred: ' + xhr.responseJSON.message);
                  }
              }
          });
  
          return false;
      });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/college/addcollege.blade.php ENDPATH**/ ?>