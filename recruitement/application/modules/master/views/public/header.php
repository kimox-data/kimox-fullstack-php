<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from loan.websitelayout.net/ by HTTrack Website Copier/3.x [XR&CO'2017], Mon, 22 Jan 2024 09:50:49 GMT -->
<head>

    <!-- metas -->
    <meta charset="utf-8">
    <meta name="author" content="KimoX">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="keywords" content="Banking and Loan Responsive Template">
    <meta name="description" content="Loan- Banking and Loan Responsive Template">

    <!-- title  -->
    <title>ENROLL WITH US</title>

    <!-- favicon -->
    <link rel="icon" href="<?php echo base_url(); ?>master_assets/assets/certificate_assets/dist/img/cv.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?php echo base_url();?>master_public/public/assets/img/logos/apple-touch-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="72x72" href="<?php echo base_url();?>master_public/public/assets/img/logos/apple-touch-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo base_url();?>master_public/public/assets/img/logos/apple-touch-icon-114x114.png">

    <!-- plugins -->
    <link rel="stylesheet" href="<?php echo base_url();?>master_public/public/assets/css/plugins.css">

    <!-- search css -->
    <link rel="stylesheet" href="<?php echo base_url();?>master_public/public/assets/search/search.css">

    <!-- quform css -->
    <link rel="stylesheet" href="<?php echo base_url();?>master_public/public/assets/quform/css/base.css">

    <!-- theme core css -->
    <link href="<?php echo base_url();?>master_public/public/assets/css/styles.css" rel="stylesheet">
    <link href="<?php echo base_url();?>master_public/public/assets/css/mine/custom.css" rel="stylesheet">

</head>

<body>

    <!-- PAGE LOADING
    ================================================== -->
    <div id="preloader"></div>

    <!-- MAIN WRAPPER
    ================================================== -->
    <div class="main-wrapper">

        <!-- HEADER
        ================================================== -->
        <header class="header-style1 border-bottom border-color-light-white menu_area-light">

            <div class="navbar-default">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-12">
                            <div class="menu_area">
                                <nav class="navbar navbar-expand-lg navbar-light p-0">

                                    <div class="navbar-header navbar-header-custom">
                                        <!-- start logo -->
                                        <a href="<?php echo base_url();?>" onclick="(history.back())" class="navbar-brand text-light">GO BACK</a>
                                        <a href="<?php echo base_url();?>master/dashboard" class="navbar-brand text-light"><img id="logo" src="<?php echo base_url();?>master_assets/assets/certificate_assets/dist/img/cv.png" style="border-radius: 50%;" alt="DASHBOARD"></a>
                                        <!-- end logo -->
                                    </div>
                                    <!--<ul class="navbar-nav mx-auto" id="nav" style="display: none;">-->
                                    <!--    <li><a href="#!" data-bs-toggle="modal" data-bs-target="#candidate"> ðŸ¦¾ ENROLL AS CANDIDATE</a></li>-->
                                    <!--    <li><a href="#!" data-bs-toggle="modal" data-bs-target="#company"> ðŸ’¼ ENROLL AS COMPANY</a></li>-->
                                    <!--</ul>-->

                                    <div class="navbar-toggler"></div>
                                    <div class="attr-nav">
                                        <ul>
                                            <li class="d-none d-lg-inline-block"><a href="#!" data-bs-toggle="modal" data-bs-target="#applyLoan" class="link primary" style="border-radius: 0px;"></a></li>
                                            <li class="d-none d-lg-inline-block"><a href="#!" data-bs-toggle="modal" data-bs-target="#applyLoan" class="link primary" style="border-radius: 0px;"></a></li>
                                        </ul>
                                    </div>
                                    <!-- end attribute navigation -->

                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </header>


        <section class="bg-img cover-background full-screen top-position1 p-0" data-overlay-dark="2" data-background="<?php echo base_url();?>master_public/public/assets/img/bg/case2.jpg">
            <div class="container d-flex flex-column">
                <div class="row align-items-center min-vh-100">
                    <div class="col-md-10 col-lg-12 col-xl-12 mt-5 mt-lg-0">
                        <!-- Set Flash message -->
                        <?php if($this->session->flashdata('wrong_answer')):?>
                            <div class="alert alert-danger alert-dismissible mb-0 text text-dander">
                                <strong>ERROR ! </strong> <?php echo $this->session->flashdata('wrong_answer'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif ;?>
                        <?php if($this->session->flashdata('wrong_answer')):?>
                            <div class="alert alert-success alert-dismissible mb-0 text text-dander">
                                <strong>SUCCESS ➹ </strong> <?php echo $this->session->flashdata('enrolled'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif ;?>
                        <h1 class="text-white display-16 display-sm-14 display-md-12 display-lg-12 display-xl-1 lh-1 mb-2-3 text-shadow text-center"><span class="fw-bolder"><?php echo "ENROLL WITH 'US'"; ?></h1>
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 mb-2 text-center">
                                    <button data-bs-toggle="modal" class="btn button button-primary btn-success" data-bs-target="#candidate">
                                        ENROLL AS CANDIDATE
                                    </button>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6 mb-2 text-center">
                                    <button data-bs-toggle="modal" class=" btn button button-primary btn-warning" data-bs-target="#company">
                                        ENROLL AS COMPANY
                                    </button>
                                </div>
                            </div>
                        <span class="display-28 letter-spacing-2 d-block mb-1-6 text-primary fw-bold"><?php //echo "SWIFT"; ?></span>
                    </div>
                </div>
            </div>
        </section>