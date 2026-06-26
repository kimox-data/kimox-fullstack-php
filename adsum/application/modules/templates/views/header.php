<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from loan.websitelayout.net/ by HTTrack Website Copier/3.x [XR&CO'2017], Mon, 22 Jan 2024 09:50:49 GMT -->
<head>

    <!-- metas -->
    <meta charset="utf-8">
    <meta name="author" content="<?php echo $metas['author_name']; ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="keywords" content="<?php echo $metas['meta_keyword_1']; ?>, <?php echo $metas['meta_keyword_2']; ?>, <?php echo $metas['meta_keyword_3']; ?>">
    <meta name="description" content="<?php echo $metas['meta_description']; ?>">

    <!-- title  -->
    <title>ADSUM | CAPITAL</title>

    <!-- favicon -->
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/logos/favic.png">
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
    <link href="<?php echo base_url();?>assets/css/mine/custom.css" rel="stylesheet">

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

                <!-- start top search -->
                <!-- <div class="top-search bg-primary">
                    <div class="container">
                        <form class="search-form" action="../external.html?link=https://loan.websitelayout.net/search.html" method="GET" accept-charset="utf-8">
                            <div class="input-group">
                                <span class="input-group-addon cursor-pointer">
                                    <button class="search-form_submit fas fa-search text-white" type="submit"></button>
                                </span>
                                <input type="text" class="search-form_input form-control" name="s" autocomplete="off" placeholder="Type & hit enter...">
                                <span class="input-group-addon close-search mt-1"><i class="fas fa-times"></i></span>
                            </div>
                        </form>
                    </div>
                </div> -->
                <!-- end top search -->
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-12">
                            <div class="menu_area">
                                <nav class="navbar navbar-expand-lg navbar-light p-0">

                                    <div class="navbar-header navbar-header-custom">
                                        <!-- start logo -->
                                        <a href="<?php echo base_url();?>home" class="navbar-brand"><img id="logo" src="<?php echo base_url();?>assets/img/logos/adsum-logo-0.png" alt="logo"></a>
                                        <!-- end logo -->
                                    </div>

                                    <div class="navbar-toggler"></div>

                                    <!-- menu area -->
                                    <ul class="navbar-nav mx-auto" id="nav" style="display: none;">
                                        <li><a href="<?php echo base_url();?>">Home</a></li>
                                        <li><a href="<?php echo base_url();?>about">About Us</a></li>
                                        <li><a href="<?php echo base_url();?>services">Services</a>
                                            <ul>
                                                 <li><a href="<?php echo base_url();?>services">Services</a>
                                                <?php $number_of_services = array_slice($home_services, 0, 5); ?>
                                                <?php foreach($number_of_services as $data): ?>
                                                <li><a href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>"><?php echo $data->service_title; ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url();?>blogs">Blogs</a>
                                            <!-- <a href="#!">Blogs</a> -->
                                            <ul>
                                                <li><a href="<?php echo base_url();?>blogs">Blogs</a></li>
                                                <?php $number_of_blogs = array_slice($home_blogs, 0, 5); ?>
                                                <?php foreach($number_of_blogs as $data): ?>
                                                    <li><a href="<?php echo base_url();?>blogs/view/<?php echo $data->blog_id; ?>"><?php echo word_limiter($data->blog_title, 3); ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo base_url();?>faqs">Faqs</a></li>
                                        <li><a href="<?php echo base_url();?>contact">Contact Us</a></li>
                                    </ul>
                                    <!-- end menu area -->

                                    <!-- start attribute navigation -->
                                    <div class="attr-nav">
                                        <ul>
                                            <!-- <li class="search"><a href="<?php echo base_url();?>assets/#!"><i class="fas fa-search"></i></a></li> -->
                                            <li class="d-none d-lg-inline-block"><a href="#!" data-bs-toggle="modal" data-bs-target="#applyLoan" class="butn small" style="border-radius: 0px;">Apply Now</a></li>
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