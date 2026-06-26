<!DOCTYPE html>
<html lang="en">


<head>
    <!-- metas -->
    <meta charset="utf-8" />
    <meta name="author" content="Chitrakoot Web" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="keywords" content="Business Consulting HTML Template" />
    <meta name="description" content="Evobiz - Business Consulting HTML Template" />

    <!-- title  -->
    <title>Robinson | Recruitment | Solutions</title>

    <!-- favicon -->
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/logos/favicon-robin.png">
    <link rel="apple-touch-icon" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="72x72" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-114x114.png">

    <!-- plugins -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/plugins.css">

    <!-- search css -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/search/search.css">

    <!-- quform css -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/quform/css/base.css">

    <!-- theme core css -->
    <link href="<?php echo base_url();?>assets/css/styles.css" rel="stylesheet">
    <!-- my custom css -->
    <link href="<?php echo base_url();?>assets/css/my_custom_css.css" rel="stylesheet">

    <style>
/* Modal CSS */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
  background-color: #fefefe;
  margin: 15% auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
  max-width: 600px;
}

.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}

.modal-buttons {
  text-align: right;
}


    </style>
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
        <header class="header-style1 menu_area-light">

            <div class="navbar-default border-bottom border-color-light-white">

                <!-- start top search -->
                <div class="top-search bg-dark">
                    <div class="container-fluid px-lg-1-6 px-xl-2-5 px-xxl-2-9">
                        <form class="search-form" action="../external.html?link=https://evobizhtml.websitelayout.net/search.html" method="GET" accept-charset="utf-8">
                            <div class="input-group">
                                <span class="input-group-addon cursor-pointer">
                                    <button class="search-form_submit fas fa-search text-white" type="submit"></button>
                                </span>
                                <input type="text" class="search-form_input form-control" name="s" autocomplete="off" placeholder="Type & hit enter...">
                                <span class="input-group-addon close-search mt-1"><i class="fas fa-times"></i></span>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- end top search -->

                <div class="container-fluid px-lg-1-6 px-xl-2-5 px-xxl-2-9">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-12">
                            <div class="menu_area alt-font">
                                <nav class="navbar navbar-expand-lg navbar-light p-0">
                                    <div class="navbar-header navbar-header-custom">
                                        <!-- start logo -->
                                        <a href="<?php echo base_url();?>" class="navbar-brand"><img id="logo" src="<?php echo base_url();?>assets/img/logos/robin-logo-0.png" alt="logo"></a>
                                        <!-- end logo -->
                                    </div>

                                    <div class="navbar-toggler bg-secondary"></div>
                                    
                                    <!-- start menu area -->
                                    <ul class="navbar-nav ms-auto" id="nav" style="display: none;">
                                        <li><a href="<?php echo base_url();?>home">Home</a></li>
                                        <li>
                                            <a href="#!">Pages</a>
                                            <ul>
                                                <li><a href="<?php echo base_url();?>about">About Us</a></li>
                                                <li><a href="<?php echo base_url();?>about/how_we_work">How We Work</a></li>
                                                <li><a href="<?php echo base_url();?>attributes">Our Ten Attributes</a></li>
                                                <li><a href="<?php echo base_url();?>services">Our Services</a></li>
                                                <!-- <li><a href="<?php echo base_url();?>team">Our Team</a></li> -->
                                            </ul>
                                        </li>
                                        <li><a href="#!">Job Seeker</a>
                                            <ul>
                                                <li><a href="<?php echo base_url();?>process">Our Process</a></li>
                                                <li><a href="<?php echo base_url();?>jobs">Jobs</a></li>
                                                <li><a href="<?php echo base_url();?>requirements_and_benefits">Requirements & Benefits</a></li>
                                                <li><a href="<?php echo base_url();?>places">Places</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#!">Partners</a>
                                            <ul>
                                                <!-- <li><a href="#!">Employers</a>
                                                    <ul>
                                                        <li><a href="<?php echo base_url();?>employers">Meet Employers</a></li>
                                                        <li><a href="#!" id="beEmployer">Be One Of Employers</a></li>
                                                    </ul>
                                                </li> -->
                                                <!-- <li><a href="#!">Partners</a>
                                                    <ul>
                                                        <li><a href="<?php echo base_url();?>partners">Meet Our Partners</a></li>
                                                        <li><a href="#!" id="bePartner">Be One Of Our Partners</a></li>
                                                    </ul>
                                                </li> -->
                                                <li><a href="<?php echo base_url();?>partners">Meet Our Partners</a></li>
                                                <li><a href="<?php echo base_url();?>partners/become_partner">Become Our Partner</a></li>

                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url();?>team">Our Team</a>
                                            <!-- <ul>
                                                <li><a href="<?php echo base_url();?>gallery">Gallery</a></li>
                                            </ul> -->
                                        </li>
                                        <li><a href="<?php echo base_url();?>contact">Contact</a></li>
                                        <!-- <li><a class="butn-style1 fill secondary md text-white" href="#!" id="bookAppointmentBtn">Contact</a></li> -->
                                    </ul>
                                    <!-- end menu area -->

                                    <!-- start attribute navigation -->
                                    <!-- <div class="attr-nav align-items-xl-center ms-xl-auto main-font">
                                        <ul>
                                            <li class="d-none d-xl-inline-block"><a href="#!" class="butn-style1 fill secondary md text-white" id="bookAppointmentBtn"><span>Book Appointment</span></a></li>
                                        </ul>
                                    </div> -->
                                    <div class="attr-nav align-items-xl-center ms-xl-auto main-font">
                                        <ul>
                                            <li class="d-none d-xl-inline-block"><a href="<?php echo base_url();?>master" target="_blank" class="butn-style1 fill secondary md text-white"><span>ENROLL WITH US</span></a></li>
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
