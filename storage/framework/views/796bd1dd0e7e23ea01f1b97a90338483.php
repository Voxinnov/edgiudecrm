<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Activity List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Activity List</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 p-2" style="text-align:right">
                <button type="button" id="act_pop" class="btn btn-warning" data-toggle="modal" data-target="#modal-addActivity">
                    Add activity
                </button>
            </div>
            
          <div class="col-md-12">
            <div class="card">
            
              <!-- /.card-header -->
              <div class="card-body p-0">
              <table class="table table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Activity Name</th>
                      <th>Responses</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    $responsesArray = $data->responses->pluck('response')->toArray();
                    $responsesString = implode(', ', $responsesArray);
                    $responseIds = $data->responses->pluck('id')->toArray();
                    $responseIdString = implode(', ', $responseIds);
                    ?>

                    <tr>
                      <td><?php echo e($loop->iteration); ?></td>
                      <td><?php echo e($data->activity_name); ?></td>
                      <td>
                        <ul><?php $__currentLoopData = $data->responses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <li><?php echo e($value->response); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                      </td>
                      <td><a href="#" class="edit activitybtn" data-id=<?php echo e($data->id); ?> data-toggle="modal" responseId="<?php echo e($responseIdString); ?>" responses ="<?php echo e($responsesString); ?>" data-target="#modal-addActivity" data-url="<?php echo e(route('activity.update',$data->id)); ?>" actname="<?php echo e($data->activity_name); ?>"><i class="fas fa-edit"></i></a>&nbsp;
                      <a href="javascript:void(0)" onclick="confirmDelete(<?php echo e($data->id); ?>)"><i class="fas fa-trash-alt"></i></a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                <?php echo e($activities->links('pagination::bootstrap-4')); ?>

                </div>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        
      </div><!-- /.container-fluid -->
    </section>
</div>
<div class="modal fade" id="modal-addActivity">
   
    <form id="activityForm" method="POST" action="<?php echo e(route('activity.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Add Activity</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <input type="submit" class="btn btn-primary" value="Save" />
            </div>
          </div>
        </div>
    </form>
</div>
<script>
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
              window.location.href = '/deleteactivity/' + id;
          }
      })
  }
