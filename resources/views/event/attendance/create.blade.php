@extends('layouts.template.base')

@section('css')
    
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h4>Register Attendance
                            <a  class="btn btn-primary text-white pull-right" title="Print" type="button" href="/events/print-qrcode-attendance/{{$event->_id}}">
                                <i class="fa fa-print"></i>
                            </a>  
                        </h4>
                        
                    </div>
                    <div class="card-body text-center">
                    {!! QrCode::size(300)->generate('https://www.google.com') !!}
                    </div>
                    <div class="card-footer">
                        Link: <a href="#">http://test</a>

                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col-12">
                        <div class="border rounded bg-white col-md-auto">
                            <div class="box-title border-bottom p-3">
                            <h6 class="m-0">Event Details</h6>
                            </div>
                            <div class="box-body p-3">                                        
                                <div class="row">
                                    <div class="col mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label for="title" class="form-label font-weight-bold">
                                            Title
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input class="form-control " id="name" name="name" value="{{$event->name}}" readonly>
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
    </div>
</div>

@endsection

@section('javascript')
    

@endsection