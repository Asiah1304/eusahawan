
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
                        <aside class="col-md-3">
                           <div class="mb-3 border rounded bg-white profile-box text-center w-10">
                              <div class="p-3 d-flex align-items-center">
                                 <img src="{{ url('/assets/img/avatars/profile.png') }}" class="img-fluid rounded-circle" width="300" height="300">
                              </div>
                              
                           </div>                      
                        </aside>

                        <main class="col-md-8">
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
                           <div class="border rounded bg-white mb-3" id="profile">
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
                                             <input type="text" class="form-control" name="name" id="name" value="{{$user['fullName']}}" disabled>
                                             <small class="form-text text-muted">Full Name same in the IC</small>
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
                                             <input type="text" class="form-control nric" name="nric" id="nric" value="{{substr($user['nric'],0,6)}}-{{substr($user['nric'],6,2)}}-{{substr($user['nric'],8,4) }}"disabled>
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
                                                <input type="text" class="form-control" name="name" value="{{ucwords($user['role']['name'])}}" disabled data-error-class="u-has-error" data-success-class="u-has-success">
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
                                             <input type="text" class="form-control" name="dob" id="dob" value="{{$user['birthofdate']}}" disabled>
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
                                                <input type="email" class="form-control" name="email" id="email" value="{{$user['email']}}" disabled>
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
                                             <input type="text" class="form-control" type="tel" name="phoneNumber" id="phoneNumber" value="{{$user['phoneNumber']}}" disabled>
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
                                             <textarea rows=5 class="form-control"  name="address" value="{{$user['address'] ?? '' }}" disabled>
                                             </textarea>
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
                                             <select class="form-control custom-select" id="state" name="state" disabled>
                                                <option value=""></option>
                                                <option value="selangor">Selangor</option>
                                                <option value="others">Other</option>
                                             </select>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="region" class="form-label font-weight-bold">
                                          Region
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <select class="form-control custom-select" id="region" name="region" disabled>
                                                   <option value=""></option>
                                                   <option value="selangor">Selangor</option>
                                                   <option value="others">Other</option>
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
                                             <input type="text" class="form-control" name="postcode" id="postcode" value="{{$user['postcode']}}" disabled>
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
                                          TBD Add button download NRIC
                                          <div class="form-group input-group mb-3">
                                             <div class="form-file">
                                                <input type="file" class="form-file-input" id="uploadNRIC" name="uploadNRIC">
                                                <label class="form-file-label">
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                              </div>
                           </div>

                           <div class="border rounded bg-white mb-3" id="report">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user['role']['name'] ?? user}} activity reports.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                              </div>
                                
                            </div>

                            <div class="border rounded bg-white mb-3" id="penaziran">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Penaziran Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user['role']['name'] ?? user}} penaziran reports.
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
<script>
   function showData($selected) {
      console.log($selected);
      if($selected == 1){
         $("#profile").show();
         $("#report").hide();
         $("#penaziran").hide();
         $("#buttonProfile").addClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").removeClass("active");

      }
      else if($selected == 2){
         $("#profile").hide();
         $("#report").show();
         $("#penaziran").hide();
         $("#buttonProfile").removeClass("active");
         $("#buttonReport").addClass("active");
         $("#buttonPenaziran").removeClass("active");
      }else{
         $("#profile").hide();
         $("#report").hide();
         $("#penaziran").show();
         $("#buttonProfile").removeClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").addClass("active");
      }
   }
   $(function () {
         showData(1);
   }); 
</script>

@endsection