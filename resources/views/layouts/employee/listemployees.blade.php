@extends('admindashboard')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee Lists</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Employee Lists</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body p-0">
                <table class="table employee-table" id="employee-table">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Name</th>
                      <th>Emp.Code</th>
                      <th>Department</th>
                      <th>Joining Date</th>
                      <th>Email</th>
                      <th>Phone Number</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($employees as $employee)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{$employee['employee_name']}}</td>
                      <td>{{$employee['emp_code']}}</td>
                      <td>{{$employee['department']}}</td>
                      <td>{{$employee['joiningdate']}}</td>
                      <td>{{$employee['email']}} </td>
                      <td>{{$employee['phonenumber']}}</td>
                      <td><a href="/editemployee/{{$employee['id']}}"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;<a href="/deletemployee/{{$employee['id']}}"><i class="fas fa-trash-alt"></i><a>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                {{ $employees->links('pagination::bootstrap-4') }}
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
  $('#employee-table').DataTable();
  </script>
@endsection