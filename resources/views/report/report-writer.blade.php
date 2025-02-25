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

                    <!-- Pilih Join (Multiple Joins) -->
                    <div class="col s12 mt-3" id="join-container" style="display: none;">
                        <label>Pilih Hubungan untuk Join:</label>
                        <select id="joins" class="form-control" multiple>
                            <!-- Option akan dimuatkan secara AJAX -->
                        </select>
                    </div>

                    <div class="col s12 mt-3">
                        <label>Pilih Medan (Drag & Drop - Klik ❌ untuk buang):</label>
                        <ul id="fields-container" class="list-group">
                            <!-- Medan akan dimasukkan secara AJAX -->
                        </ul>
                    </div>

                    <div class="col s12 mt-3">
                        <label>Senarai Medan Yang Dibuang:</label>
                        <ul id="removed-fields-container" class="list-group">
                            <!-- Medan yang dibuang akan muncul di sini -->
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col s12 mt-3">
                        <button type="button" id="reset-fields" class="btn btn-warning">🔄 Reset Semua</button>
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
        $('#collection').on('change', function() {
            let collectionName = $(this).val();
            let joinContainer = $('#join-container');
            let joinSelect = $('#joins');
            let fieldContainer = $('#fields-container');

            joinContainer.hide();
            joinSelect.empty();
            fieldContainer.empty();

            if (collectionName) {
                // Ambil hubungan (joins) dari model
                fetch("{{ route('report.getJoins') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            primary_table: collectionName
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.relations.length > 0) {
                            data.relations.forEach(relation => {
                                let option = `<option value="${relation.table}" 
                                        data-local="${relation.localField}" 
                                        data-foreign="${relation.foreignField}">
                                        ${relation.relation_name} (${relation.table})
                                    </option>`;
                                joinSelect.append(option);
                            });

                            joinContainer.show();
                        }
                    });

                // Ambil medan dari koleksi utama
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
                            fieldContainer.append('<strong>Medan dari Koleksi Utama:</strong><br>');
                            data.fields.forEach(field => {
                                let checkbox = `
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fields[]" value="${field}" id="field_${field}">
                                <label class="form-check-label" for="field_${field}">${field}</label>
                            </div>
                        `;
                                fieldContainer.append(checkbox);
                            });
                        }
                    });
            }
        });

        $('#joins').on('change', function() {
            let selectedJoins = $(this).val();
            let fieldContainer = $('#fields-container');

            selectedJoins.forEach(joinTable => {
                fetch("{{ route('report.getFields') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            collection: joinTable
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.fields.length > 0) {
                            fieldContainer.append(`<strong>Medan dari ${joinTable}:</strong><br>`);
                            data.fields.forEach(field => {
                                let checkbox = `
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fields[]" value="${joinTable}.${field}" id="field_${joinTable}_${field}">
                                <label class="form-check-label" for="field_${joinTable}_${field}">${joinTable}.${field}</label>
                            </div>
                        `;
                                fieldContainer.append(checkbox);
                            });
                        }
                    });
            });
        });
    });
</script>

@endsection