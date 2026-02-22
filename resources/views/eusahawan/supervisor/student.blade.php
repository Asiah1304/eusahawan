@extends('layouts.template.base')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/plugins/ui/jqueryui.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />



{{-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/bootstrap.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/vendor/admire/datepicker/css/bootstrap-datepicker.min.css')}}"> --}}
{{-- <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/pickers/daterange/daterangepicker.css"> --}}






@endsection

@section('content')


<div class="container-fluid ">
    <div class="fade-in">
        @if (Auth::user()->role->name == "teacher")
        <div class="border rounded bg-white mb-3" id="profile">
            @if (Auth::user()->institution)
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">{{strtoupper(Auth::user()->institution->name)}}</h6>
            </div>
            @endif

            <div class="box-body p-3">
                <p class="text-center font-weight-bold">{{strtoupper("Tambah Pelajar")}}</p>
                <form id="register_valid_student" class="form form-horizontal form-bordered login_validator" action="/mye-usahawan/register/student" method="POST">
                    @csrf
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="nric">NO KP</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="nric" name="nric" placeholder="NRIC" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="name">{{strtoupper("Nama Penuh")}}</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="name" name="fullName" placeholder="Nama Penuh" class="form-control" oninput="this.value = this.value.toUpperCase()">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="grade">TINGKATAN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <select class="form-control" id="grade_id" name="grade_id">
                                        <option value="" disabled selected>PILIH TINGKATAN</option>
                                        @if(count($grades) > 0)
                                        @foreach ($grades as $grade)
                                        <option value="{{ $grade->_id }}">{{ strtoupper($grade->name)}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <!--<select class="form-control" id="grade_id" name="grade_id">
                                        <option value="" disabled selected>PILIH TINGKATAN</option>
                                        <option value="1">TINGKATAN 1</option>
                                        <option value="2">TINGKATAN 2</option>
                                        <option value="3">TINGKATAN 3</option>
                                        <option value="4">TINGKATAN 4</option>
                                        <option value="5">TINGKATAN 5</option>
                                    </select>-->
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="year">TAHUN</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input class="form-control year" name="year" type="number" id="year" value="{{ now()->year }}" min="1900" max="{{ now()->year }}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="email">EMEL</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="email" name="email" placeholder="Emel" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="phoneNumber">NOMBOR TELEFON</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <input type="text" id="phoneNumber" name="phoneNumber" placeholder="Nombor Telefon" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="address">ALAMAT</label>
                            <div class="col-sm-9">
                                <div class="position-relative">
                                    <textarea type="text" placeholder="Address" rows=5 class="form-control" name="address"></textarea>
                                </div>
                            </div>
                        </div>



                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="state1">NEGERI</label>
                            <div class="col-sm-4">
                                <div class="position-relative">
                                    <select class="form-control" id="state1" name="state_id" required>
                                        <option value="" selected disabled>PILIH NEGERI</option>
                                        @foreach ($states as $state)
                                        <option value="{{ $state->_id }}">{{ strtoupper($state->name)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="email">DAERAH</label>
                            <div class="col-sm-4">
                                <div class="position-relative">
                                    <select class="form-control" id="region1" name="region_id" required>
                                        <option value="" selected disabled></option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mx-auto">
                            <label class="col-sm-2 label-control" for="postcode">POSKOD</label>
                            <div class="col-sm-4">
                                <div class="position-relative">
                                    <input type="text" placeholder="Postcode" name="postcode" id="postcode" class="form-control">
                                </div>
                            </div>
                        </div>


                        <div class="row form-group">
                            <div class="col-sm-10 mb-1">
                                <button class="btn mt-1 btn-info float-right" type="submit" value="HANTAR">
                                    <i class="la la-filter"></i> HANTAR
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
                            <input type="number" id="student_year_filter" class="form-control" value="{{ now()->year }}" min="1900" max="{{ now()->year }}" maxlength="4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">SENARAI PELAJAR</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12" style="overflow: auto">
                        <table id="table2" class="table table-striped table-bordered dataTable no-footer"></table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="update-profile" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form method="POST" class="modal_form" id="modal_form" action="/mye-usahawan/upgrade/student">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">NAIK/TURUN TARAF PELAJAR</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>

                        <div class="modal-body">
                            <!-- Hidden ID -->
                            <input type="hidden" name="id" id="modal_id">

                            <!-- Full Name -->
                            <div class="form-group">
                                <label for="modal_fullName">NAMA PELAJAR</label>
                                <input type="text" name="fullName" class="form-control fullName" id="modal_fullName"
                                    oninput="this.value = this.value.toUpperCase()">
                            </div>

                            <!-- Grade -->
                            <div class="form-group">
                                <label for="modal_grade">TINGKATAN</label>
                                <select class="form-control" id="grade_id" name="grade_id">
                                    <option value="" disabled selected>PILIH TINGKATAN</option>
                                    @if(count($grades) > 0)
                                    @foreach ($grades as $grade)
                                    <option value="{{ $grade->_id }}">{{ strtoupper($grade->name)}}</option>
                                    @endforeach
                                    @endif
                                </select>
                               <!-- <select class="form-control" id="grade_id" name="grade_id">
                                    <option value="" disabled selected>PILIH TINGKATAN</option>
                                    <option value="1">TINGKATAN 1</option>
                                    <option value="2">TINGKATAN 2</option>
                                    <option value="3">TINGKATAN 3</option>
                                    <option value="4">TINGKATAN 4</option>
                                    <option value="5">TINGKATAN 5</option>
                                </select>-->

                            </div>

                            <!-- Year -->
                            <div class="form-group">
                                <label for="modal_year">TAHUN</label>
                                <input type="number" name="year" class="form-control" id="modal_year" min="1900" max="{{ now()->year }}">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                            <button type="submit" class="btn btn-success btn-ok text-white">YA</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/institution.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/js/core/libraries/jquery-ui/jquery-ui.min.js')}}"></script>

<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>


<script>
    $(".select2").select2({
        closeOnSelect: false
    });

    $(function() {
        $("#datepicker1").datepicker({
            dateFormat: 'yy'
        });
    });
    $(document).ready(function() {


        $(document).on('click', '[data-toggle="modal"]', function(e) {
            var button = $(e.currentTarget); // Button that triggered the modal

            // Extract data
            var id = button.data('id');
            var fullName = button.data('fullname');
            var year = button.data('year');
            var grade = button.data('grade');

            // Populate modal fields
            var modal = $('#update-profile');
            modal.find('#modal_id').val(id);
            modal.find('#modal_fullName').val(fullName);
            modal.find('#modal_year').val(year);
            modal.find('#modal_grade').val(grade);
        });

        get_region();

        $('#state1').change(function() {
            get_region();
        });

        function get_region() {
            var state = $('#state1').val();
            var $select = $('#region1');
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

        var table1 = $('#table2').DataTable({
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
            ajax: "{{ route('myeusahawan.institution.supervisor.list',['student']) }}",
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
                    title: "NO KP"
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


        var search = $("#student_year_filter").val();
        $("#student_year_filter").on("keyup change", function() {
            if (!isNaN(this.value) && this.value.length != 0) {
                search = this.value
                var table_1 = table1.column(3).search(search).draw();
            } else {
                search = ""
                var table_1 = table1.column(3).search(search).draw();
            }
        });
        var table_11 = table1.column(3).search(search).draw();


        $('#register_valid_student').bootstrapValidator({
            fields: {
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
                address: {
                    validators: {
                        notEmpty: {
                            message: 'ALAMAT DIPERLUKAN'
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
                state_id: {
                    validators: {
                        notEmpty: {
                            message: 'SILA PILIH SEKURANG-KURANGNYA SATU NEGERI'
                        }
                    }
                },
                region_id: {
                    validators: {
                        notEmpty: {
                            message: 'SILA PILIH SEKURANG-KURANGNYA SATU WILAYAH'
                        }
                    }
                },
                postcode: {
                    validators: {
                        notEmpty: {
                            message: 'POSKOD DIPERLUKAN'
                        },
                        regexp: {
                            regexp: /^\d{5}$/,
                            message: 'INPUT BUKAN POSKOD YANG SAH'
                        }
                    }
                },
            }
        });


    });
</script>

@endsection