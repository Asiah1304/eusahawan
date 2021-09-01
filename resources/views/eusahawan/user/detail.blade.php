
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
                        <form action="/test" method="GET" class="account_setting_validator"  id="account_setting_validator">

                           <div class="border rounded bg-white mb-3">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Update Basic Information</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                       @csrf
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
                           </form>

                           <div class="border rounded bg-white mb-3">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user['role']['name'] ?? user}} activity reports.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                              </div>
                                
                            </div>

                            <div class="border rounded bg-white mb-3">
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
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/account-setting.js')}}"></script>

@endsection