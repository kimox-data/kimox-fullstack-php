<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->


<!-- Mirrored from authenticgoods.co/wrapbootstrap/themes/spacelab_v1.4/ by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 04 Feb 2025 10:26:27 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>KimoX - ADMIN</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo base_url();?>sss/dev/img/favicon.ico" type="image/x-icon">
    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/plugins/bootstrap/css/bootstrap.min.css">
    <!-- Font Icons -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/css/simple-line-icons.css">
    <!-- CSS Animate -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/css/animate.css">
    <!-- Switchery -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/plugins/switchery/switchery.min.css">
    <!-- Custom styles for this theme -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/css/main.css">
    <!-- Vector Map  -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/plugins/jvectormap/css/jquery-jvectormap-1.2.2.css">
    <!-- ToDos  -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/plugins/todo/css/todos.css">
    <!-- Morris  -->
    <link rel="stylesheet" href="<?php echo base_url();?>sss/dev/plugins/morris/css/morris.css">
    <!-- Fonts -->
    <link href='../../../../external.html?link=http://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,900,300italic,400italic,600italic,700italic,900italic' rel='stylesheet' type='text/css'>
    <link href='../../../../external.html?link=http://fonts.googleapis.com/css?family=Open+Sans:400,700' rel='stylesheet' type='text/css'>
    <!-- Feature detection -->
    <script src="<?php echo base_url();?>sss/dev/js/modernizr-2.6.2.min.js"></script>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="<?php echo base_url();?>sss/dev/js/html5shiv.js"></script>
    <script src="<?php echo base_url();?>sss/dev/js/respond.min.js"></script>
    <![endif]-->
    <!-- <script src="<?= base_url(); ?>sss/ckeditor/ckeditor.js"></script> -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <!-- <script src="https://cdn.ckeditor.com/4.25.1/standard/ckeditor.js"></script> -->
</head>

<?php

    // Log push user out if not logged in
    if(!$this->session->userdata('logged_in')){
        redirect('users/login');
    }

?>

