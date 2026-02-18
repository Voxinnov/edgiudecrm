@extends('admindashboard')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Company</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Company</li>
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
                <h3 class="card-title">{{ !empty($company_info) ? 'Update Company' : 'Add Company' }}</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              @if(!empty($company_info))
                  <form id="company_form" method="POST" data-url="{{ route('company.update', $company_info->id) }}" action="{{ route('company.update', $company_info->id) }}" enctype="multipart/form-data">
              @else
                  <form id="company_form" method="POST" data-url="{{ route('company.store') }}" action="{{ route('company.store') }}" enctype="multipart/form-data">
              @endif
              @csrf
                <input type="hidden" name="edit_company_id" value="{{!empty($company_info) ? $company_info['id'] : ''}}"/>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="{{!empty($company_info['company_name']) ? $company_info['company_name'] : ''}}" id="company_name" placeholder="Enter List Name">
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label>Company Logo(<span class="text-danger">*</span>jpg, jpeg, png only)</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="company_logo" name="company_logo">
                                    <label class="custom-file-label" for="company_logo">Choose file</label>
                                </div>
                                @if(isset($company_info) && isset($company_info->company_logo))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/logos/' . basename($company_info->company_logo)) }}" alt="Company Logo" style="max-width: 100px; max-height: 100px;">
                                </div>
                                @endif
                                    <!-- <input type="text" name="company_logo" class="form-control" value="{{!empty($company_info['company_logo']) ? $company_info['company_logo'] : ''}}" id="company_logo"> -->
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_email">Email address</label>
                                <input type="email" name="company_email" class="form-control emailValid" value="{{!empty($company_info['company_email']) ? $company_info['company_email'] : ''}}" id="company_email" placeholder="Enter email">
                                <span class="error-message-email" style="color: red"></span>
                              </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="company_contact_number">Phone Number</label>
                                <input type="text" name="company_contact_number" class="form-control mobValid" value="{{!empty($company_info['company_contact_number']) ? $company_info['company_contact_number'] : ''}}" id="company_contact_number" placeholder="Phone number">
                                <span class="error-message-mob text-danger"></span>
                              </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" name="country" class="form-control" value="{{!empty($company_info['country']) ? $company_info['country'] : ''}}" id="country" placeholder="Enter Country">
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" name="state" class="form-control" value="{{!empty($company_info['state']) ? $company_info['state'] : ''}}" id="state" placeholder="Enter State">
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" name="city" class="form-control" value="{{!empty($company_info['city']) ? $company_info['city'] : ''}}" id="city" placeholder="Enter City">
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="pincode">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="{{!empty($company_info['pincode']) ? $company_info['pincode'] : ''}}" id="pincode" placeholder="Enter Pincode">
                            </div>
                        </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  @if(!empty($company_info))
                  <button type="submit" class="btn btn-primary">Update</button>
                  @else
                  <button type="submit" class="btn btn-primary">Submit</button>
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
<script src="{{ asset('customjs/company.js') }}"></script>

@endsection