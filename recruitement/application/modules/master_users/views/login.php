
<?php include('includes/header.php'); ?>

    <!-- Main content-->
    <section class="content">
        <!-- <div class="back-link">
            <a href="index-2.html" class="btn btn-accent">Back to Dashboard</a>
        </div> -->
        <!-- Set Flash message -->
            <?php if($this->session->flashdata('user_registration_failed')):?>
                <div class="alert alert-danger alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('user_registration_failed'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('username_failed')):?>
                <div class="alert alert-danger alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('username_failed'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('login_failed')):?>
                <div class="alert alert-danger alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('login_failed'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('no_login')):?>
                <div class="alert alert-danger alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('no_login'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('drop_content')):?>
                <div class="alert alert-danger alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('drop_content'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('user_registered')):?>
                <div class="alert alert-success alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('user_registered'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('logins_changed')):?>
                <div class="alert alert-success alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('logins_changed'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>
            <!-- Set Flash message -->
            <?php if($this->session->flashdata('credantials_match')):?>
                <div class="alert alert-success alert-dismissable fade show p-3">
                    <div class="row">
                        <div class="col-lg-1">
                            <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                        </div>
                        <div class="col-lg-11">
                            <center>
                                <p class="mb-0"><?php echo $this->session->flashdata('credantials_match'); ?></p>
                            </center>
                        </div>
                    </div>
                </div>
            <?php endif ;?>

        <div class="container-center animated slideInDown">


            <div class="view-header">
                <div class="header-icon">
                    <i class="pe page-header-icon pe-7s-unlock"></i>
                </div>
                <div class="header-title">
                    <h3><?= $title; ?></h3>
                    <small>
                        Please enter your credentials to login.
                    </small>
                </div>
            </div>

            <div class="panel panel-filled">
                <div class="panel-body">
                    <form method="post" action="<?php echo base_url();?>master_users/login" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="col-form-label" for="username">Username</label>
                            <input type="text" placeholder="example@gmail.com" title="Please enter you username" required="" value="" name="username" id="username" class="form-control" required>
                            <span class="form-text small">Your unique username to app</span>
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="login_password" placeholder="Password">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-primary" onclick="showPassword();" type="button"><i id="eyeIconLogin" class="fa fa-eye-slash"></i></button>
                                </div>
                            </div>
                            <span class="form-text small">Your strong password</span>
                        </div>
                        <div>
                            <button class="btn btn-accent btn-block">Login</button>
                            <a href="<?php echo base_url(); ?>master_users/forgot_password" class="btn btn-link">Forgot password ?</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>
    <!-- End main content-->


    <script>
        var login_password = document.querySelector('#login_password');
        var eyeIconLogin = document.querySelector('#eyeIconLogin');

        function showPassword() {
            if (eyeIconLogin.classList.contains('fa-eye-slash')) {
                login_password.type = 'text';
                eyeIconLogin.classList.remove('fa-eye-slash');
                eyeIconLogin.classList.add('fa-eye');
            } else {
                login_password.type = 'password';
                eyeIconLogin.classList.remove('fa-eye');
                eyeIconLogin.classList.add('fa-eye-slash');
            }
        }
    </script>

<?php include('includes/footer.php'); ?>
