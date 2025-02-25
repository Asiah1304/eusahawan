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
        $("#fields-container").sortable(); // Aktifkan drag & drop

        let allFields = []; // Simpan semua medan asal untuk reset

        $('#collection').on('change', function() {
            let collectionName = $(this).val();
            let fieldContainer = $('#fields-container');
            let removedFieldContainer = $('#removed-fields-container');

            fieldContainer.empty();
            removedFieldContainer.empty();
            allFields = []; // Kosongkan allFields setiap kali tukar koleksi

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
                            allFields = [...data.fields]; // Simpan semua medan asal

                            data.fields.forEach(field => {
                                let listItem = createFieldItem(field);
                                fieldContainer.append(listItem);
                            });

                            attachRemoveListeners();
                        } else {
                            fieldContainer.append('<li class="list-group-item">Tiada medan tersedia</li>');
                        }
                    });
            }
        });

        function createFieldItem(field) {
            return `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>${field}</span>
                <button type="button" class="btn btn-sm btn-danger remove-field" data-field="${field}">❌</button>
            </li>
        `;
        }

        function createRemovedFieldItem(field) {
            return `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>${field}</span>
                <button type="button" class="btn btn-sm btn-success restore-field" data-field="${field}">+ Tambah</button>
            </li>
        `;
        }

        function attachRemoveListeners() {
            $(".remove-field").off("click").on("click", function() {
                let field = $(this).data("field");
                $(this).closest("li").remove();

                $("#removed-fields-container").append(createRemovedFieldItem(field));
                attachRestoreListeners();
            });
        }

        function attachRestoreListeners() {
            $(".restore-field").off("click").on("click", function() {
                let field = $(this).data("field");
                $(this).closest("li").remove();

                $("#fields-container").append(createFieldItem(field));
                attachRemoveListeners();
            });
        }

        // Reset Semua Medan
        $("#reset-fields").on("click", function() {
            let fieldContainer = $('#fields-container');
            let removedFieldContainer = $('#removed-fields-container');

            fieldContainer.empty();
            removedFieldContainer.empty();

            allFields.forEach(field => {
                fieldContainer.append(createFieldItem(field));
            });

            attachRemoveListeners();
        });
    });
</script>

@endsection