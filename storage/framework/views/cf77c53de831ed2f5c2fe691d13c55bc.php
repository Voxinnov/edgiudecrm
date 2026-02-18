<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Settings</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Settings</li>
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
                <h3 class="card-title">Profile Settings</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="settingsForm" method="POST" action="<?php echo e(route('usersettings.userupdate')); ?>">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                <h3>User Info</h3>
                  <hr>
                    <div class="row mb-5">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="email">User Email</label>
                                <input type="text" name="email" value="<?php echo e(!empty($user_info['email']) ? $user_info['email'] : ''); ?>" class="form-control emailValid" id="email" >
                                <span class="text-danger error-text email_error error-message-email" style="color: red"></span>

                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" name="password" value="<?php echo e(!empty($user_info['password']) ? $user_info['password'] : ''); ?>" class="form-control" id="password" placeholder="Enter Password">
                                <span class="text-danger error-text password_error" style="color: red"></span>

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
  bsCustomFileInput.init();
  $('#settingsForm').validate({
    rules: {
      email: {
        required: true,
      },
      password: {
        required: true,
      }
    },
    messages: {
      email: {
        required: "Please Enter Email",
      },
      password: {
        required: "Please Enter Password",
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
  $(document).on("submit", "#settingsForm", function(event) {
    event.preventDefault(); // Prevent the default form submission

    var form = this;
    $('.error-text').text(''); // Clear error texts
    $(".loader-div").show(); // Show loader

    // Create a new FormData object
    var formData = new FormData(form);

    // Send form data using AJAX
    $.ajax({
        url: $(form).attr('action'),
        data: formData,
        type: "POST",
        dataType: 'json',
        processData: false, // Important! Prevent jQuery from processing the data
        contentType: false, // Important! Prevent jQuery from setting content type header
        success: function(response) {
            $(".loader-div").hide(); // Hide loader

            if (response.status) {
                Swal.fire(response.data); // Show success message
            } else {
                $.each(response.errors, function(prefix, val) {
                    $('span.' + prefix + '_error').text(val[0]); // Display errors
                });
            }
        },
        error: function(xhr, status, error) {
            $(".loader-div").hide(); // Hide loader on error
            console.log(error); // Log any errors
        }
    });

    return false; // Prevent normal form submission
});

});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/user/usersettings.blade.php ENDPATH**/ ?>