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
                        <h4>DAFTAR KEHADIRAN
                            <a class="btn btn-primary text-white pull-right" title="CETAK" type="button" href="/events/print-qrcode-attendance/{{$link->event_id}}">
                                <i class="fa fa-print"></i>
                            </a>
                        </h4>

                    </div>
                    <div class="card-body text-center">
                        {!! QrCode::size(300)->generate(url('events/attendance/'.$link->event_id.'/'.$link->token)) !!}
                    </div>
                    <div class="card-footer">
                        Link: <a href="{{url('events/attendance/'.$link->event_id.'/'.$link->token)}}">{{url('events/attendance/'.$link->event_id.'/'.$link->token)}}</a>

                    </div>
                </div>
            </div>
            <div class="col">
                <form action="/events/update-qr-event/{{$link->_id}}" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-12">
                            <div class="border rounded bg-white col-md-auto">
                                <div class="box-title border-bottom p-3">
                                    @csrf
                                    <h6 class="m-0">BUTIRAN PROGRAM</h6>
                                </div>
                                <div class="box-body p-3">
                                    <div class="row">
                                        <div class="col mb-3 mb-sm-6">
                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                    NAMA PROGRAM
                                                </label>
                                                <div class="form-group">
                                                    <span class="label label-default">{{$link->event_name}}</span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                    SESI QR
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="label label-default" name="qr_session" value="{{$link->qr_session}}" oninput="this.value = this.value.toUpperCase()">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                    TARIKH/MASA PAUTAN QR DICIPTA
                                                </label>
                                                <div class="form-group">
                                                    <input type="datetime" name="created_at" class="label label-default" value="{{$link->created_at->format('d/m/Y H:i A')}}">
                                                </div>
                                            </div>

                                            @if($link->expires_in > date('Y-m-d H:i:s') )
                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                    TARIKH/MASA PAUTAN QR TAMAT
                                                </label>
                                                <div class="form-group">
                                                    <input type="datetime" name="expires_in" class="label label-default" value="{{$link->expires_in->format('d/m/Y H:i A')}}">
                                                </div>
                                            </div>
                                            @endif

                                            <div class="form-group">
                                                <label for="title" class="form-label font-weight-bold">
                                                    STATUS PAUTAN QR
                                                </label>
                                                <h4 class="form-group">
                                                    @if($link->expires_in > date('Y-m-d H:i:s') )
                                                    <span class="badge  badge-success">AKTIF</h3>
                                                        @else
                                                        <span class="badge  badge-danger">TAMAT TEMPOH</h3>
                                                            @endif
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 mt-3 text-right col-md-8 ml-3">
                                    <button class="font-weight-bold btn btn-success rounded p-3" type="submit" value="KEMASKINI">
                                        &nbsp;&nbsp;&nbsp;&nbsp; KEMASKINI &nbsp;&nbsp;&nbsp;&nbsp;

                                    </button>
                                </div>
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


@endsection