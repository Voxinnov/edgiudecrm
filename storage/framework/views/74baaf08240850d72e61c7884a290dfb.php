<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/dist/img/AdminLTELogo.jpg" class="brand-link">
      <img src="/dist/img/AdminLTELogo.jpg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">CRM </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="/agent" class="d-block">User Dashboard</a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item  <?php echo e(isset($mainmenu) && $mainmenu=='leads' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='leads' ? 'active':''); ?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                Leads
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               
              <li class="nav-item">
                <a href="/user/addleads" class="nav-link <?php echo e(isset($submenu) && $submenu=='addlead' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Leads</p>
                </a>
              </li>  
              <li class="nav-item">
                <a href="/user/leadlist" class="nav-link <?php echo e(isset($submenu) && $submenu=='listlead' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>My Leads</p>
                </a>
              </li>   
              <li class="nav-item">
                <a href="/user/listleads" class="nav-link <?php echo e(isset($submenu) && $submenu=='listleads' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Created Leads</p>
                </a>
              </li>       
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu == 'activity' ? 'menu-open' : ''); ?>">
                <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu == 'activity' ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-copy"></i>
                    <p>
                        Activity
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <?php if(isset($activities) && $activities->count()): ?>
        <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item">
                            <a href="<?php echo e(url('activity/' . $activity->id)); ?>" class="nav-link <?php echo e(isset($submenu) && $submenu == 'activity_' . $activity->id ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p><?php echo e($activity->activity_name); ?></p>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <li class="nav-item">
            <p class="nav-link text-muted">No activities available</p>
        </li>
    <?php endif; ?>
                </ul>
            </li>
            <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='customers' ? 'menu-open':''); ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon ion ion-person-add"></i>
                <p>
                Customers
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="/user/addcustomer" class="nav-link <?php echo e(isset($submenu) && $submenu=='addcustomer' ? 'active':''); ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Add Customers</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="/user/customers" class="nav-link <?php echo e(isset($submenu) && $submenu=='customers' ? 'active':''); ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Customers List</p>
                  </a>
                </li>
                
              </ul>
            </li>
            <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='followups' ? 'menu-open':''); ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon ion ion-person-add"></i>
                <p>
                Follow Ups
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="/user/followups" class="nav-link <?php echo e(isset($submenu) && $submenu=='followuplist' ? 'active':''); ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Follow Ups</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='settings' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='settings' ? 'active':''); ?>">
              <i class="nav-icon fas fa-cog"></i>
              <p>
              Settings
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/user/settings" class="nav-link  <?php echo e(isset($submenu) && $submenu=='account' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Reset Account</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/usersidebar.blade.php ENDPATH**/ ?>