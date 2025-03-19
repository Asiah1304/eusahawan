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

    $(document).ready(function() {
        // $("#dateEstablished").datepicker({
        //     changeMonth: true,
        //     changeYear: true,
        //     showButtonPanel: true,
        //     dateFormat: 'mm/yy',
        //     onClose: function(dateText, inst) {
        //         var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        //         var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        //         $(this).val($.datepicker.formatDate('mm/yy', new Date(year, month, 1)));
        //     }
        // });

        // // Set the default behavior for month/year selection
        // $("#dateEstablished").focus(function() {
        //     $(".ui-datepicker-calendar").hide();
        //     $("#ui-datepicker-div").position({
        //         my: "center top",
        //         at: "center bottom",
        //         of: $(this)
        //     });
        // });

        // $('#filterbtn').click(function() {
        //     // const monthYear = $('#dateEstablished').val().split('/');
        //     // const month = monthYear[0];
        //     // const year = monthYear[1];

        //     const filter = [
        //         $('#sector').val(),
        //         // month ? month : '',
        //         // year ? year : '',
        //         $('#district').val(),
        //         $('#umur').val(),
        //         $('#jantina').val()
        //     ];

        //     var table = $('#table').DataTable();
        //     for (let i = 0; i < filter.length; i++) {
        //         table.column(i + 1).search(filter[i]).draw(); // Adjusted column index
        //     }
        // });
    });

    $(function() {
        var table = $('#table').DataTable({
            processing: true,
            serverSide: true, // Set to true if you're using server-side processing
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        }
                    },
                    messageTop: "SENARAI USAHAWAN",
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: 'LAPORAN SENARAI USAHAWAN',
                    customize: function(doc) {
                        // Tambah logo & tajuk laporan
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

                        // Tambah tarikh & masa cetakan sebelum jadual
                        var date = new Date();
                        var tanggalCetak = "Tarikh Cetak: " + date.toLocaleDateString('ms-MY');
                        var masaCetak = "Masa Cetak: " + date.toLocaleTimeString('ms-MY');

                        doc.content.splice(1, 0, {
                            text: tanggalCetak + " | " + masaCetak,
                            margin: [0, 10, 0, 10],
                            alignment: 'right',
                            fontSize: 10
                        });

                        // Custom gaya tajuk dan jadual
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

                        // Pastikan jadual ada 10 kolum dengan lebar yang betul
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            doc.content[tableIndex].table.widths = ['5%', '20%', '7%', '7%', '15%', '8%', '10%', '10%', '8%', '10%'];
                        }
                    },
                    exportOptions: {
                        columns: ':not(:hidden)'
                    }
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
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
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
                    data: 'umur',
                    name: 'umur',
                    title: "UMUR"
                },
                {
                    data: 'jantina',
                    name: 'jantina',
                    title: "JANTINA"
                },
                {
                    data: 'company',
                    name: 'company',
                    title: "SYARIKAT"
                },
                {
                    data: 'sector',
                    name: 'sector',
                    title: "SEKTOR"
                },
                {
                    data: 'state_company',
                    name: 'state_company',
                    title: "NEGERI"
                },
                {
                    data: 'region_company',
                    name: 'region_company',
                    title: "DAERAH"
                },
                {
                    data: 'postcode_company',
                    name: 'postcode_company',
                    title: "POSKOD",
                    visible: false
                },
                {
                    data: 'created_at',
                    name: 'year',
                    title: "TAHUN DITUBUHKAN",
                    render: function(data, type, row) {
                        return moment(data).format('MM/YYYY'); // Assuming `created_at` contains the full date
                    }
                }
            ]
        });

        // Attach filter event to the search button
        $('#filterbtn').click(function() {
            table.ajax.reload(); // Reload the table data based on the new filters
        });
    });
</script>

@endsection