<body class="off-canvas">
    <div id="container">
        <header id="header">
            <!--logo start-->
            <div class="brand">
                <a href="<?php echo base_url();?>" target="_blank" class="logo"><span>WEBSITE</span></a>
            </div>
            <!--logo end-->
            <div class="toggle-navigation toggle-left">
                <button type="button" class="btn btn-default" id="toggle-left" data-toggle="tooltip" data-placement="right" title="Toggle Navigation">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="user-nav">
                <ul>
                    <!-- <li class="dropdown messages">
                        <span class="badge badge-danager animated bounceIn" id="new-messages">5</span>
                        <button type="button" class="btn btn-default dropdown-toggle options" id="toggle-mail" data-toggle="dropdown">
                            <i class="fa fa-envelope"></i>
                        </button>
                        <ul class="dropdown-menu alert animated fadeInDown">
                            <li>
                                <h1>You have <strong>5</strong> new messages</h1>
                            </li>
                            <li>
                                <a href="#">
                                    <div class="profile-photo">
                                        <img src="<?php echo base_url();?>sss/dev/img/avatar.gif" alt="" class="img-circle">
                                    </div>
                                    <div class="message-info">
                                        <span class="sender">James Bagian</span>
                                        <span class="time">30 mins</span>
                                        <div class="message-content">Lorem ipsum dolor sit amet, elit rutrum felis sed erat augue fusce...</div>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <div class="profile-photo">
                                        <img src="<?php echo base_url();?>sss/dev/img/avatar1.gif" alt="" class="img-circle">
                                    </div>
                                    <div class="message-info">
                                        <span class="sender">Jeffrey Ashby</span>
                                        <span class="time">2 hour</span>
                                        <div class="message-content">hendrerit pellentesque, iure tincidunt, faucibus vitae dolor aliquam...</div>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <div class="profile-photo">
                                        <img src="<?php echo base_url();?>sss/dev/img/avatar2.gif" alt="" class="img-circle">
                                    </div>
                                    <div class="message-info">
                                        <span class="sender">John Douey</span>
                                        <span class="time">3 hours</span>
                                        <div class="message-content">Penatibus suspendisse sit pellentesque eu accumsan condimentum nec...</div>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <div class="profile-photo">
                                        <img src="<?php echo base_url();?>sss/dev/img/avatar3.gif" alt="" class="img-circle">
                                    </div>
                                    <div class="message-info">
                                        <span class="sender">Ellen Baker</span>
                                        <span class="time">7 hours</span>
                                        <div class="message-content">Sem dapibus in, orci bibendum faucibus tellus, justo arcu...</div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div class="profile-photo">
                                        <img src="<?php echo base_url();?>sss/dev/img/avatar4.gif" alt="" class="img-circle">
                                    </div>
                                    <div class="message-info">
                                        <span class="sender">Ivan Bella</span>
                                        <span class="time">6 hours</span>
                                        <div class="message-content">Curabitur metus faucibus sapien elit, ante molestie sapien...</div>
                                    </div>
                                </a>
                            </li>
                            <li><a href="#">Check all messages <i class="fa fa-angle-right"></i></a>
                            </li>
                        </ul>

                    </li> -->
                    <li class="profile-photo">
                        <img src="<?php echo base_url();?>sss/dev/img/avatar.png" alt="" class="img-circle">
                    </li>
                    <li class="dropdown settings">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                      HAKIM - Administrator <i class="fa fa-angle-down"></i>
                    </a>
                        <ul class="dropdown-menu animated fadeInDown">
                            <!-- <li>
                                <a href="#"><i class="fa fa-user"></i> Profile</a>
                            </li>
                            <li>
                                <a href="#"><i class="fa fa-calendar"></i> Calendar</a>
                            </li> -->
                            <li>
                                <a href="<?php echo base_url(); ?>auth/contact"><i class="fa fa-envelope"></i> Inbox <!-- <span class="badge badge-danager" id="user-inbox">5</span> --> </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>users/logout"><i class="fa fa-power-off"></i> Logout</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <div class="toggle-navigation toggle-right">
                            <a href="javascript:void(0)" class="btn btn-default" id="toggle-right">
                                <i class="fa fa-comment"></i>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </header>











        <!--sidebar left start-->
        <nav class="sidebar sidebar-left">
            <h5 class="sidebar-header">Navigation</h5>
            <ul class="nav nav-pills nav-stacked">
                <li class="active">
                    <a href="<?php echo base_url();?>auth" title="Dashboard">
                        <i class="icon-speedometer"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url();?>auth/contact" title="Contacts">
                        <i class="fa fa-headphones"></i> Contacts
                    </a>
                </li>
                <li class="nav-dropdown">
                    <a href="#" title="Tables">
                        <i class="fa fa-truck"></i> Services
                    </a>
                    <ul class="nav-sub">
                        <li><a href="<?php echo base_url();?>auth/services">Services list</a>
                        </li>
                        <li><a href="<?php echo base_url();?>auth/services/service_add">Add Service</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-dropdown">
                    <a href="#" title="Tables">
                        <i class="fa fa-gears"></i> Projects
                    </a>
                    <ul class="nav-sub">
                        <li><a href="<?php echo base_url();?>auth/projects">Projects list</a>
                        </li>
                        <li><a href="<?php echo base_url();?>auth/projects/project_add">Add Project</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-dropdown">
                    <a href="#" title="Tables">
                        <i class="fa fa-comments-o"></i> Blogs
                    </a>
                    <ul class="nav-sub">
                        <li><a href="<?php echo base_url();?>auth/blogs">Blogs list</a>
                        </li>
                        <li><a href="<?php echo base_url();?>auth/blogs/blog_add">Add Blog</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-dropdown">
                    <a href="#" title="Tables">
                        <i class="fa fa-users"></i> ChatBot
                    </a>
                    <ul class="nav-sub">
                        <li><a href="<?php echo base_url();?>auth/chatbot">ChatBot Data</a>
                        </li>
                        <li><a href="<?php echo base_url();?>auth/chatbot/chatbot_add">Add ChatBot</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="<?php echo base_url();?>auth/visitors" title="Contacts">
                        <i class="fa fa-user"></i> Website Visitors
                    </a>
                </li>





                <!-- <li class="nav-dropdown">
                    <a href="#" title="Tables">
                        <i class="fa fa-table"></i> Tables
                    </a>
                    <ul class="nav-sub">
                        <li><a href="tables-basic.html">Basic Tables</a>
                        </li>
                        <li><a href="tables-data.html">Data Tables</a>
                        </li>
                    </ul>
                </li> -->



            </ul>
        </nav>
        <!--sidebar left end-->
        <!--main content start-->
        <section class="main-content-wrapper">
            <section id="main-content">