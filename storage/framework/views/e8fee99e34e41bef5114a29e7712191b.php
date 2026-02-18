<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Campaign</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Campaigns</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="<?php echo e(route('listsearch')); ?>" method="GET" class="mb-3 pl-2">
            <div class="d-flex">
                <input class="form-control" type="text" name="list_search" id="list_search_input" value="<?php echo e(request()->input('list_search')); ?>" placeholder="Enter your search query">
                <button type="submit" class="btn-warning ml-2">Search</button>
                <button type="button" onclick="clearSearch()" class="btn-primary ml-2">Reset</button>
              </div>
          </form>
            
          <div class="col-md-12">
            
            <div class="card">
              
              <!-- /.card-header -->
              <div class="card-body p-0 table-responsive">
                <table class="table table-bordered table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width:10px">#</th>
                      <th>Campaign Name</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if($lists_info): ?>
                    <?php $__currentLoopData = $lists_info; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($list->list_name); ?></td>
                        <td><a href="/editlist/<?php echo e($list->id); ?>"><i class="fas fa-edit"></i></a>&nbsp;<a href="/deletelist/<?php echo e($list->id); ?>"><i class="fas fa-trash-alt"></i></a>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                  <tr>
                   <td colspan="3" class="text-center">No Data</td>
                  </tr>
                  <?php endif; ?>
                  </tbody>
                </table>
                
              </div>
              <div class="card-header">
                <div class="card-tools">
                  <ul class="pagination pagination-sm float-right">
                  <?php echo e($lists_info->appends(['list_search' => request()->input('list_search')])->links('pagination::bootstrap-4')); ?>

 
                  <!-- <?php echo e($lists_info->links('pagination::bootstrap-4')); ?> -->
                  </ul>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        
      </div><!-- /.container-fluid -->
    </section>
</div>
<script>
  function clearSearch() {
    document.getElementById('list_search_input').value = ''; 
    window.location.href = "<?php echo e(route('lists.index')); ?>";
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/list/list.blade.php ENDPATH**/ ?>