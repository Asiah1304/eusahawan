
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
@endsection

@section('content')


<div class="container-fluid">
            <div class="fade-in">
               <div class="py-4">
                  <div class="container">
                     <div class="row">
                        <!-- Main Content -->
                        <aside class="col-md-2">
                           <div class="mb-3 border rounded bg-white profile-box text-center w-10">
                              <div class="p-3 d-flex align-items-center">
                                 @if($user->get('profileImg'))
                                 <img src="{{asset('storage/'. $user->get('profileImg'))}}" id='profileimg' class="img-fluid rounded-circle" width="500" height="500">
                                 @else
                                 <img src="{{ url('/assets/img/avatars/profile.png') }}" class="img-fluid rounded-circle" width="500" height="500">

                                 @endif
                              </div>
                              
                           </div>                      
                        </aside>

                        <main class="col-md-10">
                           <div class="rounded btn-group btn-group-toggle bg-white" data-toggle="buttons">
                                 <button class="btn btn-ghost-primary" id="buttonProfile" onclick="showData(1)">
                                    Profile
                                 </button>
                                 <button class="btn btn-ghost-primary" id="buttonReport" onclick="showData(2)">
                                    Report
                                 </button>
                                 <button class="btn btn-ghost-primary" id="buttonPenaziran" onclick="showData(3)">
                                    Penaziran
                                 </button>
                              </div>
                           <div class="row">

                           <div class="border rounded bg-white col-sm-8" id="profile">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Update Basic Information</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="name" class="form-label font-weight-bold">
                                          Full Name
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="name" id="name" value="{{$user->get('fullName')}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="nric" class="form-label font-weight-bold">
                                          NRIC
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control nric" name="nric" id="nric" value="{{substr($user->get('nric'),0,6)}}-{{substr($user->get('nric'),6,2)}}-{{substr($user->get('nric'),8,4) }}"disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                                 <div class="row">
                                       <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                          <div class="form-group">
                                             <label id="nameLabel" class="form-label font-weight-bold">
                                             Category
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="name" value="{{$user->get('role')}}" disabled>
                                             </div>
                                          </div>
                                    </div>
                                    <!-- End Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="bod" class="form-label font-weight-bold">
                                          Date of Birth
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="dob" id="dob" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                             <label id="email" class="form-label font-weight-bold">
                                             Email address
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="email" class="form-control" name="email" id="email" value="{{$user->get('email')}}" disabled>
                                             </div>
                                          </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="phoneNumber" class="form-label font-weight-bold">
                                          Phone Number
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" type="tel" name="phoneNumber" id="phoneNumber" value="{{$user->get('phoneNumber')}}" disabled>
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
                                             <textarea rows=5 class="form-control"  name="address" value="" disabled>{{$user->get('address')}}</textarea>
                                          </div>
                                       </div>
                                       
                                    </div>
                                    <!-- End Input -->
                                 
                                 </div>
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="state" class="form-label font-weight-bold">
                                          State
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <select class="form-control custom-select" id="state" name="state_id" disabled>
                                                @foreach ($states as $state)
                                                   <option value="{{ $state->_id }}" {{($state->_id == $user->get('state_id') ? 'selected' :'' )}}>{{ ucfirst($state->name)}}</option>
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
                                             <select class="form-control custom-select" id="region" name="region_id" disabled>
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
                                             <input type="text" class="form-control" name="postcode" id="postcode" value="{{$user->get('postcode')}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                       <div class="form-group">
                                       <label id="uploadNRIC" class="form-label font-weight-bold">
                                          NRIC Document
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group input-group mb-3">
                                             <a href="/download/{{$nric_file->get('path')}}">{{$nric_file->get('name')}}</a>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                              </div>
                              
                           </div>
                           <div class=" rounded  col-sm-4" id="education">
                              <div class="border rounded bg-white mb-3 mt-0">
                                 <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Education</h6>
                                 </div>
                                 <div class="box-body p-3">
                                   
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Institution Name
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="institution" id="institution" value="" disabled >
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="border rounded bg-white mb-3">
                                 <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Experience</h6>
                                 </div>
                                 <div class="box-body p-3">
                                 <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Highest Education Level
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="eduLevel" id="eduLevel" value="{{$user->get('eduLevel')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Occupation
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="occupation" id="occupation" value="" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Postion
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="position" id="position" value="{{$user->get('position')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Expertise
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="expertise" id="expertise" value="{{$user->get('expertise')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Start Year
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="start_year" id="start_year" value="{{$user->get('start_year')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          End Year
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="end_year" id="end_year" value="{{$user->get('end_year')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                   
                                 </div>
                              </div>
                          
                           </div>
                           </div>

                           <div class="border rounded bg-white" id="report">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user->get('role')}} activity reports.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                              </div>
                                
                            </div>

                            <div class="border rounded bg-white" id="penaziran">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Penaziran Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user->get('role')}} penaziran reports.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                              </div>
                            </div>
                        </main>
                     </div>
                  </div>
               </div>
      </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>

<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/account-setting.js')}}"></script>
<script>
   function showData($selected) {
      if($selected == 1){
         $("#profile").show();
         $("#education").show();
         $("#report").hide();
         $("#penaziran").hide();
         $("#buttonProfile").addClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").removeClass("active");

      }
      else if($selected == 2){
         $("#profile").hide();
         $("#education").hide();
         $("#report").show();
         $("#penaziran").hide();
         $("#buttonProfile").removeClass("active");
         $("#buttonReport").addClass("active");
         $("#buttonPenaziran").removeClass("active");
      }else{
         $("#profile").hide();
         $("#education").hide();
         $("#report").hide();
         $("#penaziran").show();
         $("#buttonProfile").removeClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").addClass("active");
      }
   }

   $(document).ready(function() {
      get_region();
      showData(1);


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
                     if(data[index]._id == '{{$user->get("region_id")}}')
                     $('option[value='+data[index]._id+']').attr('selected','selected');
                  }
               });
      }
   });
</script>

@endsection