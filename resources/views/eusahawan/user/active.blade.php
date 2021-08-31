@extends('layouts.template.base')

@section('css')

<!-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/components.css')}}"> -->
<!-- <link type="text/css" rel="stylesheet" href="{{asset('css/admire/components.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('css/admire/custom.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('vendor/admire/select2/css/select2.min.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('vendor/admire/datatables/css/scroller.bootstrap.min.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('vendor/admire/datatables/css/colReorder.bootstrap.min.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('vendor/admire/datatables/css/dataTables.bootstrap.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('css/admire/dataTables.bootstrap.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('css/admire/plugincss/responsive.dataTables.min.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('css/pages/tables.css')}}" /> -->
    <!-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/file-uploaders/dropzone.min.css')}}"> -->
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/select2.style.css')}}">
    <!-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/pages/dropzone.min.css')}}"> -->
    <!-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/plugins/file-uploaders/dropzone.min.css')}}"> -->
    <!-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/jquery-toast/jquery.toast.min.css')}}"> -->
    <style>

  .custom-select {
    display: inline-block;
    width: 100%;
    height: -webkit-calc(1.25em + 1.5rem + 2px);
    height: -moz-calc(1.25em + 1.5rem + 2px);
    height: calc(1.25em + 1.5rem + 2px);
    padding: 0.75rem 2rem 0.75rem 1rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.25;
    color: #4e5154;
    vertical-align: middle;
    background: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'%3e%3cpath fill='%23464855' d='M2 0L0 2h4zm0 5L0 3h4z'/%3e%3c/svg%3e") no-repeat right 1rem center/8px 10px;
    background-color: #fff;
    border: 1px solid #babfc7;
    border-radius: 0.25rem;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none; 
    }

    .custom-select-sm {
        height: -webkit-calc(1.875rem + 2px);
        height: -moz-calc(1.875rem + 2px);
        height: calc(1.875rem + 2px);
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 0.75rem;
        font-size: 0.875rem; 
    }
    
    

    </style>

@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="roles">Category</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select name="roles[]" class="select2 form-control" multiple="multiple"
                                            id="roles">
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mb-1">
                                <button class="btn mt-1 btn-info float-right" onclick="saveFilter()"
                                        type="button"><i class="la la-filter"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List</h4>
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
    <!-- Admire -->
    <script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>

    <script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>

    
    <script>
        $(".select2").select2({
            closeOnSelect: false
        });
         
        $(function () {
    
    

            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('myeusahawan.user.active') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'fullName', name: 'fullName', title: "Name"},
                    {data: 'nric', name: 'nric', title: "NRIC"},
                    {data: 'email', name: 'email', title: "Email"},
                    {data: 'roles', name: 'roles', title: "Category"},
                    {data: 'registerComplete', name: 'registerComplete', title: "Status"},
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });

                $.get('/filter-user', function (data) {
                    $.each(data.roles, function (i, item) {
                    $('#roles').append($('<option>', {
                        value: item._id,
                        text: item.name
                        }));                              
                    });
                });
        });

        
    </script>

@endsection