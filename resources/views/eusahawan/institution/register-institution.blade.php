@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
@endsection

@section('content')


<div class="container-fluid">
    <div class="fade-in">
        <div class="py-4">
            <div class="container">
                <div class="col-md-12">
                    <form action="/mye-usahawan/register-institution" method="POST" class="institution_validator" id="institution_validator">
                        @csrf
                        <div class="border rounded bg-white mb-3" id="profile">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">BORANG PENDAFTARAN SEKOLAH</h6>
                                <p class="mb-0 mt-0 small">{{strtoupper("Informasi ini akan digunakan untuk mendaftarkan sekolah anda.")}}
                                </p>
                            </div>
                            <div class="box-body p-3">
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-12 mb-2">
                                        <div class="form-group">
                                            <label id="name" class="form-label font-weight-bold">
                                                {{strtoupper("Nama SEKOLAH")}}
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="name" id="name" value="" oninput="this.value = this.value.toUpperCase()">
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
                                                <select class="form-control custom-select" id="type_choice" name="type_choice" required onchange='checkvalue(this.value)'>
                                                    <option value=""></option>
                                                    <option value="JPN">JPN</option>
                                                    <option value="YIK">YIK</option>
                                                    <option value="Others">LAIN LAIN</option>
                                                </select>
                                                <input type="text" id="other_text" class="form-control" name="type" placeholder="MASUKKAN JENIS SEKOLAH ANDA" required style='display:none' oninput="this.value = this.value.toUpperCase()" />
                                                <script>
                                                    function checkvalue(val) {
                                                        if (val === "Others")
                                                            document.getElementById('other_text').style.display = 'block';
                                                        else
                                                            document.getElementById('other_text').style.display = 'none';
                                                        document.getElementById('other_text').value = document.getElementById('type_choice').value;
                                                    }
                                                </script>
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
                                                <input type="text" class="form-control" name="postcode" id="postcode" value="">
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
                                                <textarea rows=5 class="form-control" name="address" id="address" value=""></textarea>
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
                                                {{strtoupper("Negeri")}}
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select class="form-control custom-select" id="state" name="state_id" required>
                                                    <option value=""></option>
                                                    @foreach ($states as $state)
                                                    <option value="{{ $state->_id }}">{{ strtoupper($state->name)}}</option>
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
                                                {{strtoupper("Daerah")}}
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
                                    <div class="col-sm-12 mb-2">
                                        <div class="form-group">
                                            <label id="nophone" class="form-label font-weight-bold">
                                                NOMBOR TELEFON SEKOLAH
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="nophone" id="nophone" value="" pattern="\d{8,10}" minlength="8" maxlength="10" oninput="this.value = this.value.replace(/\D/g, '')" title="Sila masukkan nombor dengan 8 hingga 10 digit sahaja.">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>

                            </div>
                        </div>
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="mb-3 text-right">
                            <button class="font-weight-bold btn btn-success rounded p-3" form="institution_validator" type="submit" value="HANTAR">
                                &nbsp;&nbsp;&nbsp;&nbsp; {{strtoupper("Hantar")}}&nbsp;&nbsp;&nbsp;&nbsp;
                            </button>
                        </div>
                    </form>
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
</script>

@endsection