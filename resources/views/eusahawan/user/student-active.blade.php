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
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="roles">NAMA</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="student_filter" class="form-control" oninput="this.value = this.value.toUpperCase()">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="roles">TAHUN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="year_filter" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="roles">KATEGORI</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select class="form-control custom-select" id="category_filter" name="category_filter">
                                        <option value=""></option>
                                        <option value="JPN">JPN</option>
                                        <option value="YIK">YIK</option>
                                        <option value="Others">LAIN-LAIN</option>
                                    </select>
                                    <!-- <input type="text" id="student_filter" class="form-control" oninput="this.value = this.value.toUpperCase()"> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI PELAJAR</h4>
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
<script src="{{ asset('/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>


<script>
    $(".select2").select2({
        closeOnSelect: false
    });
    const uppercaseWords = str => str.replace(/^(.)|\s+(.)/g, c => c.toUpperCase());

    $(document).ready(function() {


        //     $('#filterbtn').click(function(){
        //         var roles = $('#school_filter').val();
        //         var table = $('.table').DataTable();
        //         table.column(2).search(roles);
        //         table.draw();

        // });

        // var table = $('.table').DataTable();


        $(function() {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: false,
                dom: 'lBfrtip',
                buttons: [{
                        extend: 'excel',
                        exportOptions: {
                            orthogonal: 'export',
                            filename: 'Laporan Senarai Pelajar',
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
                        //messageTop: "SENARAI PELAJAR",
                        messageTop:function (){
                            var school = $('#school_filter').val();
                            var year = $('#year_filter').val();
                            var kategori = $('#category_filter option:selected').text();
           
                            var msg = "SENARAI SEKOLAH\n";

                        if ($('#school_filter').val()) {
                            msg += "SEKOLAH: " + school + "\n";
                        }

                        if ($('#year_filter').val()) {
                            msg += "TAHUN: " + year + "\n";
                        }

                        if ($('#category_filter').val()) {
                            msg += "KATEGORI: " + kategori + "\n";
                        }

                            return msg;
                        }
                    },
                    {
                        extend: 'pdf',
                        filename: 'Laporan Senarai Pelajar',
                        orientation: 'landscape',
                        pageSize: 'A4',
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
                        //messageTop: "SENARAI PELAJAR",
                        customize: function(doc) {
                            // Tambah logo & tajuk laporan
                            doc.content.unshift({
                                columns: [{
                                        image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                        width: 60
                                    },
                                    {
                                        text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI PELAJAR',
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

                            var school = $('#school_filter').val();
                            var year = $('#year_filter').val();
                            var kategori = $('#category_filter option:selected').text();

                            var filterContent = [];

                            if ($('#school_filter').val()) {
                                filterContent.push({
                                    text: "SEKOLAH: " + school,
                                    margin: [0, 0, 0, 2],
                                    alignment: 'center',
                                    fontSize: 10,
                                    bold: true
                                });
                            }
                            if ($('#year_filter').val()) {
                                filterContent.push({
                                    text: "TAHUN: " + year,
                                    margin: [0, 0, 0, 2],
                                    alignment: 'center',
                                    fontSize: 10,
                                    bold: true
                                });
                            }
                            if ($('#category_filter').val()) {
                                filterContent.push({
                                    text: "KATEGORI: " + kategori,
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
                                doc.content[tableIndex].table.widths = ['5%', '25%', '15%', '8%', '10%','10%','10%','10%','7%'];
                            }
                        },
                    }
                ],
                ajax: "{{ route('myeusahawan.user.list-users', ['student']) }}",
                columns: [{
                        data: null,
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
                        data: 'institution_category',
                        name: 'institution_category',
                        title: "KATEGORI"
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
                        data: 'region',
                        name: 'region',
                        title: "DAERAH"
                    },
                    {
                        data: 'year',
                        name: 'year',
                        title: "TAHUN"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "TINDAKAN"
                    }
                ],

            });


            // Apply independent filters
            $("#school_filter").on("keyup", function() {
                table.column(2).search(this.value).draw();
            });

            $("#student_filter").on("keyup", function() {
                table.column(1).search(this.value).draw();
            });

            $("#year_filter").on("keyup", function() {
                table.column(8).search(this.value).draw();
            });

            $("#category_filter").on("change", function() {
                table.column(3).search(this.value).draw();
            });


            // Add dynamic row numbering
            table.on('order.dt search.dt draw.dt', function () {
                table.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
                    cell.innerHTML = i + 1;
                });
            }).draw();

        });


    });
</script>
@endsection