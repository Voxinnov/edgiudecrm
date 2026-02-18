<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
    <div class="image_logo brand-text">
        <?php if($setting && !empty($setting->company_logo)): ?>
            <img src="<?php echo e(asset('storage/logos/' . basename($setting->company_logo))); ?>" class="cmp_logo" alt="Company Logo">
        <?php else: ?>
        <img src="/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <?php endif; ?>
       
    </div>
    <div class="cmp_name d-flex mt-2">
        <div class="brand-text font-bold" style="margin:0 auto; font-weight:bolder;"><?php echo e($setting->company_name??''); ?></div>
    </div>
    </a>
    <div class="sidebar" style="height: calc(100vh - (10.5rem + 1px)) !important;">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="admin" class="d-block">Admin Dashboard</a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
               <li class="nav-item  <?php echo e(isset($mainmenu) && $mainmenu=='list' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='list' ? 'active':''); ?>">
              <i class="nav-icon fas fa-copy"></i>
              <p>
              Campaign
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/createlist" class="nav-link <?php echo e(isset($submenu) && $submenu=='addlist' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Campaign Creation</p>
                </a>
              </li>
              <li class="nav-item ">
                <a href="/lists" class="nav-link <?php echo e(isset($submenu) && $submenu=='list' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Campaign Lists</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item  <?php echo e(isset($mainmenu) && $mainmenu=='agent' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='agent' ? 'active':''); ?>">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Agent
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/createagent" class="nav-link <?php echo e(isset($submenu) && $submenu=='addagent' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Agent creation</p>
                </a>
              </li>
              <li class="nav-item ">
                <a href="/listagent" class="nav-link <?php echo e(isset($submenu) && $submenu=='listagent' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Agent List</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item  <?php echo e(isset($mainmenu) && $mainmenu=='template' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='template' ? 'active':''); ?>">
              <i class="nav-icon fas fa-comment"></i>
              <p>
              Templates
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/templatecreate" class="nav-link <?php echo e(isset($submenu) && $submenu=='addtemplate' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Template creation</p>
                </a>
              </li>
              <li class="nav-item ">
                <a href="/templatelist" class="nav-link <?php echo e(isset($submenu) && $submenu=='listtemplate' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Template List</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='leads' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='leads' ? 'active':''); ?>">
              <i class="nav-icon fas fa-handshake"></i>
              <p>
                Lead
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/addleads" class="nav-link <?php echo e(isset($submenu) && $submenu=='addlead' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Leads</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/listleads" class="nav-link  <?php echo e(isset($submenu) && $submenu=='listlead' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List Leads</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='university' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='university' ? 'active':''); ?>">
              <i class="nav-icon ion ion-university"></i>
              <p>
                University
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/adduniversity" class="nav-link  <?php echo e(isset($submenu) && $submenu=='adduniversity' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add University</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/listuniversity" class="nav-link  <?php echo e(isset($submenu) && $submenu=='listuniversity' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List University</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='college' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='college' ? 'active':''); ?>">
              <i class="nav-icon fas fa-university"></i>
              <p>
                College
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/addcollege" class="nav-link  <?php echo e(isset($submenu) && $submenu=='addcollege' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add College</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/listcollege" class="nav-link  <?php echo e(isset($submenu) && $submenu=='listcollege' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List College</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='courses' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='courses' ? 'active':''); ?>">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Course
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/addcourse" class="nav-link  <?php echo e(isset($submenu) && $submenu=='courseadd' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Course</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/listcourse" class="nav-link  <?php echo e(isset($submenu) && $submenu=='courselist' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List Course</p>
                </a>
              </li>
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
                <a href="/addcustomer" class="nav-link <?php echo e(isset($submenu) && $submenu=='addcustomers' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Customers</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/customers" class="nav-link <?php echo e(isset($submenu) && $submenu=='customers' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Customers List</p>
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
                <a href="/settings" class="nav-link  <?php echo e(isset($submenu) && $submenu=='account' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Reset Account</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/listactivity" class="nav-link  <?php echo e(isset($submenu) && $submenu=='listactivity' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Activity</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/leadstages" class="nav-link  <?php echo e(isset($submenu) && $submenu=='leadstages' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lead Stages</p>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="nav-item <?php echo e(isset($mainmenu) && $mainmenu=='reports' ? 'menu-open':''); ?>">
            <a href="#" class="nav-link <?php echo e(isset($mainmenu) && $mainmenu=='reports' ? 'active':''); ?>">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>
              Reports
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'lead-source'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='leadsource' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lead Source Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'sales-conversion'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='conversion' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lead Conversion Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/reports/lead-status/filter" class="nav-link  <?php echo e(isset($submenu) && $submenu=='leadstatus' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lead Status Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'agent-performance'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='agentperformance' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Agent Performance Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'lost-lead-report'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='lostleads' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lost Lead Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'followups'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='followupsreport' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Follow Up Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'customers'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='calllogreports' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Customer Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(route('reports.filter', ['type' => 'login'])); ?>" class="nav-link  <?php echo e(isset($submenu) && $submenu=='loginreports' ? 'active':''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Login Report</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside><?php /**PATH C:\xampp\htdocs\crm-orginal\resources\views/layouts/adminsidebar.blade.php ENDPATH**/ ?>