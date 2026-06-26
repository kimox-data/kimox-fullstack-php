
<?php include('includes/header.php'); ?>
            
            <div class="row justify-content-center align-items-center d-flex vh-100">
               <div class="col-md-4 mx-auto">
                  <div class="osahan-login py-4">
                     <div class="text-center mb-4">
                        <a href="index.html"><img src="img/logo.svg" alt=""></a>
                        <h5 class="font-weight-bold mt-3"><?= $main_title; ?></h5>
                        <p class="text-muted"><?= $description; ?></p>
                     </div>
                     <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                     <form method="POST" action="<?php echo base_url();?>users/register">
                        <div class="form-row">
                           <div class="col">
                              <div class="form-group">
                                 <!-- <label class="mb-1">First name</label> -->
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-user position-absolute"></i>
                                    <input type="text" placeholder="First name" name="first_name" class="form-control" required>
                                 </div>
                              </div>
                           </div>
                           <div class="col">
                              <div class="form-group">
                                 <!-- <label class="mb-1">Last name</label> -->
                                 <div class="position-relative icon-form-control">
                                    <i class="feather-user position-absolute"></i>
                                    <input type="text" placeholder="Last name" name="last_name" class="form-control" required>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="form-group">
                           <!-- <label class="mb-1">Email</label> -->
                           <div class="position-relative icon-form-control">
                              <i class="feather-at-sign position-absolute"></i>
                              <input type="email" placeholder="Email" name="email" class="form-control" required>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col">
                              <div class="form-group">
                                 <!-- <label for="exampleFormControlSelect1">Gender</label> -->
                                 <select class="form-control" name="gender" id="exampleFormControlSelect1" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col">
                              <div class="form-group">
                                 <!-- <label for="exampleFormControlSelect1">Date of Birth</label> -->
                                 <input type="date" placeholder="Date of Birth" name="birth_date" class="form-control" required>
                              </div>
                           </div>
                        </div>
                        <div class="form-group">
                            <!-- <label class="mb-1">Password</label> -->
                            <div class="position-relative icon-form-control">
                                <i class="feather-lock position-absolute"></i>
                                <input type="password" placeholder="Password" class="form-control" name="password" id="passwordInput" required>
                                <i class="feather-eye position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="togglePassword(this)"></i>
                            </div>
                        </div>
                        <div class="form-group">
                           <!-- <label class="mb-1">Confirm Password</label> -->
                           <div class="position-relative icon-form-control">
                                <i class="feather-lock position-absolute"></i>
                                <input type="password" placeholder="Confirm Password" class="form-control" name="confirm_password" id="confirmPasswordInput" required>
                                <i class="feather-eye position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="toggleConfirmPassword(this)"></i>
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="mb-1">What do you see in the Image : <img class="ml-5" src="<?php echo base_url();?>assets/img/page/catch/<?php echo $get_catch['path']; ?>" width="110px" alt=""> </label>
                           <div class="position-relative icon-form-control">
                              <i class="feather-at-number position-absolute"></i>
                              <input type="hidden" name="catch" value="<?php echo $get_catch['name']; ?>">
                              <input type="text" placeholder="Type what you see in the Image" name="answer" class="form-control" required>
                           </div>
                        </div>
                        <button class="btn btn-outline-primary btn-block text-uppercase" type="submit"> Create User Account </button>


                        <!-- <div class="form-group">
                           <label class="mb-1">You agree to the Olink <a href="sign-up.html#">User Agreement</a>, <a href="sign-up.html#">Privacy Policy</a>, and <a  href="sign-up.html#">Cookie Policy</a>.</label>
                        </div> -->
                        <div class="py-3 d-flex align-item-center">
                           <span> Already have Account? <a class="font-weight-bold" href="<?php echo base_url();?>users/login">Login</a></span>
                           <a class="ml-auto" href="<?php echo base_url();?>users/forgot_password">Forgot password?</a>
                        </div>
                        <div class="text-center mt-3 border-bottom pb-3">
                           <!-- <p class="small text-muted">Or login with</p> -->
                           <div class="row">
                              <div class="col-6">
                                 <a href="<?php echo base_url();?>users/company_login" class="btn btn-sm btn-outline-instagram btn-block"> Company Login </a>
                              </div>
                              <div class="col-6">
                                 <a href="<?php echo base_url();?>users/company_register" class="btn btn-sm btn-outline-instagram btn-block"> Company Registration </a>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>



<script>
    function togglePassword(icon) {
        const input = document.getElementById('passwordInput');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('feather-eye');
            icon.classList.add('feather-eye-off');
        } else {
            input.type = "password";
            icon.classList.remove('feather-eye-off');
            icon.classList.add('feather-eye');
        }
    }
    function toggleConfirmPassword(icon) {
        const input = document.getElementById('confirmPasswordInput');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('feather-eye');
            icon.classList.add('feather-eye-off');
        } else {
            input.type = "password";
            icon.classList.remove('feather-eye-off');
            icon.classList.add('feather-eye');
        }
    }
</script>
         
        
<?php include('includes/footer.php'); ?>
        
        

