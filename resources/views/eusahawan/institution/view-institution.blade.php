@extends('layouts.template.base')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
@endsection

@section('content')


<div class="container-fluid">

    <div class="fade-in">
        <div class="py-4">
            <div class="container">
                <div class="col-md-12">
                    <div class="border rounded bg-white mb-3" id="profile">
                        <div class="box-title border-bottom p-3">
                            <h6 class="m-0">{{ Auth::user()->role->name == "teacher" ? "SEKOLAH" : "BUTIRAN SEKOLAH" }}</h6>
                            @if($institution->status->isApproved == 1)
                            <a href="{{ route('myeusahawan.institution.certificate', ['id' => $institution->_id]) }}" class="btn btn-labeled btn-info pull-right text-white" type="button" data-toggle="tooltip" data-placement="top" title="SIJIL">MUAT TURUN SIJIL</a>
                            @endif
                        </div>
                        <div class="box-body p-3">
                            <br>
                            <div class="row">
                                <!-- Input -->
                                <div class="col-sm-12 mb-2">
                                    <div class="form-group">
                                        <label id="name_label" class="form-label font-weight-bold">
                                            {{strtoupper("Nama SEKOLAH")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="name" id="name" value="{{$institution->name}}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                            </div>
                            <div class="row">
                                <!-- Input -->
                                <div class="col-sm-6 mb-2">
                                    <div class="form-group">
                                        <label id="postcode" class="form-label font-weight-bold">
                                            {{strtoupper("Jenis SEKOLAH")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="type" id="type" value="{{$institution->type}}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-6 mb-2">
                                    <div class="form-group">
                                        <label id="postcode" class="form-label font-weight-bold">
                                            {{strtoupper("Poskod")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="postcode" id="postcode" value="{{$institution->postcode}}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                            </div>
                            <div class="row">
                                <!-- Input -->
                                <div class="col-sm-12 mb-2">
                                    <div class="form-group">
                                        <label id="address" class="form-label font-weight-bold">
                                            {{strtoupper("Alamat")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <textarea rows=5 class="form-control" name="address" id="address" value="{{$institution->address}}" disabled>{{$institution->address}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                            </div>
                            <div class="row">
                                <!-- Input -->
                                <div class="col-sm-6 mb-2">
                                    <div class="form-group">
                                        <label id="lblstate" class="form-label font-weight-bold">
                                            Negeri
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="state" id="state" value="{{$institution->state->name}}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                                <!-- Input -->
                                <div class="col-sm-6 mb-2">
                                    <div class="form-group">
                                        <label id="lblregion" class="form-label font-weight-bold">
                                            {{strtoupper("Daerah")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="region" id="region" value="{{$institution->region->name}}" disabled>

                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                            </div>
                            <div class="row">
                                <!-- Input -->
                                <div class="col-sm-12 mb-2">
                                    <div class="form-group">
                                        <label id="nophone" class="form-label font-weight-bold">
                                            {{strtoupper("Nombor Telefon SEKOLAH")}}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="nophone" id="nophone" value="{{$institution->nophone}}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Input -->
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"></i>
                                CARIAN MENGIKUT
                            </h4>
                            <div class="form-group row">
                                <label class="col-sm-4" for="year" class="col-form-label">NAMA SEKOLAH</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="name" id="name" value="{{$institution->name}}" disabled>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4" for="year" class="col-form-label">JENIS SEKOLAH</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="type" id="type" value="{{$institution->type}}" disabled>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4" for="year" class="col-form-label">{{strtoupper("TAHUN")}}</label>
                                <div class="col-sm-8">
                                    <input type="number" id="teacher_year_filter" class="form-control" value="" min="1900" max="{{ now()->year }}" maxlength="4">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4" for="category_filter" class="col-form-label">KATEGORI</label>
                                <div class="col-sm-8">
                                    <select id="category_filter" class="form-control">
                                        <option value="">Semua</option>
                                        <option value="STUDENT">PELAJAR</option>
                                        <option value="TEACHER">GURU</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 mb-1">
                                        <button class="btn mt-1 btn-info float-right ml-1" id="filterbtn" type="button"><i class="la la-filter"></i> CARI
                                        </button>

                                        <button class="btn mt-1 btn-secondary float-right" id="resetbtn" type="button">
                                            <i class="la la-refresh"></i> RESET
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"></i>
                                {{strtoupper("Senarai Guru dan Pelajar")}}
                            </h4>
                        </div>
                        <div>
                            <div class="card-body accordion-body">
                                <div class="row">
                                    <div class="col s12" style="overflow: auto">
                                        <table id="table2" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                                    </div>
                                </div>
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
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/institution.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>


<script>
    $(document).ready(function() {
        get_region();

        $('#state').change(function() {
            get_region();
        });

        function get_region() {
            var state = $('#state').val();
            var $select = $('#region');
            var option;
            $select.empty();
            $.get("/get-region", {
                    state_id: state
                })
                .done(function(data) {
                    for (var index in data) {
                        $option = $("<option value='" + data[index]._id + "'>" + data[index].name + '</option>');
                        $select.append($option);
                        if (data[index]._id == '{{$institution->region_id}}')
                            $('option[value=' + data[index]._id + ']').attr('selected', 'selected');
                    }
                });
        }

        $('#resetbtn').on('click', function () {
            $('#teacher_year_filter').val('');
            $('#category_filter').val('');

            // If using select2, refresh it
            $('#teacher_year_filter').trigger('change');
            $('#category_filter').trigger('change');

            var table1 = $('#table2').DataTable();

            table1.ajax.reload();
        });

    //$(function() {
        var table1 = $('#table2').DataTable({
           order: [
                [5, "desc"]
            ],
            processing: true,
            serverSide: true,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    filename: 'Laporan Senarai Guru & Pelajar',
                    text: 'Excel',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            page: 'all'
                        },
                        columns: ':not(:last-child)',
                    },
                    messageTop: function () {
                        var category = $("#category_filter").val();
                        var sekolah = document.getElementById('name').value;

                         var categoryText = "PELAJAR & GURU"; // Default jika tiada kategori dipilih
                        if (category === "TEACHER") {
                            categoryText = "GURU";
                        } else if (category === "STUDENT") {
                            categoryText = "PELAJAR";
                        }

                         return "SENARAI " + categoryText + "\nSEKOLAH: " + sekolah;
                    }
                    /*messageTop: function() {
                        return "SENARAI " + ($("#category_filter").val() ? $("#category_filter").val().toUpperCase() : "PELAJAR & GURU");
                    }*/
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    filename: 'Laporan Senarai Guru & Pelajar',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: '',
                    exportOptions: {
                        columns: ':not(:eq(9))'
                    },
                    customize: function(doc) {
                        var category = $("#category_filter").val();

                        // Tukar kategori kepada Bahasa Melayu
                        var categoryText = "PELAJAR & GURU"; // Default jika tiada kategori dipilih
                        if (category === "TEACHER") {
                            categoryText = "GURU";
                        } else if (category === "STUDENT") {
                            categoryText = "PELAJAR";
                        }

                        // Tambah logo di kiri dan tajuk di tengah
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN ' + categoryText + ' PROTUNE',
                                    style: 'title',
                                    alignment: 'center',
                                    margin: [0, 0, 0, 10]
                                }
                            ]
                        });

                        // Tambah tarikh & masa cetakan sebelum jadual
                        var date = new Date();
                        var tanggalCetak = "Tarikh Cetak: " + date.toLocaleDateString('ms-MY');
                        var masaCetak = "Masa Cetak: " + date.toLocaleTimeString('ms-MY');
                        var sekolah = document.getElementById('name').value;

                        var filterContent = [];

                        filterContent.push({
                            text: "SEKOLAH: " + sekolah,
                            margin: [0, 0, 0, 10],
                            alignment: 'center',
                            fontSize: 10,
                            bold: true
                        });
                        

                        // Add "Tarikh & Masa Cetak"
                        filterContent.push({
                            text: tanggalCetak + " | " + masaCetak,
                            margin: [0, 0, 0, 10],
                            alignment: 'right',
                            fontSize: 9,
                            bold: false
                        });

                        // Insert everything only ONCE
                        doc.content.splice(1, 0, {
                            stack: filterContent,
                            alignment: 'center'
                        });

                        /*doc.content.splice(2, 0, {
                            text: tanggalCetak + " | " + masaCetak,
                            margin: [0, 10, 0, 10],
                            alignment: 'right',
                            fontSize: 10
                        });*/

                        // Gaya tajuk dan jadual
                        doc.styles.tableHeader = {
                            fillColor: '#CCCCCC',
                            bold: true,
                            fontSize: 10
                        };
                        doc.styles.title = {
                            fontSize: 12,
                            bold: true,
                            alignment: 'center'
                        };

                        // Pastikan lebar column jadual cukup 8 kolum
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            doc.content[tableIndex].table.widths = ['5%', '20%', '12%', '10%', '8%', '10%', '10%', '10%', '15%'];
                        }
                    },
                    exportOptions: {
                        columns: ':not(:eq(9))' // Semua kecuali kolum ke-8 (TINDAKAN)
                    }
                }
            ],
            ajax: {
                url: "{{ route('myeusahawan.institution.students.list', [($institution) ? $institution->_id : 0]) }}",
                data: function(d) {
                    d.category = $('#category_filter').val();
                    d.teacher_year = $('#teacher_year_filter').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "BIL",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'fullName',
                    title: "NAMA PENUH"
                },
                {
                    data: 'nric',
                    name: 'nric',
                    title: "NOKP"
                },
                {
                    data: 'year',
                    name: 'year',
                    title: "TAHUN"
                },
                {
                    data: 'grade',
                    name: 'grade',
                    title: "TINGKATAN"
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
                    data: 'state',
                    name: 'state',
                    title: "NEGERI"
                },
                {
                    data: 'region',
                    name: 'region',
                    title: "DAERAH"
                },
                {
                    data: 'postcode',
                    name: 'postcode',
                    title: "POSKOD",
                    visible: false,
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN",
                }
            ]
        });

        
        $('#filterbtn').on('click', function() {
            table1.ajax.reload();
        });


      var search = $("#teacher_year_filter").val();
        $("#teacher_year_filter").on("keyup change", function() {
            if (!isNaN(this.value) && this.value.length != 0) {
                search = this.value
                var table_1 = table1.column(3).search(search).draw();
            } else {
                search = ""
                var table_1 = table1.column(3).search(search).draw();
            }
        });
        var table_11 = table1.column(3).search(search).draw();

        $("#category_filter").on("change", function() {
            var search = this.value; // Dapatkan nilai dropdown

            if (search) {
                table1.column(5).search(search).draw(); // Kolum ke-5 ialah 'KATEGORI'
            } else {
                table1.column(5).search("").draw(); // Kosongkan jika tiada pilihan
            }
        });

        


    });
</script>

@endsection