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
                                        <label id="name" class="form-label font-weight-bold">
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
                    <div class="row justify-content-center">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"></i>
                                    CARIAN MENGIKUT
                                </h4>
                                <div class="form-group row">
                                    <label for="year" class="col-form-label">NAMA SEKOLAH</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="name" id="name" value="{{$institution->name}}" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="year" class="col-form-label">JENIS SEKOLAH</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="type" id="type" value="{{$institution->type}}" disabled>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="year" class="col-form-label">{{strtoupper("TAHUN")}}</label>
                                    <div class="col-sm-4">
                                        <input type="number" id="teacher_year_filter" class="form-control" value="{{ now()->year }}" min="1900" max="{{ now()->year }}" maxlength="4">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="category_filter" class="col-form-label">KATEGORI</label>
                                    <div class="col-sm-4">
                                        <select id="category_filter" class="form-control">
                                            <option value="">Semua</option>
                                            <option value="PELAJAR">PELAJAR</option>
                                            <option value="GURU">GURU</option>
                                        </select>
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


        var table1 = $('#table2').DataTable({
            order: [
                [5, "desc"]
            ],
            processing: true,
            serverSide: true,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        }
                    },
                    messageTop: "SENARAI PELAJAR",
                },
                {
                    extend: 'pdf',
                    orientation: 'landscape',
                    exportOptions: {
                        orthogonal: 'export',
                        modifier: {
                            selected: null
                        }
                    },
                    messageTop: "SENARAI PELAJAR",
                }
            ],
            ajax: "{{ route('myeusahawan.institution.students.list',[($institution) ? $institution->_id : 0]) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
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
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                },

            ]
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