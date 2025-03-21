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
            <h4 class="card-title"></i>
                CARIAN MENGIKUT
            </h4>
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="event_name">NAMA PROGRAM</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="event_name" name="event_name" class="form-control" value="{{$event->get('name')}}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="event_category">KATEGORI PROGRAM</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select class="select2 form-control" id="sector" name="system_settings_id" disabled>
                                        <option value=""></option>
                                        @foreach ($programs as $program)
                                        <option value="{{ $program->_id }}" {{($program->_id == $event->get('system_settings_id') ? 'selected' :'' )}}>{{ strtoupper($program->name)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="participant_category">KATEGORI PESERTA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    @php
                                    $roleTranslations = [
                                    'student' => 'PELAJAR',
                                    'teacher' => 'GURU',
                                    'entrepreneur' => 'USAHAWAN',
                                    'secretariat' => 'SEKRETARIAT'
                                    ];
                                    @endphp

                                    <select name="roles" class="select2 form-control" multiple="multiple" id="roles">
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->name }}">
                                            {{ strtoupper($roleTranslations[$role->name] ?? $role->name) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="institutions">NAMA SEKOLAH</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="institutions" name="institutions" class="form-control" list="institutions_list">
                                    <datalist id="institutions_list">
                                        @foreach ($institutions as $institution)
                                        @if(!empty($institution))
                                        <option value="{{ strtoupper($institution) }}"></option>
                                        @endif
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="names">NAMA PESERTA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="names" name="names" class="form-control" list="participants">
                                    <datalist id="participants">
                                        @foreach ($participants as $participant)
                                        @if(!empty($participant['name']))
                                        <option value="{{ strtoupper($participant['name']) }}"></option>
                                        @endif
                                        @endforeach
                                    </datalist>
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
                <h4 class="card-title">SENARAI KEHADIRAN PROGRAM</h4>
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
        var table = $('#table').DataTable(); // Pastikan DataTables telah diinisialisasi

        // Ambil nilai dari borang carian
        var eventName = $('#event_name').val() || ''; // Nama Program
        var participantRole = $('#roles').val() ? $('#roles').val().join('|') : ''; // Kategori Peserta (multiple)
        var institution = $('#institutions').val() || ''; // Nama Sekolah
        var participantName = $('#names').val() || ''; // Nama Peserta

        // Tetapkan filter pada DataTables
        table.column(1).search(participantName, false, false); // Kolum ke-2: NAMA
        table.column(4).search(institution, false, false); // Kolum ke-5: SEKOLAH
        table.column(3).search(participantRole, true, false); // Kolum ke-4: KATEGORI PESERTA (guna regex supaya multiple values berfungsi)

        table.draw(); // Refresh DataTables selepas filter digunakan
    });

    $(function() {
        var table = $('#table').DataTable({
            paging: true,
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
                    messageTop: "NAMA PROGRAM : {{$event->get('name')}}" +
                        ", LOKASI : {{$event->get('location')}}" +
                        ", TARIKH : {{$event->get('date_start')}}",
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: '',
                    filename: function() {
                        return 'LAPORAN SENARAI KEHADIRAN PESERTA - ' + '{{$event->get("name")}}';
                    },
                    customize: function(doc) {
                        var eventName = "NAMA PROGRAM: {{$event->get('name')}}";
                        var eventLocation = "LOKASI: {{$event->get('location')}}";
                        var eventDate = "TARIKH PROGRAM: {{$event->get('date_start')}}";

                        // Tambah logo
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI KEHADIRAN PESERTA',
                                    style: 'title',
                                    alignment: 'center',
                                    margin: [0, 0, 0, 10]
                                }
                            ]
                        });

                        // Tambah butiran program
                        doc.content.splice(1, 0, {
                            text: eventName + "\n" + eventLocation + "\n" + eventDate,
                            margin: [0, 10, 0, 10],
                            fontSize: 11,
                            alignment: 'left'
                        });

                        // Tambah tarikh cetakan
                        var date = new Date();
                        var printDate = "Tarikh Cetak: " + date.toLocaleDateString('ms-MY');
                        var printTime = "Masa Cetak: " + date.toLocaleTimeString('ms-MY');

                        doc.content.splice(2, 0, {
                            text: printDate + "\n" + printTime,
                            margin: [0, 10, 0, 10],
                            alignment: 'right',
                            fontSize: 10
                        });

                        // Styling header table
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

                        // Adjust column width
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            doc.content[tableIndex].table.widths = [
                                '5%', '17%', '10%', '10%', '10%',
                                '10%', '10%', '8%', '6%', '6%', '8%'
                            ];
                        }
                    },
                    exportOptions: {
                        columns: ':not(:last-child)' // Semua kecuali 'TINDAKAN'
                    }
                }
            ],
            ajax: "{{ route('event.report.attendance.list',$event->get('_id')) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "BIL",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "NAMA PESERTA"
                },
                {
                    data: 'nric',
                    name: 'nric',
                    title: "NO K/P"
                },
                {
                    data: 'role',
                    name: 'role',
                    title: "KATEGORI PESERTA",
                    render: function(data) {
                        switch (data) {
                            case 'student':
                                return 'PELAJAR';
                            case 'teacher':
                                return 'GURU';
                            case 'entrepreneur':
                                return 'USAHAWAN';
                            case 'secretariat':
                                return 'SEKRETARIAT';
                            default:
                                return data;
                        }
                    }
                },
                {
                    data: 'institution',
                    name: 'institution',
                    title: "SEKOLAH"
                },
                {
                    data: 'company',
                    name: 'company',
                    title: "SYARIKAT"
                },
                {
                    data: 'email',
                    name: 'email',
                    title: "EMEL"
                },
                {
                    data: 'phoneNumber',
                    name: 'phoneNumber',
                    title: "NO TELEFON"
                },
                {
                    data: 'present',
                    name: 'present',
                    title: "JUMLAH HADIR"
                },
                {
                    data: 'absent',
                    name: 'absent',
                    title: "JUMLAH TIDAK HADIR"
                },
                {
                    data: 'sessionParticipated',
                    name: 'sessionParticipated',
                    title: "PENGLIBATAN SESI"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                },
            ]
        });
    });
</script>

@endsection