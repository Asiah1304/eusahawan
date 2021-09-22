@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">        
        <div id="accordion-2" role="tablist" aria-multiselectable="true" class="o-accordion">
            <div class="card multi">
                <div class="card-header" role="tab" id="headingPending" class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsePending" aria-expanded="false" aria-controls="collapsePending">
                    <h4 class="card-title" > <i class="fa fa-angle-down"></i> 
                            List Pending Registrations
                    </h4>
                </div>
                <div id="collapsePending" class="collapse show" role="tabpanel" aria-labelledby="headingPending">
                <div class="card-body accordion-body">
                        <div class="row">
                            <div class="col s12" style="overflow: auto">
                                <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                            </div>
                        </div>  
                     </div>
                </div>
            </div>

            <div class="card multi">
                <div class="card-header" role="tab" id="headingApprove" class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseApprove" aria-expanded="false" aria-controls="collapseApprove">
                    <h4 class="card-title" > <i class="fa fa-angle-down"></i> 
                        List Approve Registrations
                    </h4>
                </div>
                <div id="collapseApprove" class="collapse" role="tabpanel" aria-labelledby="headingApprove">
                <div class="card-body accordion-body">
                        <div class="row">
                            <div class="col s12" style="overflow: auto">
                                <table id="table2" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                            </div>
                        </div>  
                     </div>
                </div>
            </div>

            <div class="card multi">
                <div class="card-header mb-0" role="tab" id="headingReject" class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseReject" aria-expanded="false" aria-controls="collapseReject">
                    <h4 class="card-title" > <i class="fa fa-angle-down"></i> 
                        List Reject/Cancel Registrations
                    </h4>
                </div>
                <div id="collapseReject" class="collapse" role="tabpanel" aria-labelledby="headingReject">
                    <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table3" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                                </div>
                            </div>  
                        </div>
                    </div>
                  
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
    <script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script> 
    <script type="text/javascript" src="{{asset('/js/admire/bootstrap.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('/js/admire/popper.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> -->
    
    <script>

        $(document).ready(function(){
            // Add minus icon for collapse element which is open by default
            $(".collapse.show").each(function(){
                console.log("Here")
                $(this).prev(".card-header").find(".fa").addClass("fa-angle-up").removeClass("fa-angle-down");
            });
            
            // Toggle plus minus icon on show hide of collapse element
            $(".collapse").on('show.bs.collapse', function(){
                $(this).prev(".card-header").find(".fa").removeClass("fa-angle-down").addClass("fa-angle-up");
            }).on('hide.bs.collapse', function(){
                $(this).prev(".card-header").find(".fa").removeClass("fa-angle-up").addClass("fa-angle-down");
            });
        });

  
        $(function () {
       
            
                var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.pending') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'fullName', title: "Name"},
                    {data: 'type', name: 'company', title: "Type"},
                    {data: 'category', name: 'sector', title: "Program Category"},
                    {data: 'location', name: 'location', title: "Location"},
                    {data: 'create_by', name: 'year', title: "Created By"},
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });
                
                var table = $('#table2').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.approve') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'fullName', title: "Name"},
                    {data: 'category', name: 'sector', title: "Program Category"},
                    {data: 'type', name: 'company', title: "Type"},
                    {data: 'location', name: 'location', title: "Location"},
                    {data: 'create_by', name: 'year', title: "Created By"},
                    {data: 'approve_by', name: 'year', title: "Approved By"},
                    {data: 'start_date', name: 'action', title: "Event Start"},
                    {data: 'end_date', name: 'action', title: "Event End"},
                    {data: 'action', name: 'action', title: "Action"}
                ]
                    });

                var table = $('#table3').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.reject') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'fullName', title: "Name"},
                    {data: 'type', name: 'type', title: "Type"},
                    {data: 'fee', name: 'fee', title: "Fee"},
                    {data: 'category', name: 'sector', title: "Program Category"},
                    {data: 'location', name: 'location', title: "Location"},
                    {data: 'status', name: 'fee', title: "Status"},
                    {data: 'create_by', name: 'year', title: "Created By"},
                    {data: 'reject_by', name: 'reject_by', title: "Rejected/Cancel By"},
                ]
                    });
        });    

       


    </script>

@endsection