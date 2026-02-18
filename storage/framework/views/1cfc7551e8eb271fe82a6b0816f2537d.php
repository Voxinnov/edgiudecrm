<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add University</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><?php echo e(isset($university_info) ? 'Update University' : 'Add University'); ?></li>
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
                <h3 class="card-title"><?php echo e(isset($university_info) ? 'Update University' : 'Add University'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($university_info)): ?>
              <form id="universityForm" method="POST" action="<?php echo e(route('university.update',$university_info->id)); ?>">
              <?php else: ?>
              <form id="universityForm" method="POST" action="<?php echo e(route('university.store')); ?>">
              <?php endif; ?>
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">University Name</label>
                                <input type="text" name="university_name" value="<?php echo e(!empty($university_info['university_name']) ? $university_info['university_name'] : ''); ?>" class="form-control" id="university_name" placeholder="Enter University">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="short_name">Short Name</label>
                                <input type="text" name="short_name" value="<?php echo e(!empty($university_info['short_name']) ? $university_info['short_name'] : ''); ?>" class="form-control" id="short_name" placeholder="Enter Short Name">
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
  $(document).on("submit", "#universityForm", function() {
          var e = this;
          $(".loader-div").show();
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/university/adduniversity.blade.php ENDPATH**/ ?>