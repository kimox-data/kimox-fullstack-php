
<?php include('includes/header.php'); ?>

<?php echo "Access Forbidden";?>
    <!-- Main content-->
    <!-- <section class="content">

        <div class="container-center lg animated slideInDown">


            <div class="view-header">
                <div class="header-icon">
                    <i class="pe page-header-icon pe-7s-add-user"></i>
                </div>
                <div class="header-title">
                    <h3><?= $title; ?></h3>
                    <small>
                        Please enter your data to register.
                    </small>
                </div>
            </div>

            <div class="panel panel-filled">
                <div class="panel-body">
                    <p>

                    </p>
                    <form method="post" action="<?php echo base_url();?>users/register" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-lg-12">
                                    <input type="file" name="userfile" id="registerStaff" style="display: none;">
                                        <div class="col-lg-12 rounded">
                                            <center>
                                            <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                            <img id="staffBlah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/avt.png" width="200px" onclick="$('#registerStaff').click()">
                                            </center>
                                        </div>
                                    </div>
                                </div>
                        <div class="row">
                            <div class="form-group col-lg-12">
                                <label>Full Name</label>
                                <input type="text" value="" id="full_name" class="form-control" name="full_name" required>
                                <span class="form-text small">Enter Your Full Name</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Username</label>
                                <input type="" value="" id="username" class="form-control" name="username" required>
                                <span class="form-text small">Your unique username</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Password</label>
                                <input type="password" value="" id="password" class="form-control" name="password" required>
                                <span class="form-text small">Your Strong password</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Repeat Password</label>
                                <input type="password" value="" id="confirm_password" class="form-control" name="confirm_password" required>
                                <span class="form-text small">Repeat your Strong pasword</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Assign Access</label>
                                <select class="select2_demo_1 form-control" style="width: 100%" name="user_access" required>
                                    <option selected disabled >Access / Position</option>
                                    <option value="1">Administrator</option> -->
                                    <!-- <option value="2">Staff member Second Admin</option>
                                    <option value="3">Staff member</option> -->
                                <!-- </select>
                            </div>
                            <div class="form-group col-lg-12">
                                <label>Security Key</label>
                                <input type="text" value="" id="security_key" class="form-control" name="security_key" required>
                                <span class="form-text small"> <strong class="text text-accent">Note:</strong> Security Key will help you reseting your Password once forgoten</span>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-accent">Register</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section> -->

    <script>
        registerStaff.onchange = evt => {
            const [file] = registerStaff.files;
                if(file){
                    staffBlah.src = URL.createObjectURL(file);
                }
        }
    </script>
    <!-- End main content-->

    <?php include('includes/footer.php'); ?>