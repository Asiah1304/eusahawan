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
                        <label>Pilih Medan (Drag & Drop):</label>
                        <ul id="fields-container" class="list-group">
                            <!-- Medan akan dimasukkan secara AJAX -->
                        </ul>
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
        @endcan
    </div>
</div>

@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<!-- Tambah jQuery UI untuk Drag & Drop -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
    $(".select2").select2({
        closeOnSelect: false
    });

    $(document).ready(function() {
        $("#fields-container").sortable(); // Aktifkan drag & drop

        $('#collection').on('change', function() {
            let collectionName = $(this).val();
            let fieldContainer = $('#fields-container');
            fieldContainer.empty();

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
                                fieldContainer.append(`<li class="list-group-item">${field}</li>`);
                            });
                        } else {
                            fieldContainer.append('<li class="list-group-item">Tiada medan tersedia</li>');
                        }
                    });
            }
        });
    });
</script>

@endsection