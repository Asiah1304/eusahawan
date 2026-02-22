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
            <div class="card-header">
                <h4 class="card-title">SENARAI SEKOLAH MENGIKUT</h4>
            </div>
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="pentadbiran">JENIS PENTADBIRAN</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="pentadbiran" name="pentadbiran">
                                    <option value="">PILIH SATU PENTADBIRAN</option>
                                    <option value="JPN">JPN</option>
                                    <option value="YIK">YIK</option>
                                    <option value="Others">LAIN LAIN</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="state">NEGERI</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="state1" name="state_id" required>
                                    <option value="" selected disabled>PILIH NEGERI</option>
                                    @foreach ($states as $state)
                                    <option value="{{ $state->_id }}">{{ strtoupper($state->name)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="district">DAERAH</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="district" name="district" required>
                                   <option value="" selected disabled>PILIH DAERAH</option>
                                   <!-- <option value="" selected disabled></option>-->
                                </select>
                            </div>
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
                </form>
            </div>
        </div>
        <div class="card">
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
    document.addEventListener('DOMContentLoaded', function() {
        loadDropdown('district', '/districts');
    });

   // get_region();

    /*$('#state1').change(function() {
        get_region();
    });*/
    $('#state1').change(function () {

        // Reset region dropdown
        $('#district').html('<option value="" selected disabled>PILIH DAERAH</option>');

        // Then load regions based on selected state
        get_region();
    });


    $('#resetbtn').on('click', function () {
        $('#pentadbiran').val('');
        $('#state1').val('');
        $('#district').val('');

        // If using select2, refresh it
        $('#pentadbiran').trigger('change');
        $('#state1').trigger('change');
        $('#district').trigger('change');

        var table = $('.table').DataTable();

        table.ajax.reload();
    });

    /*function get_region() {
        var state = $('#state1').val();
        var $select = $('#district');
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
    }*/
   function get_region() {
        var state = $('#state1').val();
        var $select = $('#district');

        // 1. Clear dropdown
        $select.empty();

        // 2. Add default "PILIH DAERAH"
        $select.append('<option value="" selected disabled>PILIH DAERAH</option>');

        // 3. Load daerah based on state
        $.get("/get-region", { state_id: state })
            .done(function(data) {
                for (var index in data) {
                    var option = "<option value='" + data[index]._id + "'>" + data[index].name + "</option>";
                    $select.append(option);
                }
            });
    }


    $(".select2").select2({
        closeOnSelect: false
    });

    $(function() {
        var table = $('.table').DataTable({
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
                    messageTop: function () {

                        // Get selected values (TEXT)
                        var kategori = $('#pentadbiran option:selected').text();
                        var negeri   = $('#state1 option:selected').text();
                        var daerah   = $('#district option:selected').text();

                        var msg = "SENARAI SEKOLAH\n";

                        // Add filters only if user selected them
                        if ($('#pentadbiran').val()) {
                            msg += "KATEGORI SEKOLAH: " + kategori + "\n";
                        }

                        if ($('#state1').val()) {
                            msg += "NEGERI: " + negeri + "\n";
                        }

                        if ($('#district').val()) {
                            msg += "DAERAH: " + daerah + "\n";
                        }

                        return msg;
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: '',
                    customize: function(doc) {
                        // Tambah baris untuk logo dan tajuk
                        doc.content.unshift({
                            columns: [{
                                    image: 'data:image/png;base64,{{ base64_encode(file_get_contents(public_path("logo-pkink.png"))) }}',
                                    width: 60
                                },
                                {
                                    text: 'PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN\nLAPORAN SENARAI SEKOLAH PROTUNE',
                                    style: 'title',
                                    alignment: 'center',
                                    margin: [0, 0, 0, 10]
                                }
                            ]
                        });

                        var date = new Date();
                        var tanggalCetak = "Tarikh Cetak: " + date.toLocaleDateString('ms-MY');
                        var masaCetak = "Masa Cetak: " + date.toLocaleTimeString('ms-MY');

                        var kategorisekolah = $('#pentadbiran').val();
                        var negeri = $('#state1 option:selected').text();
                        var daerah = $('#district option:selected').text();

                        // Create array to hold all items
                        var filterContent = [];

                        // Add filters only if exist
                        if ($('#pentadbiran').val()) {
                            filterContent.push({
                                text: "KATEGORI SEKOLAH: " + kategorisekolah,
                                margin: [0, 0, 0, 2],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }

                        if ($('#state1').val()) {
                            filterContent.push({
                                text: "NEGERI: " + negeri,
                                margin: [0, 0, 0, 2],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }

                         if ($('#district').val()) {
                            filterContent.push({
                                text: "DAERAH: " + daerah,
                                margin: [0, 0, 0, 10],
                                alignment: 'center',
                                fontSize: 10,
                                bold: true
                            });
                        }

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
                        

                        // Custom styling untuk table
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

                        // Cari indeks jadual dalam doc.content secara automatik
                        var tableIndex = doc.content.findIndex(item => item.table);
                        if (tableIndex !== -1) {
                            // Pastikan lebar column jadual cukup 8 kolum
                            doc.content[tableIndex].table.widths = ['5%', '25%', '15%', '10%', '10%', '10%', '10%', '15%'];
                        }
                    },
                    exportOptions: {
                        columns: ':not(:eq(7))' // Semua kecuali kolum ke-7 (TINDAKAN)
                    },
                }
            ],
            ajax: {
                url: "{{ route('myeusahawan.institution.report.list') }}",
                data: function(d) {
                    d.pentadbiran = $('#pentadbiran').val();
                    d.district = $('#district').val();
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
                    name: 'name',
                    title: "NAMA"
                },
                {
                    data: 'type',
                    name: 'type',
                    title: "KATEGORI SEKOLAH"
                },
                {
                    data: 'nophone',
                    name: 'nophone',
                    title: "NO TELEFON SEKOLAH",
                    visible: false,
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
                    title: "POSKOD"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "TARIKH DIBUAT PADA",
                    visible: false,
                    searchable: false
                }
            ],
            order: [
                [7, 'desc']
            ],
        });

        $('#filterbtn').on('click', function() {
            table.ajax.reload();
        });
    });
</script>


@endsection