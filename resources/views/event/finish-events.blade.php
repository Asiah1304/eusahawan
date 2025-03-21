@extends('layouts.template.base')

@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/pickers/daterange/daterangepicker.css">

@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    @csrf
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="category">KATEGORI PROGRAM</label>
                            <!-- <div class="input-group input-group-prepend">
                                    <select class="form-control" id="category" name="category">
                                           
                                            @foreach($programs as $program)
                                            <option value="{{ $program->name }}">{{strtoupper($program->name)}}</option>
                                            @endforeach
                                    </select>
                                    </d"form-groupiv> -->
                            <div class="col-sm-9">
                                <div class="position-relative">

                                    <select class="select2 form-control" id="category" name="category">
                                        <option value=""></option>

                                        <!-- <option value="No Category">No Category</option> -->

                                        @foreach ($programs as $program)
                                        <option value="{{ $program->name }}">{{strtoupper($program->name)}}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="year">TAHUN PROGRAM</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input class="form-control" name="year" type="number" id="year">

                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="date_start">TARIKH MULA</label>
                            <div class="col-sm-3">
                                <div class="position-relative">
                                    <input class="form-control" name="date_start" type="text" id="date_start">
                                </div>
                            </div>
                            <label class="col-sm-3 label-control" for="date_start">HINGGA</label>
                            <div class="col-sm-3">
                                <div class="position-relative">
                                    <input class="form-control" name="date_start" type="text" id="date_start">
                                </div>
                            </div>
                        </div>

                        <!-- <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="date_start">End Date</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                <input class="form-control" name="date_end" type="text" id="date_end">
                                
                                </div>
                            </div>
                        </div> -->
                        <div class="row">
                            <div class="col-sm-12 mb-1">
                                <button class="btn mt-1 btn-info float-right" id="filterbtn" type="button"><i class="la la-filter"></i> CARI
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PROGRAM TELAH SELESAI </h4>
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
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/event.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/daterange/daterangepicker.js')}}"></script>




<script>
    $(".select2").select2({
        closeOnSelect: false
    });

    $('input[name="date_start"]').daterangepicker({
        singleDatePicker: true,
        locale: {
            format: 'DD/MM/YYYY'
        }
    }).val('');

    $('#filterbtn').click(function() {
        // var  mydate = new Date(form.date.value);

        const filter = [
            $('#category').val(),
            $('#date_start').val(),
            $('#year').val(),
            // var  mydate = new Date(form.date.value);        


        ];
        console.log(filter);
        // var  mydate = new Date(form.date.value);        

        var table = $('.table').DataTable();
        for (let i = 0; i < filter.length; i++) {
            // if(filter[i] != "") 
            table.column(i + 2).search(filter[i]).draw();
        }
    });




    $(function() {
                var table = $('.table').DataTable({
                        processing: true,
                        serverSide: false,
                        dom: 'lBfrtip',
                        buttons: [{
                                extend: 'excel',
                                exportOptions: {
                                    columns: ':not(:last-child)'
                                },
                                messageTop: "SENARAI PROGRAM TELAH SELESAI",
                            },
                            {
                                extend: 'pdfHtml5',
                                orientation: 'landscape',
                                pageSize: 'A4',
                                text: 'PDF',
                                title: 'LAPORAN SENARAI PROGRAM',
                                exportOptions: {
                                    columns: ':not(:last-child)' // Semua kecuali kolum terakhir (TINDAKAN)
                                },
                                customize: function(doc) {
                                    var img = 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}';

                                    // Logo dan tajuk
                                    doc.content.unshift({
                                        columns: [{
                                                image: img,
                                                width: 60
                                            },
                                            {
                                                text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN',
                                                alignment: 'center',
                                                margin: [0, 0, 0, 10],
                                                fontSize: 13,
                                                bold: true
                                            }
                                        ]
                                    });

                                    // Tarikh cetakan
                                    var now = new Date();
                                    var tanggalCetak = "Tarikh Cetak: " + now.toLocaleDateString('ms-MY');
                                    var masaCetak = "Masa Cetak: " + now.toLocaleTimeString('ms-MY');

                                    doc.content.splice(1, 0, {
                                        text: tanggalCetak + " | " + masaCetak,
                                        alignment: 'right',
                                        fontSize: 10,
                                        margin: [0, 10, 0, 10]
                                    });

                                    // Cari indeks jadual dalam doc.content secara automatik
                                    var tableIndex = doc.content.findIndex(item => item.table);
                                    if (tableIndex !== -1) {
                                        // Pastikan lebar column jadual cukup 8 kolum
                                        doc.content[tableIndex].table.widths = ['5%', // BIL
                                            '15%', // NAMA PROGRAM
                                            '10%', // KATEGORI PROGRAM
                                            '10%', // MOD PROGRAM
                                            '7%', // TAHUN PROGRAM
                                            '10%', // TARIKH MULA PROGRAM
                                            '10%', // TARIKH AKHIR PROGRAM
                                            '10%', // LOKASI
                                            '8%', // DICIPTA OLEH
                                            '8%', // DILULUSKAN OLEH
                                            '8%', // JUMLAH PENDAFTARAN
                                            '8%', // JUMLAH KEHADIRAN
                                            '8%' // JUMLAH PERBELANJAAN
                                        ];
                                        }

                                        // Styling header
                                        doc.styles.tableHeader = {
                                            fillColor: '#CCCCCC',
                                            bold: true,
                                            fontSize: 11
                                        };
                                    }
                                }
                            ],
                            ajax: "{{ route('event.list.finished') }}",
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
                                    title: "NAMA PROGRAM"
                                },
                                {
                                    data: 'category',
                                    name: 'category',
                                    title: "KATEGORI PROGRAM"
                                },
                                {
                                    data: 'type',
                                    name: 'type',
                                    title: "MOD PROGRAM",
                                    render: function(data, type, row) {
                                        return data === 'PHYSICAL' ? 'FIZIKAL' : data === 'ONLINE' ? 'DALAM TALIAN' : data;
                                    }
                                },
                                {
                                    data: 'year',
                                    name: 'year',
                                    title: "TAHUN PROGRAM"
                                },
                                {
                                    data: 'start_date',
                                    name: 'start_date',
                                    title: "TARIKH MULA PROGRAM"
                                },
                                {
                                    data: 'end_date',
                                    name: 'end_date',
                                    title: "TARIKH AKHIR PROGRAM"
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
                                    data: 'registrants',
                                    name: 'registrants',
                                    title: "JUMLAH PENDAFTARAN",
                                    visible: false
                                },
                                {
                                    data: 'attendees',
                                    name: 'attendees',
                                    title: "JUMLAH KEHADIRAN",
                                    visible: false
                                },
                                {
                                    data: 'expenses',
                                    name: 'expenses',
                                    title: "JUMLAH PERBELANJAAN",
                                    visible: false
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    title: "TINDAKAN",
                                    orderable: false,
                                    searchable: false
                                }
                            ],
                            columnDefs: [{
                                targets: [10, 11, 12], // Indexes untuk "JUMLAH PENDAFTARAN", "JUMLAH KEHADIRAN", "JUMLAH PERBELANJAAN"
                                visible: false // Hide dalam UI
                            }]
                        });
                });
</script>

@endsection