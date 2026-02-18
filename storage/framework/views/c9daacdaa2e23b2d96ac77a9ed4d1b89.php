<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Course</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Course</li>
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
                <h3 class="card-title"><?php echo e(isset($course_info) ? 'Update Course' : 'Add Course'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($course_info)): ?>
                  <form id="courseForm" method="POST" action="<?php echo e(route('course.update', $course_info->id)); ?>">
              <?php else: ?>
                  <form id="courseForm" method="POST" action="<?php echo e(route('course.store')); ?>">
              <?php endif; ?>
              <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="course_name">Course Name</label>
                                <input type="text" name="course_name" value="<?php echo e(!empty($course_info) ? $course_info['course_name'] : ''); ?>" class="form-control" id="course_name" placeholder="Enter Course Name">
                            </div>
                        </div>
                       
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="duration">Course duration</label>
                                <input type="text" name="duration" value="<?php echo e(!empty($course_info) ? $course_info['duration'] : ''); ?>" class="form-control" id="duration" placeholder="Enter Duration">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="fees">Course fee</label>
                                <input type="text" name="fees" value="<?php echo e(!empty($course_info) ? $course_info['fees'] : ''); ?>" class="form-control" id="fees" placeholder="Enter Fee">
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
  $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
  $(document).on("submit", "#courseForm", function() {
          var e = this;
          $('.error-message').remove();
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/course/addcourse.blade.php ENDPATH**/ ?>