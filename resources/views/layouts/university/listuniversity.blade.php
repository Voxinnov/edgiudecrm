@extends('admindashboard')
@section('content')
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
          <form action="{{ route('university.search_university') }}" method="GET" class="mb-3 pl-2">
            <div class="d-flex">
                <input class="form-control" type="text" name="list_search" id="list_search_input" value="{{request()->input('list_search')}}" placeholder="Enter your search query">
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
                  @foreach($universities as $university)
                    <tr>
                      <td>{{$loop->iteration}}</td>
                      <td>{{$university->university_name}}</td>
                      <td>{{$university->short_name}}</td>
                      <td><a href="/edituniversity/{{$university->id}}"><i class="fas fa-edit"></i></a>&nbsp;<a href="javascript:void(0)" onclick="confirmDelete({{ $university->id }})"><i class="fas fa-trash-alt"></i></a>
                      </td>                    
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                {{ $universities->links('pagination::bootstrap-4') }}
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
    window.location.href = "{{ route('university.index') }}";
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
@endsection