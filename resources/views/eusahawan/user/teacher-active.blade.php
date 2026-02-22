@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        @if (Auth::user()->role->name == "admin")
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="roles">SEKOLAH</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="school_filter" class="form-control" oninput="this.value = this.value.toUpperCase()">
                                </div>
                            </div>
                        </div>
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
        @elseif (Auth::user()->role->name == "secretariat")
        <div class="border rounded bg-white mb-3" id="profile">
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">GURU</h6>
            </div>
            <div class="box-body p-3">
                <p class="text-center font-weight-bold">TAMBAH GURU BAHARU</p>
                <form id="register_valid_teacher" class="form form-horizontal form-bordered login_validator" action="/mye-usahawan/register/teacher" method="POST">
                    @csrf
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="name">NAMA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="name" name="fullName" placeholder="NAMA PENUH" class="form-control" oninput="this.value = this.value.toUpperCase()">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="nric">NO KAD PENGENALAN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="nric" name="nric" placeholder="NO KAD PENGENALAN" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="phoneNumber">NOMBOR TELEFON</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" placeholder="NOMBOR TELEFON" name="phoneNumber" id="phoneNumber" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="email">EMEL</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" placeholder="ALAMAT EMEL" name="email" id="email" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="year">TAHUN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input class="form-control year" name="year" type="number" id="yearpicker" value="{{ now()->year }}" min="1900" max="2300">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="institution">SEKOLAH</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select class="form-control" id="institution" name="institution_id">
                                        <option value="" disabled selected>PILIH SEKOLAH</option>
                                        @if(count($institutions) > 0)
                                        @foreach ($institutions as $institution)
                                        <option value="{{ $institution->institution->_id }}">{{ strtoupper($institution->institution->name)}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm-10 mb-1">
                                <button class="btn mt-1 btn-info float-right" type="submit" value="TAMBAH">
                                    <i class="la la-filter"></i> TAMBAH
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif
        <div class="row justify-content-center">
            <div class="card col-sm-10">
                <div class="card-header">
                    <div class="form-group row justify-content-center">
                        <label for="year" class="col-form-label">TAHUN</label>
                        <div class="col-sm-4">
                            <input type="number" id="teacher_year_filter" class="form-control" value="{{ now()->year }}" min="1900" max="2300">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card multi">
            <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapseApprove" aria-expanded="false" aria-controls="collapseApprove">
                <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                    SENARAI GURU
                </h4>
            </div>
            <div id="collapseApprove" class="collapse multi-collapse">
                <div class="card-body accordion-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table1" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card multi">
            <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapsePending" aria-expanded="false" aria-controls="collapsePending">
                <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                    SENARAI GURU BAHARU
                </h4>
            </div>
            <div id="collapsePending" class="collapse multi-collapse">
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

@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous">
</script>
<script type="text/javascript" src="{{ asset('/js/admire/popper.min.js') }}"></script>


<script>
    $(document).ready(function() {


        // Add minus icon for collapse element which is open by default
        $(".collapse.show").each(function() {
            $(this).prev(".card-header").find(".fa").addClass("fa-angle-up").removeClass(
                "fa-angle-down");
        });

        // Toggle plus minus icon on show hide of collapse element
        $(".collapse").on('show.bs.collapse', function() {
            $(this).prev(".card-header").find(".fa").removeClass("fa-angle-down").addClass(
                "fa-angle-up");
        }).on('hide.bs.collapse', function() {
            $(this).prev(".card-header").find(".fa").removeClass("fa-angle-up").addClass(
                "fa-angle-down");
        });





        $('#register_valid_teacher').bootstrapValidator({
            fields: {
                email: {
                    validators: {
                        notEmpty: {
                            message: 'ALAMAT EMEL DIPERLUKAN'
                        },
                        regexp: {
                            regexp: /^\S+@\S{1,}\.\S{1,}$/,
                            message: 'INPUT BUKAN ALAMAT EMEL YANG SAH'
                        }
                    }
                },
                nric: {
                    validators: {
                        notEmpty: {
                            message: 'NOMBOR KAD PENGENALAN DIPERLUKAN'
                        },
                        regexp: {
                            regexp: /^\d{12}$/,
                            message: 'INPUT BUKAN NOMBOR KAD PENGENALAN YANG SAH. MASUKKAN NOMBOR KAD PENGENALAN TANPA TANDA -'
                        }
                    }
                },
                check: {
                    validators: {
                        notEmpty: {
                            message: 'SEMAK PADA MEDAN'
                        }
                    }
                },
                year: {
                    validators: {
                        notEmpty: {
                            message: 'TAHUN DIPERLUKAN'
                        }
                    }
                },
                phoneNumber: {
                    validators: {
                        notEmpty: {
                            message: 'NOMBOR TELEFON DIPERLUKAN'
                        },
                        regexp: {
                            regexp: /^\d{10,12}$/,
                            message: 'INPUT BUKAN NOMBOR TELEFON YANG SAH. SILA MASUKKAN NOMBOR TELEFON TANPA TANDA -'
                        }
                    }
                },
                institution_id: {
                    validators: {
                        notEmpty: {
                            message: 'SEKOLAH DIPERLUKAN'
                        }
                    }
                },

            }
        });



    });



    $(".select2").select2({
        closeOnSelect: false
    });

    $('#filterbtn').click(function() {
        var roles = $('#school_filter').val();
        var table = $('#table1').DataTable();
        table.column(2).search(roles);
        table.draw();

    });

    $(function() {
        var table1 = $('#table1').DataTable({
            processing: true,
            serverSide: false,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    filename: 'Laporan Senarai Guru',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        },
                        columns: ':not(:last-child)',
                        format: {
                            body: function (data, row, column) {
                                // column 0 = numbering column
                                if (column === 0) {
                                    return row + 1;
                                }
                                return data;
                            }
                        }
                    },
                    messageTop:function (){
                        var search = $('div.dataTables_filter input').val();
                        if (search) search = search.toUpperCase();

                        var msg = "SENARAI GURU\n";

                        if (search) {
                            msg += "CARIAN: " + search + "\n";   // <-- INCLUDE SEARCH TEXT
                        }

                        return msg;
                    }
                    //messageTop: "SENARAI GURU",
                },
                {
                    extend: 'pdf',
                    filename: 'Laporan Senarai Guru',
                    orientation: 'landscape',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        },
                        columns: ':not(:last-child)',
                        format: {
                            body: function (data, row, column) {
                                // column 0 = numbering column
                                if (column === 0) {
                                    return row + 1;
                                }
                                return data;
                            }
                        }
                    },
                    customize: function(doc) {
                        // Tambah logo & tajuk laporan
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI GURU',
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

                        var search = $('div.dataTables_filter input').val();
                        if (search) search = search.toUpperCase();

                        var filterContent = [];

                        if (search) {
                            filterContent.push({
                                text: "CARIAN: " + search,
                                margin: [0, 0, 0, 2],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }

                        filterContent.push({
                            text: tanggalCetak + " | " + masaCetak,
                            margin: [0, 0, 0, 10],
                            alignment: 'right',
                            fontSize: 9,
                            bold: false
                        });

                        doc.content.splice(1, 0, {
                            stack: filterContent,
                            alignment: 'center'
                        });

                        // Custom gaya tajuk dan jadual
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

                       // Pastikan jadual ada 10 kolum dengan lebar yang betul
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            doc.content[tableIndex].table.widths = ['5%', '20%', '12%', '10%', '8%', '10%', '10%', '10%', '15%'];
                        }
                    },
                    //messageTop: "SENARAI GURU",
                }
            ],
            ajax: "{{ route('myeusahawan.user.list-users',['teacher']) }}",
            columns: [{
                   data: null,
                   // data: 'DT_RowIndex',
                   // name: 'DT_RowIndex',
                    title: "BIL",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'fullName',
                    name: 'fullName',
                    title: "NAMA"
                },
                {
                    data: 'institution',
                    name: 'institution',
                    title: "SEKOLAH"
                },
                {
                    data: 'nric',
                    name: 'nric',
                    title: "NO KP"
                },
                {
                    data: 'email',
                    name: 'email',
                    title: "EMEL"
                },
                {
                    data: 'phoneNumber',
                    name: 'phoneNumber',
                    title: "NOMBOR TELEFON"
                },
                {
                    data: 'year',
                    name: 'year',
                    title: "TAHUN"
                },
                {
                    data: 'region',
                    name: 'region',
                    title: "DAERAH"
                },
                {
                    data: 'state',
                    name: 'state',
                    title: "NEGERI"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table2 = $('#table2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('myeusahawan.user.list-pending-users',['teacher']) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'fullName',
                    name: 'fullName',
                    title: "NAMA"
                },
                {
                    data: 'institution',
                    name: 'institution',
                    title: "SEKOLAH"
                },
                {
                    data: 'nric',
                    name: 'nric',
                    title: "NO KP"
                },
                {
                    data: 'email',
                    name: 'email',
                    title: "EMEL"
                },
                {
                    data: 'phoneNumber',
                    name: 'phoneNumber',
                    title: "NOMBOR TELEFON"
                },
                {
                    data: 'year',
                    name: 'year',
                    title: "TAHUN"
                },
                {
                    data: 'region',
                    name: 'region',
                    title: "DAERAH"
                },
                {
                    data: 'state',
                    name: 'state',
                    title: "NEGERI"
                },
                {
                    data: 'icdoc',
                    name: 'icdoc',
                    title: "DOKUMEN IC"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });
       
        var search = $("#teacher_year_filter").val();
        $("#teacher_year_filter").on("keyup change", function() {
            if (!isNaN(this.value) && this.value.length != 0) {
                search = this.value
                var table_1 = table1.column(6).search(search).draw();
                var table_2 = table2.column(6).search(search).draw();
            } else {
                search = ""
                var table_1 = table1.column(6).search(search).draw();
                var table_2 = table2.column(6).search(search).draw();
            }


        });
        var table_11 = table1.column(6).search(search).draw();
        var table_22 = table2.column(6).search(search).draw();

       table1.on('order.dt search.dt draw.dt', function () {
            table1.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        });


    });
</script>

@endsection