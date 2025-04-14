@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}" />
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}" />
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
                    <button class="btn btn-ghost-primary" id="buttonEvent" onclick="showData(1)" style>
                        PROGRAM
                    </button>
                    <button class="btn btn-ghost-primary" id="buttonPenaziran" onclick="showData(2)">
                        PENAZIRAN
                    </button>
                    <button class="btn btn-ghost-primary" id="buttonBudget" onclick="showData(3)">
                        PENGELUARAN BAJET
                    </button>
                </div>

                <div class="row" id="event">
                    <div class="col-12">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">BUTIRAN PROGRAM</h6>
                            </div>
                            <div class="box-body p-3">
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label for="title" class="form-label font-weight-bold">
                                                TAJUK
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control " id="name" name="name" placeholder="Eg. Seminar" value="{{$event->get('name')}}" readonly oninput="this.value = this.value.toUpperCase()">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label for="seat" class="form-label font-weight-bold">
                                                BILANGAN PENYERTAAN
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="checkbox" id="unlimited" name="seats" value="-1" {{($event->get('seats') == -1) ? 'checked' : 'unchecked' }} disabled> TIDAK TERHAD
                                            <div class="form-group">
                                                <input class="form-control" id="seat" name="seats" placeholder="100" value="{{($event->get('seats') == -1) ? 'TIDAK TERHAD' : $event->get('seats') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label id="lblsector" class="form-label font-weight-bold">
                                                KATEGORI PROGRAM
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select class="select2 form-control" id="sector" name="system_settings_id" disabled>
                                                    <option value=""></option>
                                                    @foreach ($programs as $program)
                                                    <option value="{{ $program->_id }}" {{($program->_id == $event->get('system_settings_id') ? 'selected' :'' )}}>{{ strtoupper($program->name)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label id="established" class="form-label font-weight-bold">
                                                PESERTA
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select name="participants[]" class="select2 form-control" multiple="multiple" id="participants" disabled>
                                                    <option value=""></option>
                                                    @if(!empty($event->get('participants')))
                                                    @foreach ($participants as $index => $participant)
                                                    @if(in_array($participant->_id, $event->get('participants')->toArray()))

                                                    <option value="{{ $participant->_id }}" selected>
                                                        {{ strtoupper($participant->name)}}
                                                    </option>
                                                    @else
                                                    <option value="{{ $participant->_id }}">
                                                        {{ strtoupper($participant->name)}}
                                                    </option>
                                                    @endif
                                                    @endforeach
                                                    @else
                                                    @foreach ($participants as $index => $participant)
                                                    <option value="{{ $participant->_id }}">
                                                        {{ strtoupper($participant->name)}}
                                                    </option>
                                                    @endforeach
                                                    @endif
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
                                            <label for="start_date" class="form-label font-weight-bold">
                                                TARIKH MULA
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control date_start" name="date_start" value="{{$event->get('date_start')}}" type="text" id="date_start" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label for="end_date" class="form-label font-weight-bold">
                                                TARIKH TAMAT
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control date_end" name="date_end" type="text" value="{{$event->get('date_end')}}" id="date_end" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label for="register_before" class="form-label font-weight-bold">
                                                TARIKH AKHIR PENDAFTARAN
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control register_before" name="register_before" type="text" value="{{$event->get('register_before')}}" id="register_before" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->

                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label for="fee" class="form-label font-weight-bold">
                                                YURAN PENDAFTARAN
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">RM </span>
                                                </div>
                                                <input class="form-control" id="fee" name="fee" type="number" step="0.01" value="{{$event->get('fee')}}" placeholder="100" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label for="event_mode" class="form-label font-weight-bold">
                                                JENIS PROGRAM
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="event_mode" id="event_mode1" value="physical" {{("physical" == $event->get('event_mode') ? 'checked' :'' )}} disabled>
                                                    <label class="form-check-label" for="physical">FIZIKAL</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="event_mode" id="event_mode2" value="online" {{("online" == $event->get('event_mode') ? 'checked' :'' )}} disabled>
                                                    <label class="form-check-label" for="online">DALAM TALIAN </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label for="location" class="form-label font-weight-bold">
                                                LOKASI/URL
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control" id="location" name="location" value="{{$event->get('location')}}" readonly oninput="this.value = this.value.toUpperCase()">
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
                                                BANNER
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <div class="p-3 d-flex align-items-center">
                                                    @if($event->get('bannerImg'))
                                                    <img src="{{asset('storage/'. $event->get('bannerImg'))}}" id='bannerimg' class="img" width="400" height="320">
                                                    @else
                                                    <img src="{{asset('img/banner.jpg')}}" id='bannerimg' class="img-fluid" width="400" height="320">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label id="email" class="form-label font-weight-bold">
                                                LOGO/IKON
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <div class="p-3 d-flex align-items-center">
                                                    @if($event->get('logo'))
                                                    <img src="{{asset('storage/'. $event->get('logo'))}}" id='logoimg' class="img" width="50" height="50">
                                                    @else
                                                    <img src="{{asset('img/logo.png')}}" id='logoimg' class="img-fluid" width="50" height="50">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <form action="{{ route('events.save.images') }}" method="post" enctype="multipart/form-data">
                                    @csrf <!-- Ensure CSRF token is included for Laravel forms -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="uploadImage" class="form-label font-weight-bold">
                                                    GAMBAR PROGRAM
                                                </label>
                                                <input type="hidden" name="event_id" value="{{ $event->get('_id') }}">
                                                <input type="file" id="uploadImage" name="reportImg[]" class="form-control-file" onchange="previewImages();" multiple accept="image/*">
                                                <div class="p-3 d-flex flex-wrap align-items-center" id="imagePreviewArea">
                                                    @if($event->get('reportImg'))
                                                    @foreach(json_decode($event->get('reportImg')) as $image)
                                                    <img src="{{ asset('storage/' . $image) }}" class="img-fluid" style="width: 400px; height: 320px; margin: 5px;" alt="Event Image">
                                                    @endforeach
                                                    @else
                                                    <img src="{{ asset('img/banner.jpg') }}" class="img-fluid" style="width: 400px; height: 320px;" alt="Default Banner">
                                                    @endif
                                                </div>
                                                <button type="submit" class="btn btn-primary">Simpan Gambar</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" id="penaziran">
                    <div class="col-12 ">
                        <div class="border rounded bg-white col-md-auto mb-3">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">BUTIRAN ANUGERAH</h6>
                            </div>
                            <div class="box-body p-3">
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="checkbox-inline font-weight-bold">
                                                PENGANUGERAHAN DI DALAM PROGRAM?
                                                <input type="checkbox" id="eventcheckbox" name='isAward' value="1" {{( $event->get('isAward') == 0 ? '' :'checked' )}} disabled>
                                            </label>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                @if($event->get('isAward'))
                                <div id="penaziran_form">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">
                                                    SENARAI PENAZIRAN
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="penaziran-controls">
                                                    @if($event->get('penaziran'))
                                                    @foreach( $event->get('penaziran') as $penaziran)
                                                    <div class="penaziran-entry input-group upload-input-group">
                                                        <input type="text" class="form-control penaziran" name="penazirans[]" value="{{$penaziran}}" placeholder="Eg. Creativity, Presentation Performance" readonly oninput="this.value = this.value.toUpperCase()">
                                                    </div>
                                                    @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">
                                                    NAZIR
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <select name="penazir[]" class="select2 form-control" multiple="multiple" id="penazir" disabled>
                                                        <option value=""></option>
                                                        @if(!empty($event->get('penazirs')))
                                                        @foreach ($penazirs as $penazir)
                                                        @if(in_array($penazir->_id, $event->get('penazirs')->toArray()))

                                                        <option value="{{ $penazir->_id }}" selected>
                                                            {{ strtoupper($penazir->details->fullName)}}
                                                        </option>
                                                        @else
                                                        <option value="{{ $penazir->_id }}">
                                                            {{ strtoupper($penazir->details->fullName)}}
                                                        </option>
                                                        @endif
                                                        @endforeach
                                                        @else
                                                        @foreach ($penazirs as $penazir)
                                                        <option value="{{ $penazir->_id }}">{{ strtoupper($penazir->details->fullName)}}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                                <h6 class="m-0">LAPORAN PENAZIRAN</h6>
                            </div>

                            <div class="card-body ">
                                <p class="mb-1"><b>ARAHAN </b></p>
                                <div class="border-bottom p-3">
                                    {{strtoupper('1. Jika penaziran belum lengkap, pentadbir boleh menukar penazir kepada penazir lain')}}
                                    <br>
                                    {{strtoupper('2. Penazir perlu dilengkapkan terlebih dahulu sebelum melanjutkan untuk menamatkan program')}}
                                </div>
                                <div class="row mt-2">
                                    <div class="col s12" style="overflow: auto">
                                        <table id="table1" class="table table-striped table-bordered dataTable no-footer" style="width: 100% !important;"></table>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>
                <form action="/events/event-summary" method="POST" class="allocation_budget" id="allocation_budget">
                    @csrf
                    <div class="row" id="budget">
                        <div class="col-12 ">
                            <div class="border rounded bg-white col-md-auto mb-3">
                                <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">LAPORAN BAJET</h6>
                                </div>
                                <div class="box-body p-3">
                                    <p class="mb-1"><b>Arahan </b></p>
                                    <div class="border-bottom p-3">
                                        {{strtoupper('1. Jumlah yang digunakan mesti sentiasa di bawah jumlah bajet.')}}
                                        <br>
                                        {{strtoupper('2. Jika jumlah yang digunakan melebihi jumlah bajet, pentadbir boleh mengemaskini jumlah bajet, tetapi jumlah bajet dalam butiran program harus kekal seperti yang ada.')}}
                                        <br>
                                        {{strtoupper('3. Laporan Bajet harus dilengkapkan terlebih dahulu sebelum melanjutkan untuk menutup program.')}}
                                    </div>
                                    <br>
                                    <div class="row">
                                        <label class="control-label col font-weight-bold" for="field1"> JENIS PERBELANJAAN :
                                        </label>
                                        <label class="control-label col font-weight-bold" for="field1"> SEBAB PEMBAYARAN :
                                        </label>
                                        <label class="control-label col font-weight-bold" for="field1"> JUMLAH BAJET :
                                        </label>
                                    </div>
                                    <div class="row expenses-controls">
                                        <!-- Input -->
                                        @if($event->get('expenses'))
                                        @foreach( $event->get('expenses') as $index => $expensess)
                                        <div class="input-group mt-5 col-sm-12 expenses-entry">
                                            <select name="expenses-type[]" class="form-control input-group-prepend col-sm-4 expenses" disabled>
                                                <option disabled selected hidden>JENIS PERBELANJAAN</option>
                                                @foreach ($expenses as $expense)
                                                <option value="{{ $expense->_id }}" {{($expense->_id == $expensess['type'] ? 'selected' :'' )}}>{{ strtoupper($expense->name)}}</option>
                                                @endforeach
                                            </select>

                                            <select name="reasons-type[]" class="form-control input-group-prepend col-sm-4 expenses" disabled>
                                                <option disabled selected hidden>SEBAB PEMBAYARAN</option>
                                                @foreach ($reasons as $reason)
                                                <option value="{{ $reason->_id }}" {{($reason->_id == $expensess['reason'] ? 'selected' :'' )}}>{{ strtoupper($reason->name)}}</option>
                                                @endforeach
                                            </select>
                                            <div class="input-group-prepend expenses">
                                                <span class="input-group-text">RM </span>
                                            </div>
                                            <input class="form-control expenses" name="expenses-fee[]" id="fee-{{$index}}" type="number" step="0.01" value="{{$expensess['value']}}" disabled>
                                        </div>
                                        <div class="input-group col-sm-12">
                                            <div class="col"></div>
                                            <div class="col">
                                                <label class="form-label font-weight-bold pull-right mt-2"> JUMLAH DIGUNAKAN
                                                    <span class="text-danger">*</span> :
                                                </label>
                                            </div>
                                            <div class="input-group-prepend mt-2">
                                                <span class="input-group-text">RM </span>
                                            </div>
                                            <input class="form-control mt-2" name="expenses_used[]" id="exUsed_{{$index}}" type="number" step="0.01" required>
                                        </div>
                                        <div class="input-group col-sm-12">
                                            <div class="col"></div>
                                            <div class="col">
                                                <label class="form-label font-weight-bold pull-right mt-2"> JUMLAH MELEBIHI BAJET :
                                                </label>
                                            </div>
                                            <div class="input-group-prepend mt-2">
                                                <span class="input-group-text">RM </span>
                                            </div>
                                            <input class="form-control mt-2" name="overBudget[]" id="over_{{$index}}" type="number" step="0.01" value="0" required>
                                        </div>
                                        <input type="hidden" name="expenses_id[]" value="{{$expensess['type']}}" />

                                        @endforeach
                                        @endif
                                    </div>
                                    @if($event->get('expenses'))
                                    <div class="row">
                                        <div class="input-group col-sm-12">
                                            <div class="col"></div>
                                            <div class="col"></div>
                                            <div class="col-6 p-3" style="border-bottom: 3px solid;color: grey;"></div>
                                        </div>
                                        <div class="input-group col-sm-12">
                                            <div class="col"></div>
                                            <div class="col">
                                                <label class="form-label font-weight-bold pull-right mt-2"> JUMLAH KESELURUHAN DIGUNAKAN
                                                    <span class="text-danger">*</span> :
                                                </label>
                                            </div>
                                            <div class="input-group-prepend mt-2">
                                                <span class="input-group-text">RM </span>
                                            </div>
                                            <input class="form-control mt-2" id="total" type="number" step="0.01" placeholder="100.00" value="0">
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="event_id" value="{{$event->get('_id')}}" />

                    <div class="mb-3 mt-3 ml-3" id="buttonFinish">
                        <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="allocation_budget" type="submit" value="SELESAI" {{(!$status_penaziran) ? 'disabled': ''}}>
                            &nbsp;&nbsp;&nbsp;&nbsp; PROGRAM SELESAI &nbsp;&nbsp;&nbsp;&nbsp;
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="assign-penazir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form method="POST" class="modal_form" id="modal_form">
                    @csrf
                    <div class="modal-content">

                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">GANTIKAN NAZIR</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group">
                                <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email">NAMA NAZIR</label>
                                <input type="text" name="name" class="form-control name" disabled oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="form-group">
                                <label data-success="right" for="defaultForm-email">NAZIR BAHARU</label>
                                <select class="form-control custom-select" name="change_penazir_id" required>
                                    <option value=""></option>
                                    @foreach ($penazirs as $penazir)
                                    @if(!in_array($penazir->_id, $event->get('penazirs')->toArray()))
                                    <option value="{{ $penazir->_id }}">{{ strtoupper($penazir->details->fullName)}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <input type="hidden" class="form-control penaziran" name="event_id" value="{{$event->get('_id')}}" readonly>
                            <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                            <button type="submit" form="modal_form" class="btn btn-success btn-ok text-white">SAHKAN</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/daterange/daterangepicker.js')}}"></script>
<script>
    $(document).ready(function() {
        $('#total').keydown(function() {
            return false;
        });
        $('[id^="over_"]').focusout(function() {
            calcTotal();
        });
        $('[id^="exUsed_"]').focusout(function() {
            let exUsed_val = $(this).val();
            let id = $(this).attr('id');
            var index = id.split('_').pop();
            var val = $('#fee-' + index).val();

            if (parseFloat(exUsed_val) > parseFloat(val)) {
                var over = parseFloat(exUsed_val) - parseFloat(val);
                $('#over_' + index).val(over);
            } else {
                $('#over_' + index).val(0.00);
            }
            calcTotal();
        });


        function calcTotal() {
            let count = Number("{{count($event->get('expenses'))}}");
            var total = 0.00;
            for (let i = 0; i < count; i++) {
                var item = $('#exUsed_' + String(i)).val();
                if (item != "") total += parseFloat(item);
            }
            $('#total').val(total);
        }



        $('#assign-penazir').on('show.bs.modal', function(e) {
            var name = $(e.relatedTarget).data('value');
            $('.name').val(name);

            $(this).find('#modal_form').attr('action', $(e.relatedTarget).data('href'));
        });
        var table = $('#table1').DataTable({
            searching: false,
            paging: false,
            info: false,
            processing: true,
            serverSide: true,
            ajax: "{{ route('event.list.penazir.progress',$event->get('_id')) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "NAMA"
                },
                {
                    data: 'nric',
                    name: 'nric',
                    title: "NO KP"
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
                    data: 'email',
                    name: 'email',
                    title: "EMEL"
                },
                {
                    data: 'phone',
                    name: 'phone',
                    title: "NOMBOR TELEFON"
                },
                {
                    data: 'badge',
                    name: 'badge',
                    title: "STATUS"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }

            ]
        });
    });

    $(".select2").select2({
        closeOnSelect: false
    });

    showData(1);

    function showData($selected) {
        if ($selected == 1) {
            $("#event").show();
            $("#penaziran").hide();
            $("#budget").hide();
            $("#buttonEvent").button('toggle');
            $("#buttonPenaziran").removeClass("active");
            $("#buttonBudget").removeClass("active");
            $("#buttonFinish").hide();

        } else if ($selected == 2) {
            $("#event").hide();
            $("#penaziran").show();
            $("#budget").hide();
            $('#buttonPenaziran').button('toggle');
            $("#buttonEvent").removeClass("active");
            $("#buttonBudget").removeClass("active");
            $("#buttonFinish").hide();

        } else {
            $("#event").hide();
            $("#penaziran").hide();
            $("#budget").show();
            $("#buttonEvent").removeClass("active");
            $("#buttonPenaziran").removeClass("active");
            $("#buttonBudget").button('toggle');
            $("#buttonFinish").show();


        }
    }

    function previewImages() {
        var files = document.getElementById("uploadImage").files;
        var previewArea = document.getElementById("imagePreviewArea");
        previewArea.innerHTML = ''; // Clear existing images

        if (files) {
            Array.from(files).forEach(file => {
                var reader = new FileReader();
                reader.onloadend = function() {
                    var img = document.createElement('img');
                    img.src = reader.result;
                    img.classList.add('img-fluid');
                    img.style.width = '400px';
                    img.style.height = '320px';
                    img.style.margin = '5px';
                    previewArea.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }
</script>
@endsection