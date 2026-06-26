<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from demo.themewinter.com/html/newsone/ by HTTrack Website Copier/3.x [XR&CO'2017], Sun, 09 Feb 2025 23:45:28 GMT -->
<head>

	<!-- Basic Page Needs
	================================================== -->
	<meta charset="utf-8">

	<!-- Mobile Specific Metas
	================================================== -->
    <title>K-News</title>
    <meta name="description" content="I am Abdul Hakim Buyondo, a skilled and passionate freelancer specializing in front-end and back-end development. I craft pixel-perfect, minimal, and user-friendly interfaces with a strong focus on problem-solving.">
    <meta name="author" content="Abdul Hakim Buyondo">
    <meta name="keywords" content="Freelancer, Full-Stack Development, Front-end, Back-end, Pixel Perfect Design, Web Solutions, Abdul Hakim Buyondo, Problem Solver">

    <!-- Social Sharing Tags -->
    <meta property="og:title" content="Abdul Hakim Buyondo — Full-Stack Developer & Problem Solver">
    <meta property="og:description" content="Crafting user-friendly, pixel-perfect interfaces with strong problem-solving skills.">
    <meta property="og:url" content="https://hakim.samexsaffco.com">
    <?php // $image ?>
    <?php // if(isset($image)): ?>
      <!-- <meta property="og:image" content="<?php echo base_url();?>sss/blogs/images/news/<?php echo $image; ?>"> -->
    <?php // else: ?>
      <meta property="og:image" content="<?php echo base_url();?>sss/blogs/images/logos/news.png">
    <?php // endif; ?>

    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Abdul Hakim Buyondo — Full-Stack Developer">
    <meta name="twitter:description" content="I craft pixel-perfect, user-friendly solutions for complex problems in front-end and back-end development.">
    <meta name="twitter:image" content="https://hakim.samexsaffco.com/sss/img/about/about.png">

	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<!--Favicon-->
	<!-- <link rel="shortcut icon" href="<?php echo base_url();?>sss/blogs/images/favicon.html" type="image/x-icon">
	<link rel="icon" href="<?php echo base_url();?>sss/blogs/images/favicon.html" type="image/x-icon"> -->
   <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/icons/fav-kimo.png">
	
	<!-- CSS
	================================================== -->
	
	<!-- Bootstrap -->
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/bootstrap.min.css">
	<!-- FontAwesome -->
   <link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/font-awesome.min.css">
   <!-- Animate CSS -->
   <link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/animate.css">
	<!-- Owl Carousel -->
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/owl.carousel.min.css">
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/owl.theme.default.min.css">
	<!-- Colorbox -->
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/colorbox.css">
	<!-- Template styles-->
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/style.css">
	<!-- Responsive styles-->
	<link rel="stylesheet" href="<?php echo base_url();?>sss/blogs/css/responsive.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- HTML5 shim, for IE6-8 support of HTML5 elements. All other JS at the end of file. -->
    <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->

    <style>
        .ad-banner-wrapper {
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        /* .ad-banner {
            position: absolute;
            right: -100%; /* Initially hidden */
            opacity: 0;
            transition: transform 1s ease-in-out, opacity 1s ease-in-out;
        } */

        .ad-banner.active {
            transform: translateX(-100%);
            opacity: 1;
        }

        .ad-banner.fade-out {
            transform: translateX(-200%);
            opacity: 0;
        }

        @keyframes adAnimation {
            0%, 100% { opacity: 0; }
            10%, 90% { opacity: 1; }
        }

        #sidebar-ad {
            animation: adAnimation 15s infinite;
        }
    </style>

</head>
	
