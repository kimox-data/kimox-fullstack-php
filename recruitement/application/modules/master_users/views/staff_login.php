
<?php include('includes/header.php'); ?>

<!-- Main content-->
<section class="content">
    <!-- <div class="back-link">
        <a href="index-2.html" class="btn btn-accent">Back to Dashboard</a>
    </div> -->
    
        <!-- Set Flash message -->
        <?php if($this->session->flashdata('staff_no_login')):?>
            <div class="alert alert-danger alert-dismissable fade show p-3">
                <div class="row">
                    <div class="col-lg-1">
                        <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                    </div>
                    <div class="col-lg-11">
                        <center>
                            <p class="mb-0"><?php echo $this->session->flashdata('staff_no_login'); ?></p>
                        </center>
                    </div>
                </div>
            </div>
        <?php endif ;?>
        <!-- Set Flash message -->
        <?php if($this->session->flashdata('staff_resigned')):?>
            <div class="alert alert-danger alert-dismissable fade show p-3">
                <div class="row">
                    <div class="col-lg-1">
                        <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                    </div>
                    <div class="col-lg-11">
                        <center>
                            <p class="mb-0"><?php echo $this->session->flashdata('staff_resigned'); ?></p>
                        </center>
                    </div>
                </div>
            </div>
        <?php endif ;?>
        <!-- Set Flash message -->
        <?php if($this->session->flashdata('staff_logout')):?>
            <div class="alert alert-success alert-dismissable fade show p-3">
                <div class="row">
                    <div class="col-lg-1">
                        <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                    </div>
                    <div class="col-lg-11">
                        <center>
                            <p class="mb-0"><?php echo $this->session->flashdata('staff_logout'); ?></p>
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
                <form method="post" action="<?php echo base_url();?>users/staff_login" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-form-label">Phone Number</label>
                        <input type="text" placeholder="Phone Number" value="" name="phone_number" id="phone_number" class="form-control" required>
                        <span class="form-text small">Your phone number</span>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="password">Staff ID</label>
                        <input type="password" title="Please enter your password" placeholder="******" value="" name="staff_id" id="staff_id" class="form-control" required>
                        <span class="form-text small">Your unique ID</span>
                    </div>
                    <div>
                        <button class="btn btn-accent">Login</button>
                        <a href="<?php echo base_url(); ?>users/login" class="btn btn-default">Admin Login</a>
                        <a href="<?php echo base_url(); ?>users/forgot_password" class="btn btn-link">Forgot password ?</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
<!-- End main content-->

<?php include('includes/footer.php'); ?>
