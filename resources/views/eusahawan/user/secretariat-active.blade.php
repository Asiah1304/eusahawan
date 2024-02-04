@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
@endsection

@section('content')
    <div class="container-fluid ">
        <div class="fade-in">
            @if (Auth::user()->role->name == 'admin')
                <div class="border rounded bg-white mb-3" id="profile">
                    <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Sekretariat</h6>
                    </div>
                    <div class="box-body p-3">
                        <p class="text-center font-weight-bold">Tambah Sekretariat Baru</p>
                        <form id="register_valid_secreteriat" class="form form-horizontal form-bordered login_validator"
                            action="/mye-usahawan/register/secreteriat" method="POST">
                            @csrf
                            <div class="form-body">
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="name">Nama</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input type="text" id="name" name="fullName" placeholder="Nama Penuh"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="nric">NRIC</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input type="text" id="nric" name="nric" placeholder="NRIC"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="phoneNumber">Nombor Telefon</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input type="text" placeholder="Nombor Telefon" name="phoneNumber"
                                                id="phoneNumber" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="email">Emel</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input type="text" placeholder="Alamat Emel" name="email" id="email"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="Password">Kata Laluan</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input type="password" class="form-control" name="password" id="password" value="" placeholder="Kata Laluan" minlength="6">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mx-auto">
                                    <label class="col-sm-2 label-control" for="confirmpassword">Sahkan Kata Laluan</label>
                                    <div class="col-sm-9">
                                        <div class="position-relative">
                                            <input class="form-control" type="password" name="confirmpassword" id="confirmpassword" value="" placeholder="Sahkan Kata Laluan">
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-10 mb-1">
                                        <button class="btn mt-1 btn-info float-right" type="submit" value="Hantar">
                                            <i class="la la-filter"></i> Tambah Baru
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Senarai</h4>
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
    <script type="text/javascript" src="{{ asset('js/admire/components.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/tables/datatable/datatables.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/extensions/dropzone.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js') }}"></script>


    <script>
        $(function() {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('myeusahawan.user.list-users', ['secretariat']) }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'fullName',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'nric',
                        name: 'nric',
                        title: "NRIC"
                    },
                    {
                        data: 'email',
                        name: 'email',
                        title: "Emel"
                    },
                    {
                        data: 'region',
                        name: 'region',
                        title: "Daerah"
                    },
                    {
                        data: 'state',
                        name: 'state',
                        title: "Negeri"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "Tindakan"
                    }
                ]
            });
        });
    </script>
@endsection
