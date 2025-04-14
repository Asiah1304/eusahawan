@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/forms/selects/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI KEHADIRAN PESERTA ({{strtoupper($session)}})</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12" style="overflow: auto">
                        <table id="table" class="table table-striped table-bordered dataTable no-footer"></table>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PESERTA BERDAFTAR</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12" style="overflow: auto">
                        <table id="table-registrants" class="table table-striped table-bordered dataTable no-footer">
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript" src="{{ asset('js/admire/components.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/tables/datatable/datatables.min.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/extensions/dropzone.min.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>


<script>
    $(".select2").select2({
        closeOnSelect: false
    });

    $(function() {
        // Function to initialize DataTable
        function initializeDataTable(tableSelector, ajaxUrl, columns) {
            return $(tableSelector).DataTable({
                processing: true,
                serverSide: true,
                ajax: ajaxUrl,
                columns: columns
            });
        }

        // Initialize DataTables
        const participantsTable = initializeDataTable('#table', "{{ route('events.attendance.participants.list', [$event_id, $qr_id]) }}", [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                title: "#",
                searchable: false,
                orderable: false
            },
            {
                data: 'event',
                name: 'name',
                title: "NAMA PROGRAM"
            },
            {
                data: 'date',
                name: 'name',
                title: "TARIKH"
            },
            {
                data: 'venue',
                name: 'venue',
                title: "LOKASI"
            },
            {
                data: 'name',
                name: 'name',
                title: "NAMA PESERTA"
            },
            {
                data: 'nric',
                name: 'nric',
                title: "NO KP"
            },
            {
                data: 'role',
                name: 'role',
                title: "KATEGORI",
                render: function(data, type, row) {
                    switch (data) {
                        case 'STUDENT':
                            return 'PELAJAR';
                        case 'TEACHER':
                            return 'GURU';
                        case 'ENTREPRENEUR':
                            return 'USAHAWAN';
                        case 'SECRETARIAT':
                            return 'SEKRETARIAT';
                        default:
                            return data;
                    }
                }
            },
            {
                data: 'email',
                name: 'email',
                title: "EMEL"
            },
            {
                data: 'phone',
                name: 'phone',
                title: "NOMBOR TELEFON"
            },
            {
                data: 'attend_on',
                name: 'attend_on',
                title: "TARIKH/MASA HADIR"
            }


        ]);
        const registrantsTable = initializeDataTable('#table-registrants', "{{ route('events.registrants.list', [$event_id, $qr_id]) }}", [{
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
                data: 'nric',
                name: 'nric',
                title: "NO KP"
            },
            {
                data: 'role',
                name: 'role',
                title: "KATEGORI",
                render: function(data, type, row) {
                    switch (data) {
                        case 'STUDENT':
                            return 'PELAJAR';
                        case 'TEACHER':
                            return 'GURU';
                        case 'ENTREPRENEUR':
                            return 'USAHAWAN';
                        case 'SECRETARIAT':
                            return 'SEKRETARIAT';
                        default:
                            return data;
                    }
                }
            },
            {
                data: 'email',
                name: 'email',
                title: "EMEL"
            },
            {
                data: 'phone',
                name: 'phone',
                title: "NOMBOR TELEFON"
            },
            {
                data: 'action',
                name: 'action',
                title: "TINDAKAN"
            }

        ]);
    });
</script>
@endsection