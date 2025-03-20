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
                            <label class="col-sm-3 label-control" for="name">NAMA PESERTA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="name" name="name" class="form-control" readonly value="{{ $user->details->fullName }}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="role">KATEGORI PESERTA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    @php
                                    $translatedRole = [
                                    'STUDENT' => 'PELAJAR',
                                    'TEACHER' => 'GURU',
                                    'ENTREPRENEUR' => 'USAHAWAN',
                                    'SECRETARIAT' => 'SEKRETARIAT'
                                    ];
                                    @endphp

                                    <input type="text" id="role" name="role" class="form-control" readonly
                                        value="{{ $translatedRole[$user->role->name] ?? $user->role->name }}">

                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="event_names">NAMA PROGRAM</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="event_names" name="event_names" class="form-control" list="events">
                                    <datalist id="events">
                                        @if($eventAttendances)
                                        @foreach ($eventAttendances as $event)
                                        @if(optional($event->event)->name)
                                        <option value="{{ strtoupper($event->event->name) }}">
                                            @endif
                                            @endforeach
                                            @endif
                                    </datalist>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="event_mode">MOD PROGRAM</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select class="form-control" id="event_mode" name="event_mode">
                                        <option value="">PILIH MOD</option>
                                        <option value="physical">FIZIKAL</option>
                                        <option value="online">DALAM TALIAN</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="event_year">TAHUN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="event_year" name="event_year" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mb-1">
                                <button class="btn mt-1 btn-info float-right" id='filterbtn' type="button"><i class="la la-filter"></i> CARI
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PROGRAM YANG DIHADIRI</h4>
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

    $('#filterbtn').click(function() {
        var table = $('#table').DataTable(); // Pastikan DataTables diinisialisasi

        // Ambil nilai filter
        var eventName = $('#event_names').val() || ''; // Nama Program
        var eventMode = $('#event_mode').val() || ''; // Mod Program
        var eventYear = $('#event_year').val() || ''; // Tahun

        // Tetapkan filter pada DataTables
        table.column(1).search(eventName, false, false); // Kolum ke-2: NAMA PROGRAM
        table.column(3).search(eventMode, false, false); // Kolum ke-4: MOD PROGRAM
        table.column(6).search(eventYear, false, false); // Kolum ke-7: TAHUN

        table.draw(); // Refresh DataTables selepas filter digunakan
    });

    $(function() {
        var table = $('#table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('list.report.event', $user->_id) }}",
                type: 'GET'
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "BIL"
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "NAMA PROGRAM"
                },
                {
                    data: 'kategori',
                    name: 'kategori',
                    title: "KATEGORI PROGRAM"
                },
                {
                    data: 'mod',
                    name: 'mod',
                    title: "MOD PROGRAM",
                    render: function(data, type, row) {
                        switch (data) {
                            case 'PHYSICAL':
                                return 'FIZIKAL';
                            case 'ONLINE':
                                return 'DALAM TALIAN';
                            default:
                                return data; // Jika ada nilai lain, guna nilai asal
                        }
                    }
                },
                {
                    data: 'sesi',
                    name: 'sesi',
                    title: "SESI"
                },
                {
                    data: 'start_date',
                    name: 'start_date',
                    title: "TARIKH"
                },
                {
                    data: 'year',
                    name: 'year',
                    title: "TAHUN"
                },
                {
                    data: 'yuran',
                    name: 'yuran',
                    title: "YURAN PENDAFTARAN (RM)",
                }
            ],
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excelHtml5',
                    title: 'Senarai Program Yang Telah Dihadiri',
                    text: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: function() {
                        var participantName = $('#name').val() || 'PESERTA';
                        return 'LAPORAN SENARAI KURSUS YANG DIHADIRI';
                    },
                    filename: function() {
                        var participantName = $('#name').val() || 'PESERTA';
                        return 'LAPORAN SENARAI KURSUS YANG DIHADIRI ' + participantName;
                    },
                    customize: function(doc) {
                        var participantName = $('#name').val() || 'PESERTA';
                        var roleTranslation = {
                            'STUDENT': 'PELAJAR',
                            'TEACHER': 'GURU',
                            'ENTREPRENEUR': 'USAHAWAN',
                            'SECRETARIAT': 'SEKRETARIAT'
                        };

                        var participantRole = roleTranslation[$('#role').val()] || $('#role').val() || 'N/A';


                        // Add logo and title
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN',
                                    style: 'title',
                                    alignment: 'center',
                                    margin: [0, 0, 0, 10]
                                }
                            ]
                        });

                        // Add participant details
                        doc.content.splice(1, 0, {
                            text: 'NAMA PESERTA: ' + participantName + '\nKATEGORI PESERTA: ' + participantRole,
                            margin: [0, 10, 0, 10],
                            fontSize: 11,
                            alignment: 'left'
                        });

                        // Add date & time of printing
                        var date = new Date();
                        var tanggalCetak = "Tarikh Cetak: " + date.toLocaleDateString('ms-MY');
                        var masaCetak = "Masa Cetak: " + date.toLocaleTimeString('ms-MY');

                        doc.content.splice(2, 0, {
                            text: tanggalCetak + " | " + masaCetak,
                            margin: [0, 10, 0, 10],
                            alignment: 'right',
                            fontSize: 10
                        });

                        // Table styling
                        doc.styles.tableHeader = {
                            fillColor: '#CCCCCC',
                            bold: true,
                            fontSize: 12
                        };
                        doc.styles.title = {
                            fontSize: 14,
                            bold: true,
                            alignment: 'center'
                        };

                        // Ensure table has correct column widths
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            doc.content[tableIndex].table.widths = ['5%', '25%', '15%', '10%', '8%', '10%', '10%', '10%'];
                        }
                    },
                    exportOptions: {
                        columns: ':visible' // Export all visible columns
                    }
                }

            ]
        });
    });
</script>

@endsection