@extends('admindashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Template</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">{{ isset($template_info) ? 'Update Template' : 'Add Template' }}</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-gray">
              <div class="card-header">
                <h3 class="card-title">{{ isset($template_info) ? 'Update Template' : 'Add Template' }}</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              @if(!empty($template_info))
              <form id="templateForm" method="POST" action="{{route('template.update',$template_info->id)}}">
              @else
              <form id="templateForm" method="POST" action="{{route('template.store')}}">
              @endif
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="template_name">Template Name</label>
                                <input type="text" name="template_name" value="{{!empty($template_info['name']) ? $template_info['name'] : ''}}" class="form-control" id="template_name" placeholder="Enter Template Name">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="message">Message</label>
                                <input type="text" name="message" value="{{!empty($template_info['message']) ? $template_info['message'] : ''}}" class="form-control" id="message" placeholder="Enter Message">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="message">Template Type For</label>
                                <select class="form-control" name="template_type" id="template_type">
                                    <option value="">Select</option>
                                    @foreach($activities as $activity)
                                    <option value="{{ $activity->id }}"  @if(isset($templateInfo) && $activity->id == $template_info['type'] ) selected @endif>
                                        {{ $activity->activity_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <!-- <input type="text" name="template_type" value="{{!empty($template_info['type']) ? $template_info['type'] : ''}}" class="form-control" id="template_type" placeholder="Enter Template Type"> -->
                            </div>
                        </div>
                        
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- jQuery -->

<!-- Page specific script -->
  <script>
$(function () {
  
  $('#universityForm').validate({
    rules: {
      template_name: {
        required: true,
      },
      message: {
        required: true,
      },
      template_type: {
        required: true,
      },
      
    },
    messages: {
      template_name: {
        required: "Please Enter template Name",
      },
      message: {
        required: "Please Enter Message",
      },
      template_type: {
        required: "Please Enter Template type",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
      $(element).closest('form').find("[type='submit']").html("Save");
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $(document).on("submit", "#templateForm", function() {
          var e = this;
    
          $(this).find("[type='submit']").html("Saving...");
  
          $.ajax({
              url: $(this).attr('action'),
              data: $(this).serialize(),
              type: "POST",
              dataType: 'json',
              success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    showConfirmButton: true,
                }).then(function() {
                    window.location=response.redirecturl;
                });

              },
            error: function(xhr, status, error) {
                $('.text-red-500').remove();
                $(e).find("[type='submit']").html("Save");
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(field, messages) {
                    
                    $.each(messages, function(index, message) {
                        $('#' + field).closest('.form-group').append('<span class="text-red-500 text-danger">' + message + '</span>');
                    });
                    
                });
            },
          });
  
          return false;
      });
});
</script>
@endsection