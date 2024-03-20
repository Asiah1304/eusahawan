@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')


<div class="container-fluid ">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">KATEGORI PROGRAM
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Program Category" data-category="Program Name" data-toggle="modal" data-target="#confirm-add" data-href="#">TAMBAH</a>

                    </h4>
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
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">SEKTOR PERKHIDMATAN
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Service Sector" data-category="Sector Name" data-toggle="modal" data-target="#confirm-add" data-href="#">TAMBAH</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table-service" class="table table-striped table-bordered dataTable no-footer"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">NEGERI
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="State" data-category="State Name" data-toggle="modal" data-target="#confirm-add" data-href="#">TAMBAH</a>

                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table-state" class="table table-striped table-bordered dataTable no-footer"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">DAERAH
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Region" data-category="Region Name" data-toggle="modal" data-target="#confirm-add-state" data-href="#">TAMBAH</a>

                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table-region" class="table table-striped table-bordered dataTable no-footer"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">JAWATAN SYARIKAT
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Position" data-category="Company Position" data-toggle="modal" data-target="#confirm-add-position" data-href="#">TAMBAH</a>

                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table-position" class="table table-striped table-bordered dataTable no-footer"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Certificates Section -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">SIJIL
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-toggle="modal" data-target="#certificateModal">KEMAS KINI</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>NAMA PEGAWAI</th>
                                <th>JAWATAN PEGAWAI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($certificate as $cert)
                            <tr>
                                <td>{{ $cert->employee_name }}</td>
                                <td>{{ $cert->employee_position }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Add/Edit Certificate Modal -->
    <div class="modal fade" id="certificateModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="{{ route('certificates.store') }}" method="POST" id="certificateForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">KEMASKINI BUTIRAN SIJIL</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="employeeName">NAMA PEGAWAI</label>
                            <input type="text" class="form-control" id="employeeName" name="employee_name" required oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="form-group">
                            <label for="employeePosition">JAWATAN PEGAWAI</label>
                            <input type="text" class="form-control" id="employeePosition" name="employee_position" required oninput="this.value = this.value.toUpperCase()">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-primary">SIMPAN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="confirm-add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="system-settings" method="POST" class="modal_form" id="modal_form">
                @csrf
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">SAHKAN PADAM</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email"></label>
                            <input type="text" name="name" class="form-control validate" required oninput="this.value = this.value.toUpperCase()">
                            <input type="text" name="tableName" id='InputCategory' class="form-control validate" hidden>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                        <button type="submit" form="modal_form" class="btn btn-success btn-ok text-white">SAHKAN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="confirm-add-state" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="system-settings" method="POST" class="modal_form2" id="modal_form2">
                @csrf
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">DAERAH</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label data-success="right" for="defaultForm-email">NEGERI</label>
                            <select class="form-control custom-select" id="state" name="state_id" required>
                                <option value=""></option>
                                @foreach ($states as $state)
                                <option value="{{ $state->_id }}">{{ strtoupper($state->name)}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label data-success="right" for="defaultForm-email">DAERAH</label>
                            <input type="text" name="name" class="form-control validate" required oninput="this.value = this.value.toUpperCase()">
                            <input type="text" name="tableName" id='InputCategory' value='Region' class="form-control validate" hidden>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                        <button type="submit" form="modal_form2" class="btn btn-success btn-ok text-white">SAHKAN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="confirm-add-position" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="system-settings" method="POST" class="modal_form3" id="modal_form3">
                @csrf
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel2">JAWATAN SYARIKAT</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url2" data-error="wrong" data-success="right" for="defaultForm-email"></label>
                            <input type="text" name="name" class="form-control validate" required oninput="this.value = this.value.toUpperCase()">
                            <input type="text" name="tableName" id='InputCategory2' class="form-control validate" hidden>
                        </div>


                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">BATAL</button>
                        <button type="submit" form="modal_form3" class="btn btn-success btn-ok text-white">SAHKAN</button>
                    </div>
                </div>
            </form>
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
    $(".select2").select2({
        closeOnSelect: false
    });

    $(document).ready(function() {
        $('#confirm-add').on('show.bs.modal', function(e) {
            $(this).find('.btn-ok').attr('value', $(e.relatedTarget).data('category'));
            var category = $(this).find('.btn-ok').attr('value');
            var tableName = $(e.relatedTarget).data('title');
            $("#myModalLabel").html(tableName);
            $('#InputCategory').val(tableName);
            $('.debug-url').html(category);
        });

        $('#confirm-add-position').on('show.bs.modal', function(e) {
            $(this).find('.btn-ok').attr('value', $(e.relatedTarget).data('category'));
            var category = $(this).find('.btn-ok').attr('value');
            var tableName = $(e.relatedTarget).data('title');
            $("#myModalLabel2").html(tableName);
            $('#InputCategory2').val(tableName);
            $('.debug-url2').html(category);
        });

    });

    $(function() {
        var table = $('#table').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['Program Category']) }}",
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
                    data: 'created_at',
                    name: 'created_at',
                    title: "DIBUAT PADA"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table2 = $('#table-service').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['Service Sector']) }}",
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
                    data: 'created_at',
                    name: 'created_at',
                    title: "DIBUAT PADA"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table3 = $('#table-state').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['state']) }}",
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
                    data: 'created_at',
                    name: 'created_at',
                    title: "DIBUAT PADA"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table4 = $('#table-region').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['region']) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'state',
                    name: 'state',
                    title: "NEGERI"
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "DAERAH"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });

        var table5 = $('#table-position').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['position']) }}",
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
                    data: 'created_at',
                    name: 'created_at',
                    title: "DIBUAT PADA"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "TINDAKAN"
                }
            ]
        });
    });
</script>

@endsection