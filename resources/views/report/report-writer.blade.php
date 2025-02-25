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
                <div class="float-left"><strong>TETAPAN LAPORAN</strong> </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12">
                        <!-- Pilih Koleksi -->
                        <label for="collection">Pilih Koleksi:</label>
                        <select id="collection" class="form-control">
                            <option value="">-- Pilih Koleksi --</option>
                            @foreach($collections as $collection)
                            <option value="{{ $collection }}">{{ $collection }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col s12 mt-3">
                        <!-- Pilih Medan -->
                        <label for="fields">Pilih Medan:</label>
                        <select id="fields" class="form-control" multiple>
                            <!-- Medan akan dimuatkan di sini secara AJAX -->
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="float-left"><strong>TEMPLATE PENJANA LAPORAN</strong> </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12">
                        <a href="{{ route('download.template.report-writer') }}" class="btn btn-primary">
                            <i class="fa fa-cloud-download"></i> <i class="fa fa-file-word-o"></i>
                            <span> Template Penjana Laporan </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="float-left"><strong>PENJANA LAPORAN</strong> </div>
            </div>
            <div class="card-body card-block">
                <form action="report-writer" method="post" enctype="multipart/form-data" class="form-horizontal">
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
                                        <input class="form-control ml-4 mr-2" name="fields_desc[]" type="text" placeholder="Description">
                                        <button class="btn btn-upload btn-success btn-add" type="button">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>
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
                <h4 class="card-title">SENARAI LAPORAN YANG TELAH DIJANA</h4>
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


    $(function() {
        var table = $('.table').DataTable({

            processing: true,
            serverSide: true,
            ajax: "{{ route('list.report.generated',['general','none','none']) }}",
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
                    data: 'event',
                    name: 'EventName',
                    title: "NAMA PROGRAM"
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


        $(document).on('click', '.btn-add', function(e) {
            e.preventDefault();
            var controlForm = $('.controls:first'),
                currentEntry = $(this).parents('.entry:first'),
                newEntry = $(currentEntry.clone()).appendTo(controlForm);
            newEntry.find('input[type=file]').val('');

            controlForm.find('.entry:not(:last) .btn-add')
                .removeClass('btn-add').addClass('btn-remove')
                .removeClass('btn-success').addClass('btn-danger')
                .html('<span class="fa fa-trash"></span>');
        }).on('click', '.btn-remove', function(e) {
            $(this).parents('.entry:first').remove();

            e.preventDefault();
            return false;
        });
    });

    document.getElementById('collection').addEventListener('change', function() {
        let collectionName = this.value;
        let fieldSelect = document.getElementById('fields');

        fieldSelect.innerHTML = ''; // Kosongkan dropdown

        if (collectionName) {
            fetch("{{ route('report.getFields') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        collection: collectionName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.fields.length > 0) {
                        data.fields.forEach(field => {
                            let option = document.createElement("option");
                            option.value = field;
                            option.text = field;
                            fieldSelect.appendChild(option);
                        });
                    } else {
                        let option = document.createElement("option");
                        option.text = "Tiada medan tersedia";
                        fieldSelect.appendChild(option);
                    }
                });
        }
    });
</script>

@endsection