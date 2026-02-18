<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Agent</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Agent</li>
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
                <h3 class="card-title"><?php echo e(!empty($lists_info) ? 'Update Agent' : 'Add Agent'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($lists_info)): ?>
                  <form id="agentForm" method="POST" action="<?php echo e(route('agent.update', $lists_info->id)); ?>" autocomplete="false">
              <?php else: ?>
                  <form id="agentForm" method="POST" action="<?php echo e(route('agent.saveagent')); ?>" autocomplete="false">
              <?php endif; ?>
              <?php echo csrf_field(); ?>
                <input type="hidden" name="edit_list_id" value="<?php echo e(!empty($lists_info) ? $lists_info['id'] : ''); ?>"/>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="agentname">Agent Name</label>
                                <input type="text" name="agentname" class="form-control" value="<?php echo e(!empty($lists_info['name']) ? $lists_info['name'] : ''); ?>" id="agentname" placeholder="Enter Agent Name">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="agentemail">Email address</label>
                                <input type="email" name="agentemail" class="form-control emailValid" value="<?php echo e(!empty($lists_info['email']) ? $lists_info['email'] : ''); ?>" id="agentemail" placeholder="Enter email" autocomplete="new-email">
                                <span class="error-message-email" style="color: red"></span>
                              </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="phonenumber">Phone Number</label>
                                <input type="text" name="phonenumber" class="form-control mobValid" value="<?php echo e(!empty($lists_info['phonenumber']) ? $lists_info['phonenumber'] : ''); ?>" id="phonenumber" placeholder="Phone number">
                                <span class="error-message-mob text-danger"></span>
                              </div>
                        </div>
                        <div class="col-lg-4">
                        <div class="form-group">
                                <label for="agentpassword">Password</label>
                                <input type="password" name="agentpassword" class="form-control" value="<?php echo e(!empty($lists_info['password']) ? $lists_info['password'] : ''); ?>" id="agentpassword" placeholder="Password" autocomplete="new-password" >
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <?php if(!empty($lists_info)): ?>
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
$(function () {
  $(document).on("submit", "#agentForm", function() {
      $(".loader-div").show();
          var e = this;
  
          $(this).find("[type='submit']").html("Saving...");
          $('.error-message').remove();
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
                          inputField.after('<span class="error-message text-danger">' + messages[0] + '</span>');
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/agent/addagent.blade.php ENDPATH**/ ?>