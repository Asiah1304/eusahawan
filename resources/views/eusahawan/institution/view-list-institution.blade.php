@extends('layouts.template.base')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="py-4">
            <div class="container">
                <div class="col-md-12">

                    <div class="border rounded bg-white mb-3" id="profile">
                        <div class="box-title border-bottom p-3">
                            <h6 class="m-0">{{strtoupper("SEKOLAH")}}</h6>
                        </div>
                        <div class="box-body p-3">
                            <p class="text-center">
                                {{strtoupper("Tambah SEKOLAH Baru")}}
                            </p>
                            <p class="text-center">
                                <a class="btn btn-labeled btn-info " type="button" data-toggle="tooltip" data-placement="top" title="TAMBAH" href="/mye-usahawan/register-institution">{{strtoupper("Tambah")}}</a>
                            </p>
                        </div>
                    </div>
                    {{-- @endif --}}

                    @if(!Auth::user()->institution)

                    <div class="container-fluid ">
                        <div class="fade-in">
                            <div id="accordion-2" role="tablist" aria-multiselectable="true" class="o-accordion">
                                <div class="card multi">
                                    <div class="card-header pull-left">
                                        <h4 class="card-title">
                                            {{strtoupper("Senarai SEKOLAH")}}
                                        </h4>
                                    </div>
                                    <div class="card-body accordion-body">
                                        <div class="row">
                                            <div class="col s12" style="overflow: auto">
                                                <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('javascript')
    <script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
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
                        }
                    });
            }




        });


        $(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: false,
                dom: 'lBfrtip',
                buttons: [{
                        extend: 'excel',
                        filename: 'Laporan Senarai Sekolah',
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
                        //messageTop: "SENARAI SEKOLAH",
                        messageTop:function (){
                            var search = $('div.dataTables_filter input').val();
                            if (search) search = search.toUpperCase();

                            var msg = "SENARAI SEKOLAH\n";

                            if (search) {
                                msg += "CARIAN: " + search + "\n";   // <-- INCLUDE SEARCH TEXT
                            }

                            return msg;
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        filename: 'Laporan Senarai Sekolah',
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
                        customize: function(doc) {
                            // Tambah logo & tajuk laporan
                            doc.content.unshift({
                                columns: [{
                                        image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                        width: 60
                                    },
                                    {
                                        text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI SEKOLAH',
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
                                doc.content[tableIndex].table.widths = ['5%', '50%', '15%', '15%', '15%'];
                            }
                        },
                        //messageTop: "SENARAI SEKOLAH",
                    }
                ],
                ajax: "{{ route('myeusahawan.institution.list-institution') }}",
                columns: [{
                        data: null,
                        title: "BIL",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'name',
                        title: "NAMA"
                    },
                    {
                        data: 'type',
                        name: 'type',
                        title: "KATEGORI SEKOLAH"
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
                        data: 'action',
                        name: 'action',
                        title: "TINDAKAN"
                    }
                ]
            });
            // Add dynamic row numbering
            table.on('order.dt search.dt draw.dt', function () {
                table.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
                    cell.innerHTML = i + 1;
                });
            }).draw();
        });
    </script>

    @endsection