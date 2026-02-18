@extends('admindashboard')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Responses List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Responses List</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 p-2" style="text-align:right">
                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-addResponses">
                    Add Responses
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
                      <th>Responses</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    @foreach($responses as $data)
                    <tr>
                      <td>{{$loop->iteration}}</td>
                      <td>{{$data->response}}</td>
                      <td><a href="#" class="edit resbtn" data-toggle="modal" data-target="#modal-addResponses" data-url="{{route('response.update',$data->id)}}" parent="{{$data->parent}}" response="{{$data->response}}"><i class="fas fa-edit"></i></a>&nbsp;<a href="/deleteresponse/{{$data->id}}"><i class="fas fa-trash-alt"></i></a>
                    </tr>
                @endforeach
                  </tbody>
                </table>
              </div>
              <div class="mt-5 ml-auto mr-4">
                <div class="">
                {{ $responses->links('pagination::bootstrap-4') }}
                </div>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        
      </div><!-- /.container-fluid -->
    </section>
</div>
<div class="modal fade" id="modal-addResponses">
   
    <form id="responsesForm" method="POST" action="{{route('response.store')}}">
    @csrf
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Add Response</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group ">
                            <label for="response">Response Name :</label>
                            <div class="cform-control" >
                                <input type="text" name="response" value="" class="form-control" id="response" placeholder="Enter Activity">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="response">Parent Response :</label>
                                <select class="form-control" name="parent_response" id="parent_response">
                                    <option value="">Select</option>
                                    @foreach($parent_res as $data)
                                    <option value="{{$data->id}}">{{$data->response}}</option>
                                    @endforeach
                                </select>                        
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
  
  $('#responsesForm').validate({
    rules: {
        response: {
        required: true,
      },
    },
    messages: {
        response: {
        required: "Please Enter Activity Name",
      },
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
  $(document).on("submit", "#responsesForm", function(e) {
       e.preventDefault();
       $(".loader-div").show();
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
            }
        });

        return false;
    });
    $('.resbtn').click(function(e) {
        e.preventDefault();
        var url = $(this).data('url');
        var response = $(this).attr('response');
        var parent = $(this).attr('parent');
        if(parent!='NULL'){
            $('#parent_response').val(parent);
        }
        $('#response').val(response);
        $('#responsesForm').attr('action', url);
    });
});
</script>
@endsection