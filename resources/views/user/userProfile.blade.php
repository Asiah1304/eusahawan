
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
                           <div class="form-group">
                              <div class="form-file">
                                    <input type="file" class="form-file-input" id="profilefile01">
                                    <label class="form-file-label" for="profilefile01" aria-describedby="inputGroupFileAddon02">
                              </div>
                           </div>                      
                        </aside>

                        <main class="col-md-8">
                           <div class="border rounded bg-white mb-3 login_content login_border_radius">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Update Basic Information</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                 <form action="/user-profile" method="POST" class="login_validator" id="login_validator">
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                             <label id="nameLabel" class="form-label font-weight-bold">
                                             Full Name
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="fullname" id="fullname" value="{{$user->fullName}}" placeholder="Full Name">
                                                <small class="form-text text-muted">Full Name same in the IC</small>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="js-form-message">
                                                <label id="nric" class="form-label font-weight-bold">
                                                NRIC
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control" name="nric" value="{{substr($user->nric,0,6)}}-{{substr($user->nric,6,2)}}-{{substr($user->nric,8,4)}} " aria-label="Enter your nric" disabled>
                                                </div>
                                             </div>
                              
                                          </div>
                                          
                                       <!-- End Input -->
                                       </div>
                                    
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-md-6 mb-3 mb-sm-6">
                                             <div class="js-form-message">
                                                <label id="nameLabel" class="form-label font-weight-bold">
                                                Category
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control" name="name" value="{{ucwords($user->role->name)}}" disabled data-error-class="u-has-error" data-success-class="u-has-success">
                                                </div>
                                             </div>
                                       </div>
                                       <!-- End Input -->
                                       
                                       <div class="col-sm-6 mb-2">
                                          <div class="js-form-message">
                                                <label id="nric" class="form-label font-weight-bold">
                                                Birth of Date
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control" name="bod" id="bod" value="{{substr($user->nric,2,2)}}/{{substr($user->nric,2,2)}}/{{substr($user->nric,0,2)}}" disabled>
                                                </div>
                                             </div>
                              
                                          </div>
                                          
                                       <!-- End Input -->
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="js-form-message">
                                                <label id="emailLabel" class="form-label font-weight-bold">
                                                Email address
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="email" class="form-control" name="email" value="{{$user->email}}" placeholder="Enter your email address" aria-label="Enter your email address" required="" aria-describedby="emailLabel" data-msg="Please enter a valid email address." data-error-class="u-has-error" data-success-class="u-has-success">
                                                </div>
                                             </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="js-form-message">
                                             <label id="organizationLabel" class="form-label font-weight-bold">
                                             Phone Number
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" type="tel" name="phone_number" value="" placeholder="Enter your phone number" aria-label="Enter your phone number" required="" aria-describedby="phoneLabel" data-msg="Please enter your phone number" data-error-class="u-has-error" data-success-class="u-has-success">
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-12 mb-2">
                                          <div class="js-form-message">
                                             <label id="address" class="form-label font-weight-bold">
                                             Address
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <textarea rows=5 class="form-control"  name="address" required data-error-class="u-has-error" data-success-class="u-has-success">
                                                </textarea>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                       <div class="js-form-message">
                                             <label id="locationLabel" class="form-label font-weight-bold">
                                             State
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <select class="form-control custom-select" required="" data-msg="Please select your races" data-error-class="u-has-error" data-success-class="u-has-success">
                                                      <option value="selangor" selected="">Selangor</option>
                                                      <option value="others">Other</option>
                                                   </select>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="js-form-message">
                                             <label id="locationLabel" class="form-label font-weight-bold">
                                             Region
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <select class="form-control custom-select" required="" data-msg="Please select your races" data-error-class="u-has-error" data-success-class="u-has-success">
                                                      <option value="selangor" selected="">Selangor</option>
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
                                          <div class="js-form-message">
                                             <label id="postcodeLabel" class="form-label font-weight-bold">
                                             Postcode
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="postcode" value="" placeholder="Enter your postcode location" aria-label="Enter your postcode location" required="" aria-describedby="postcodeLabel" data-msg="Enter your postcode location" data-error-class="u-has-error" data-success-class="u-has-success">
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-md-6 mb-3 mb-sm-6">
                                          <div class="js-form-message">
                                          <label id="nric" class="form-label font-weight-bold">
                                             Upload NRIC
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group input-group mb-3">
                                                <div class="form-file">
                                                   <input type="file" class="form-file-input" id="nricFile01">
                                                   <label class="form-file-label" for="nricFile01" aria-describedby="inputGroupFileAddon02">
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                    <!-- <input type="submit" style="display:none"  /> -->
                                 </form>
                              </div>
                           </div>
                           <div class="mb-3 text-right">
                              <button class="font-weight-bold btn btn-success rounded p-3" type="submit" form="login_validator">
                              &nbsp;&nbsp;&nbsp;&nbsp;  Submit &nbsp;&nbsp;&nbsp;&nbsp;

                              </button>
                           </div>
                        </main>
                     </div>
                  </div>
               </div>
      </div>
      </div>
@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/account-setting.js')}}"></script>


@endsection