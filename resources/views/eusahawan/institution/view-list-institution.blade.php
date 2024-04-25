@extends('layouts.template.base')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="py-4">
            <div class="container">
                <div class="col-md-12">

                    <div class="border rounded bg-white mb-3" id="profile">
                        <div class="box-title border-bottom p-3">
                            <h6 class="m-0">{{strtoupper("SEKOLAH")}}</h6>
                        </div>
                        <div class="box-body p-3">
                            <p class="text-center">
                                {{strtoupper("Tambah SEKOLAH Baru")}}
                            </p>
                            <p class="text-center">
                                <a class="btn btn-labeled btn-info " type="button" data-toggle="tooltip" data-placement="top" title="TAMBAH" href="/mye-usahawan/register-institution">{{strtoupper("Tambah")}}</a>
                            </p>
                        </div>
                    </div>
                    {{-- @endif --}}

                    @if(!Auth::user()->institution)

                    <div class="container-fluid ">
                        <div class="fade-in">
                            <div id="accordion-2" role="tablist" aria-multiselectable="true" class="o-accordion">
                                <div class="card multi">
                                    <div class="card-header pull-left">
                                        <h4 class="card-title">
                                            {{strtoupper("Senarai SEKOLAH")}}
                                        </h4>
                                    </div>
                                    <div class="card-body accordion-body">
                                        <div class="row">
                                            <div class="col s12" style="overflow: auto">
                                                <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width: 100%;"></table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('javascript')
    <script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>

    <script>
        $(document).ready(function() {
            get_region();

            $('#state').change(function() {
                get_region();

            });

            function get_region() {
                var state = $('#state').val();
                var $select = $('#region');
                var option;
                $select.empty();
                $.get("/get-region", {
                        state_id: state
                    })
                    .done(function(data) {
                        for (var index in data) {
                            $option = $("<option value='" + data[index]._id + "'>" + data[index].name + '</option>');
                            $select.append($option);
                        }
                    });
            }




        });


        $(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: false,
                dom: 'lBfrtip',
                buttons: [{
                        extend: 'excel',
                        exportOptions: {
                            orthogonal: 'export',
                            modifier: {
                                selected: null
                            }
                        },
                        messageTop: "SENARAI SEKOLAH",
                    },
                    {
                        extend: 'pdf',
                        orientation: 'landscape',
                        exportOptions: {
                            orthogonal: 'export',
                            modifier: {
                                selected: null
                            }
                        },
                        messageTop: "SENARAI SEKOLAH",
                    }
                ],
                ajax: "{{ route('myeusahawan.institution.list-institution') }}",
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
                        data: 'state',
                        name: 'state',
                        title: "NEGERI"
                    },
                    {
                        data: 'region',
                        name: 'region',
                        title: "DAERAH"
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
        });
    </script>

    @endsection