@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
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
                <p>ANDA AKAN <a id='message'><a> SEKOLAH SECARA KEKAL, PROSEDUR INI TIDAK DAPAT DIBATALKAN.</p>
                <p>ADAKAH ANDA INGIN MENERUSKAN?</p>
                
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                <a class="btn btn-danger btn-ok" >TERUSKAN</a>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI SEKOLAH BAHARU</h4>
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
    <script type="text/javascript" src="{{asset('/js/admire/institution/list-pending.js')}}"></script>


    
    <script>
        $(".select2").select2({
            closeOnSelect: false
        });
         
        $(function () {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('myeusahawan.institution.pending.list') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'name', title: "NAMA"},
                    {data: 'type', name: 'type', title: "JENIS"},
                    {data: 'createdBy', name: 'createdBy', title: "DICIPTA OLEH"},
                    {data: 'postcode', name: 'postcode', title: "POSKOD"},
                    {data: 'region', name: 'region', title: "DAERAH"},
                    {data: 'state', name: 'state', title: "NEGERI"},
                    {data: 'action', name: 'action', title: "TINDAKAN"}
                ]
                    });
        });        
    </script>

@endsection