<nav class="main-header navbar navbar-expand navbar-light bg-success">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
          <div><span class="cmpname" class=""><?php echo e($setting->company_name??''); ?></span></div>
      </li>
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      
      <li class="nav-item">
        <!-- <a class="nav-link" href="/logout" role="button"> -->
        <a class="nav-link" href="<?php echo e(route('logout')); ?>" data-title="Logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i>
            </a>
          <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
              <?php echo csrf_field(); ?>
          </form>
        </a>
      </li>
    </ul>
  </nav><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/adminnavbar.blade.php ENDPATH**/ ?>