@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
    <link type="text/css" rel="stylesheet"
        href="{{ asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css') }}" />
    <link type="text/css" rel="stylesheet" href="{{ asset('/css/admire/login.css') }}" />
@endsection

@section('content')
    <div class="container-fluid ">
        <div class="fade-in">
            @if (in_array(Auth::user()->role->name, ['teacher']))
                <div class="border rounded bg-white mb-3" id="profile">
                    <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Senarai Syarikat ({{ Auth::user()->institution->name }})</h6>
                    </div>
                    <div class="box-body p-3">
                        <p class="text-center">
                            Tambah Arkib Syarikat
                        </p>
                        <p class="text-center">
                            <a class="btn btn-labeled btn-info " type="button" data-toggle="tooltip" data-placement="top"
                                title="Register" href="/company-archive">Tambah</a>
                        </p>
                    </div>
                </div>
            @endif
            <div class="row justify-content-center">
                <div class="card col-sm-10">
                    <div class="card-header">
                        <div class="form-group row justify-content-center">
                            <label for="year" class="col-form-label">Dari Tahun</label>
                            <div class="col-sm-4">
                                <input type="number" id="from_year" class="form-control" value="{{ (int) now()->year }}"
                                    min="1900" max="{{ (int) now()->year }}">
                            </div>
                            <label for="year" class="col-form-label">Hingga Tahun</label>
                            <div class="col-sm-4">
                                <input type="number" id="to_year" class="form-control" value="{{ (int) now()->year }}"
                                    min="{{ (int) now()->year }}" max="{{ (int) now()->year }}">
                            </div>
                            <button type="button" name="filter" id="filter" class="btn btn-primary">Tapis</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card multi">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapseApprove" aria-expanded="false"
                    aria-controls="collapseApprove">
                    <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                        Senarai Syarikat
                    </h4>
                </div>
                <div id="collapseApprove" class="collapse multi-collapse">
                    <div class="card-body accordion-body">
                        <div class="row">
                            <div class="col s12" style="overflow: auto">
                                <table id="table-list-company"
                                    class="table table-striped table-bordered dataTable no-footer" style="width: 100%;">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-right col-md-12">
                <div id="companylist">
                    <div class="form-check">
                        <input class="form-check-input" id="tick" type="checkbox" value="">
                        Tanda Semua
                        </label>
                    </div>
                    {{-- <button class="btn btn-danger  text-white mb-4 mr-0" type="submit"
                        onclick="alert('Dokumen untuk syarikat tidak lengkap. Sila hantar semua dokumen sebelum menutup syarikat.')">
                        Tutup
                    </button> --}}
                </div>
                </div>
            </div>
            <div class="card multi">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapsePending" aria-expanded="false"
                    aria-controls="collapsePending">
                    <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                        Senarai Syarikat Menunggu
                    </h4>
                </div>
                <div id="collapsePending" class="collapse multi-collapse">
                    <div class="card-body accordion-body">
                        <div class="row">
                            <div class="col s12" style="overflow: auto">
                                <table id="table-pending-company"
                                    class="table table-striped table-bordered dataTable no-footer" style="width: 100%;">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card multi">
                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapseClosed" aria-expanded="false"
                    aria-controls="collapseClosed">
                    <h4 class="card-title"> <i class="fa fa-angle-down"></i>
                        Senarai Syarikat Tutup
                    </h4>
                </div>
                <div id="collapseClosed" class="collapse multi-collapse">
                    <div class="card-body accordion-body">
                        <div class="row">
                            <div class="col s12" style="overflow: auto">
                                <table id="table-closed-company"
                                    class="table table-striped table-bordered dataTable no-footer" style="width: 100%;">
                                </table>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous">
    </script>
    <script type="text/javascript" src="{{ asset('/js/admire/popper.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/tables/datatable/datatables.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/extensions/dropzone.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>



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

            $("#to_year, #from_year").on("change", function() {
                var fromyear = $("#from_year").val();
                var toyear = $("#to_year").val();
                $("#to_year").attr("min", parseInt(fromyear));
                $("#from_year").attr("max", parseInt(toyear));
            });

            $('#tick').click(function() {
                $('.input1').not(this).prop('checked', this.checked);
            });


            load_data();
            var table1;
            var table2;

            function load_data(from_year = '', to_year = '') {
                table1 = $('#table-list-company').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '{{ route('company.list.approved')}}',
                        data: {
                            from_year: from_year,
                            to_year: to_year
                        }
                    },
                    columns: [{
                            data: 'select',
                            name: 'select',
                            title: "#",
                            searchable: false,
                            orderable: false
                        },
                        {
                            data: 'company',
                            name: 'company',
                            title: "Nama"
                        },
                        {
                            data: 'institution',
                            name: 'institution',
                            title: "Pemilik"
                        },
                        {
                            data: 'sector',
                            name: 'sector',
                            title: "Sektor"
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            title: "Dibuat Pada"
                        },
                        {
                            data: 'region_company',
                            name: 'region_company',
                            title: "Daerah"
                        },
                        {
                            data: 'state_company',
                            name: 'state_company',
                            title: "Negeri"
                        },
                        {
                            data: 'action',
                            name: 'action',
                            title: "Tindakan"
                        }
                    ]
                });

                // if (table.rows().data().length > 0) {
                //     $('#companylist').show();
                // } else if (table.rows().data().length < 1) {
                //     $('#companylist').show();
                // }

                table2 = $('#table-pending-company').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '{{ route('company.list.pending') }}',
                        data: {
                            from_year: from_year,
                            to_year: to_year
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
                            data: 'company',
                            name: 'company',
                            title: "Nama"
                        },
                        {
                            data: 'institution',
                            name: 'institution',
                            title: "Pemilik"
                        },
                        {
                            data: 'sector',
                            name: 'sector',
                            title: "Sektor"
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            title: "Dibuat Pada"
                        },
                        {
                            data: 'region_company',
                            name: 'region_company',
                            title: "Daerah"
                        },
                        {
                            data: 'state_company',
                            name: 'state_company',
                            title: "Negeri"
                        },
                        {
                            data: 'action',
                            name: 'action',
                            title: "Tindakan"
                        }
                    ]
                });
            };
            $("#filter").on("click", function() {

                var from_year = parseInt($('#from_year').val());
                var to_year = parseInt($('#to_year').val());
                if (from_year != '' && to_year != '') {
                    table1.destroy();
                    table2.destroy();
                    load_data(from_year, to_year);
                } else {}
            });

        });
    </script>
@endsection
