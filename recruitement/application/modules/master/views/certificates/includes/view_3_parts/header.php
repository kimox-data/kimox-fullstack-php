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
<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="crossorigin"/>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&amp;family=Roboto:wght@300;400;500;700&amp;display=swap"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&amp;family=Roboto:wght@300;400;500;700&amp;display=swap" media="print" onload="this.media='all'"/>
    <noscript>
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&amp;family=Roboto:wght@300;400;500;700&amp;display=swap"/>
    </noscript>
    <link rel="icon" href="<?php echo base_url(); ?>master_assets/assets/certificate_assets/dist/img/cv.png" type="image/x-icon">
    <link href="<?php echo base_url(); ?>master_assets/assets/certificate_view_3/css/font-awesome/css/all.min.css?ver=1.2.0" rel="stylesheet">
    <link href="<?php echo base_url(); ?>master_assets/assets/certificate_view_3/css/bootstrap.min.css?ver=1.2.0" rel="stylesheet">
    <link href="<?php echo base_url(); ?>master_assets/assets/certificate_view_3/css/aos.css?ver=1.2.0" rel="stylesheet">
    <link href="<?php echo base_url(); ?>master_assets/assets/certificate_view_3/css/main.css?ver=1.2.0" rel="stylesheet">
    <noscript>
      <style type="text/css">
        [data-aos] {
            opacity: 1 !important;
            transform: translate(0) scale(1) !important;
        }
      </style>
    </noscript>
  </head>
  <body id="top">
    <header class="d-print-none">
      <div class="container text-center text-lg-left">
        <div class="py-3 clearfix">
          <!-- <h1 class="site-title mb-0">Joyce Harrison</h1>
          <div class="site-nav">
            <nav role="navigation">
              <ul class="nav justify-content-center">
                <li class="nav-item"><a class="nav-link" href="https://twitter.com/templateflip" title="Twitter"><i class="fab fa-twitter"></i><span class="menu-title sr-only">Twitter</span></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="https://www.facebook.com/templateflip" title="Facebook"><i class="fab fa-facebook"></i><span class="menu-title sr-only">Facebook</span></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="https://www.instagram.com/templateflip" title="Instagram"><i class="fab fa-instagram"></i><span class="menu-title sr-only">Instagram</span></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="https://github.com/templateflip" title="Github"><i class="fab fa-github"></i><span class="menu-title sr-only">Github</span></a>
                </li>
              </ul>
            </nav>
          </div> -->
        </div>
      </div>
    </header>