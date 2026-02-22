@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        @if (Auth::user()->role->name == 'admin')
        <div class="border rounded bg-white mb-3" id="profile">
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">SEKRETERIAT</h6>
            </div>
            <div class="box-body p-3">
                <p class="text-center font-weight-bold">TAMBAH SEKRETERIAT BAHARU</p>
                <form id="register_valid_secreteriat" class="form form-horizontal form-bordered login_validator" action="/mye-usahawan/register/secreteriat" method="POST">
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
                            <label class="col-sm-2 label-control" for="Password">KATA LALUAN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="password" class="form-control" name="password" id="password" value="" placeholder="KATA LALUAN" minlength="6">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="confirmpassword">PENGESAHAN KATA LALUAN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input class="form-control" type="password" name="confirmpassword" id="confirmpassword" value="" placeholder="PENGESAHAN KATA LALUAN">
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-sm-10 mb-1">
                                <button class="btn mt-1 btn-info float-right" type="submit" value="HANTAR">
                                    <i class="la la-filter"></i> TAMBAH BAHARU
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI SEKRETERIAT</h4>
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
<script type="text/javascript" src="{{ asset('js/admire/components.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/tables/datatable/datatables.min.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/extensions/dropzone.min.js') }}"></script>
<script src="{{ asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js') }}"></script>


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
                        filename: 'Laporan Senarai Sekreteriat',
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
                    
                    //messageTop: "SENARAI SEKRETERIAT",
                    messageTop:function (){
                        var msg = "SENARAI SEKRETERIAT\n";

                        return msg;
                    }
                },
                {
                    extend: 'pdf',
                    filename: 'Laporan Senarai Sekreteriat',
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
                   // messageTop: "SENARAI SEKRETERIAT",
                    customize: function(doc) {
                        // Tambah logo & tajuk laporan
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI SEKRETERIAT',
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

                        var filterContent = [];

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
                            doc.content[tableIndex].table.widths = ['5%', '35%', '15%', '20%', '10%','10%'];
                        }
                    },
                }
            ],
            ajax: "{{ route('myeusahawan.user.list-users', ['secretariat']) }}",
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
    });
</script>
@endsection