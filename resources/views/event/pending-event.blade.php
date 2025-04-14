@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">SAHKAN PADAM</h4>

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
        
            <div class="modal-body">
                <p class="debug-url"></p>
                <p>ANDA AKAN <a id='message'><a> PENGGUNA SECARA KEKAL, PROSEDUR INI TIDAK DAPAT DIBATALKAN.</p>
                <p>ANDA INI TERUSKAN?</p>
                
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                <a class="btn btn-danger btn-ok">TERUSKAN</a>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PROGRAM MENUNGGU KELULUSAN</h4>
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
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>

    
    <script>
         
        $(function () {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list-pending') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'fullName', name: 'fullName', title: "NAMA"},
                    {data: 'nric', name: 'nric', title: "KATEGORI"},
                    {data: 'email', name: 'email', title: "TARIKH"},
                    {data: 'roles', name: 'roles', title: "MOD"},
                    {data: 'action', name: 'action', title: "TINDAKAN"}
                ]
                    });
        });        
    </script>

@endsection