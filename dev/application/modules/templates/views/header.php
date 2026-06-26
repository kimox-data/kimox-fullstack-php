<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from denthemes.com/themes/html/pixoraz/ by HTTrack Website Copier/3.x [XR&CO'2017], Sat, 10 Feb 2024 23:56:09 GMT -->
<head>

<!-- Browser Bar Icon -->
<link rel="shortcut icon" href="<?php echo base_url();?>assets/images/icons/fav-kimo.png">
<!-- <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"> -->

<!-- Meta -->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="KimoX provides professional web development, web applications, systems development, graphics design, CCTV installation, network cabling, and database management solutions. We deliver secure, scalable, and reliable digital services.">

<meta name="keywords" content="
web development,
web application development,
systems development,
PHP CodeIgniter Laravel,
graphics design services,
CCTV installation,
network cabling,
database management,
IT solutions,
software development,
KimoX
">
<!-- Site mete data -->
<meta property="og:type" content="website">
<meta property="og:title" content="KimoX | Smart Web & IT Solutions">
<meta property="og:description" content="Professional web development, systems development, CCTV installation, networking, and digital solutions tailored for your business.">
<meta property="og:url" content="<?php echo base_url(); ?>">
<meta property="og:image" content="<?php echo base_url(); ?>assets/images/about/kimox0.png">
<meta property="og:site_name" content="KimoX">

<!-- X Mete data -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="KimoX | Web & Digital Solutions">
<meta name="twitter:description" content="We build secure websites, web apps, IT systems, and digital solutions that help businesses grow.">
<meta name="twitter:image" content="<?php echo base_url(); ?>assets/images/about/kimox.png">

<!-- Theme mobile color -->
<meta name="theme-color" content="#0A66C2">
<meta name="msapplication-TileColor" content="#0A66C2">

<!-- Canonical link for SEO -->
<link rel="canonical" href="<?php echo base_url(); ?>">

<!-- Location and contact 'good for SEO' -->
<meta name="geo.region" content="UG-QA">
<meta name="geo.placename" content="Uganda / Qatar">
<meta name="contact" content="contact@kimox.net">

<!-- Title -->
<title>KimoX | Web Development, Systems & Digital Solutions</title>

<!-- START CSS -->
	<!-- Bootstrap -->
	<link href="<?php echo base_url();?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">

	<!-- Main custom CSS -->
	<link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">

	<!-- Magnific popup CSS -->
	<link href="<?php echo base_url();?>assets/css/magnific-popup.css" rel="stylesheet">

	<!-- Font awesome CSS -->
	<link href="<?php echo base_url();?>assets/font/materialdesignicons/css/materialdesignicons.min.css" rel="stylesheet">
	<link href="<?php echo base_url();?>assets/font/flaticon/flaticon.css" rel="stylesheet">

	<!-- Theme responsive CSS -->
	<link href="<?php echo base_url();?>assets/css/theme-responsive.css" rel="stylesheet">

	<!-- Animation CSS -->
	<link href="<?php echo base_url();?>assets/css/animate.min.css" rel="stylesheet">
	<link href="<?php echo base_url();?>assets/css/custom-animate.css" rel="stylesheet">

	<!-- Owl carousel CSS -->
	<link href="<?php echo base_url();?>assets/css/owl.carousel.css" rel="stylesheet">
	<link href="<?php echo base_url();?>assets/css/owl.transitions.css" rel="stylesheet">

	<!-- Slick carousel CSS -->
	<link href="<?php echo base_url();?>assets/css/slick.css" rel="stylesheet">
	<link href="<?php echo base_url();?>assets/css/custom-slick.css" rel="stylesheet">

	<!-- Colors -->
	<link id="colors-id" href="<?php echo base_url();?>assets/css/colors/default-color.css" rel="stylesheet">

	<!-- Google fonts -->
	<!-- <link href="../../../../external.html?link=https://fonts.googleapis.com/css?family=Roboto:400,400i,500,700,900" rel="stylesheet">
	<link href="../../../../external.html?link=https://fonts.googleapis.com/css?family=Poppins:400,400i,500,600,700,800,900" rel="stylesheet"> -->
<!-- END CSS -->

</head>

<body id="body-top">

	<!-- START LOADER -->
	<div id="loader">
		<div class="rotating-bg">
			<div><?php echo $home_data['home_sub_title']; ?></div>
		</div>
	</div>
	<!-- END LOADER -->

	<!-- START NAV MENU -->
	<div id="nav-menu">
		<div class="container">
			<div class="row">

				<div class="col-lg-12">
					<!-- Navbar -->
					<nav class="navbar navbar-expand-lg" id="mainNav">
						<a class="navbar-brand logo" href="<?php echo base_url();?>">
                            <span class="logo-text"><?php echo $home_data['developer_name']; ?></span>
							<span class="logo-icon mdi-bg mdi-bg-sm theme-bg-default"><?php echo $home_data['home_sub_title']; ?></span>
						</a>
						<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#headmainmenu" aria-controls="headmainmenu" aria-expanded="false" aria-label="Toggle navigation">
							<i class="mdi mdi-menu"></i> Menu
						</button>
						<div class="collapse navbar-collapse" id="headmainmenu">
							<ul class="navbar-nav ml-auto">

								<li class="nav-item">
									<a class="nav-link" href="<?php echo base_url();?>">Home</a>
								</li>
								<li class="nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
									<div class="dropdown-menu" data-animations="fadeInDown">
										<a class="dropdown-item" href="<?php echo base_url();?>about">About Us</a>
									</div>
								</li>
								<li class="nav-item dropdown">
									<a class="nav-link" href="<?php echo base_url();?>services" role="button">Services</a>
									<!-- <a class="nav-link dropdown-toggle" href="<?php echo base_url();?>services" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Services</a> -->
									<!-- <div class="dropdown-menu" data-animations="fadeInDown">
										<a class="dropdown-item" href="services.html">Services</a>
										<a class="dropdown-item" href="service-single.html">Service Single</a>
									</div> -->
								</li>
								<li class="nav-item dropdown">
									<a class="nav-link" href="<?php echo base_url();?>projects" role="button">Projects</a>
									<!-- <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Portfolio</a> -->
									<!-- <div class="dropdown-menu" data-animations="fadeInDown">
										<a class="dropdown-item" href="portfolio.html">Portfolio</a>
										<a class="dropdown-item" href="portfolio-single.html">Portfolio Single</a>
									</div> -->
								</li>
								<li class="nav-item dropdown">
									<a class="nav-link" href="<?php echo base_url();?>blogs" role="button">Blog</a>
									<!-- <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Blog</a> -->
									<!-- <div class="dropdown-menu" data-animations="fadeInDown">
										<a class="dropdown-item" href="blog-grid.html">Blog Grid</a>
										<a class="dropdown-item" href="blog-grid-side-bar.html">Blog Grid - Side Bar</a>
										<a class="dropdown-item" href="blog-single-side-bar.html">Blog Single - Side Bar</a>
									</div> -->
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo base_url();?>contact">Contact</a>
								</li>
								<li class="nav-item">
									<a class="nav-link btn theme-btn-default btn-icon easing-click" href="#!" type="button" data-toggle="modal" data-target="#quote"><span>Get A Quote</span></a>
								</li>
							</ul>
						</div>
					</nav>
				</div>

			</div>
		</div>
	</div>
	<!-- END NAV MENU -->