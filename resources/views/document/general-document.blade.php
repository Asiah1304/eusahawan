@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        @can('isAdmin')
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ strtoupper($error) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <div class="card">
                <div class="card-header">
                    <div class="float-left"><strong>MUAT NAIK DALAM PILIHAN PELBAGAI</strong> </div>
                </div>
                <div class="card-body card-block">
                    <form action="general-uploads-event" method="post" enctype="multipart/form-data" class="form-horizontal">   
                        @csrf
                    <div class="row form-group">
                        <div class="col-12 col-md-12">
                            <div class="control-group" id="fields">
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
                                        <input type='hidden' name="type" value='general'>
                                        <input class="form-control" name="fields[]" type="file" accept="application/pdf" required>
                                        <input class="form-control ml-4 mr-2"   name="fields_desc[]" type="text" placeholder="Description" >
                                        <button class="btn btn-upload btn-success btn-add" type="button">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <label id="View By" class="form-label font-weight-bold">
                                Akses Oleh
                                </label><br/>
                                <input type="checkbox" name="user[]" value="student"> PELAJAR <br/>
                                <input type="checkbox" name="user[]" value="entrepreneur"> USAHAWAN <br/>
                                <input type="checkbox" name="user[]" value="teacher"> GURU <br/>
                                <input type="checkbox" name="user[]" value="secretariat"> SEKRETERIAT <br/><br/> 

                                <div class="form-group">
                                    <label for="event" class="col-form-label">PROGRAM</label>
                                    <div class="input-group input-group-prepend">
                                        <select class="form-control" id="event" name="event">
                                                <option value=""></option>
                                           
                                            @foreach ($events as $event)
                                                <option value="{{ $event->_id }}">{{ strtoupper($event->name)}} ( {{ strtoupper($event->location)}} )</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <button class="btn btn-info pull-right mt-4">MUAT NAIK</button>
                            </div>
                            

                        </div>
                    </div>
                        
                    
                    </form>
                </div>
            </div>
        @endcan
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI</h4>
            </div>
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
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    
    <script>
        $(".select2").select2({
            closeOnSelect: false
        });

         
        $(function () {
            var table = $('.table').DataTable({
                
                processing: true,
                serverSide: true,
                ajax: "{{ route('list.document.event',['general','none','none']) }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'DocumentName', title: "NAMA DOKUMEN"},
                    {data: 'event', name: 'EventName', title: "NAMA PROGRAM"},
                    {data: 'desc', name: 'desc', title: "PENERANGAN"},

                    {data: 'created_at.display', name: 'created_at', title: "TARIKH"},

                    {data: 'action', name: 'action', title: "TINDAKAN"}
                ]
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
        });        
    </script>

@endsection