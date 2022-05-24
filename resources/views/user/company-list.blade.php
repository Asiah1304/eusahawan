@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
{{-- 
        <div class="border rounded bg-white mb-3" id="profile">
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">Teacher</h6>
            </div>
            <div class="box-body p-3">
                <p class="text-center font-weight-bold">Add new teacher</p>             
             
            </div>
        </div> --}}

       
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List of Companies</h4>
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

    
    <script>
         
        $(function () {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('company.list') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'company', name: 'company', title: "Name"},
                    {data: 'institution', name: 'institution', title: "Owner"},
                    {data: 'sector', name: 'sector', title: "Sector"},
                    {data: 'created_at', name: 'created_at', title: "Created At"},
                    {data: 'region_company', name: 'region_company', title: "Region"},
                    {data: 'state_company', name: 'state_company', title: "State"},
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });
        });       
    </script>

@endsection