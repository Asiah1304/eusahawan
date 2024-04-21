@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/pickers/daterange/daterangepicker.css">

@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="py-4">

            <div class="container">
                <div class="rounded btn-group btn-group-toggle bg-white" data-toggle="buttons">
                    <button class="btn btn-ghost-primary" id="buttonCompany" onclick="showData(1)">
                        SYARIKAT
                    </button>
                    @if($company->get('isActive'))
                    <button class="btn btn-ghost-primary" id="buttonFile" onclick="showData(2)">
                        DOKUMEN
                    </button>
                    <button class="btn btn-ghost-primary" id="buttonProduct" onclick="showData(3)">
                        PRODUK
                    </button>
                    @endif
                </div>
                <form action="/company/update/{{ $company->get('_id') }}" method="POST" class="company_validator" id="company_validator" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Main Content -->
                        <div class="col-12">
                            <div class="border rounded bg-white col-md-auto">
                                <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">PROFIL SYARIKAT</h6>
                                </div>
                                <div class="box-body p-3">
                                    @csrf
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <label id="name" class="form-label font-weight-bold">
                                                    NAMA SYARIKAT
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="name" id="name" value="{{$company->get('name')}}" placeholder="NAMA SYARIKAT" oninput="this.value = this.value.toUpperCase()">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                    @if ($institution)
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <label id="institution_id" class="form-label font-weight-bold">
                                                    SEKOLAH
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="institution" id="institution" value="{{$institution->name}}" placeholder="NAMA SEKOLAH" oninput="this.value = this.value.toUpperCase()">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                    @endif
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label id="nossm" class="form-label font-weight-bold">
                                                    NO. SSM
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="SSMNo" value="{{$company->get('SSMNo')}}" placeholder="202101XXXXXX">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">
                                                    TARIKH PENUBUHAN
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="dateEstablished" id="established" value="{{$company->get('dateEstablished')}}" placeholder="01/01/2020">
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
                                                    ALAMAT SYARIKAT
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <textarea class="form-control" rows=5 name="address" value="{{$company->get('address')}}" required>{{$company->get('address')}}</textarea>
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
                                                    NEGERI
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <select class="form-control custom-select" id="state" name="state_id" required>
                                                        <option value=""></option>
                                                        @foreach ($states as $state)
                                                        <option value="{{ $state->_id }}" {{($state->_id == $company->get('state_id') ? 'selected' :'' )}}>{{ strtoupper($state->name)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <!-- Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label id="lblregion" class="form-label font-weight-bold">
                                                    DAERAH
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <select class="form-control custom-select" id="region" name="region_id" required>
                                                        <option></option>
                                                    </select>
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
                                                    POSKOD
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="postcode" id="postcode" value="{{$company->get('postcode')}}" place>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label id="lblsector" class="form-label font-weight-bold">
                                                    SEKTOR PERKHIDMATAN
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <select class="form-control custom-select" id="sector" name="system_settings_id" required>
                                                        <option value=""></option>
                                                        @foreach ($sectors as $sector)
                                                        <option value="{{ $sector->_id }}" {{( $sector->_id == $company->get('system_settings_id') ? 'selected' :'' )}}>{{ strtoupper($sector->name)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label id="email" class="form-label font-weight-bold">
                                                    ALAMAT EMEL
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="email" value="{{$company->get('email')}}">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->

                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label id="phoneNumber" class="form-label font-weight-bold">
                                                    NOMBOR TELEFON
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="phoneNumber" id="phoneNumber" value="{{$company->get('phoneNumber')}}">
                                                </div>
                                            </div>

                                        </div>
                                        <!-- End Input -->
                                    </div>
                                </div>
                            </div>
                            @if($company->get('isActive'))
                            <div class="mb-3 mt-3 ml-3">
                                <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="company_validator" type="submit" value="HANTAR">
                                    &nbsp;&nbsp;&nbsp;&nbsp; HANTAR &nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </div>

                            @else

                            <div class="mb-3 mt-3 ml-3">
                                <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="company_validator" type="submit" value="LULUS">
                                    &nbsp;&nbsp;&nbsp;&nbsp; LULUS &nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </div>

                            @endif

                        </div>
                    </div>
                </form>

                <div class="row" id="file_upload">
                    <div class="col-12 ">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">MUAT NAIK DOKUMEN</h6>
                            </div>
                            <div class="box-body p-3">
                                <form action="/company-uploads" method="post" enctype="multipart/form-data" class="company_uploads" id="company_uploads">
                                    @csrf
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <div class="row">
                                                    <label class="control-label font-weight-bold col" for="field1"> DOKUMEN
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <label class="control-label font-weight-bold col mr-5" for="field1"> PENERANGAN
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                </div>
                                                <div class="controls">
                                                    <div class="entry input-group upload-input-group">
                                                        <input type="hidden" name="id" value="{{$company->get('_id')}}">
                                                        <input class="form-control" name="fields[]" type="file" accept="application/pdf" required>
                                                        <input class="form-control ml-4 mr-2" name="fields_desc[]" type="text" placeholder="Description">
                                                        <button class="btn btn-upload btn-success btn-add" type="button">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button class="btn btn-info pull-right mt-4" form="company_uploads" type="submit">MUAT NAIK</button>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                </form>
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                        <li>{{ strtoupper($error) }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">SENARAI DOKUMEN</h6>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col s12" style="overflow: auto">
                                        <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width: 100% !important;"></table>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>

                <div class="row" id="product">
                    <div class="col-12">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">BUTIRAN PRODUK</h6>
                            </div>
                            <div class="box-body p-3">
                                <form action="/company/create-product" method="post" enctype="multipart/form-data" class="form-horizontal">
                                    @csrf


                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">
                                                    NAMA PRODUK
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="product-controls">
                                                    <div class="product-entry input-group upload-input-group">
                                                        <input type="text" class="form-control product" name="products" placeholder="NAMA PRODUK" required>
                                                        <input type="hidden" name="id" value="{{$company->get('_id')}}">
                                                        <!-- <button class="btn btn-upload btn-success product-add" type="button">
                                                            <i class="fa fa-plus"></i>
                                                        </button> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <!-- Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">
                                                    JENAMA
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="product-controls">
                                                    <div class="product-entry input-group upload-input-group">
                                                        <input type="text" class="form-control product" name="brand" placeholder="JENAMA" required oninput="this.value = this.value.toUpperCase()">
                                                        <!-- <button class="btn btn-upload btn-success product-add" type="button">
                                                            <i class="fa fa-plus"></i>
                                                        </button> -->
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- End Input -->

                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <label id="description" class="form-label font-weight-bold">
                                                    PENERANGAN
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <textarea class="form-control product" rows=5 name="description" placeholder="PENERANGAN PRODUK" required oninput="this.value = this.value.toUpperCase()"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <label id="address" class="form-label font-weight-bold">
                                                SIJIL PILIHAN
                                            </label><br />
                                            <!-- <input type="checkbox" name="sijil[]" value="Halal"> Halal <br/> -->
                                            <input type="checkbox" id="sijil-halal" name="sijil[]" value="Halal" onclick="myFunction1()"> HALAL <br />
                                            <input type="checkbox" id="sijil-gmp" name="sijil[]" value="GMP" onclick="myFunction1()"> GMP <br />
                                            <input type="checkbox" id="sijil-mesti" name="sijil[]" value="MeSTI" onclick="myFunction1()"> MeSTI <br />
                                            <input type="checkbox" id="sijil-iso" name="sijil[]" value="ISO" onclick="myFunction1()"> ISO <br />
                                            <input type="checkbox" id="sijil-haccp" name="sijil[]" value="HACCP" onclick="myFunction1()"> HACCP <br />
                                            <!-- <input type="file" id="sijil_file1" style="display:none" name="sijil_file[]" accept="application/pdf" required>   -->
                                            <!-- {{-- <input type="file" id="sijil_file" style="display:none" name="productSijil[]" onchange="readProductSijil(this);" accept="application/pdf" required/>   --}} -->
                                            <!-- <input type="checkbox" name="sijil[]" value="GMP"> GMP <br/>
                                            <input type="checkbox" name="sijil[]" value="MeSTI"> MeSTI <br/>
                                            <input type="checkbox" name="sijil[]" value="ISO"> ISO <br/>
                                            <input type="checkbox" name="sijil[]" value="HACCP"> HACCP <br/><br/>  -->
                                        </div>
                                        <div class="col-md-6 mb-3 mb-sm-6" style="display:none" id="sijil_file">
                                            <label id="address" class="form-label font-weight-bold">
                                                BUKTI SIJIL (DOKUMEN .zip TERKUMPUL)
                                            </label><br />
                                            <input type="file" name="productSijil" onchange="readProductSijil(this);" accept="application/pdf" />
                                        </div>
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label id="email" class="form-label font-weight-bold">
                                                    GAMBAR PRODUK
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <div class="p-3 d-flex align-items-center">
                                                        <img src="{{asset('img/banner.jpg')}}" id='productimg' class="img-fluid" width="200" height="120">
                                                    </div>

                                                    <input type="file" class="form-control" name="productimg" onchange="readProductImg(this);" accept="image/*" required />

                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-12 mb-3 mb-sm-12">
                                            <button class="btn btn-info pull-right mt-4">HANTAR</button>
                                        </div>
                                        <!-- End Input -->

                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">SENARAI PRODUK</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col s12" style="overflow: auto">
                                        <table id="table2" class="table table-striped table-bordered dataTable no-footer" style="width: 100% !important;"></table>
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
<script type="text/javascript" src="{{asset('/js/admire/popper.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/company.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/daterange/daterangepicker.js')}}"></script>

<script>
    $(document).ready(function() {

        $('#established').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true
        });

        var table = $('#table').DataTable({

            processing: true,
            serverSide: true,
            ajax: "{{ route('list.document',['private','company', $company->get('_id') ?? 'none']) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'DocumentName',
                    title: "NAMA DOKUMEN"
                },
                {
                    data: 'desc',
                    name: 'desc',
                    title: "PENERANGAN"
                },
                {
                    data: 'created_at.display',
                    name: 'created_at',
                    title: "TARIKH"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table = $('#table2').DataTable({

            processing: true,
            serverSide: true,
            ajax: "{{ route('company.product.list',[$company->get('_id') ?? 'none']) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'DocumentName',
                    title: "NAMA PRODUK"
                },
                {
                    data: 'brand',
                    name: 'brand',
                    title: "JENAMA"
                },
                {
                    data: 'description',
                    name: 'DocumentDescription',
                    title: "PENERANGAN"
                },
                {
                    data: 'sijil',
                    name: 'DocumentSijil',
                    title: "SIJIL"
                },
                {
                    data: 'productSijil',
                    name: 'productSijil',
                    title: "BUKTI SIJIL"
                },
                {
                    data: 'productImg',
                    name: 'Product',
                    title: "PRODUK"
                },
                {
                    data: 'created_at.display',
                    name: 'created_at',
                    title: "TARIKH"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });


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
                        option = $("<option value='" + data[index]._id + "'>" + data[index].name + '</option>');
                        $select.append(option);


                        if (data[index]._id == '{{$company->get("region_id")}}')
                            $('option[value=' + data[index]._id + ']').attr('selected', 'selected');

                    }
                });
        }
    });


    showData(1);

    function readProductImg(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#productimg')
                    .attr('src', e.target.result)
                    .width(400)
                    .height(320);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    function myFunction1() {
        var halal = document.getElementById("sijil-halal");
        var gmp = document.getElementById("sijil-gmp");
        var mesti = document.getElementById("sijil-mesti");
        var iso = document.getElementById("sijil-iso");
        var haccp = document.getElementById("sijil-haccp");
        var file = document.getElementById("sijil_file");
        if (halal.checked == true || gmp.checked == true || mesti.checked == true || iso.checked == true || haccp.checked == true) {
            file.style.display = "block";
        } else {
            file.style.display = "none";
        }
    }

    function readProductSijil(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#productSijil')
                    .attr('src', e.target.result)
                // .width(400)
                // .height(320);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }



    function showData($selected) {
        if ($selected == 1) {
            $("#company_validator").show();
            $("#file_upload").hide();
            $("#product").hide();
            $("#buttonCompany").addClass("active");
            $("#buttonFile").removeClass("active");
            $("#buttonProduct").removeClass("active");

        } else if ($selected == 2) {
            $("#company_validator").hide();
            $("#file_upload").show();
            $("#product").hide();
            $("#buttonCompany").removeClass("active");
            $("#buttonFile").addClass("active");
            $("#buttonProduct").removeClass("active");
        } else {
            $("#company_validator").hide();
            $("#file_upload").hide();
            $("#product").show();
            $("#buttonCompany").removeClass("active");
            $("#buttonFile").removeClass("active");
            $("#buttonProduct").addClass("active");
        }
    }
</script>
@endsection