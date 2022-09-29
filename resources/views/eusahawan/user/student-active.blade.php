@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/app-assets/vendors/css/forms/selects/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/filter-style.css') }}">
@endsection

@section('content')
    <div class="container-fluid ">
        <div class="fade-in">
            <div class="card">
                <div class="card-body">
                    <form id="form-filters" class="form form-horizontal form-bordered">
                        <div class="form-body">
                            <div class="form-group row mx-auto">
                                <label class="col-sm-2 label-control" for="roles">School / Institution</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <input type="text" id="school_filter" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mx-auto">
                                <label class="col-sm-2 label-control" for="roles">Name</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <input type="text" id="student_filter" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mx-auto">
                                <label class="col-sm-2 label-control" for="roles">Year</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <input type="text" id="student_filter" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mx-auto">
                                <label class="col-sm-2 label-control" for="roles">Category</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <input type="text" id="student_filter" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List of Students</h4>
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
    <script src="{{ asset('/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>


    <script>
        $(".select2").select2({
            closeOnSelect: false
        });
        const uppercaseWords = str => str.replace(/^(.)|\s+(.)/g, c => c.toUpperCase());

        $(document).ready(function() {


            //     $('#filterbtn').click(function(){
            //         var roles = $('#school_filter').val();
            //         var table = $('.table').DataTable();
            //         table.column(2).search(roles);
            //         table.draw();

            // });

            // var table = $('.table').DataTable();


            $(function() {
                var table = $('.table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('myeusahawan.user.list-users', ['student']) }}",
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
                            title: "Name"
                        },
                        {
                            data: 'institution',
                            name: 'institution',
                            title: "Institution"
                        },
                        {
                            data: 'nric',
                            name: 'nric',
                            title: "NRIC"
                        },
                        {
                            data: 'email',
                            name: 'email',
                            title: "Email"
                        },
                        {
                            data: 'phoneNumber',
                            name: 'phoneNumber',
                            title: "Phone Number"
                        },
                        {
                            data: 'region',
                            name: 'region',
                            title: "District"
                        },
                        {
                            data: 'year',
                            name: 'year',
                            title: "Year"
                        },
                        {
                            data: 'action',
                            name: 'action',
                            title: "Action"
                        }
                    ],

                });


                $("#school_filter").on("keyup", function() {
                    // alert($("#school_filter").value.length);
                    var table_1 = table.column(2).search(this.value).draw();
                    $("#student_filter").on("keyup", function() {
                        table_1.column(1).search(this.value).draw();
                    });

                });



            });


        });
    </script>
@endsection
