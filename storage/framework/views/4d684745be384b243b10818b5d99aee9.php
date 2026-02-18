<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRM | Login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
  <style>
    .loader-div {
			display: none;
			position: fixed;
			margin: 0px;
			padding: 0px;
			right: 0px;
			top: 0px;
			width: 100%;
			height: 100%;
			background-color: #fff;
			z-index: 30001;
			opacity: 0.4;
		}
		.loader-img {
			position: absolute;
			top: 0;
			bottom: 0;
			left: 0;
			right: 0;
			margin: auto;
		}
  </style>
</head>
<body class="hold-transition sidebar-mini" style="background:#91bb98;">
<div class="wrapper">
<div class="loader-div">
    <img class="loader-img" src="/dist/img/spinner.gif" style="height: 120px;width: auto;" />
  </div>
  <!-- Content Wrapper. Contains page content -->
    <!-- Content Header (Page header) -->
    <section class="content">
      <div class="container-fluid">
        <div class="row mt-5">
          <div class="col-md-5 m-auto">
            <!-- general form elements -->
            <div class="card card-cyan mt-5" style="border-radius:10%">
              <div class="card-header">
                <h3 class="text-center">SIGN IN</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method='POST' action="<?php echo e(route('login.post')); ?>" id="loginForm">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                <div id="show-error" style="color: red"></div>
                    <div class="row justify-content-center">
                        <div class="col-md-6"> <!-- Adjust the column size based on your requirement -->
                         <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control emailValid" name="email" id="email" placeholder="Enter email">
                            <span class="text-danger error-text email_error error-message-email" style="color: red"></span>
                          </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-6"> <!-- Adjust the column size based on your requirement -->
                          <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                            <span class="text-danger error-text password_error" style="color: red"></span>
                            <span class="text-danger error-text credential_error" style="color: red"></span>

                          </div>
                        </div>
                    </div>
                    
                   
                    <div class="row justify-content-center">
                              <div class="col-md-6 offset-md-4">
                                  <div class="checkbox">
                                      <label>
                                          <input type="checkbox" name="remember" id="remember"> Remember Me
                                      </label>
                                  </div>
                              </div>
                          </div>
                    </div>


                <div class="card-footer text-center">
                  <button type="submit" class="btn btn-primary top-100 w-25">Login</button>
                </div>
              </form>
            </div>
          </div>
          
        </div>
      </div>
    </section>
</div>

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- bs-custom-file-input -->
<script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<!-- Page specific script -->
<script src="/plugins/sweetalert2/sweetalert2.all.min.js"></script>
<script src="/plugins/sweetalert2/sweetalert2.min.js"></script>
<script>
  
$(function () {
  bsCustomFileInput.init();
});
</script>
<script type="text/javascript">
 
 $(document).ready(function () {
    // Reload Captcha on button click
    $(document).on("click", "#reloadCaptcha", function () {
        $.ajax({
            type: "GET",
            url: "/reload-captcha",
            dataType: "json",
            success: function (data) {
                $(".captcha span").html(data.captcha);
            },
            error: function () {
                Swal.fire("Error", "Failed to reload captcha. Please try again.", "error");
            }
        });
    });

    // Login form submission
    $(document).on("submit", "#loginForm", function (e) {
        e.preventDefault();
        let form = $(this);

        $(".loader-div").show(); // Show loader
        $(".error-text").html(""); // Clear previous errors

        $.ajax({
            url: form.attr("action"),
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                $(".loader-div").hide(); // Hide loader

                if (response.status) {
                    window.location.href = response.redirect; // Redirect on success
                } else {
                    displayErrors(response.errors); // Show validation errors
                    $("#reloadCaptcha").click(); // Reload captcha on failure
                }
            },
            error: function (jqXHR) {
                $(".loader-div").hide(); // Hide loader
                let response = jqXHR.responseJSON;

                if (response && response.errors) {
                    displayErrors(response.errors); // Show validation errors
                } else if (response && response.message) {
                    $("span.credential_error").text(response.message);
                } else {
                    Swal.fire("Error", "An unexpected error occurred. Please try again.", "error");
                }

                $("#reloadCaptcha").click(); // Reload captcha after failure
            }
        });
    });

    // Function to display validation errors
    function displayErrors(errors) {
        $.each(errors, function (prefix, val) {
            $("span." + prefix + "_error").text(val[0]);
        });
    }
});


</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\crm-orginal\resources\views/login.blade.php ENDPATH**/ ?>