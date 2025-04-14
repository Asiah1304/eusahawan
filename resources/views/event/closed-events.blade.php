@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PROGRAM TELAH SELESAI TANPA LAPORAN</h4>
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
    $(function() {
        var table = $('.table').DataTable({
            processing: true,
            serverSide: false,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        }
                    },
                    messageTop: "SENARAI PROGRAM TELAH SELESAI TANPA LAPORAN",
                },
                {
                    extend: 'pdf',
                    orientation: 'landscape',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        }
                    },
                    messageTop: "SENARAI PROGRAM TELAH SELESAI TANPA LAPORAN",
                }
            ],
            ajax: "{{ route('event.list.closed') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "NAMA"
                },
                {
                    data: 'anugerah',
                    name: 'anugerah',
                    title: "ANUGERAH"
                },
                {
                    data: 'category',
                    name: 'category',
                    title: "KATEGORI PROGRAM"
                },
                {
                    data: 'type',
                    name: 'type',
                    title: "JENIS"
                },
                {
                    data: 'location',
                    name: 'location',
                    title: "LOKASI"
                },
                {
                    data: 'create_by',
                    name: 'create_by',
                    title: "DICIPTA OLEH"
                },
                {
                    data: 'approve_by',
                    name: 'approve_by',
                    title: "DILULUSKAN OLEH"
                },
                {
                    data: 'start_date',
                    name: 'start_date',
                    title: "PROGRAM MULA"
                },
                {
                    data: 'end_date',
                    name: 'end_date',
                    title: "PROGRAM TAMAT"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });
    });
</script>

@endsection