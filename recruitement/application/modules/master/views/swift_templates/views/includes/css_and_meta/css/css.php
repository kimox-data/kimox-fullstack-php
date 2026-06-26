<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900' rel='stylesheet' type='text/css'>
<link rel="icon" href="<?php echo base_url(); ?>master_assets/assets/certificate_assets/dist/img/cv.png" type="image/x-icon">
<!-- Page title -->
<title><?= $page_title; ?></title>

<!-- Vendor styles -->
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/vendor/fontawesome/css/font-awesome.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/vendor/animate.css/animate.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/vendor/bootstrap/css/bootstrap.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/vendor/datatables/datatables.min.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/vendor/summernote/dist/summernote-bs4.css"/>


<!-- App styles -->
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/styles/pe-icons/pe-icon-7-stroke.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/styles/pe-icons/helper.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/styles/stroke-icons/style.css"/>
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/styles/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/custom/css/custom.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/custom/css/about.css">
<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>master_assets/assets/custom/css/system_color.css"> -->

<?php include('system_color.php'); ?>

<script src="<?php echo base_url(); ?>master_assets/assets/custom/js/ckeditor/ckeditor.js"></script>
<!-- <script src="<?php echo base_url(); ?>master_assets/assets/custom/js/ckeditor4/ckeditor.js"></script> -->
<!-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> -->
<style>
    @media print{
        .hidden{
          display: none;
        }
        @page{
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            /* html, body{
                height: 100%; 
                width: 100%;
            } */
        }
        /* body{
            padding-top: 72px;
            padding-bottom: 72px;
        } */
    }
</style>