
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/pickers/daterange/daterangepicker.css">


@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="py-4">
        
            <div class="container">
                <form action="/company" method="POST" class="event_validator"  id="event_validator" enctype="multipart/form-data">

                <div class="row">
                    <!-- Main Content -->
                        <div class="col-12">
                            
                            <div class="border rounded bg-white col-md-auto">
                                <div class="box-title border-bottom p-3">
                                <h6 class="m-0">Event Details</h6>
                                </div>
                                <div class="box-body p-3">                                        
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                Title
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input class="form-control" id="name" name="name" placeholder="Eg. Seminar" required>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <!-- Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label for="seat" class="form-label font-weight-bold">
                                                Participants Seat 
                                                <span class="text-danger">*</span>
                                                </label>
                                                <input type="checkbox" id="unlimited" name="unlimited" value="unlimited" checked> Unlimited
                                                <div class="form-group">
                                                    <input class="form-control" id="seat" name="seat" value=""  type="number" placeholder="100" disabled>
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
                                                Program Category
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <select class="select2 form-control" id="sector" name="sector_id" required>
                                                        <option value=""></option>
                                                        @foreach ($programs as $program)
                                                            <option value="{{ $program->_id }}" >{{ ucfirst($program->name)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                            <label id="established" class="form-label font-weight-bold">
                                            Participants
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select name="roles" class="select2 form-control" multiple="multiple" id="participants">
                                                    <option value=""></option>
                                                @foreach ($participants as $participant)
                                                    <option value="{{ $participant->_id }}" >{{ ucfirst($participant->name)}}</option>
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
                                                <label for="start_date" class="form-label font-weight-bold">
                                                    Start Date
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input class="form-control date_start" name="date_start" type="text" id="date_start">
                                                </div>
                                                </div>
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                                <div class="form-group">
                                                <label for="end_date" class="form-label font-weight-bold">
                                                    End Date
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input class="form-control date_end" name="date_end" type="text" id="date_end">
                                                </div>
                                                </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>    
                                    <div class="row">
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label for="register_before" class="form-label font-weight-bold">
                                                    Registration Before
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input class="form-control register_before" name="register_before" type="text" id="register_before">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label for="fee" class="form-label font-weight-bold">
                                                    Registration Fee
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">RM </span>
                                                    </div>
                                                    <input class="form-control" id="fee" name="fee" type="number" placeholder="100">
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
                                                Event Mode
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="event_mode" id="event_mode1" value="physical">
                                                        <label class="form-check-label" for="physical">Physical</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="event_mode" id="event_mode2" value="online">
                                                        <label class="form-check-label" for="online">Online </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label for="location" class="form-label font-weight-bold">
                                                    Location/URL
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input class="form-control" id="location" name="location" required>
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
                                                Banner
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <div class="p-3 d-flex align-items-center">
                                                        <img src="{{asset('img/banner.jpg')}}" id='bannerimg' class="img-fluid" width="400" height="320">
                                                    </div>
                                                    <!-- <input type="file" class="form-file-input button" name="bannerimg" onchange="readBannerImg(this);"> -->
                                                    <input type="file" class="form-control" name="bannerimg" onchange="readBannerImg(this);" />  

                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label id="email" class="form-label font-weight-bold">
                                                    Logo/Icon
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <div class="p-3 d-flex align-items-center">
                                                        <img src="{{asset('img/logo.png')}}" id='logoimg' class="img-fluid" width="50" height="50">
                                                    </div>
                                                    <input type="file" class="form-control"name="logoimg" onchange="readLogoImg(this);" />


                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                </div>
                            </div>
                            <div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                <div class="box-title border-bottom p-3">
                                <h6 class="m-0">Anugerah Details</h6>
                                </div>
                                <div class="box-body p-3">                                        
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="checkbox-inline font-weight-bold">
                                                Anugerah Event?
                                                    <input type="checkbox" id="eventcheckbox" checked>
                                                </label>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                    <div id="penaziran_form">
                                    <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label font-weight-bold">
                                                    Penaziran List
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="penaziran-controls">
                                                        <div class="penaziran-entry input-group upload-input-group">
                                                            <input type="text" class="form-control penaziran" name="penazirans[]" placeholder="Eg. Creativity, Presentation Performance" required>                     
                                                            <button class="btn btn-upload btn-success penaziran-add" type="button">
                                                                <i class="fa fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label font-weight-bold">
                                                    Penazir
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="form-group">
                                                        <select name="roles" class="select2 form-control" multiple="multiple" id="penazir">
                                                            <option value=""></option>
                                                        @foreach ($penazirs as $penazir)
                                                            <option value="{{ $penazir->_id }}" >{{ ucfirst($penazir->details->fullName)}}</option>
                                                        @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                <div class="box-title border-bottom p-3">
                                <h6 class="m-0">Budget Details</h6>
                                </div>
                                <div class="box-body p-3">                                        
                                    <div class="row expenses-controls">
                                        <!-- Input -->
                                        <div class="input-group col-sm-12 expenses-entry">
                                            <select name="expenses-type[]" class="form-control input-group-prepend col-sm-4 expenses">
                                                <option value=""></option>
                                            @foreach ($expenses as $expense)
                                                <option value="{{ $expense->_id }}" >{{ ucfirst($expense->name)}}</option>
                                            @endforeach
                                            </select>
                                            <div class="input-group-prepend expenses">
                                                <span class="input-group-text">RM </span>
                                            </div>
                                            <input class="form-control expenses" name="expenses-fee[]" type="number" placeholder="100">
                                            <button class="btn btn-upload btn-success expenses-add" type="button">
                                                <i class="fa fa-plus"></i>
                                            </button>                                             
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 mt-3 ml-3">
                                <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="event_validator" type="submit" value="Submit">
                                    &nbsp;&nbsp;&nbsp;&nbsp;  Submit &nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                                <button class="font-weight-bold btn btn-info rounded p-3 pull-right mr-3" form="event_validator" type="submit" value="Submit">
                                    &nbsp;&nbsp;&nbsp;
                                    <i class="fa fa-save"></i>
                                    &nbsp;  
                                    Save &nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </div>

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
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/daterange/daterangepicker.js')}}"></script>
<script>
   $(".select2").select2({
        closeOnSelect: false
    });

    
   $(document).ready(function() {
        $('#penaziran_form').show();


        $('.date_start').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true,
            minDate: new Date()
        });

        $('.date_end').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true,
            minDate: new Date()
        });

        $('.register_before').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true,
            minDate: new Date()
        });

        
   }); 

    $( ".date_start" ).change(function() {
        var parts = $( this ).val().split("/");
        $('.date_end').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true,
            minDate: new Date(parts[2], parts[1] - 1, parts[0])
        });
        $('.register_before').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY'
            },
            singleDatePicker: true,
            maxDate: new Date(parts[2], parts[1] - 1, parts[0]),
            minDate: new Date()
        });

        
    });

    $( "#eventcheckbox" ).change(function() {
        var $penaziranform = $('#penaziran_form');
        if($(this).is(":checked")){
            $('#penaziran_form').show();
        }
        else if($(this).is(":not(:checked)")){
            $('#penaziran_form').hide();
        }        
    });

    $( "#unlimited" ).change(function() {
        // var $seatinput = $('#seat');
        if($(this).is(":checked")){
            $('#seat').prop('disabled', true);
        }
        else if($(this).is(":not(:checked)")){
            $('#seat').prop('disabled', false);

        }        
    });

    $(document).on('click', '.penaziran-add', function (e) {
        e.preventDefault();
        var controlForm = $('.penaziran-controls:first'),
            currentEntry = $(this).parents('.penaziran-entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
            newEntry.find('input[type=text]').val('');

        controlForm.find('.penaziran-entry:not(:last) .penaziran-add')
            .removeClass('penaziran-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<span class="fa fa-trash"></span>');
    }).on('click', '.btn-remove', function (e) {
        $(this).parents('.penaziran-entry:first').remove();

        e.preventDefault();
        return false;
    });

    $(document).on('click', '.expenses-add', function (e) {
        e.preventDefault();
        var controlForm = $('.expenses-controls:first'),
            currentEntry = $(this).parents('.expenses-entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
            newEntry.find('input[type=number]').val('');

        controlForm.find('.expenses-entry:not(:last) .expenses-add')
            .removeClass('expenses-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<span class="fa fa-trash"></span>');
    }).on('click', '.btn-remove', function (e) {
        $(this).parents('.expenses-entry:first').remove();

        e.preventDefault();
        return false;
    });

    function readBannerImg(input){
    if(input.files && input.files[0]){
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#bannerimg')
                .attr('src', e.target.result)
                .width(400)
                .height(320);
        };

        reader.readAsDataURL(input.files[0]);
    }
} 

    function readLogoImg(input){
    if(input.files && input.files[0]){
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#logoimg')
                .attr('src', e.target.result)
                .width(50)
                .height(50);
        };

        reader.readAsDataURL(input.files[0]);
    } 
}
</script>
@endsection