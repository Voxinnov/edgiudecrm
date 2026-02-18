<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Campaign</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Campaign</li>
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
                <h3 class="card-title"><?php echo e(!empty($lists_info) ? 'Update Campaign' : 'Add Campaign'); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php if(!empty($lists_info)): ?>
                  <form id="listForm" method="POST" action="<?php echo e(route('list.update', $lists_info->id)); ?>" autocomplete="off">
              <?php else: ?>
                  <form id="listForm" method="POST" action="<?php echo e(route('list.savelist')); ?>" autocomplete="off">
              <?php endif; ?>
              <?php echo csrf_field(); ?>
                <input type="hidden" name="edit_list_id" value="<?php echo e(!empty($lists_info) ? $lists_info['id'] : ''); ?>"/>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="listname">Campaign Name</label>
                                <input type="text" name="listname" class="form-control" value="<?php echo e(!empty($lists_info['list_name']) ? $lists_info['list_name'] : ''); ?>" id="listname" placeholder="Enter Campaign Name">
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

<script>
  $(function () {
    $(document).on("submit", "#listForm", function() {
      var e = this;
      $(".loader-div").show();
      $(this).find("[type='submit']").html("Saving...").prop('disabled', true);

      $('.error-message').remove();

      $.ajax({
          url: $(this).attr('action'),
          data: $(this).serialize(),
          type: "POST",
          dataType: 'json',
          success: function(response) {
            $(".loader-div").hide();
              $(e).find("[type='submit']").html("Submit").prop('disabled', false);

              if (response.status) {
                  window.location = response.redirecturl;
              } else {
                  alert(response.message); 
              }
          },
          error: function(xhr) {
            $(".loader-div").hide();
              $(e).find("[type='submit']").html("Submit").prop('disabled', false);
              if (xhr.status === 422) {
                  var errors = xhr.responseJSON.errors;
                  $.each(errors, function(field, messages) {
                      var inputField = $('[name=' + field + ']');
                      inputField.after('<span class="error-message" style="color:red;">' + messages[0] + '</span>');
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/list/addlist.blade.php ENDPATH**/ ?>