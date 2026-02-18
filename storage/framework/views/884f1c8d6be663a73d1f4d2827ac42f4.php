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
              <form id="settingsForm" method="POST" action="<?php echo e(route('settings.update')); ?>">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                <h3>Admin Info</h3>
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
                    <h3>Company Info</h3>
                    <hr>
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="<?php echo e(!empty($company_info['company_name']) ? $company_info['company_name'] : ''); ?>" id="company_name" placeholder="Enter Company Name">
                            </div>
                        </div>
                        <div class="col-lg-5">
                          <div class="form-group">
                              <label>Company Logo(<span class="text-danger">*</span>jpg, jpeg, png only)</label>
                              <div class="custom-file">
                                  <input type="file" class="custom-file-input" id="company_logo" name="company_logo">
                                  <label class="custom-file-label" for="company_logo">Choose file</label>
                              </div>
                              <?php if(isset($company_info) && isset($company_info->company_logo)): ?>
                              <div class="mt-2">
                                  <img src="<?php echo e(asset('storage/logos/' . basename($company_info->company_logo))); ?>" alt="Company Logo" style="max-width: 100px; max-height: 100px;">
                              </div>
                              <?php endif; ?>
                          </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_email">Company Email</label>
                                <input type="text" name="company_email" value="<?php echo e(!empty($company_info['company_email']) ? $company_info['company_email'] : ''); ?>" class="form-control emailValid" id="email" >
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_contact_number">Company Phone Number</label>
                                <input type="text" name="company_contact_number" class="form-control mobValid" value="<?php echo e(!empty($company_info['company_contact_number']) ? $company_info['company_contact_number'] : ''); ?>" id="company_contact_number" placeholder="Phone number">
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/settings/settings.blade.php ENDPATH**/ ?>