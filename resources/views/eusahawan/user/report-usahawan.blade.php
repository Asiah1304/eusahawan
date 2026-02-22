@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="sector">SEKTOR</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="sector" name="sector">
                                    <option value="">PILIH SATU SEKTOR</option>
                                    <!-- Options will be populated here -->
                                </select>
                            </div>

                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="dateEstablished">TARIKH DAFTAR PERNIAGAAN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" class="form-control" id="dateEstablished" name="dateEstablished" placeholder="MM/YYYY">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="state">NEGERI</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="state" name="state">
                                    <option value="">PILIH SATU NEGERI</option>
                                    <!-- Options will be populated here -->
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="district">DAERAH</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="district" name="district">
                                    <option value="">PILIH SATU DAERAH</option>
                                    <!-- Options will be populated here -->
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="umur">UMUR</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="number" class="form-control" id="umur" name="umur">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="jantina">JANTINA</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="jantina" name="jantina">
                                    <option value="">PILIH JANTINA</option>
                                    <option value="L">LELAKI</option>
                                    <option value="P">PEREMPUAN</option>
                                </select>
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
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI USAHAWAN</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12" style="overflow: auto">
                        <table id="table" class="table table-striped table-bordered dataTable no-footer"></table>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="modal fade" id="assign-mentor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">   
            <form  method="POST" class="modal_form"  id="modal_form">
                @csrf
                <div class="modal-content">
                
                    <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">TUGASKAN PENYELIAAN MENTOR</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email">NAMA MENTOR</label>
                            <input type="text" name="mentor_name" class="form-control mentor_name" disabled >
                        </div> 
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email">NAMA PELAJAR</label>
                            <input type="text" name="name" class="form-control name" disabled >
                        </div> 
                        <div class="form-group">
                        <label  data-success="right" for="defaultForm-email">MENTOR</label>
                            <select class="form-control custom-select" name="mentor_id" id="mentor" required>
                                <option value=""></option>
                                @foreach ($mentors as $mentor)
                                    <option value="{{ $mentor->_id }}">{{ strtoupper($mentor->details->fullName)}}</option>
        @endforeach
        </select>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
    <button type="submit" form="modal_form" class="btn btn-success btn-ok text-white">SAHKAN</button>
</div>
</div>
</form>
</div>
</div> --}}
</div>
</div>

@endsection

