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

        <div class="row justify-content-center">
         <div class="card col-sm-10">
          <div class="card-header" >
            <div class="form-group row justify-content-center">
                <label for="year" class="col-form-label">From Year</label>
                <div class="col-sm-4">
                    <input type="number" id="from_year" class = "form-control" value="{{ (int)now()->year-1 }}" min="1900" max="{{ (int)now()->year }}">   
                </div>
                <label for="year" class="col-form-label">To Year</label>
                <div class="col-sm-4">
                    <input type="number" id="to_year" class = "form-control" value="{{ (int)now()->year }}" min="1900" max="{{ (int)now()->year }}">   
                </div>
                <button type="button" name="filter" id="filter" class="btn btn-primary">Filter</button>
            </div>
          </div>
         </div>
        </div>
       
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List of Companies</h4>
            </div>
            <div class="card-body">
                <div class="row">
                <div class="col s12" style="overflow: auto">
                    <table id="table-list-company" class="table table-striped table-bordered dataTable no-footer"></table>
                </div>
                </div>  
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
    <script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
    <script src="http://code.jquery.com/jquery-3.3.1.min.js"
    integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8="
    crossorigin="anonymous">
    </script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>

    
    <script>
         
         
         $(document).ready(function(){
        
        $("#to_year, #from_year").on("change",function(){
            var fromyear = $("#from_year").val();
            var toyear = $("#to_year").val();
            $("#to_year").attr("min", parseInt(fromyear));
            $("#from_year").attr("max", parseInt(toyear));
        });

         load_data();   
         var table1;
        function load_data(from_year = '', to_year = '') {
             table1 =  $('#table-list-company').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    url: '{{ route("company.list") }}',
                    data: {from_year: from_year, to_year: to_year}
                },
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
            };       
            $("#filter").on("click",function(){

                    var from_year = parseInt($('#from_year').val());
                    var to_year = parseInt($('#to_year').val());
                    if(from_year != '' &&  to_year != '')
                    {
                     table1.destroy();
                     load_data(from_year, to_year);
                    }
                    else
                    {
                    }
                    });

    });
    </script>

@endsection