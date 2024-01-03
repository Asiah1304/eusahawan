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
                    <h4 class="card-title">Program Category
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Program Category" data-category="Program Name" data-toggle="modal" data-target="#confirm-add" data-href="#">Add</a>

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
                    <h4 class="card-title">Service Sector
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Service Sector" data-category="Sector Name" data-toggle="modal" data-target="#confirm-add" data-href="#">Add</a>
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
                    <h4 class="card-title">State
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="State" data-category="State Name" data-toggle="modal" data-target="#confirm-add" data-href="#">Add</a>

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
                    <h4 class="card-title">District
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Region" data-category="Region Name" data-toggle="modal" data-target="#confirm-add-state" data-href="#">Add</a>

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
                    <h4 class="card-title">Company Position
                        <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-placement="top" data-title="Position" data-category="Company Position" data-toggle="modal" data-target="#confirm-add-position" data-href="#">Add</a>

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
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Certificates
                            <a class="btn btn-labeled btn-success pull-right text-white" type="button" data-toggle="modal" data-target="#certificateModal">Add</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table id="certificateTable" class="table table-striped table-bordered">
                            <!-- Table content will be loaded via JavaScript -->
                        </table>
                    </div>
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
                        <h5 class="modal-title">Add/Edit Certificate</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="employeeName">Nama Pegawai</label>
                            <input type="text" class="form-control" id="employeeName" name="employee_name" required>
                        </div>
                        <div class="form-group">
                            <label for="employeePosition">Jawatan Pegawai</label>
                            <input type="text" class="form-control" id="employeePosition" name="employee_position" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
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
                        <h4 class="modal-title" id="myModalLabel">Confirm Delete</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email"></label>
                            <input type="text" name="name" class="form-control validate" required>
                            <input type="text" name="tableName" id='InputCategory' class="form-control validate" hidden>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" form="modal_form" class="btn btn-success btn-ok text-white">Confirm</button>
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
                        <h4 class="modal-title" id="myModalLabel">District</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label data-success="right" for="defaultForm-email">State</label>
                            <select class="form-control custom-select" id="state" name="state_id" required>
                                <option value=""></option>
                                @foreach ($states as $state)
                                <option value="{{ $state->_id }}">{{ ucfirst($state->name)}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label data-success="right" for="defaultForm-email">District</label>
                            <input type="text" name="name" class="form-control validate" required>
                            <input type="text" name="tableName" id='InputCategory' value='Region' class="form-control validate" hidden>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" form="modal_form2" class="btn btn-success btn-ok text-white">Confirm</button>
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
                        <h4 class="modal-title" id="myModalLabel2">Company Position</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url2" data-error="wrong" data-success="right" for="defaultForm-email"></label>
                            <input type="text" name="name" class="form-control validate" required>
                            <input type="text" name="tableName" id='InputCategory2' class="form-control validate" hidden>
                        </div>


                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" form="modal_form3" class="btn btn-success btn-ok text-white">Confirm</button>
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
                    title: "Name"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "Created On"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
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
                    title: "Name"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "Created On"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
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
                    title: "Name"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "Created On"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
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
                    title: "State Name"
                },
                {
                    data: 'name',
                    name: 'name',
                    title: "District Name"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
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
                    title: "Name"
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    title: "Created On"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
                }
            ]
        });

        var table6 = $('#table-certificates').DataTable({
            pageLength: 3,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.settings.system.list',['certificates']) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    title: "#",
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'nama',
                    name: 'nama',
                    title: "Nama Pegawai"
                },
                {
                    data: 'jawatan',
                    name: 'jawatan',
                    title: "Jawatan Pegawai"
                },
                {
                    data: 'action',
                    name: 'action',
                    title: "Action"
                }
            ]
        });
    });
</script>

@endsection