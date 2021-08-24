
<!DOCTYPE html>
<html>
<head>
    <title>Login | BUIPA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="shortcut icon" href="img/logo1.ico"/>
    <!--Global styles -->
    <link type="text/css" rel="stylesheet" href="css/admire/components.css" />
    <link type="text/css" rel="stylesheet" href="css/admire/custom.css" />
    <!--End of Global styles -->
    <!--Plugin styles-->
    <link type="text/css" rel="stylesheet" href="vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css"/>
    <link type="text/css" rel="stylesheet" href="vendor/admire/wow/css/animate.css"/>
    <!--End of Plugin styles-->
    <link type="text/css" rel="stylesheet" href="css/admire/login.css"/>
</head>
<body>
<div class="preloader" style=" position: fixed;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  z-index: 100000;
  backface-visibility: hidden;
  background: #ffffff;">
    <div class="preloader_img" style="width: 200px;
  height: 200px;
  position: absolute;
  left: 48%;
  top: 48%;
  background-position: center;
z-index: 999999">
        <img src="img/loader.gif" style=" width: 40px;" alt="loading...">
    </div>
</div>
    <div class="container wow fadeInDown" data-wow-delay="0.5s" data-wow-duration="2s">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 login_top_bottom">
                <div class="row">
                    <div class="col-lg-5  col-md-8  col-sm-12 mx-auto">
                        <div class="login_logo login_border_radius1">
                            <h3 class="text-center">
                                <img src="img/logow2.png" alt="buipa logo" class="admire_logo"><span class="text-white"> BUIPA &nbsp;<br/>
                                    Log In</span>
                            </h3>
                        </div>
                        <div class="bg-white login_content login_border_radius">
                            <form action="index.html" id="login_validator" method="post" class="login_validator">
                                <div class="form-group">
                                    <label for="email" class="col-form-label">NRIC *</label>
                                    <div class="input-group input-group-prepend">
                                        <span class="input-group-text border-right-0 rounded-left input_email"><i
                                                class="fa fa-envelope text-primary"></i></span>
                                        <input type="text" class="form-control  form-control-md" id="nric" name="nric" placeholder="NRIC">
                                    </div>
                                </div>
                                <div class="form-group row">
                                <div class="col-sm-12">
                                    <label for="email" class="col-form-label">Email *</label>
                                    <div class="input-group input-group-prepend">
                                    <span class="input-group-text border-right-0 rounded-left">
                                        <i class="fa fa-envelope text-primary"></i>
                                    </span>
                                        <input type="text" placeholder="Email Address"  name="email" id="email" class="form-control"/>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label for="email" class="col-form-label">Category *</label>
                                    <div class="input-group input-group-prepend">
                                    <span class="input-group-text border-right-0 rounded-left">
                                        <i class="fa fa-envelope text-primary"></i>
                                    </span>
                                        <select class="form-control" id="signup_gender">
                                            <option value="1">Student</option>
                                            <option value="2">Entreprenuer</option>
                                            <option value="3">Teacher</option>
                                            <option value="4">Instructor</option>
                                            <option value="5">Secretariat</option>
                                        </select>
                                    </div>
                                </div>
                                    <div class="col-sm-12">
                                        <label for="password" class="col-form-label text-sm-right">Password *</label>
                                        <div class="input-group input-group-prepend">
                                        <span class="input-group-text border-right-0 rounded-left">
                                            <i class="fa fa-key text-primary"></i>
                                        </span>
                                            <input type="password" placeholder="Password"  id="password" name="password" class="form-control"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="confirmpassword" class="col-form-label">Confirm Password *</label>
                                        <div class="input-group input-group-prepend">
                                        <span class="input-group-text border-right-0 rounded-left">
                                            <i class="fa fa-key text-primary"></i>
                                        </span>
                                            <input type="password" placeholder="Confirm Password" name="confirmpassword" id="confirmpassword" class="form-control" />
                                        </div>
                                    </div>
                                </div>
                            
                        
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <input type="submit" value="Log In" class="btn btn-primary btn-block login_button">
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input form-control">
                                            <span class="custom-control-label"></span>
                                            <a class="custom-control-description">Keep me logged in</a>
                                        </label>
                                    </div>
                                    <div class="col-6 text-right forgot_pwd">
                                        <a href="forgot_password1.html" class="custom-control-description forgottxt_clr">Forgot password?</a>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Don't you have an Account? </label>
                                <a href='register1.html' class="text-primary"><b>Sign Up</b></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  

    <!-- global js -->
    <script type="text/javascript" src="js/admire/jquery.min.js"></script>
    <script type="text/javascript" src="js/admire/popper.min.js"></script>
    <script type="text/javascript" src="js/admire/bootstrap.min.js"></script>
    <!-- end of global js-->
    <!--Plugin js-->
    <script type="text/javascript" src="vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js"></script>
    <script type="text/javascript" src="vendor/admire/wow/js/wow.min.js"></script>
    <!--End of plugin js-->
    <script type="text/javascript" src="js/admire/login.js"></script>
</body>


</html>