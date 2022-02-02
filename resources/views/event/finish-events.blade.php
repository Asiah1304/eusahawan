@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="category">Program Category</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="category" class = "form-control" placeholder="Eg. Protune">
                                    
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="date">Event Start</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <!-- <input type="date" id="date" class = "form-control" name="date"> -->
                                    <input type="text" placeholder="Date" class = "form-control date_start" onfocus="(this.type='date')" onblur="(this.type='text')" id="date" name="date">
                                    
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
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Finish Event  </h4>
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

        // $('#filterbtn').click(function(){
        //     var category = $('#program_category').val();
        //     var table = $('.table').DataTable();
        //     table.column(3).search(category);
        //     table.draw();


        $('#filterbtn').click(function(){
            // var  mydate = new Date(form.date.value);

            const filter = [
            $('#category').val(),
            $('#date').val(),          
            
            
        ];
        console.log(filter);
        var table = $('.table').DataTable();
        for (let i = 0; i < filter.length; i++){
            // if(filter[i] != "") 
            table.column(i+2).search(filter[i]).draw();
        }
    });
        

         
         
        $(function () {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.finished') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'name', title: "Name"},
                    {data: 'category', name: 'category', title: "Program Category"},
                    {data: 'start_date', name: 'start_date', title: "Event Start"},
                    {data: 'end_date', name: 'end_date', title: "Event End"},
                    // {data: 'type', name: 'type', title: "Type"},
                    {data: 'location', name: 'location', title: "Location"},
                    {data: 'anugerah', name: 'anugerah', title: "Award"},
                    {data: 'create_by', name: 'create_by', title: "Created By"},
                    {data: 'approve_by', name: 'approve_by', title: "Approved By"},                    
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });
        });        
    </script>

@endsection