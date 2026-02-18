@extends('admindashboard')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Companies</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Companies</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <form action="{{ route('company.search_company') }}" method="GET" class="mb-3 pl-2">
            <div class="d-flex">
                <input class="form-control" type="text" name="list_search" id="list_search_input" value="{{request()->input('list_search')}}" placeholder="Enter your search query">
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
                      <th>Company Name</th>
                      <th>Company Logo</th>
                      <th>Email</th>
                      <th>Phone Number</th>
                      <th>Country</th>
                      <th>State</th>
                      <th>City</th>
                      <th>Pin Code</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  @foreach($company_info as $company)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{$company->company_name}}</td>
                      <td><img src="{{ asset('storage/logos/' . basename($company->company_logo)) }}" alt="Company Logo" style="max-width: 100px; max-height: 50px;"></td>
                      <td>{{$company->company_email}}</td>
                      <td>{{$company->company_contact_number}}</td>
                      <td>{{$company->country}}</td>
                      <td>{{$company->state}}</td>
                      <td>{{$company->city}}</td>
                      <td>{{$company->pincode}}</td>
                      <td><a href="{{ route('company.edit', $company->id) }}"><i class="fas fa-edit"></i></a>&nbsp;
                      <!-- <a type="button" class="delete-company" data-url="{{ route('company.deletecompany', $company->id) }}"><i class="fas fa-trash-alt"></i></a> -->
                      <a href="javascript:void(0)" onclick="confirmDelete({{ $company->id }})"><i class="fas fa-trash-alt"></i></a></td>

                      <!-- <a href="/admin/company/{{$company->id}}"><i class="fas fa-trash-alt"></i></a> -->
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                
              </div>
              <div class="card-header">
                <div class="card-tools">
                  <ul class="pagination pagination-sm float-right">
                  <!--  -->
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
<script src="{{ asset('customjs/company.js') }}"></script>

<script>
  function clearSearch() {
    document.getElementById('list_search_input').value = ''; 
    window.location.href = "{{ route('company.index') }}";
}
</script>
@endsection