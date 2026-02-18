<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Colleges</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Colleges</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="<?php echo e(route('college.search_college')); ?>" method="GET" class="mb-3 pl-2">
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
                      <th>College Name</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Country</th>
                      <th>State</th>
                      <th>City</th>
                      <th>Street</th>
                      <th>Zip Code</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($college->college_name); ?></td>
                      <td><?php echo e($college->email); ?></td>
                      <td><?php echo e($college->phone); ?></td>
                      <td><?php echo e($college->country); ?></td>
                      <td><?php echo e($college->state); ?></td>
                      <td><?php echo e($college->city); ?></td>
                      <td><?php echo e($college->street); ?></td>
                      <td><?php echo e($college->postal_code); ?></td>
                      <td><a href="/editcollege/<?php echo e($college->id); ?>"><i class="fas fa-edit"></i></a>&nbsp;<a href="#" onclick="confirmDeletion(<?php echo e($college->id); ?>)"><i class="fas fa-trash-alt"></i></a>
                      </td>                    
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                <?php echo e($colleges->links('pagination::bootstrap-4')); ?>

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
  function confirmDeletion(collegeId) {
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
        window.location.href = `/deletecollege/${collegeId}`;
      }
    })
  }
  function clearSearch() {
    document.getElementById('list_search_input').value = ''; 
    window.location.href = "<?php echo e(route('college.index')); ?>";
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/college/listcollege.blade.php ENDPATH**/ ?>