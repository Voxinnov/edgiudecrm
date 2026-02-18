<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Universities</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">University List</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="<?php echo e(route('university.search_university')); ?>" method="GET" class="mb-3 pl-2">
            <div class="d-flex">
                <input class="form-control" type="text" name="list_search" id="list_search_input" value="<?php echo e(request()->input('list_search')); ?>" placeholder="Enter your search query">
                <button type="submit" class="btn-warning ml-2">Search</button>
                <button type="button" onclick="clearSearch()" class="btn-primary ml-2">Reset</button>
            </div>
          </form> 
          <div class="col-md-12">
            <div class="card">
              
              <!-- /.card-header -->
              <div class="card-body p-0">
               <table class="table table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>University Name</th>
                      <th>Short name</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $__currentLoopData = $universities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $university): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($university->university_name); ?></td>
                      <td><?php echo e($university->short_name); ?></td>
                      <td><a href="/edituniversity/<?php echo e($university->id); ?>"><i class="fas fa-edit"></i></a>&nbsp;<a href="javascript:void(0)" onclick="confirmDelete(<?php echo e($university->id); ?>)"><i class="fas fa-trash-alt"></i></a>
                      </td>                    
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                <?php echo e($universities->links('pagination::bootstrap-4')); ?>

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
    window.location.href = "<?php echo e(route('university.index')); ?>";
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
                window.location.href = '/deleteuniversity/' + id;
            }
        })
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/university/listuniversity.blade.php ENDPATH**/ ?>