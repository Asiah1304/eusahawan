@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        @if (Auth::user()->role->name == "admin")      
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="roles">School / Institution</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="school_filter" class = "form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mb-1">
                                <button class="btn mt-1 btn-info float-right" id="filterbtn"
                                        type="button"><i class="la la-filter"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @elseif (Auth::user()->role->name == "secretariat")
        <div class="border rounded bg-white mb-3" id="profile">
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">Teacher</h6>
            </div>
            <div class="box-body p-3">
                <p class="text-center font-weight-bold">Add new teacher</p>             
            <form id="register_valid_nric" class="form form-horizontal form-bordered login_validator" action="/mye-usahawan/register/teacher" method="POST">
                    @csrf
            <div class="form-body">
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="name">Name</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="name" name="fullName" placeholder="Full Name"  class = "form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="nric">NRIC</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="nric" name="nric" placeholder="NRIC" class = "form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="phoneNumber">Phone Number</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" placeholder="Phone Number"  name="phoneNumber" id="phoneNumber" class = "form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="email">Email</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" placeholder="Email Address"  name="email" id="email" class = "form-control">
                        </div>
                    </div>
                </div>

                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="institution">Institution</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <select class="form-control" id="institution" name="institution_id" >
                                <option value="" disabled selected>Select Institution</option>
                                @if(count($institutions) > 0)
                                   @foreach ($institutions as $institution)
                                      <option value="{{ $institution->institution->_id }}" >{{ ucfirst($institution->institution->name)}}</option>
                                   @endforeach
                                @endif
                       </select>
                        </div>
                    </div>
                </div>
                   
                <div class="row form-group">
                    <div class="col-sm-10 mb-1">
                        <button class="btn mt-1 btn-info float-right" type="submit" value="Submit">
                            <i class="la la-filter"></i> Add New
                    </button>
                    </div>
                </div>
            </div>
        </form>     
            </div>
        </div>
        @endif
       
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List of Teachers</h4>
            </div>
            <div class="card-body">
                <div class="row">
                <div class="col s12" style="overflow: auto">
                    <table id="table" class="table table-striped table-bordered dataTable no-footer"></table>
                </div>
                </div>  
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
    <script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>

    
    <script>
        $(".select2").select2({
            closeOnSelect: false
        });

        $('#filterbtn').click(function(){
                var roles = $('#school_filter').val();
                var table = $('.table').DataTable();
                table.column(2).search(roles);
                table.draw();
 
        });
         
        $(function () {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('myeusahawan.user.list-users',['teacher']) }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'fullName', name: 'fullName', title: "Name"},
                    {data: 'institution', name: 'institution', title: "Institution"},
                    {data: 'nric', name: 'nric', title: "NRIC"},
                    {data: 'email', name: 'email', title: "Email"},
                    {data: 'region', name: 'region', title: "Region"},
                    {data: 'state', name: 'state', title: "State"},
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });
        });        
    </script>

@endsection