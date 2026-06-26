

<?php
    include('includes/modals/book_appointment.php');
?>
<?php
    include('includes/modals/be_employer.php');
?>
<?php
    include('includes/modals/be_partner.php');
?>

<!-- FOOTER
        ================================================== -->
        <footer class="position-relative pt-6 pt-md-8 pt-lg-10 pt-xl-12 bg-dark">
            <div class="container z-index-9 position-relative">
                <div class="row mt-n5 pb-6 pb-md-8 pb-lg-10 pb-xl-12">
                    <div class="col-lg-6 mt-5">
                        <h2 class="text-white w-90 display-5 font-weight-800 mb-0 lh-1"><?php echo $settings['footer_title']; ?><hr></h2>
                        <div class="row">
                            <div class="col-md-12 my-shake">
                                <img src="<?php echo base_url();?>assets/img/logos/<?php echo $settings['primary_logo']; ?>" alt="" width="50%">
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-sm-6 mt-5">
                                <div class="sec-title pb-4">
                                    <h3 class="text-white"><?php echo $settings['footer_address_title']; ?></h3>
                                </div>
                                <address class="mb-0 display-29 display-md-28 display-xl-27"><?php echo $global_data['address_1']; ?></address>
                            </div>

                            <div class="col-sm-6 mt-5 text-sm-end">
                                <div class="sec-title pb-4">
                                    <h3 class="text-white"><?php echo $settings['footer_contacts_title']; ?>
                                </div>
                                <p class="email"><a href="mailto:<?php echo $global_data['email_1']; ?>" class="display-29 display-md-28 display-xl-27"><?php echo $global_data['email_1']; ?></a></p>
                                <p class="phone"><a href="tel:<?php echo $global_data['phone_1']; ?>" class="display-26 display-md-25 display-xl-24"><?php echo $global_data['phone_1']; ?></a></p>
                                <ul class="mb-0 d-inline-block list-unstyled">
                                <hr>
                                <!-- <li><a href="#!" class="butn-style1 fill primary md text-white" onclick="bookAppointmentBtn.click();"><span>Book Appointment</span></a></li> -->
                                <li><a href="<?php echo base_url();?>master" target="_blank" class="butn-style1 fill primary md text-white" onclick="bookAppointmentBtn.click();"><span>ENROLL WITH US</span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top border-color-light-white z-index-9 position-relative">
                <div class="container">
                    <div class="row align-items-center py-4">
                        <div class="col-md-7 col-lg-6 text-center text-md-start order-2 order-md-1">
                            <p class="d-inline-block text-white mb-0"> <!-- &copy; <span class="current-year"></span> --> Powered by <a href="mailto:info@kimox.net" class="text-primary text-white-hover">KimoX Developers</a></p>
                        </div>
                        <!-- <div class="col-md-5 col-lg-6 text-center text-md-end mb-3 mb-md-0 order-1 order-md-2">
                            <ul class="social-icon-style1 mb-0 d-inline-block list-unstyled">
                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-twitter"></i></a></li>
                                <li class="d-inline-block me-2"><a href="#!"><i class="fab fa-youtube"></i></a></li>
                                <li class="d-inline-block"><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
            </div>

        </footer>

    </div>

    <!-- BUY TEMPLATE
    ================================================== -->
    <div class="buy-theme alt-font d-none d-lg-inline-block bg-secondary"><a href="<?php echo $global_data['facebook_1']; ?>" target="_blank"><i class="fab fa-facebook"></i><span> Facebook &nbsp</span></a></div>
    <div class="all-demo alt-font d-none d-lg-inline-block bg-success"><a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $global_data['phone_1']); ?>&text= <?php echo $global_data['whatsapp_1_message']; ?>" target="_blank"><i class="fab fa-whatsapp"></i><span> Whatsapp US &nbsp</span></a></div>

    <!-- start scroll to top -->
    <a href="#!" class="scroll-to-top my-shake"><i class="fas fa-angle-up" aria-hidden="true"></i></a>
    <!-- end scroll to top -->

    <!-- all js include start -->

    <!-- jQuery -->
    <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>

    <!-- popper js -->
    <script src="<?php echo base_url();?>assets/js/popper.min.js"></script>

    <!-- bootstrap -->
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>

    <!-- core.min.js -->
    <script src="<?php echo base_url();?>assets/js/core.min.js"></script>

    <!-- search -->
    <script src="<?php echo base_url();?>assets/search/search.js"></script>

    <!-- custom scripts -->
    <!-- <script src="<?php echo base_url();?>assets/js/main.js"></script> -->
    <?php include('includes/main_js/main_js.php'); ?>

    <!-- form plugins js -->
    <script src="<?php echo base_url();?>assets/quform/js/plugins.js"></script>

    <!-- form scripts js -->
    <script src="<?php echo base_url();?>assets/quform/js/scripts.js"></script>
    <script src="<?php echo base_url();?>assets/js/custom_modals/custom.js"></script>

    <!-- all js include end -->
    
</body>


<!-- Mirrored from evobizhtml.websitelayout.net/ by HTTrack Website Copier/3.x [XR&CO'2017], Sat, 10 Feb 2024 23:10:21 GMT -->
</html>