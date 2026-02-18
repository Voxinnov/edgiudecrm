<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Lead Stages</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Lead Stages</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 p-2" style="text-align:right">
                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-addstage">
                    Add Lead Stage
                </button>
            </div>
            
          <div class="col-md-12">
            <div class="card">
            
              <!-- /.card-header -->
              <div class="card-body p-0">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Lead Stages</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php $__currentLoopData = $leadstages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($data->lead_stage); ?></td>
                      <td><a href="#" class="edit leadstagebtn" data-toggle="modal" data-target="#modal-addstage" data-url="<?php echo e(route('leadstage.update',$data->id)); ?>" lead_stage="<?php echo e($data->lead_stage); ?>"><i class="fas fa-edit"></i></a>&nbsp;
                      <a href="javascript:void(0)" onclick="confirmDelete(<?php echo e($data->id); ?>)"><i class="fas fa-trash-alt"></i></a>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                <?php echo e($leadstages->links('pagination::bootstrap-4')); ?>

                </div>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        
      </div><!-- /.container-fluid -->
    </section>
</div>
<div class="modal fade" id="modal-addstage">
   
    <form id="addstageForm" method="POST" action="<?php echo e(route('leadstage.store')); ?>">
    <?php echo csrf_field(); ?>
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Add Lead Stage</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                        <div class="form-group row">
                            <label class="col-sm-5" for="response">Lead Stage :</label>
                            <div class="col-sm-7 activitydiv" >
                                <input type="text" name="lead_stage" value="" class="form-control" id="lead_stage" placeholder="Enter Activity">
                            </div>
                        </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <input type="submit" class="btn btn-primary" value="Save" />
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>
<script>
$(function () {
  
  $('#addstageForm').validate({
    rules: {
        activity_name: {
        required: true,
      },
    },
    messages: {
        activity_name: {
        required: "Please Enter Activity Name",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').find('.activitydiv').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $(document).on("submit", "#addstageForm", function(e) {
    $(".loader-div").show();
       e.preventDefault();
        $(this).find("[type='submit']").html("Saving...");

        $.ajax({
            url: $(this).attr('action'),
            data: $(this).serialize(),
            type: "POST",
            dataType: 'json',
            success:function(response){
              $(".loader-div").hide();
                if (response.status) {
                window.location = response.redirecturl;
                }
            }, 
            error: function(xhr) {
                $(".loader-div").hide();
                  $(e).find("[type='submit']").html("Submit").prop('disabled', false);
                  if (xhr.status === 422) {
                      var errors = xhr.responseJSON.errors;
                      $.each(errors, function(field, messages) {
                          var inputField = $('[name=' + field + ']');
                          inputField.after('<span class="error-message text-danger">' + messages[0] + '</span>');
                      });
                  } else {
                      alert('An unexpected error occurred: ' + xhr.responseJSON.message);
                  }
              }
        });

        return false;
    });
    $('.leadstagebtn').click(function(e) {
        e.preventDefault(); // Prevent default action if necessary

        // Get the data-url attribute from the clicked button
        var url = $(this).data('url');

        // Get the response attribute from the clicked button
        var lead_stage = $(this).attr('lead_stage');

        // Set the value of the input field with id response
        $('#lead_stage').val(lead_stage);

        // Set the action attribute of the form with id responsesForm
        $('#addstageForm').attr('action', url);
    });
});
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
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/lead/liststages.blade.php ENDPATH**/ ?>