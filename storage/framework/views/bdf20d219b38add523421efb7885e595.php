<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRM | Dashboard</title>
    <!-- jQuery -->
<script src="/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="/plugins/moment/moment.min.js"></script>
<script src="/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="/dist/js/adminlte.js"></script>
<script src="/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="/plugins/select2/js/select2.full.min.js"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="/dist/js/pages/dashboard.js"></script>
<script src="/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="/plugins/jquery-validation/additional-methods.min.js"></script>
<script src="/plugins/sweetalert2/sweetalert2.all.min.js"></script>
<script src="/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="/plugins/jszip/jszip.min.js"></script>
<script src="/plugins/pdfmake/pdfmake.min.js"></script>
<script src="/plugins/pdfmake/vfs_fonts.js"></script>
<script src="/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="/plugins/sweetalert2/sweetalert2.min.css">
  <link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <style>
    body{
      line-height:1 !important;
    }
    .cmpname {
          font-weight:900;
          font-size: 2rem !important;
          color: floralwhite;
          font-family: fangsong;
        }
    .content-header{
      padding:7px !important;
    }
    .form-group {
      margin-bottom: .5rem;
    }
    #leadtable tr {
      font-size:.9rem !important;
    }
    .chart-container {
        width: 100%;
        overflow-x: auto; /* Enable horizontal scrolling */
        overflow-y: hidden; /* Hide vertical scrollbar */
        white-space: nowrap; /* Prevent wrapping of inline elements */
        -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
    }
    
    #leadsChart {
        min-width: 300px; /* Set a minimum width to prevent collapse */
        width: 100%; /* Ensure chart takes full width of container */
        height: auto; /* Allow chart to adjust height as needed */
    }
    .card-body{
      min-height:55vh;
    }
    .custom-table th, .custom-table td {
        text-align: center; /* Center-align text in table headers and cells */
    }
    .custom-table th {
        background-color: #f8f9fa; /* Light gray background for headers */
    }

    /* Styling for small devices */
    @media (max-width: 768px) {
        .custom-table th, .custom-table td {
            padding: 0.25rem; /* Reduce padding */
            font-size: 0.8rem; /* Reduce font size */
        }
    }

    /* Styling for extra small devices */
    @media (max-width: 576px) {
        .custom-table th, .custom-table td {
            padding: 0.15rem; /* Further reduce padding */
            font-size: 0.7rem; /* Further reduce font size */
        }
        .btn{
          font-size:.7rem;
          padding:1px;
        }
        .chart-container{
          min-width:350px;
        }
        h1,  {
            font-size: 1.4rem !important;
        }
        .cmpname {
          font-weight:600;
          font-size: 1.3rem !important;
        }
    }
   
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
    .image_logo {
        width: 100%; 
        height: 80px; 
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* .cmp_logo {
        width: 90%;
        height: 90%;
        object-fit: cover;
    } */
    
</style>

<script>
    $(document).ready(function() {
    // Real-time validation for mobile number input
    $('.mobValid').on('input', function() {
        var mobileInput = $(this);
        var value = mobileInput.val();

        // Remove any non-numeric character
        var sanitizedValue = value.replace(/[^0-9]/g, '');

        // Restrict the input to 10 digits
        sanitizedValue = sanitizedValue.slice(0, 14);

        // Set the sanitized value back to the input field
        mobileInput.val(sanitizedValue);

        // Validate and display error message
        if (sanitizedValue.length < 10) {
            mobileInput.next('.error-message-mob').text("Mobile number must be minimum 10 digits.");
        } else {
            mobileInput.next('.error-message-mob').text(""); // Clear error message when valid
        }
    });

// Real-time validation for email input
$('.emailValid').on('input', function() {
        var emailInput = $(this);
        var value = emailInput.val();
        // Regular expression for validating email format
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Validate email format
        if (!emailPattern.test(value)) {
            emailInput.next('.error-message-email').text("Please enter a valid email address.");
        } else {
            emailInput.next('.error-message-email').text(""); // Clear error message when valid
        }
    });
  });
  </script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="loader-div">
    <img class="loader-img" src="/dist/img/spinner.gif" style="height: 120px;width: auto;" />
  </div>
  <?php
    $setting = App\Models\Setting::first();
  ?>
  <!-- Navbar -->
  <?php echo $__env->make('layouts.adminnavbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  
  <!-- /.navbar -->
  <?php if(Auth::user()->type === 'admin'): ?> 
  <!-- Main Sidebar Container -->
    <?php echo $__env->make('layouts.adminsidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php elseif(Auth::user()->type === 'agent'): ?>
  <?php echo $__env->make('layouts.usersidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>
  <?php echo $__env->yieldContent('content'); ?>
  
  <?php echo $__env->make('layouts.adminfooter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  
</div>
<!-- ./wrapper -->
  
</body>
</html>
<?php /**PATH /home/edguidei/public_html/crm/resources/views/admindashboard.blade.php ENDPATH**/ ?>