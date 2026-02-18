<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Customers</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Customers</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <form action="<?php echo e(route('customer.search_customer')); ?>" method="GET" class="mb-3 pl-2">
                    <div class="d-flex">
                        <input class="form-control" type="text" name="list_search" id="list_search_input"
                            value="<?php echo e(request()->input('list_search')); ?>" placeholder="Enter your search query">
                        <button type="submit" class="btn-warning ml-2">Search</button>
                        <button type="button" onclick="clearSearch()" class="btn-primary ml-2">Reset</button>
                    </div>
                </form>
                <div class="col-md-12">
                    <div class="card">

                        <!-- /.card-header -->
                        <div class="card-body p-0">
                            <table class="table table-bordered table-responsive table-striped custom-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Permanant Address</th>
                                        <th>Communication Address</th>
                                        <th>Course Admitted</th>
                                        <th>University Admitted</th>
                                        <th>College Admitted</th>
                                        <th>Added By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $customer_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr data-widget="expandable-table" aria-expanded="false">
                                        <td>
                                            <div class="d-flex"><?php echo e($loop->iteration); ?>&nbsp;<i
                                                    class="fas fa-chevron-down"></i></div>
                                        <td><?php echo e($customer->customer_name); ?></td>
                                        <td><?php echo e($customer->customer_email); ?></td>
                                        <td><?php echo e($customer->customer_phone); ?></td>
                                        <td><?php echo e($customer->p_address1); ?>,<?php echo e($customer->p_address2); ?>,<?php echo e($customer->p_district); ?>,<?php echo e($customer->p_state); ?>,<?php echo e($customer->p_Country); ?></td>
                                        <td><?php echo e($customer->c_address1); ?></td>
                                        <td><?php echo e($customer->course->course_name); ?></td>
                                        <td><?php echo e($customer->college->college_name); ?></td>
                                        <td><?php echo e($customer->university->university_name); ?></td>
                                        <td><?php echo e($customer->user->name); ?></td>
                                        <td><div class="d-flex"><a href="/customeredit/<?php echo e($customer->id); ?>"><i
                                                    class="fas fa-edit"></i>&nbsp;</a><a type="button"
                                                class="delete-customer mr-2"
                                                data-url="<?php echo e(route('customer.deletecustomer', $customer->id)); ?>"><i
                                                    class="fas fa-trash-alt"></i></a></div>
                                        </td>
                                    </tr>
                                    <tr class="expandable-body">
                                        <td colspan="11">
                                            <div class="row">
                                                <div class="col-3 col-lg-3 col-sm-3 col-md-3 col-2">
                                                    <div class="form-group">
                                                        <span class="text-danger">Course Fee: </span><span><b>Rs.
                                                                <?php echo e($customer->course->fees); ?></b></span>
                                                    </div>
                                                </div>
                                                <div class="col-3 col-lg-3 col-sm-3 col-md-3 col-2">
                                                    <div class="form-group">
                                                        <span class="text-danger">Fee Paid: </span><span class="fee-paid-value"><b>Rs.
                                                                <?php echo e($customer->fee_paid?$customer->fee_paid:0); ?></b></span>
                                                    </div>
                                                </div>
                                                <div class="col-3 col-lg-3 col-sm-3 col-md-3 col-2">
                                                    <div class="form-group">
                                                        <span class="text-danger">Balance Fee: </span><span class="fee-balance-value"><b>Rs.
                                                                <?php echo e($customer->course->fees-$customer->fee_paid!=0?$customer->course->fees-$customer->fee_paid:0); ?></b></span>
                                                    </div>
                                                </div>
                                                <div class="col-3 col-lg-3 col-sm-3 col-md-3 col-2">
                                                    <div class="form-group">
                                                        <button class="text-danger paybtn" data-toggle="modal"
                                                            customerid="<?php echo e($customer->id); ?>"
                                                            data-target="#modal-paymentModal" data-placement="top"
                                                            title="Payment">Pay </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header">
                            <div class="card-tools">
                                <ul class="pagination pagination-sm float-right">
                                    <?php echo e($customer_lists->appends(['list_search' => request()->input('list_search')])->links('pagination::bootstrap-4')); ?>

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
<div class="modal fade" id="modal-paymentModal">
    <form id="paymentForm" method="POST" action="">
        <?php echo csrf_field(); ?>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Fee Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" id="cId" name="cid">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="paid_fee">Amount:</label>
                                <input type="text" name="paid_fee" class="form-control" value="" id="paid_fee"
                                    placeholder="Enter Amount">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Remarks</label>
                                <textarea class="form-control" name="remarks" id="remarks">

                          </textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="paiddate">Paid Date</label>
                                <div class="input-group date" id="paiddate" data-target-input="nearest">
                                    <input type="text" name="paid_date" id="paid_date" value=""
                                        class="form-control datetimepicker-input" data-target="#paid_date">
                                    <div class="input-group-append" data-target="#paiddate"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="save_amount btn btn-primary">Save</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<script>
$('#paiddate').datetimepicker({
      format: 'L'
  });
$('.paybtn').on('click', function() {
    var c_Id = $(this).attr('customerid');
    $('#cId').val(c_Id);
});
$('.save_amount').on('click', function() {
    $(".loader-div").show();

    var paid_amount = $('#paid_fee').val();
    var customer_id = $('#cId').val();
    var remarks = $('#remarks').val();
    var paid_date = $('#paid_date').val();

    $.ajax({
        url: '<?php echo e(route("payment.store")); ?>',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        data: {
            paid_amount: paid_amount,
            remarks: remarks,
            customer_id: customer_id,
            paid_at:paid_date,
        },
        dataType: 'json',
        success: function(response) {
            $(".loader-div").hide();

          $('#modal-paymentModal').modal('hide');
          //Swal(response.message);
          $('button[customerid="'+customer_id+'"]').closest('tr').find('.fee-paid-value').text('Rs. ' + response.new_fee_paid);
          $('button[customerid="'+customer_id+'"]').closest('tr').find('.fee-balance-value').text('Rs. ' + response.balance_fee);
        }
    });
});
$('.delete-customer').on('click', function() {
    var deleteUrl = $(this).data('url');
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteUrl,
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        response.message,
                        'success'
                    ).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message :
                        'An error occurred while deleting the company.';
                    Swal.fire(
                        'Error!',
                        errorMessage,
                        'error'
                    );
                }

            });
        }
    });
});

function clearSearch() {
    document.getElementById('list_search_input').value = '';
    window.location.href = "<?php echo e(route('customer.index')); ?>";
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-orginal\resources\views/layouts/customer/customers.blade.php ENDPATH**/ ?>