$(function () {
  function updateModalContent() {
        var html = `
            <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="activity_name">Activity Name :</label>
                        <input type="text" name="activity_name" value="" class="form-control" id="activity_name" placeholder="Enter Activity">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="responses">Responses :</label>
                        <input type="text" name="responses[]" class="form-control" id="first_rs" placeholder="Enter Responses">
                        <input type="hidden" name="responseId[]" class="form-control" id="first_rsid">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <button type="button" class="btn btn-primary add-more mt-4">Add response</button>
                    </div>
                </div>
            </div>
            <div class="row rescldiv">`;
        
        $("#modal-addActivity .modal-body").html(html);
    }
  $(document).on('click', '#act_pop', function() {
    updateModalContent();
  });
  $(document).on('click', '.addfield', function() {
        var $formContainer = $('#form-container');
        var $clonedRow = $('.form-clone:last').clone();
        var index = $formContainer.find('.form-clone').length;
        var $firstFieldRow = $clonedRow.find('.fieldrow:first');
    
    // Remove all .fieldrow elements except the first one
        $clonedRow.find('.fieldrow').not($firstFieldRow).remove();
        $clonedRow.attr('data-index', index);
        $clonedRow.find('input[name^="label"]').attr('name', 'label[' + index + ']');
        $clonedRow.find('input[name^="field_name"]').attr('name', 'field_name[' + index + ']');
        $clonedRow.find('select[name^="field_type"]').attr('name', 'field_type[' + index + ']');
        $clonedRow.find('input[name^="value"]').attr('name', 'value[' + index + '][]');
        
        $clonedRow.find('input').val('');
        $clonedRow.find('select').prop('selectedIndex', 0);
        $clonedRow.find('.options_div').hide();
        $clonedRow.find('.text-danger').remove();
        
        $clonedRow.find('.addfield').removeClass('addfield btn-primary').addClass('delete-field btn-danger').text('Delete Field');
        
        $formContainer.append($clonedRow);
  });

  $(document).on('click', '.addvalue', function() {
      var $newFieldRow = $(this).closest('.options_div').find('.fieldrow:first').clone();
      console.log($newFieldRow);
      $newFieldRow.find('input').val('');
      $newFieldRow.append('<button type="button" class="btn btn-danger removevalue mt-2">Remove</button>');
      $(this).closest('.options_div').find('.form-fieldrow').append($newFieldRow);
  });

  $(document).on('click', '.delete-field', function() {
      $(this).closest('.form-clone').remove();
  });

  $(document).on('click', '.removevalue', function() {
      $(this).closest('.fieldrow').remove();
  });

  $(document).on('change', '.field_type', function() {
      var selectedValue = $(this).val();
      var optionsDiv = $(this).closest('.form-row').next('.options_div');
      if (selectedValue === 'select' || selectedValue === 'checkbox' || selectedValue === 'radio') {
          optionsDiv.show();
      } else {
          optionsDiv.hide();
      }
  });

  $('.field_type').each(function() {
      var selectedValue = $(this).val();
      var optionsDiv = $(this).closest('.form-row').next('.options_div');
      
      if (selectedValue === 'select' || selectedValue === 'checkbox' || selectedValue === 'radio') {
          optionsDiv.show();
      } else {
          optionsDiv.hide();
      }
  });
  $('#activityForm').validate({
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
  $(document).on("submit", "#activityForm", function(e) {
    $(".loader-div").show();
    $('.error-message').remove();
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
  $('.activitybtn').click(function() {
    updateModalContent();
    var activityId = $(this).data('id'); 
    var url = $(this).data('url'); 

    $.ajax({
        url: '/fetch-activity-data/' + activityId, 
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                console.error(response.error);
                return;
            }
            $('#activity_name').val(response.activity_name);
            $('.rescldiv').empty(); 
            if (response.responses.length > 0) {
                var html = '';
                $('#first_rs').val(response.responses[0].response);
                $('#first_rsid').val(response.responses[0].id);
                response.responses.slice(1).forEach(function(responseObj) {
                  html+='<div class="col-lg-4 cldiv mt-2">';
                  html+='<div class="row">';
                  html+='<div class="col-lg-9">';
                  html += '<input type="text" name="responses[]" class="form-control" value="' + responseObj.response + '">';
                  html += '<input type="hidden" name="responseId[]" class="form-control" value="' + responseObj.id + '">';
                  html+='</div>';
                  html+='<div class="col-lg-2">';
                  html+='<button type="button" class="btn btn-danger removecln">-</button>';
                  html+='</div>';
                  html+='</div>';
                  html+='</div>';
                });
                $('.rescldiv').append(html); 
            }
            if (response.fields.length > 0) {
                var fieldHtml = '';
                $('.fieldName').val(response.fields[0].label);
                $('#fieldType').val(response.fields[0].field_type);
                var options =  JSON.parse(response.fields[0].options || '[]');
                if (['select', 'checkbox', 'radio'].includes(response.fields[0].field_type)) {
                    $('.options_div').show();

                    // Remove any existing options fields
                    $('.options_div').find('.form-fieldrow').html('');

                    // Add new option fields based on the options array
                    options.forEach(function(option, i) {
                      var $newFieldRow = $(
                        '<div class="form-group col-lg-4 fieldrow">' +
                        '<input type="text" class="form-control" name="value[0][]" value="' + option + '" placeholder="Enter value"> ' +
                        (i > 0 ? '<button type="button" class="btn btn-danger removevalue mt-2">Remove</button>' : '') +
                        '</div>');

                        $('.form-fieldrow').append($newFieldRow);
                    });
                } else {
                    $('.options_div').hide();
                }
                var index=0;
                response.fields.slice(1).forEach(function(field) {
                  index++;
                  
                  var $formContainer = $('#form-container');
                  var $clonedRow = $('.form-clone:last').clone();
                  $clonedRow.attr('data-index', index);
                  console.log($clonedRow);
                  // Update names and ids
                  $clonedRow.find('.fieldName').attr('name', `label[${index}]`).val(field.label);
                  $clonedRow.find('.field_type').attr('name', `field_type[${index}]`).val(field.field_type);
                  $clonedRow.find('.addfield').removeClass('addfield btn-primary').addClass('delete-field btn-danger').text('Delete Field');
                  var $optionsDiv = $clonedRow.find('.options_div');
                  console.log($clonedRow);
                  if (['select', 'checkbox', 'radio'].includes(field.field_type)) {
                      $optionsDiv.show();
                      $optionsDiv.find('input[name^="value"]').each(function(i) {
                          $(this).attr('name', `value[${index}][]`).val(field.values ? field.values[i] : '');
                      });
                  } else {
                      $optionsDiv.hide();
                  }
                  $formContainer.append($clonedRow);
              });
            }

            $('#activityForm').attr('action', url);
        },
        error: function(xhr, status, error) {
            console.error('AJAX request failed:', status, error);
        }
    });
  });
  $(document).on('click', '.add-more', function() {
    var html="";
    html+='<div class="col-lg-4 cldiv mt-2">';
    html+='<div class="row">';
    html+='<div class="col-lg-9">';
    html+='<input type="text" name="responses[]" class="form-control" id="" value="">';
    html+='</div>';
    html+='<div class="col-lg-2">';
    html+='<button type="button" class="btn btn-danger removecln">-</button>';
    html+='</div>';
    html+='</div>';
    html+='</div>';
    $('.rescldiv').append(html);
    
  });

  // Delegate the remove button click event
  $(document).on('click', '.removecln', function() {
      $(this).closest('.cldiv').remove();
  });
  $('#modal-addActivity').on('hidden.bs.modal', function () {
     $(this).find('form').trigger('reset');
  })
});

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admindashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/activity/listactivities.blade.php ENDPATH**/ ?>