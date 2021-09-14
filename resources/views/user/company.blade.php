
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>

@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        <div class="py-4">
            <div class="container">

                <form action="/company" method="POST" class="company_validator"  id="company_validator" enctype="multipart/form-data">
                    <div class="row">
                    <!-- Main Content -->
                    <div class="col-12">
                        <!-- <div class="row"> -->
                            <div class="border rounded bg-white col-md-auto">
                                <div class="box-title border-bottom p-3">
                                <h6 class="m-0">Company Profile</h6>
                                </div>
                                <div class="box-body p-3">
                                @csrf
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-12 mb-2">
                                        <div class="form-group">
                                            <label id="name" class="form-label font-weight-bold">
                                            Name
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="name" id="name" value="" placeholder="Company Name">            
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                    
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label id="nossm" class="form-label font-weight-bold">
                                            No SSM
                                            <span class="text-danger">*</span>
                                        </label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="nossm" value="" placeholder="202101XXXXXX">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                        <label id="established" class="form-label font-weight-bold">
                                        Established Date
                                        <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="established" id="established" value="" placeholder="01/01/2020">
                                        </div>
                                        </div>
                        
                                    </div>
                                    <!-- End Input -->
                                </div>

                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-12 mb-2">
                                        <div class="form-group">
                                            <label id="address" class="form-label font-weight-bold">
                                            Address
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                            <textarea class="form-control" rows=5  name="address" value="" required></textarea>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <!-- End Input -->
                                
                                </div>
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label id="lblstate" class="form-label font-weight-bold">
                                            State
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select class="form-control custom-select" id="state" name="state_id" required>
                                                    <option value=""></option>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state->_id }}" >{{ ucfirst($state->name)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label id="lblregion" class="form-label font-weight-bold">
                                            Region
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                            <select class="form-control custom-select" id="region" name="region_id" required>
                                                    <option></option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                            <label id="postcode" class="form-label font-weight-bold">
                                            Postcode
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                            <input type="text" class="form-control" name="postcode" id="postcode" value="" place>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                        <div class="form-group">
                                            <label id="lblsector" class="form-label font-weight-bold">
                                            Service Sector
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <select class="form-control custom-select" id="sector" name="sector_id" required>
                                                    <option value=""></option>
                                                    @foreach ($sectors as $sector)
                                                        <option value="{{ $sector->_id }}" >{{ ucfirst($sector->name)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Input -->
                                </div>
                                <div class="row">
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                            <div class="form-group">
                                            <label id="email" class="form-label font-weight-bold">
                                            Email Address
                                            <span class="text-danger">*</span>
                                            </label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="email" value="">
                                            </div>
                                            </div>
                                    </div>
                                    <!-- End Input -->
                                    
                                    <div class="col-sm-6 mb-2">
                                        <div class="form-group">
                                        <label id="phoneNumber" class="form-label font-weight-bold">
                                        Phone Number
                                        <span class="text-danger">*</span>
                                        </label>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="phoneNumber" id="phoneNumber" value="" >
                                        </div>
                                        </div>
                        
                                    </div>
                                    <!-- End Input -->
                                </div>
                                </div>
                            </div>                           
                        <!-- </div> -->
                        <div class="mb-3 mt-3 ml-3">
                            <button class="font-weight-bold btn btn-success rounded p-3 pull-right" form="company_validator" type="submit" value="Submit">
                            &nbsp;&nbsp;&nbsp;&nbsp;  Submit &nbsp;&nbsp;&nbsp;&nbsp;

                            </button>
                        </div>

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
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/company.js')}}"></script>

<script>
   
   $(document).ready(function() {
      get_region();

      $('#state').change(function(){
         get_region();
      }); 

      function get_region(){
         var state = $('#state').val();
            var $select = $('#region');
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

   });
</script>
@endsection