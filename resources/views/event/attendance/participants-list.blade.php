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
                <div class="card-header">
                    <h4 class="card-title">Participants List Attendance</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table" class="table table-striped table-bordered dataTable no-footer"></table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Registrants List</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col s12" style="overflow: auto">
                            <table id="table-registrants" class="table table-striped table-bordered dataTable no-footer">
                            </table>
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" id="tick" type="checkbox" value="">
                        Tick All
                        <button class="btn btn-success  text-white mb-4 mr-0" type="submit"
                            onclick="javascript: form.action='/events/register-action/attend';">
                            Attend
                        </button>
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

        $(function() {
            $('#tick').click(function() {
                $('.input1').not(this).prop('checked', this.checked);
            });

            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('events.attendance.participants.list', [$event_id, $date]) }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'event',
                        name: 'name',
                        title: "Event Name"
                    },
                    {
                        data: 'date',
                        name: 'name',
                        title: "Date"
                    },
                    {
                        data: 'venue',
                        name: 'venue',
                        title: "Venue"
                    },
                    {
                        data: 'name',
                        name: 'name',
                        title: "Participant Name"
                    },
                    {
                        data: 'nric',
                        name: 'nric',
                        title: "Identity Number"
                    },
                    {
                        data: 'role',
                        name: 'role',
                        title: "Category"
                    },
                    {
                        data: 'email',
                        name: 'email',
                        title: "Email"
                    },
                    {
                        data: 'phone',
                        name: 'phone',
                        title: "Phone Number"
                    },
                    {
                        data: 'attend_on',
                        name: 'attend_on',
                        title: "Attend At"
                    }


                ]
            });

             var table = $('#table2').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('events.register.attendees.approval', ['approve']) }}",
                columns: [{
                        data: 'DT_RowIndex',name: 'DT_RowIndex', title: "#",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'event',name: 'event', title: "Event Name"
                    },
                    {
                        data: 'name',name: 'fullName', title: "Participant Name"
                    },
                    {
                        data: 'nric',name: 'nric', title: "Identity Number"
                    },
                    {
                        data: 'institution',name: 'institution', title: "Institution"
                    },
                    {
                        data: 'role',name: 'role', title: " Category"
                    },
                    {
                        data: 'email',name: 'email', title: "Email"
                    },
                    {
                        data: 'phone',name: 'phone', title: "Phone Number"
                    },
                ]
            });

        });
    </script>
@endsection
