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
                <h4 class="card-title">SENARAI PROGRAM TELAH SELESAI</h4>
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
                    messageTop: "Senarai Program Telah Tutup",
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
                    messageTop: "Senarai Program Telah Tutup",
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
                    title: "Nama"
                },
                {
                    data: 'anugerah',
                    name: 'anugerah',
                    title: "Anugerah"
                },
                {
                    data: 'category',
                    name: 'category',
                    title: "Kategori Program"
                },
                {
                    data: 'type',
                    name: 'type',
                    title: "Jenis"
                },
                {
                    data: 'location',
                    name: 'location',
                    title: "Lokasi"
                },
                {
                    data: 'create_by',
                    name: 'create_by',
                    title: "Dicipta oleh"
                },
                {
                    data: 'approve_by',
                    name: 'approve_by',
                    title: "Diluluskan Oleh"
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
                    title: "Tindakan"
                }
            ]
        });
    });
</script>

@endsection