<body>

	<div class="body-inner">

   <div class="trending-bar d-md-block d-lg-block d-none">
      <div class="container">
         <div class="row">
            <div class="col-md-12">
               <h3 class="trending-title">POWERED BY</h3>
               <div id="trending-slide" class="owl-carousel owl-theme trending-slide">







                <?php foreach($top_ads as $ad): ?>
                <div class="item">
                    <div class="post-content">
                        <h2 class="post-title title-small">
                            <a href="<?php echo $ad->ad_url; ?>" target="_blank"><?php echo $ad->ad; ?></a>
                        </h2>
                    </div>
                </div>
                <?php endforeach; ?>






               </div><!-- Carousel end -->
            </div><!-- Col end -->
         </div><!--/ Row end -->
      </div><!--/ Container end -->
   </div><!--/ Trending end -->

	<div id="top-bar" class="top-bar">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-md-6">
               <span class="ts-date-top">
                  <i class="fa fa-calendar-check-o"> </i> <?php echo date("d-M-Y") ?>
               </span>
				</div><!--/ Top bar left end -->

				<div class="col-lg-4 col-md-6 ml-auto topbar-info">
               <!-- <div class="topbar-user-panel">
                  <span class="ts-login">
                        <a href="<?php echo base_url();?>sss/blogs/#"><i class="fa fa-lock"></i></a>
                  </span>
                  <span class="ts-register active">
                     <a href="<?php echo base_url();?>sss/blogs/#"><i class="fa fa-key"></i></a>
                  </span>
               </div> -->
               <div class="topbar-social">


                  <!-- <ul class="unstyled">
                     <li>
                        <a title="Facebook" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-facebook"></i></span>
                        </a>
                     </li>
                     <li>
                        <a title="Twitter" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-twitter"></i></span>
                        </a>
                     </li>
                     <li>
                        <a title="Google+" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-google-plus"></i></span>
                        </a>
                     </li>
                     <li>
                        <a title="Linkdin" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-pinterest"></i></span>
                        </a>
                     </li>
                     <li>
                        <a title="Rss" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-youtube"></i></span>
                        </a>
                     </li>
                     <li>
                        <a title="Skype" href="<?php echo base_url();?>sss/blogs/#">
                           <span class="social-icon"><i class="fa fa-linkedin"></i></span>
                        </a>
                     </li>
                  </ul> -->
                  
                  <!-- Ul end -->
               </div>
				</div><!--/ Top social col end -->
			</div><!--/ Content row end -->
		</div><!--/ Container end -->
	</div><!--/ Topbar end -->

	<!-- Header start -->
	<header id="header" class="header">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-12 text-md-center">
					<div class="logo">
						 <a href="<?php echo base_url();?>blogs">
							<img src="<?php echo base_url();?>sss/blogs/images/logos/news.png" alt="" width="250">
						 </a>
					</div>
				</div>
                <!-- logo col end -->

                <div class="col-lg-9 col-md-12 header-right">
                    <div class="ad-banner-wrapper">
                        <div class="ad-banner text text-right"  id="sidebar-ad">
                            <a href="https://ah.kimox.net" target="_blank">
                                <img src="<?php echo base_url();?>sss/blogs/ads/ah_ad.png" width="60%" class="img-fluid" alt="">
                            </a>
                        </div>
                    </div>
                </div>

                <?php
                
                // $xml = simplexml_load_file("http://feeds.bbci.co.uk/news/world/rss.xml");
                // foreach($xml->channel->item as $news) {
                //     echo "<h2>{$news->title}</h2>";
                //     echo "<p>{$news->description}</p>";
                // }
                
                ?>
			</div><!-- Row end -->
		</div><!-- Logo and banner area end -->
	</header><!--/ Header end -->

	<div class="main-nav clearfix dark-nav">
		<div class="container">
			<div class="row">
				<nav class="navbar navbar-expand-lg col">
					<div class="site-nav-inner float-left">
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="true" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
               </button>
               <!-- End of Navbar toggler -->

						<div id="navbarSupportedContent" class="collapse navbar-collapse navbar-responsive-collapse clearfix">
							<ul class="nav navbar-nav">
								<li class="nav-item dropdown active">
									<a href="<?php echo base_url();?>sss/blogs/#" class="nav-link" data-toggle="dropdown"> Pages <i class="fa fa-angle-down"></i></a>
									<ul class="dropdown-menu" role="menu">
										<li class="active"><a href="<?php echo base_url();?>">Home</a></li>
										<li><a href="<?php echo base_url();?>about">About</a></li>
										<li><a href="<?php echo base_url();?>services">Services</a></li>
										<li><a href="<?php echo base_url();?>projects">Projects</a></li>
										<li><a href="<?php echo base_url();?>blogs">News</a></li>
										<li><a href="<?php echo base_url();?>contact">Contact</a></li>
									</ul>
								</li>


								<!-- <li class="nav-item">
									<a  class="nav-link" href="<?php echo base_url();?>sss/blogs/category-style2.html">Technology</a>
								</li>

								<li class="nav-item">
									<a class="nav-link" href="<?php echo base_url();?>sss/blogs/category-style4.html">Travel</a>
								</li> -->


							</ul><!--/ Nav ul end -->
						</div><!--/ Collapse end -->

					</div><!-- Site Navbar inner end -->
				</nav><!--/ Navigation end -->

				<div class="nav-search">
					<span id="search"><i class="fa fa-search"></i></span>
				</div><!-- Search end -->
				
				<div class="search-block" style="display: none;">
					<input type="text" class="form-control" placeholder="Type what you want and enter">
					<span class="search-close">&times;</span>
				</div><!-- Site search end -->

			</div><!--/ Row end -->
		</div><!--/ Container end -->

	</div><!-- Menu wrapper end -->



    