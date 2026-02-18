<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Course List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Course List</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="<?php echo e(route('course.search_course')); ?>" method="GET" class="mb-3 pl-2">
            <div class="d-flex">
                <input type="text" class="form-control" name="list_search" id="list_search_input" value="<?php echo e(request()->input('list_search')); ?>" placeholder="Enter your search query">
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
                      <th>Course Name</th>
                      <!-- <th>University</th>
                      <th>College Name</th> -->
                      <th>Duration</th>
                      <th>Course Fee</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php $__currentLoopData = $course_info; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($data->course_name); ?></td>
                      <td><?php echo e($data->duration); ?></td>
                      <td>Rs.<?php echo e($data->fees); ?></td>
                      <td><a href="/editcourse/<?php echo e($data->id); ?>"><i class="fas fa-edit"></i></a>&nbsp;<a href="javascript:void(0)" onclick="confirmDelete(<?php echo e($data->id); ?>)"><i class="fas fa-trash-alt"></i></a>
                    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                <?php echo e($course_info->links('pagination::bootstrap-4')); ?>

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
    window.location.href = "<?php echo e(route('course.index')); ?>";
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
                window.location.href = '/deletecourse/' + id;
            }
        })
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/course/listcourse.blade.php ENDPATH**/ ?>