
<?php include('includes/header.php'); ?>

<!-- Main content-->
<section class="content">
    <!-- <div class="back-link">
        <a href="index-2.html" class="btn btn-accent">Back to Dashboard</a>
    </div> -->
        <?php if($this->session->flashdata('credantials_match')):?>
            <div class="alert alert-danger alert-dismissable fade show p-3">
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
        <!-- Set Flash message -->
        <?php if($this->session->flashdata('credantials_dont_match')):?>
            <div class="alert alert-danger alert-dismissable fade show p-3">
                <div class="row">
                    <div class="col-lg-1">
                        <button type="button" class="btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                    </div>
                    <div class="col-lg-11">
                        <center>
                            <p class="mb-0"><?php echo $this->session->flashdata('credantials_dont_match'); ?></p>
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
                    You are about to reset your password.
                </small>
            </div>
        </div>

        <div class="panel panel-filled">
            <div class="panel-body">
                <form method="post" action="<?php echo base_url();?>master_users/request_new_password" enctype="multipart/form-data">
                    <div class="form-group">
                        <div class="form-group">
                            <label class="col-form-label" for="password">Username</label>
                            <input type="text" placeholder="Username" name="username" class="form-control" required>
                            <span class="form-text small">Enter your Username</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="password">Security Key</label>
                        <input type="text" placeholder="Security Key" name="security_key" class="form-control" required>
                        <span class="form-text small">Enter your security key</span>
                    </div>
                    <div>
                        <button class="btn btn-accent btn-block">Request new Password</button>
                        <p>Go Back to <a href="<?php echo base_url(); ?>master_users/login" class="btn btn-link text-warning">Login</a></p>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
<!-- End main content-->

<?php include('includes/footer.php'); ?>
