@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">SENARAI SEKOLAH MENGIKUT</h4>
            </div>
            <div class="card-body">
                <form id="form-filters" class="form form-horizontal form-bordered">
                    <div class="form-body">
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="pentadbiran">JENIS PENTADBIRAN</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="pentadbiran" name="pentadbiran">
                                    <option value="">PILIH SATU PENTADBIRAN</option>
                                    <option value="JPN">JPN</option>
                                    <option value="YIK">YIK</option>
                                    <option value="Others">LAIN LAIN</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mx-auto">
                            <label class="col-sm-3 label-control" for="district">DAERAH</label>
                            <div class="col-sm-9">
                                <select class="form-control" id="district" name="district">
                                    <option value="">PILIH SATU DAERAH</option>
                                    <!-- Options will be populated here -->
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mb-1">
                                <button class="btn mt-1 btn-info float-right" id="filterbtn" type="button"><i class="la la-filter"></i> CARI
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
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
<script src="{{asset('/app-assets/vendors/js/extensions/dropzone.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadDropdown('district', '/districts');
    });

    function loadDropdown(id, apiUrl) {
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById(id);
                data.forEach(item => {
                    select.options[select.options.length] = new Option(item.name, item.name);
                });
            })
            .catch(error => console.error('Error:', error));
    }

    $(".select2").select2({
        closeOnSelect: false
    });

    $(function() {
        var table = $('.table').DataTable({
            processing: true,
            serverSide: true,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    text: 'Export Excel',
                    action: function(e, dt, button, config) {
                        dt.one('preXhr', function(e, s, data) {
                            // Remove the pagination limit
                            data.start = 0;
                            data.length = -1;
                        }).one('xhr', function(e, s, json, xhr) {
                            // Re-enable paging and refresh table
                            dt.ajax.reload();
                        });

                        // Execute the original button action
                        $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
                    }
                },
                {
                    extend: 'pdf',
                    text: 'Export PDF',
                    orientation: 'landscape',
                    action: function(e, dt, button, config) {
                        dt.one('preXhr', function(e, s, data) {
                            // Remove the pagination limit
                            data.start = 0;
                            data.length = -1;
                        }).one('xhr', function(e, s, json, xhr) {
                            // Re-enable paging and refresh table
                            dt.ajax.reload();
                        });

                        // Execute the original button action
                        $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    }
                }
            ],
            ajax: {
                url: "{{ route('myeusahawan.institution.report.list') }}",
                data: function(d) {
                    d.pentadbiran = $('#pentadbiran').val();
                    d.district = $('#district').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "NAMA"
                },
                {
                    data: 'type',
                    name: 'type',
                    title: "KATEGORI SEKOLAH"
                },
                {
                    data: 'postcode',
                    name: 'postcode',
                    title: "POSKOD"
                },
                {
                    data: 'region',
                    name: 'region',
                    title: "DAERAH"
                },
                {
                    data: 'state',
                    name: 'state',
                    title: "NEGERI"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "Created At",
                    visible: false,
                    searchable: false
                }
            ],
            order: [
                [7, 'desc']
            ],
        });

        $('#filterbtn').on('click', function() {
            table.ajax.reload();
        });
    });
</script>


@endsection