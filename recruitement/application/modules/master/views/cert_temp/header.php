<?php

        // Log push user out if not logged in
        if(!$this->session->userdata('master_logged_in')){
            redirect('master_users/login');
        }

        // Log push user out if not logged in
        if(!$this->session->userdata('user_access') == 1){
            redirect('master_users/login');
        }

?>


	<!-- Header CSS -->
    <?php
        $header_css = "header_parts/header_css.php";
        include($header_css);
    ?>
	<!-- Header CSS -->


  <!-- Loading Logo -->
    <?php
        $loading_logo = "header_parts/loading_logo.php";
        include($loading_logo);
    ?>
  <!-- Loading Logo -->


  <!-- Navbar -->
    <?php
        $navbar = "header_parts/navbar.php";
        include($navbar);
    ?>
  <!-- /.navbar -->


<!-- Left_side_bar -->
    <?php
        $left_side_bar = "header_parts/left_side_bar.php";
        include($left_side_bar);
    ?>
<!-- Left_side_bar -->


<!-- user_account_modal -->
    <?php
        $user_account_modal = "header_parts/header_modals/user_account_modal.php";
        include($user_account_modal);
    ?>
<!-- user_account_modal -->


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?= $title; ?></h1>
          </div>
          <!-- <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v2</li>
            </ol>
          </div> -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      	<div class="container-fluid">
          <!-- Set Flash message -->
              <?php if($this->session->flashdata('certificate_colors')):?>
                  <div class="alert alert-success alert-dismissable fade show p-3">
                      <div class="row">
                          <div class="col-lg-1">
                              <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                          </div>
                          <div class="col-lg-11">
                              <center>
                                  <p class="mb-0"><?php echo $this->session->flashdata('certificate_colors'); ?></p>
                              </center>
                          </div>
                      </div>
                  </div>
              <?php endif ;?>
              <!-- Set Flash message -->
              <?php if($this->session->flashdata('certificate_generated')):?>
                  <div class="alert alert-success alert-dismissable fade show p-3">
                      <div class="row">
                          <div class="col-lg-1">
                              <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
                          </div>
                          <div class="col-lg-11">
                              <center>
                                  <p class="mb-0"><?php echo $this->session->flashdata('certificate_generated'); ?></p>
                              </center>
                          </div>
                      </div>
                  </div>
              <?php endif ;?>