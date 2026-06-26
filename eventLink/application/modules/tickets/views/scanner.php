<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="theme-color" content="#333">
    <title>TICKET SCANNER</title>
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
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>


<div class="bg-full-page bg-primary back-fixed">
    <div class="mw-500 absolute-center">
        <div class="card animated zoomInUp animation-delay-7 color-primary withripple">
            <div class="card-body">
                <div class="text-center color-dark">
                    <h1 class="color-danger text-big"> Scanner </h1>
                    <?php if(empty($qr_data)): ?>
                    <center><div id="reader" style="width:300px; height:300px;"></div></center>
                    <form id="scanResultForm" method="post" action="<?php echo base_url();?>tickets/submit">
                        <input type="hidden" name="qr_data" id="qr_data">
                    </form>
                    <button type="button" onclick="startScanner()" class="btn btn-danger btn-raised"> Scan Ticket </button>
                    <?php else: ?>
                        <p class="color-success">Ticket Scanned Successfully! Please review and approve the ticket below.</p><br>
                        <a href="<?= $qr_data; ?>" class="btn btn-success btn-raised"> Approve & Validate Ticket </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- Your scanner code -->
<script>
    let html5QrcodeScanner;

    function startScanner() {
        console.log('Scanner started'); // For debugging
        html5QrcodeScanner = new Html5Qrcode("reader");

        html5QrcodeScanner.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            qrCodeMessage => {
                document.getElementById('qr_data').value = qrCodeMessage;
                document.getElementById('scanResultForm').submit();
                html5QrcodeScanner.stop();
            },
            errorMessage => {
                // Optional
            }
        ).catch(err => {
            console.error("Camera start failed:", err);
        });
    }
</script>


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