@section('javascript')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadDropdown('sector', '/sectors');
        loadDropdown('state', '/states');

        // Trigger the loading of districts when a state is selected
        document.getElementById('state').addEventListener('change', function() {
            const state = this.value;
            // Clear the district dropdown
            $('#district').empty();
            $('#district').append('<option value="">PILIH SATU DAERAH</option>');
            loadDropdown('district', '/districts?state=' + state);
        });
    });

    function loadDropdown(id, apiUrl) {
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById(id);
                data.forEach(item => {
                    select.options[select.options.length] = new Option(item.name, item.name);
                });
            })
            .catch(error => console.error('Error:', error));
    }

    $(".select2").select2({
        closeOnSelect: false
    });

   /* $(document).ready(function() {
        $('#filterbtn').click(function() {
            const filters = {
                dateEstablished: $('#dateEstablished').val(),
                sector: $('#sector').val(),
                //region: $('#region').val(),
                region: $('#district').val(),
                state: $('#state').val(),
                umur: $('#umur').val(),
                jantina: $('#jantina').val(),
            };

            const table = $('.table').DataTable();

            const columnMap = {
                dateEstablished: 8, // Column index untuk 'company_registered'
                sector: 5,
                region: 7,
                state: 6,
                umur: 2,
                jantina : 3     
            };

            // Apply filters dynamically
            Object.entries(filters).forEach(([key, value]) => {
                const columnIndex = columnMap[key];
                if (columnIndex !== undefined) {
                    table.column(columnIndex).search(value || '').draw();
                }
            });

        });
   });*/

    $(function() {
        var table = $('#table').DataTable({
            processing: true,
            serverSide: false, // Set to true if you're using server-side processing
           
            dom: 'lBfrtip',
            buttons: [{
                extend: 'excel',
                    text: 'Excel',
                    filename: 'Laporan Senarai Usahawan',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        },
                        format: {
                            body: function (data, row, column, node) {
                                // Fix numbering (column 0)
                                if (column === 0) return row + 1;
                                return data;
                            }
                        }
                    },
                    messageTop:function (){
                        var sektor = $('#sector option:selected').text();
                        var state = $('#state option:selected').text();
                        var district = $('#district option:selected').text();

                        var msg = "SENARAI USAHAWAN\n";

                        // Add filters only if user selected them
                        if ($('#sector').val()) {
                            msg += "SEKTOR: " + sektor + "\n";
                        }
                        if ($('#state').val()) {
                            msg += "NEGERI: " + state + "\n";
                        }
                        if ($('#district').val()) {
                            msg += "DAERAH: " + district + "\n";
                        }

                        return msg;
                    }
                    //messageTop: "SENARAI USAHAWAN",
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    filename: 'Laporan Senarai Usahawan',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: '',
                    exportOptions: {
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
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI USAHAWAN',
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

                        var sektor = $('#sector option:selected').text();
                        var state = $('#state option:selected').text();
                        var district = $('#district option:selected').text();

                        var filterContent = [];

                        if ($('#sector').val()) {
                            filterContent.push({
                                text: "SEKTOR: " + sektor,
                                margin: [0, 0, 0, 2],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }
                        if ($('#state').val()) {
                            filterContent.push({
                                text: "NEGERI: " + state,
                                margin: [0, 0, 0, 2],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }
                        if ($('#district').val()) {
                            filterContent.push({
                                text: "DAERAH: " + district,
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
                            doc.content[tableIndex].table.widths = ['5%', '18%', '7%', '8%', '15%', '10%', '10%', '10%', '8%', '11%'];
                        }
                    },
                }
            ],
            ajax: {
            url: "{{ route('myeusahawan.user.list-usahawan', ['entrepreneur']) }}",
            type: 'GET',
            data: function(d) {
                d.sector = $('#sector').val();
                d.dateEstablished = $('#dateEstablished').val();
                d.district = $('#district').val();
                d.umur = $('#umur').val();
                d.jantina = $('#jantina').val();
            }
        },
            columns: [
                { data: null, title: "BIL", orderable: false, searchable: false }, // numbering column
                { data: 'fullName', name: 'fullName', title: "NAMA" },
                { data: 'umur', name: 'umur', title: "UMUR" },
                { data: 'jantina', name: 'jantina', title: "JANTINA" },
                { data: 'company', name: 'company', title: "SYARIKAT" },
                { data: 'sector', name: 'sector', title: "SEKTOR" },
                { data: 'state_company', name: 'state_company', title: "NEGERI" },
                { data: 'region_company', name: 'region_company', title: "DAERAH" },
                { data: 'postcode_company', name: 'postcode_company', title: "POSKOD", visible: false },
                { data: 'created_at', name: 'year', title: "TAHUN DITUBUHKAN",
                   render: function(data) {
                        if (!data) return '-';
                        let d = moment(data, "DD/MM/YYYY", true);
                        return d.isValid() ? d.format("MM/YYYY") : '-';
                    }
                    /*render: function(data, type, row) {
                        return moment(data).format('MM/YYYY'); // Assuming `created_at` contains the full date
                    }*/
                }
            ]
        });
        // Add dynamic row numbering
        table.on('order.dt search.dt draw.dt', function () {
            table.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        // Apply custom filters
        $('#filterbtn').click(function() {
            console.log($('#dateEstablished').val());
            const filters = {
                dateEstablished: $('#dateEstablished').val(),
                sector: $('#sector').val(),
                region: $('#district').val(),
                state: $('#state').val(),
                umur: $('#umur').val(),
                jantina: $('#jantina').val(),
            };

            const columnMap = {
                dateEstablished: 9,
                sector: 5,
                region: 7,
                state: 6,
                umur: 2,
                jantina: 3
            };

            Object.entries(filters).forEach(([key, value]) => {
                const columnIndex = columnMap[key];
                if (columnIndex !== undefined) {
                    table.column(columnIndex).search(value || '');
                }
            });

            table.draw(); // only one draw after all filters
        });

       /*  $('#filterbtn').on('click', function() {
            table.ajax.reload();
        });*/
       
    });
</script>

@endsection