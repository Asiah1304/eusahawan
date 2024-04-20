@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
@endsection

@section('content')
    <div class="container-fluid ">
        <div class="fade-in">
            <a class="btn btn-labeled  btn-info  text-white mb-4" type="button" href="/create-events">
                <i class="fa fa-plus"></i>
                TAMBAH
            </a>
            <div id="accordion-2" role="tablist" aria-multiselectable="true" class="o-accordion">
                <div class="card multi">
                    <div class="card-header pull-left" data-bs-toggle="collapse" data-bs-target="#draftEvents"
                        aria-expanded="false" aria-controls="draftEvents">
                        <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                            SENARAI DERAF PROGRAM
                        </h4>
                    </div>
                    <div class="collapse multi-collapse show" id="draftEvents">
                        <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table" class="table table-striped table-bordered dataTable no-footer"
                                        style="width: 100%;"></table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card multi">
                    <div class="card-header" data-bs-toggle="collapse" data-bs-target="#pendingEvents" aria-expanded="false"
                        aria-controls="pendingEvents">
                        <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                            SENARAI PROGRAM BAHARU
                        </h4>
                    </div>
                    <div id="pendingEvents" class="collapse multi-collapse">
                        <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table2" class="table table-striped table-bordered dataTable no-footer"
                                        style="width: 100%;"></table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card multi">
                    <div class="card-header mb-0" data-bs-toggle="collapse" data-bs-target="#approveEvents"
                        aria-expanded="false" aria-controls="approveEvents">
                        <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                            SENARAI PROGRAM DILULUSKAN
                        </h4>
                    </div>
                    <div id="approveEvents" class="collapse multi-collapse">
                        <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table3" class="table table-striped table-bordered dataTable no-footer"
                                        style="width: 100%;"></table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card multi">
                    <div class="card-header mb-0" data-bs-toggle="collapse" data-bs-target="#pendingrejectEvents"
                        aria-expanded="false" aria-controls="pendingrejectEvents">
                        <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                            SENARAI PROGRAM BAHARU DIBATALKAN
                        </h4>
                    </div>
                    <div id="pendingrejectEvents" class="collapse multi-collapse">
                        <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table5" class="table table-striped table-bordered dataTable no-footer"
                                        style="width: 100%;"></table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card multi">
                    <div class="card-header mb-0" data-bs-toggle="collapse" data-bs-target="#rejectEvents"
                        aria-expanded="false" aria-controls="rejectEvents">
                        <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                            SENARAI PROGRAM DITOLAK/BATAL
                        </h4>
                    </div>
                    <div id="rejectEvents" class="collapse multi-collapse">
                        <div class="card-body accordion-body">
                            <div class="row">
                                <div class="col s12" style="overflow: auto">
                                    <table id="table4" class="table table-striped table-bordered dataTable no-footer"
                                        style="width: 100%;"></table>
                                </div>
                            </div>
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
    <script src="{{ asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous">
    </script>


    <script>
        $(document).ready(function() {
            // Add minus icon for collapse element which is open by default
            $(".collapse.show").each(function() {
                $(this).prev(".card-header").find(".fa").addClass("fa-angle-up").removeClass(
                    "fa-angle-down");
            });

            // Toggle plus minus icon on show hide of collapse element
            $(".collapse").on('show.bs.collapse', function() {
                $(this).prev(".card-header").find(".fa").removeClass("fa-angle-down").addClass(
                    "fa-angle-up");
            }).on('hide.bs.collapse', function() {
                $(this).prev(".card-header").find(".fa").removeClass("fa-angle-up").addClass(
                    "fa-angle-down");
            });
        });

        $(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.draft') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'type',
                        name: 'company',
                        title: "Jenis"
                    },
                    {
                        data: 'category',
                        name: 'sector',
                        title: "Kategori Program"
                    },
                    {
                        data: 'create_by',
                        name: 'year',
                        title: "Dicipta Oleh"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "Tindakan"
                    }
                ]
            });

            var table = $('#table2').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.pending') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'anugerah',
                        name: 'anugerah',
                        title: "Anugerah"
                    },
                    {
                        data: 'category',
                        name: 'sector',
                        title: "Kategori Program"
                    },
                    {
                        data: 'type',
                        name: 'type',
                        title: "Jenis"
                    },
                    {
                        data: 'location',
                        name: 'location',
                        title: "Lokasi"
                    },
                    {
                        data: 'start_date',
                        name: 'start_date',
                        title: "TARIKH MULA PROGRAM"
                    },
                    {
                        data: 'end_date',
                        name: 'end_date',
                        title: "TARIKH AKHIR PROGRAM"
                    },
                    {
                        data: 'fee',
                        name: 'fee',
                        title: "Caj"
                    },
                    {
                        data: 'create_by',
                        name: 'create_by',
                        title: "Dicipta Oleh"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "Tindakan"
                    }
                ]
            });

            var table = $('#table3').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.approve') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'category',
                        name: 'sector',
                        title: "Kategori Program"
                    },
                    {
                        data: 'type',
                        name: 'company',
                        title: "Jenis"
                    },
                    {
                        data: 'location',
                        name: 'location',
                        title: "Locasi"
                    },
                    {
                        data: 'create_by',
                        name: 'year',
                        title: "Dicipta Oleh"
                    },
                    {
                        data: 'approve_by',
                        name: 'year',
                        title: "Diluluskan Oleh"
                    },
                    {
                        data: 'start_date',
                        name: 'start_date',
                        title: "TARIKH MULA PROGRAM"
                    },
                    {
                        data: 'end_date',
                        name: 'end_date',
                        title: "TARIKH AKHIR PROGRAM"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "Tindakan"
                    }
                ]
            });

            var table = $('#table4').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.reject') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'type',
                        name: 'type',
                        title: "Jenis"
                    },
                    {
                        data: 'fee',
                        name: 'fee',
                        title: "Caj"
                    },
                    {
                        data: 'category',
                        name: 'sector',
                        title: "Kategori Program"
                    },
                    {
                        data: 'location',
                        name: 'location',
                        title: "Lokasi"
                    },
                    {
                        data: 'status',
                        name: 'fee',
                        title: "Status"
                    },
                    {
                        data: 'create_by',
                        name: 'year',
                        title: "Dicipta Oleh"
                    },
                    {
                        data: 'reject_by',
                        name: 'reject_by',
                        title: "Ditolak/Dibatalkan Oleh"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: "Tindakan"
                    }
                ]
            });

            var table = $('#table5').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('event.list.pending.reject') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'fullName',
                        title: "Nama"
                    },
                    {
                        data: 'type',
                        name: 'type',
                        title: "Jenis"
                    },
                    {
                        data: 'fee',
                        name: 'fee',
                        title: "Caj"
                    },
                    {
                        data: 'category',
                        name: 'sector',
                        title: "Kategori Program"
                    },
                    {
                        data: 'location',
                        name: 'location',
                        title: "Lokasi"
                    },
                    {
                        data: 'status',
                        name: 'fee',
                        title: "Status"
                    },
                    {
                        data: 'create_by',
                        name: 'year',
                        title: "Dicipta Oleh"
                    },
                    {
                        data: 'reject_by',
                        name: 'reject_by',
                        title: "Ditolak/Dibatalkan Oleh"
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
