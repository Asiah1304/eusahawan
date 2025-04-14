@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid">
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
                <div class="float-left"><strong>TETAPAN LAPORAN</strong></div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for="collection">Pilih Koleksi Utama:</label>
                        <select id="collection" class="form-control select2">
                            <option value="">-- Pilih Koleksi --</option>
                            @foreach($collections as $collection)
                            <option value="{{ $collection }}">{{ $collection }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6" id="join-container" style="display: none;">
                        <label>Pilih Hubungan (Join):</label>
                        <select id="joins" class="form-control select2" multiple>
                            <!-- Option akan di-load melalui AJAX -->
                        </select>
                    </div>

                    <div class="col s12 mt-3">
                        <label>Pilih Medan (Klik ❌ untuk buang):</label>
                        <ul id="fields-container" class="list-group">
                            <!-- Medan akan dimuatkan secara AJAX -->
                        </ul>
                    </div>

                    <div class="col s12 mt-3">
                        <label>Senarai Medan Yang Dibuang:</label>
                        <ul id="removed-fields-container" class="list-group">
                            <!-- Medan yang dibuang akan muncul di sini -->
                        </ul>
                    </div>

                    <div class="col s12 mt-3">
                        <button type="button" id="reset-fields" class="btn btn-warning">🔄 Reset Pilihan Medan</button>
                        <button type="button" id="generate-report" class="btn btn-primary">📊 Jana Laporan</button>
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
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
    $(document).ready(function() {
        $(".select2").select2({
            closeOnSelect: false
        });

        let allFields = {}; // Simpan semua medan asal

        $("#collection").on("change", function() {
            let collectionName = $(this).val();
            let joinSelect = $("#joins");
            let joinContainer = $("#join-container");

            joinSelect.empty();
            joinContainer.hide();

            if (!collectionName) return;

            // Dapatkan hubungan (joins) dari model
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

            // Panggil fungsi untuk dapatkan medan
            loadFields(collectionName, []);
        });

        $("#joins").on("change", function() {
            let collectionName = $("#collection").val();
            let selectedJoins = $("#joins").val() || [];

            loadFields(collectionName, selectedJoins);
        });

        function loadFields(collectionName, selectedJoins) {
            fetch("{{ route('report.getFields') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        collection: collectionName,
                        joins: selectedJoins
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        let fieldContainer = $('#fields-container');
                        let removedFieldContainer = $('#removed-fields-container');

                        fieldContainer.empty();
                        removedFieldContainer.empty();

                        allFields = {}; // Kosongkan sebelum tambah baru

                        Object.keys(data.fields).forEach(collection => {
                            data.fields[collection].forEach(field => {
                                let fieldKey = collection + "." + field; // Nama penuh (contoh: users.email)
                                allFields[fieldKey] = collection;
                                fieldContainer.append(createFieldItem(fieldKey));
                            });
                        });

                        attachRemoveListeners();
                    }
                });
        }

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

        $("#reset-fields").on("click", function() {
            let fieldContainer = $('#fields-container');
            let removedFieldContainer = $('#removed-fields-container');

            fieldContainer.empty();
            removedFieldContainer.empty();

            Object.keys(allFields).forEach(field => {
                fieldContainer.append(createFieldItem(field));
            });

            attachRemoveListeners();
        });

        $("#generate-report").on("click", function() {
            let selectedCollection = $("#collection").val();
            let selectedFields = $("#fields-container li span").map((_, el) => $(el).text()).get();
            let sortBy = $("#sort_by").val();
            let sortOrder = $("#sort_order").val();
            let limit = $("#limit").val();

            // Convert selected joins to objects with required fields
            let selectedJoins = $("#joins option:selected").map((_, el) => ({
                table: $(el).val(),
                localField: $(el).data("foreign"),
                foreignField: $(el).data("local"),
                alias: $(el).val()
            })).get();

            // fetch("{{ route('report.generate') }}", {
            //     method: "POST",
            //     headers: {
            //         "Content-Type": "application/json",
            //         "X-CSRF-TOKEN": "{{ csrf_token() }}"
            //     },
            //     body: JSON.stringify({
            //         primary_table: selectedCollection,
            //         joins: selectedJoins,  // Now properly formatted
            //         columns: selectedFields,
            //         sort_by: sortBy,
            //         sort_order: sortOrder,
            //         limit: 1000,
            //     })
            // })
            // .then(response => response.json())
            // .then(data => {
            //     console.log("Report Data:", data);
            // });

            fetch("{{ route('report.generate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        primary_table: selectedCollection,
                        joins: selectedJoins,
                        columns: selectedFields,
                        sort_by: sortBy,
                        sort_order: sortOrder,
                        limit: 1000,
                    })
                })
                .then(response => {
                    // Dapatkan nama fail dari header Content-Disposition
                    let disposition = response.headers.get("Content-Disposition");
                    let fileName = "laporan.xlsx"; // Default fallback jika header tiada
                    if (disposition && disposition.includes("filename=")) {
                        fileName = disposition.split("filename=")[1].replace(/['"]/g, "").trim();
                    }

                    return response.blob().then(blob => ({
                        blob,
                        fileName
                    }));
                })
                .then(({
                    blob,
                    fileName
                }) => {
                    let url = window.URL.createObjectURL(blob);
                    let a = document.createElement("a");
                    a.href = url;
                    a.download = fileName;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                });
        });

    });
</script>
@endsection