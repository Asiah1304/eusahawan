
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>


@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="py-4">
        
            <div class="container">
                <form action="{{route('event.penaziran.mark.post')}}" method="POST" class="penaziran_event_validator"  id="penaziran_event_validator" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Main Content -->
                            <div class="col-12">
                                
                                <div class="border rounded bg-white col-md-auto">
                                    <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Participant Details</h6>
                                    </div>
                                    <div class="box-body p-3">                                        
                                        <div class="row">
                                            <!-- Input -->
                                            <div class="col-md-6 mb-3 mb-sm-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label font-weight-bold">
                                                    Name
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="form-group">
                                                        <input class="form-control " id="name" value="{{$attandee->participant->details->fullName}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Input -->
                                            <!-- Input -->
                                            <div class="col-md-6 mb-3 mb-sm-6">
                                                <div class="form-group">
                                                    <label for="nric" class="form-label font-weight-bold">
                                                    Identity Number
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="form-group">
                                                        <input class="form-control" id="nric"  value="{{substr($attandee->participant->nric,0,6)}}-{{substr($attandee->participant->nric,6,2)}}-{{substr($attandee->participant->nric,8,4) }}" required readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Input -->
                                        </div>
                                        <div class="row">
                                            <!-- Input -->
                                            <div class="col-md-6 mb-3 mb-sm-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label font-weight-bold">
                                                    Email
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="form-group">
                                                        <input class="form-control " id="email"  value="{{$attandee->participant->email}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Input -->
                                            <!-- Input -->
                                            <div class="col-md-6 mb-3 mb-sm-6">
                                                <div class="form-group">
                                                    <label for="phone" class="form-label font-weight-bold">
                                                    Phone Number
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="form-group">
                                                        <input class="form-control" id="phone"   value="{{$attandee->participant->details->phoneNumber}}" required readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Input -->
                                        </div> 
                                    </div>
                                </div>
                                <div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                    <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Marking Details</h6>
                                    </div>
                                    <div class="box-body p-3">
                                        <div id="penaziran_form">
                                        <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold">
                                                        Penaziran List
                                                        <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="row penaziran-controls">
                                                            <div class="input-group col-sm-12">
                                                            @if($attandee->event->audit_item)
                                                                @foreach( $attandee->event->audit_item as $index => $penaziran )
                                                                    <div class="col-sm-6 mt-2">
                                                                        <input type='hidden' value="{{$penaziran->_id}}" name="audit_item_id[]">
                                                                        
                                                                        <input type="text" class="form-control penaziran" value="{{$penaziran->name}}" readonly>                     
                                                                    </div>
                                                                    <div class="col-sm-6 mt-2">
                                                                        @if(!empty($audit->get('mark')))
                                                                            <input type="number" class="form-control penaziran" name="mark[]" value="{{$audit->get('mark')[$index]}}" placeholder="100" required>                     
                                                                        @else
                                                                        <input type="number" class="form-control penaziran" name="mark[]" value="" placeholder="100" required>                     
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <input type="hidden" name="auditor_id" value="{{Auth::id()}}">
                                <div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                    <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Penaziran Attachment</h6>
                                    </div>
                                    <div class="box-body p-3">
                                        <div class="row form-group">
                                            <div class="col-12 col-md-12">
                                                <div class="control-group" id="fields">
                                                    <label class="control-label" for="field1"> File  
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="controls">
                                                        <div class="entry input-group upload-input-group">
                                                            <input type='hidden' id='status' name="status" value='complete'>
                                                            <input type='hidden' name="type" value='private'>
                                                            <input type='hidden' name="event_id" value='{{$attandee->event_id}}'>
                                                            <input type="hidden" name="user_id" value="{{$attandee->user_id}}">
                                                            @if(count($audit)>0 )
                                                                <input type="hidden" name="audit_id" value="{{$audit->get('_id')}}">
                                                            @endif
                                                            <input class="form-control" id="attachment" name="penaziran_doc" type="file" accept="application/pdf" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 mt-3 ml-3">
                                    <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="penaziran_event_validator" type="submit" value="Submit">
                                        &nbsp;&nbsp;&nbsp;&nbsp;  Submit &nbsp;&nbsp;&nbsp;&nbsp;
                                    </button>
                                    <button class="font-weight-bold btn btn-info rounded p-3 pull-right mr-3" id='save' form="penaziran_event_validator"  type="submit" value="Submit">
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
<script type="text/javascript" src="{{asset('/js/admire/event.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/vendors/js/pickers/daterange/daterangepicker.js')}}"></script>
<script>
   $(".select2").select2({
        closeOnSelect: false
    });
    

    $('#save').on("click",function() {
        //change event status to draft
        $('#status').val("draft");
        $('#attachment').prop('required', false);
    
    }); 
    $(document).on('click', '.btn-add', function (e) {
        e.preventDefault();
        var controlForm = $('.controls:first'),
            currentEntry = $(this).parents('.entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
            newEntry.find('input[type=file]').val('');

        controlForm.find('.entry:not(:last) .btn-add')
            .removeClass('btn-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<span class="fa fa-trash"></span>');
    }).on('click', '.btn-remove', function (e) {
        $(this).parents('.entry:first').remove();

        e.preventDefault();
        return false;
    });
</script>
@endsection