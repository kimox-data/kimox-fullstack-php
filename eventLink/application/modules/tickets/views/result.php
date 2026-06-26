<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="theme-color" content="#333">
    <title> TICKET RESULT </title>
    <meta name="description" content="Material Style Theme">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/img/favicon-v=3.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/preload.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.light-blue-500.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/width-boxed.min.css" id="ms-boxed" disabled="">

    <!--[if lt IE 9]>
        <script src="<?php echo base_url(); ?>assets/js/html5shiv.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/respond.min.js"></script>
    <![endif]-->
</head>
<body>


<div class="bg-full-page bg-primary back-fixed">
    <div class="mw-500 absolute-center">
        <div class="card animated zoomInUp animation-delay-7 color-primary withripple">
            <div class="card-body">
                <div class="text-center color-dark">
                    <h1 class="color-<?= $color; ?> text-big"> <?= $title; ?> </h1>
                    <p class="lead lead-sm"> <?= $description; ?> </p>
                    <a href="<?php echo base_url();?>tickets/scanner" class="btn btn-<?= $color; ?> btn-raised"><i class="zmdi zmdi-home"></i> Scan Again </a>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="<?php echo base_url(); ?>assets/js/plugins.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/app.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/configurator.min.js"></script>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-90917746-2', 'auto');
  ga('send', 'pageview');

</script>

</body>
</html>



