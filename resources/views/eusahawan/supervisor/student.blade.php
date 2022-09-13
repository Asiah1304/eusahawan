
@extends('layouts.template.base')
@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/plugins/ui/jqueryui.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>



{{-- <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/css/bootstrap.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/vendor/admire/datepicker/css/bootstrap-datepicker.min.css')}}"> --}}
{{-- <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/pickers/daterange/daterangepicker.css"> --}}






@endsection

@section('content')


<div class="container-fluid ">
    <div class="fade-in">
        @if (Auth::user()->role->name == "teacher")
        <div class="border rounded bg-white mb-3" id="profile">
            @if (Auth::user()->institution)
            <div class="box-title border-bottom p-3">
                <h6 class="m-0">{{strtoupper(Auth::user()->institution->name)}}</h6>
            </div>    
            @endif
            
            <div class="box-body p-3">
                <p class="text-center font-weight-bold">Add student</p>             
            <form id="register_valid_student" class="form form-horizontal form-bordered login_validator" action="/mye-usahawan/register/student" method="POST">
                    @csrf
            <div class="form-body">
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="nric">NRIC</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="nric" name="nric" placeholder="NRIC"  class = "form-control">
                        </div>
                    </div>
                </div>
                
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="name">Name</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="name" name="fullName" placeholder="Full Name"  class = "form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="grade">Grade</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <select class="form-control" id="grade_id" name="grade_id" >
                                <option value="" disabled selected>Select Grade</option>
                                @if(count($grades) > 0)
                                   @foreach ($grades as $grade)
                                      <option value="{{ $grade->_id }}" >{{ ucfirst($grade->name)}}</option>
                                   @endforeach
                                @endif
                       </select>
                        </div>
                    </div>
                </div>

                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="year">Year</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input class="form-control year" name="year"  type="number" id="year" value="{{ now()->year }}" min="1900" max="{{ now()->year }}">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="email">Email</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="email" name="email" placeholder="Email"  class = "form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="phoneNumber">Phone Number</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <input type="text" id="phoneNumber" name="phoneNumber" placeholder="Phone Number"  class = "form-control">
                        </div>
                    </div>
                </div>
                
                <div class="form-group row mx-auto">
                    <label class="col-sm-2 label-control" for="address">Address</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <textarea type="text" placeholder="Address" rows=5 class="form-control"  name="address" ></textarea>
                        </div>
                    </div>
                </div>

                

                    <div class="form-group row mx-auto">
                        <label class="col-sm-2 label-control" for="state1">State</label>
                        <div class="col-sm-4">
                            <div class="position-relative">
                                <select class="form-control" id="state1" name="state_id" required>
                                    <option value="" selected disabled>Select State</option>
                                    @foreach ($states as $state)
                                       <option value="{{ $state->_id }}">{{ ucfirst($state->name)}}</option>
                                    @endforeach
                                 </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mx-auto">
                        <label class="col-sm-2 label-control" for="email">District</label>
                        <div class="col-sm-4">
                            <div class="position-relative">
                                <select class="form-control" id="region1" name="region_id" required>
                                    <option value="" selected disabled ></option>
                                 </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mx-auto">
                        <label class="col-sm-2 label-control" for="postcode">Postcode</label>
                        <div class="col-sm-4">
                            <div class="position-relative">
                                <input type="text" placeholder="Postcode"  name="postcode" id="postcode" class = "form-control">
                            </div>
                        </div>
                    </div>
                
                   
                <div class="row form-group">
                    <div class="col-sm-10 mb-1">
                        <button class="btn mt-1 btn-info float-right" type="submit" value="Submit">
                            <i class="la la-filter"></i> Submit
                    </button>
                    </div>
                </div>
            </div>
        </form>     
            </div>
        </div>
        @endif
        <div class="row justify-content-center">
            <div class="card col-sm-10">
            <div class="card-header" >
            <div class="form-group row justify-content-center">
                <label for="year" class="col-form-label">Filter by Year</label>
                <div class="col-sm-4">
                    <input type="number" id="student_year_filter" class = "form-control" value="{{ now()->year }}" min="1900" max="{{ now()->year }}" maxlength="4">   
                </div>
            </div>
            </div>
            </div>
            </div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">List of Students</h5>
            </div>
            <div class="card-body">
                <div class="row">
                <div class="col s12" style="overflow: auto">
                    <table id="table2" class="table table-striped table-bordered dataTable no-footer"></table>
                </div>
                </div>  
            </div>
        </div>
        
        <div class="modal fade" id="update-profile" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">   
            <form  method="POST" class="modal_form"  id="modal_form" action="/upgrade" data-name="dfd">
                @csrf
                <div class="modal-content">
                
                    <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Upgrade/Downgrade Student</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email">Student Name</label>
                            <input type="text" name="fullName" class="form-control fullName" >
                        </div> 
                        <div class="form-group">
                            <label class="debug-url" data-error="wrong" data-success="right" for="defaultForm-email">Grade</label>
                            <input type="text" name="name" class="form-control name" >
                        </div> 
                        <div class="form-group">
                        <label  data-success="right" for="defaultForm-email">Year</label>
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
    </div>
</div>

@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/institution.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/app-assets/js/core/libraries/jquery-ui/jquery-ui.min.js')}}"></script>

<script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>


<script>
           $(".select2").select2({
            closeOnSelect: false
        });

        $(function() { 
    $("#datepicker1").datepicker({ dateFormat: 'yy' });
});
$(document).ready(function() {


    $('#update').on('show.bs.modal', function(e) {
                var name = $(e.relatedTarget).data('fullName');
                var year = $(e.relatedTarget).data('year');
                $('.name').val(name);
                $('.mentor_name').val(mentor_name);
                
                $(this).find('#modal_form').attr('action', $(e.relatedTarget).data('href'));
            });


    get_region();

            $('#state1').change(function(){
                get_region();
            }); 

            function get_region(){
                    var state = $('#state1').val();
                    var $select = $('#region1');
                    var option;
                    $select.empty();
                    $.get( "/get-region", { state_id : state} )
                       .done(function( data ) {
                          for (var index in data) {
                             $option = $("<option value='" + data[index]._id + "'>" + data[index].name + '</option>'); 
                             $select.append($option);
                            
                          }
                       });
            }
                
      var table1 = $('#table2').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('myeusahawan.institution.supervisor.list',['student']) }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'name', name: 'fullName', title: "FullName"},
                    {data: 'nric', name: 'nric', title: "Identity Number"},
                    {data: 'year', name: 'year', title: "Year"},
                    {data: 'grade', name: 'grade', title: "Grade"},
                    {data: 'state', name: 'state', title: "State"},
                    {data: 'region', name: 'region', title: "District"},
                    {data: 'action', name: 'action', title: " Action"},
                ]
                    });


                    var search = $("#student_year_filter").val();
                    $("#student_year_filter").on("keyup change", function(){
                        if (!isNaN(this.value) && this.value.length != 0) {
                            search = this.value
                            var table_1 = table1.column(3).search(search).draw();
                        }
                        else {
                            search = ""
                            var table_1 = table1.column(3).search(search).draw();
                        }
                     });
                     var table_11 = table1.column(3).search(search).draw();


   $('#register_valid_student').bootstrapValidator({
        fields: {
            email: {
                validators: {
                    notEmpty: {
                        message: 'The email address is required'
                    },
                    regexp: {
                        regexp: /^\S+@\S{1,}\.\S{1,}$/,
                        message: 'The input is not a valid email address'
                    }
                }
            },
            nric: {
                validators: {
                    notEmpty: {
                        message: 'The ic number is required'
                    },
                    regexp: {
                        regexp: /^\d{12}$/,
                        message: 'The input is not a valid ic number. Insert ic number without -'
                    }
                }
            },
            check: {
                validators: {
                    notEmpty: {
                        message: 'Check on the field'
                    }
                }
            },
            phoneNumber: {
                validators: {
                    notEmpty: {
                        message: 'The phone number is required'
                    },
                    regexp: {
                        regexp: /^\d{10,12}$/,
                        message: 'The input is not a valid phone number. Please put phone number without -'
                    }
                }
            },
            address: {
                validators: {
                    notEmpty: {
                        message: 'The addresss is required'
                    }
                }
            },
            year: {
                validators: {
                    notEmpty: {
                        message: 'The year is required'
                    }
                }
            },
            state_id: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one state'
                    }
                }
            },
            region_id: {
                validators: {
                    notEmpty: {
                        message: 'Please select at least one region'
                    }
                }
            },
            postcode: {
                validators: {
                    notEmpty: {
                        message: 'The postcode is required'
                    },
                    regexp: {
                        regexp: /^\d{5}$/,
                        message: 'The input is not a valid postcode'
                    }
                }
            },
        }
    });

    
   });





</script>

@endsection