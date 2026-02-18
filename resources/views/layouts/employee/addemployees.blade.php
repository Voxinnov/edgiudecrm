@extends('admindashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Employee</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Employee</li>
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
                <h3 class="card-title">Add Employee</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              @if(!empty($employee))
                  <form id="employeeForm" method="POST" action="{{ route('employees.update', $employee->id) }}">
              @else
                  <form id="employeeForm" method="POST" action="{{ route('employees.store') }}">
              @endif
              @csrf
                <input type="hidden" name="edit_emp_id" value="{{isset($employee->id) ? $employee->id : ''}}"/>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Name</label>
                                <input type="text" name="employeename" class="form-control" value="{{ isset($employee['employee_name']) ? $employee['employee_name'] : '' }}" id="employeename" placeholder="Enter Name">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Employee Code</label>
                                <input type="text" name="empcode" class="form-control" value="{{ isset($employee['emp_code']) ? $employee['emp_code'] : '' }}" id="empcode" placeholder="Enter Emp.Code">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Department</label>
                                <input type="text" name="department" class="form-control" value="{{ isset($employee['department']) ? $employee['department'] : '' }}" id="department" placeholder="Enter Department">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Date of Joining</label>
                                <div class="input-group date" id="reservationdate" data-target-input="nearest">
                                <input type="text" name="joiningdate" id="doj" value="{{ isset($employee['joiningdate']) ? $employee['joiningdate'] : '' }}" class="form-control datetimepicker-input" data-target="#reservationdate">
                                    <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email address</label>
                                <input type="email" name="email" class="form-control emailValid" value="{{ isset($employee['email']) ? $employee['email'] : '' }}" id="email" placeholder="Enter email">
                                <span class="error-message-email" style="color: red"></span>
                              </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputPassword1">Phone Number</label>
                                <input type="text" name="phonenumber" class="form-control mobValid" value="{{ isset($employee['phonenumber']) ? $employee['phonenumber'] : '' }}" id="phonenumber" placeholder="Phone Number">
                            </div>
                        </div>
                        <!-- <div class="col-lg-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address</label>
                                <textarea name="address" class="form-control" id="address" placeholder="Enter Address">{{ isset($employee['address']) ? $employee['address'] : '' }}</textarea>
                            </div>
                        </div> -->
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  @isset($employee)
                  <button type="submit" class="btn btn-primary">Update</button>
                  @else
                  <button type="submit" class="btn btn-primary">Save</button>
                  @endif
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
    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });
$(function () {
  
  $('#employeeForm').validate({
    rules: {
      email: {
        required: true,
        email: true,
      },
      employeename: {
        required: true,
      },
      empcode: {
        required: true,
      },
      phonenumber: {
        required: true
      },
    },
    messages: {
      email: {
        required: "Please Enter an Email",
        email: "Please Enter a valid Email "
      },
      employeename: {
        required: "Please Enter a List Name",
      },
      empcode: {
        required: "Please Enter Employee Code",
      },
      phonenumber: "Please Enter Phone Number"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  $(document).on("submit", "#employeeForm", function() {
          var e = this;
  
          $(this).find("[type='submit']").html("Saving...");
  
          $.ajax({
              url: $(this).attr('action'),
              data: $(this).serialize(),
              type: "POST",
              dataType: 'json',
              success: function (response) {
                
                if (response.status) {
                    window.location = response.redirecturl;
                }

              }
          });
  
          return false;
      });
});
</script>
@endsection