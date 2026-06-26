


<!DOCTYPE html>
<html lang="en" class="no-js">


<!-- Mirrored from themesdesign.in/joobsy/index.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 14 Nov 2023 23:17:49 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Career HQ | Find Jobs, Freelance Gigs & Professional Technical Services</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="Themesdesign" />



    <!-- ==========================================================================
     CAREER HQ - PRODUCTION META TAGS
     ========================================================================== -->

    <!-- 1. Technical Framework Configurations -->
    <meta name="theme-color" content="#0f172a"> <!-- Sets background color for mobile browsers -->

    <!-- 2. Primary SEO Metadata -->
    
    <meta name="title" content="Career HQ | Find Jobs, Freelance Gigs & Professional Technical Services">
    <meta name="description" content="Discover top job opportunities, freelance technical gigs, and professional service providers on Career HQ. Connect with vetted experts in IT, Engineering, Construction, and more.">
    <meta name="keywords" content="Career HQ, jobs in uganda, freelance developers, tech gigs, electrical engineers, wall chasers, construction jobs, property management, kampala jobs">
    <meta name="author" content="Career HQ Tech Team">
    <meta name="robots" content="index, follow"> <!-- Tells Google to crawl and index the platform -->

    <!-- 3. Open Graph Metadata (Optimizes platform appearance on Facebook, WhatsApp & LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo base_url();?>"> <!-- Replace with your actual live URL -->
    <meta property="og:title" content="Career HQ | Connect with Jobs & Technical Experts">
    <meta property="og:description" content="Discover thousands of job opportunities and connect directly with employers, freelancers, and professionals on Career HQ. From IT, engineering, construction, healthcare, education, hospitality, finance, and remote work to skilled trades and entry-level positions, Career HQ helps job seekers and recruiters find the perfect match without middlemen.">
    <meta property="og:image" content="<?php echo base_url();?>assets/img/page/career2.png"> <!-- Must be an absolute URL link to a 1200x630px image -->
    <meta property="og:site_name" content="Career HQ">
    <meta property="og:locale" content="en_US">

    <!-- 4. Twitter Card Metadata (Optimizes appearance on X) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo base_url();?>">
    <meta name="twitter:title" content="Career HQ | Connect with Jobs & Technical Experts">
    <meta name="twitter:description" content="Discover thousands of job opportunities and connect directly with employers, freelancers, and professionals on Career HQ. From IT, engineering, construction, healthcare, education, hospitality, finance, and remote work to skilled trades and entry-level positions, Career HQ helps job seekers and recruiters find the perfect match without middlemen.">
    <meta name="twitter:image" content="<?php echo base_url();?>assets/img/page/career2.png">

    <!-- 5. Security & Mobile App Control -->
    <meta name="format-detection" content="telephone=no"> <!-- Stops mobile browsers from styling phone numbers automatically -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">






    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/page/fev.png">

    <!-- google font -->
    <link href="<?php echo base_url();?>assets/public/external.html?link=https://fonts.googleapis.com/css?family=Roboto:400,500,700|Rubik:400,500" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/public/css/bootstrap.min.css" type="text/css">

    <!--Material Icon -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/public/css/materialdesignicons.min.css" />

    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/public/css/fontawesome.css" />

    <!-- selectize css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/public/css/selectize.css" />

    <!--Slider-->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/public/css/owl.carousel.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/public/css/owl.theme.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/public/css/owl.transitions.css" />

    <!-- Custom  Css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/public/css/style.css" />

    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/public/css/nice-select.css" />

        <!-- Summernote CSS -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/summernote/summernote-bs4.css" />

</head>

<body>

    <!-- Navigation Bar-->
    <header id="topnav" class="defaultscroll scroll-active">
        <div class="tagline">
            <div class="container">
                <div class="float-left">
                    <div class="email">
                        <a href="tel:+256 788 015 374">
                            <i class="mdi mdi-phone-classic"></i> +256 788 015 374
                        </a>
                    </div>
                    <div class="email">
                        <a href="mailto:career@kimox.net">
                            <i class="mdi mdi-email"></i> career@kimox.net
                        </a>
                    </div>
                </div>
                <div class="float-right">
                    <?php if(!$this->session->userdata('logged_in')): ?>
                        <ul class="topbar-list list-unstyled d-flex" style="margin: 11px 0px;">
                            <li class="list-inline-item"><a href="javascript:void(0);" data-toggle="modal" data-target="#loginModal"><i class="mdi mdi-lock mr-2"></i>Login</a></li>
                            <li class="list-inline-item"><a href="javascript:void(0);" data-toggle="modal" data-target="#ModalCenter1"><i class="mdi mdi-lock mr-2"></i>Sign Up</a></li>
                        </ul>
                    <?php endif; ?>
                    <?php if($this->session->userdata('user_id')): ?>
                        <ul class="topbar-list list-unstyled d-flex" style="margin: 11px 0px;">
                            <li class="list-inline-item"><a href="<?php echo base_url();?>users/logout"><i class="mdi mdi-lock mr-2"></i>Logout</a></li>
                        </ul>
                    <?php endif; ?>
                    <?php if($this->session->userdata('company_id')): ?>
                        <ul class="topbar-list list-unstyled d-flex" style="margin: 11px 0px;">
                            <li class="list-inline-item"><a href="<?php echo base_url();?>users/company_logout"><i class="mdi mdi-lock mr-2"></i>Logout</a></li>
                        </ul>
                    <?php endif; ?>
                    <?php if($this->session->userdata('master_login')): ?>
                        <ul class="topbar-list list-unstyled d-flex" style="margin: 11px 0px;">
                            <li class="list-inline-item"><a href="<?php echo base_url();?>users/master_logout"><i class="mdi mdi-lock mr-2"></i>Logout Admin</a></li>
                        </ul>
                    <?php endif; ?>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="container">
            <!-- Logo container-->
            <div>
                <a href="<?php echo base_url();?>" class="logo">
                    <img src="<?php echo base_url();?>assets/img/page/career2.png" alt="" class="logo-light" height="28" />
                    <img src="<?php echo base_url();?>assets/img/page/career2.png" alt="" class="logo-dark" height="28" />
                </a>
            </div>
            <!-- End Logo container-->
            <div class="menu-extras">

                <div class="menu-item">
                    <!-- Mobile menu toggle-->
                    <a class="navbar-toggle">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                    <!-- End mobile menu toggle-->
                </div>
            </div>

            <div id="navigation">

                <!-- Navigation Menu-->
                <ul class="navigation-menu">
                    <?php if($this->session->userdata('master_login')):?>
                    <li class="has-submenu">
                        <a href="<?php echo base_url();?>admin/subscriptions_list">Subscriptions</a>
                    </li>
                    <li class="has-submenu">
                        <a href="#!">Pages</a>
                        <span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li><a href="<?php echo base_url();?>admin/jobs" class="nav-link"><i class="fa fa-briefcase"></i>Jobs</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <?php if(!$this->session->userdata('master_login')):?>
                    <li class="has-submenu">
                        <a href="<?php echo base_url();?>main">Welcome</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if($this->session->userdata('logged_in') && !$this->session->userdata('master_login')):?>
                    <li class="has-submenu">
                        <a href="<?php echo base_url();?>home">Home</a>
                    </li>
                    <?php endif; ?>

                    <?php if(!$this->session->userdata('master_login')):?>
                    <li class="has-submenu">
                        <a href="<?php echo base_url();?>jobs">Jobs</a>
                        <?php if($this->session->userdata('company_logged_in')): ?>
                        <span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li><a href="<?php echo base_url();?>jobs/post_job" class="nav-link"><i class="fa fa-briefcase"></i> Post A Job</a></li>
                        </ul>
                        <?php endif; ?>
                    </li>
                    <li class="has-submenu">
                        <a href="<?php echo base_url();?>about">About</a>
                    </li>
                    <?php endif; ?>
                    <!-- <li class="has-submenu">
                        <a href="<?php echo base_url(); ?>profile">Candidates</a>
                    </li> -->
                    <!-- <li class="has-submenu">
                        <a href="#">Employers</a>
                    </li> -->

                    <?php if(!$this->session->userdata('logged_in')): ?>
                        <li class="has-submenu">
                            <a href="#!">Account</a>
                            <span class="menu-arrow"></span>
                            <ul class="submenu">
                                <li>
                                    <a href="javascript:void(0);" class="nav-link" data-toggle="modal" data-target="#loginModal">Log in</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="nav-link" data-toggle="modal" data-target="#ModalCenter1">Register</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="nav-link" data-toggle="modal" data-target="#forgottenPassword">I Forgot My Password</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>subscriptions" class="nav-link">Pricing Plan</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if($this->session->userdata('user_id')): ?>
                        <li class="has-submenu">
                            <a href="#!">My Account</a>
                            <span class="menu-arrow"></span>
                            <ul class="submenu">
                                <li>
                                    <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id');?>"><i class="fa fa-user"></i>My Account</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>profile/edit_profile/<?php echo $this->session->userdata('user_id');?>"><i class="fa fa-edit"></i>Update My Profile</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>jobs/my_jobs/<?php echo $this->session->userdata('user_id');?>"><i class="fa fa-briefcase"></i>My Jobs</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>jobs/applications/<?php echo $this->session->userdata('user_id');?>"><i class="fa fa-briefcase"></i>My Job Applications</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>subscriptions"><i class="fas fa-money-bill"></i>Pricing Plan</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url();?>users/logout" class="nav-link"><i class="fa fa-lock"></i>Logout</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if($this->session->userdata('company_id')): ?>
                    <li class="has-submenu">
                        <a href="#!">My Company</a>
                        <span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li>
                                <a href="<?php echo base_url();?>companies/my_company/<?php echo $this->session->userdata('company_id');?>"><i class="mdi mdi-bank mr-2"></i></i>My Company Profile</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url();?>companies/edit_company/<?php echo $this->session->userdata('company_id');?>"><i class="fa fa-edit"></i>Edit Company Profile</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url();?>jobs/my_posted_jobs"><i class="fa fa-briefcase"></i>My Posted Jobs</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url();?>jobs/company_applications/<?php echo $this->session->userdata('company_id');?>"><i class="fa fa-briefcase"></i>Job Applications</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url();?>subscriptions"><i class="fas fa-money-bill"></i>Pricing Plan</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url();?>users/company_logout"><i class="fa fa-lock"></i>Logout</a>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    <!-- <a href="post-a-job.html" class="btn btn-custom btn-sm"><i class="mdi mdi-cloud-upload"></i> Post a Job</a> -->

                </ul>
                <!-- End navigation menu-->
            </div>
        </div>
    </header>
    <!-- End Navigation Bar-->

    <?php 
        $alerts = "includes/header_parts/alerts/alerts.php";
        include($alerts);
    ?>