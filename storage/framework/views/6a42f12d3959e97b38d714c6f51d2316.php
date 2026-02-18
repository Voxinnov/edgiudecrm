<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Agents</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Agents</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="<?php echo e(route('agent.search_agent')); ?>" method="GET" class="mb-3 pl-2">
             <div class="d-flex">
                <input type="text" class="form-control" name="list_search" id="list_search_input" value="<?php echo e(request()->input('list_search')); ?>" placeholder="Enter your search query">
                <button type="submit" class="btn-warning ml-2">Search</button>
                 <button type="button" onclick="clearSearch()" class="btn-primary ml-2">Reset</button>
             </div>
          </form>
            
          <div class="col-md-12">
            
            <div class="card">
              
              <!-- /.card-header -->
              <div class="card-body p-0 table-responsive">
                <table class="table table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width:10px">#</th>
                      <th>Agent Name</th>
                      <th>Email</th>
                      <th>Phone Number</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $__currentLoopData = $lists_info; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($list->name); ?></td>
                      <td><?php echo e($list->email); ?></td>
                      <td><?php echo e($list->phonenumber); ?></td>
                      <td><a href="/editagent/<?php echo e($list->id); ?>"><i class="fas fa-edit"></i></a>&nbsp;<a href="javascript:void(0)" onclick="confirmDelete(<?php echo e($list->id); ?>)"><i class="fas fa-trash-alt"></i></a>
                      </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    window.location.href = "<?php echo e(route('agent.index')); ?>";
}
function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // If confirmed, redirect to the delete route
                window.location.href = '/deleteagent/' + id;
            }
        })
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/agent/listagent.blade.php ENDPATH**/ ?>