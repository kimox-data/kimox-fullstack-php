





        <!-- FOOTER
        ================================================== -->
        <footer class="footer1 bg-img cover-background" data-overlay-dark="8" data-background="img/bg/footer-bg.jpg">
            <div class="container">




                <!-- <div class="footer-top p-4 p-md-5 mb-6 rounded">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="mb-4 mb-xl-0">
                                <h2 class="text-white mb-0">Subscribe your email for newsletter</h2>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <form class="quform newsletter-form w-100" action="../external.html?link=https://loan.websitelayout.net/quform/newsletter-two.php" method="post" enctype="multipart/form-data" onclick="">

                                <div class="quform-elements">

                                    <div class="row">

                                        <div class="col-md-8">
                                            <div class="quform-element mb-md-0">
                                                <div class="quform-input">
                                                    <input class="form-control" id="email_address" type="text" name="email_address" placeholder="Subscribe with us" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="quform-submit-inner">
                                                <button class="butn m-0 d-block w-100" type="submit"><span>Subscribe</span></button>
                                            </div>
                                            <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                                        </div>

                                    </div>

                                </div>

                            </form>
                        </div>
                    </div>
                </div> -->
                




                <div class="row">
                    <div class="col-sm-6 col-lg-4 pe-md-5 mb-2-5 mb-lg-0">
                        <h3 class="text-white h4 mb-4">Address</h3>
                        <!-- <p class="mb-1-6 text-white">We provide loan, along with the group and business as well.</p> -->
                        <div class="media mb-3 align-items-center">
                            <div class="me-3">
                                <i class="far fa-envelope text-primary display-25"></i>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="text-white mb-0"><a href="mailto:<?php echo $contacts['email_1']; ?>" class="text-white mb-0"><?php echo $contacts['email_1']; ?></a></p>
                            </div>
                        </div>
                        <div class="media mb-3 align-items-center">
                            <div class="me-3">
                                <i class="fas fa-mobile-alt text-primary display-25"></i>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="text-white mb-0"><a href="tel:<?php echo $contacts['phone_1']; ?>" class="text-white mb-0"><?php echo $contacts['phone_1']; ?></a></p>
                            </div>
                        </div>
                        <div class="media">
                            <div class="me-3">
                                <i class="fas fa-map-marker-alt text-primary display-25"></i>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="text-white mb-0"><?php echo $contacts['address_1']; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2 mb-2-5 mb-lg-0 ps-lg-5">
                        <h3 class="text-white h4 mb-4">Links</h3>
                        <ul class="footer-link mb-0 list-unstyled">
                            <li class="mb-3"><a href="<?php echo base_url();?>about">About</a></li>
                            <li class="mb-3"><a href="<?php echo base_url();?>services">Services</a></li>
                            <li class="mb-3"><a href="<?php echo base_url();?>our_team">Our Team</a></li>
                            <li class="mb-3"><a href="<?php echo base_url();?>faqs">FAQ</a></li>
                            <li><a href="<?php echo base_url();?>contact">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-2-5 mb-sm-0 ps-lg-8">
                        <h3 class="text-white h4 mb-4">Explore Loans</h3>
                        <ul class="footer-link mb-0 list-unstyled">
                            <?php $number_of_items = array_slice($home_services, 0, 5); ?>
                            <?php foreach($number_of_items as $data): ?>
                                <li class="mb-3"><a href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>"><?php echo $data->service_title; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <!-- <h3 class="text-white h4 mb-4">Recent News</h3> -->

                        <div class="media mb-1-6">
                            <img src="<?php echo base_url();?>assets/img/logos/adsum-logo-0.png" class="rounded" alt="...">
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <center>
                                <button class="butn primary small" data-bs-toggle="modal" data-bs-target="#applyLoan" style="border-radius: 0px;"> Apply Now</button>
                                </center>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="footer-bar">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start mt-3 mt-md-0 order-2 order-md-1">
                            <!-- <p class="d-inline-block text-white mb-0">&copy; <span class="current-year"></span> Loan Powered by <a href="../external.html?link=https://www.chitrakootweb.com/" target="_blank" class="text-primary">Chitrakoot Web</a></p> -->
                        </div>
                        <!-- <div class="col-md-6 text-md-end order-1 order-md-2">
                            <ul class="social-icon-style1">
                                <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#!"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#!"><i class="fab fa-youtube"></i></a></li>
                                <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
            </div>
        </footer>

        <?php include('includes/modals/apply_modal.php'); ?>
    </div>

    <!-- BUY TEMPLATE
    ================================================== -->
    <div class="buy-theme alt-font d-none d-lg-inline-block bg-secondary"><a href="<?php echo $contacts['facebook_url_1']; ?>" target="_blank"><i class="fab fa-facebook"></i><span> Facebook &nbsp</span></a></div>
    <div class="all-demo alt-font d-none d-lg-inline-block bg-success"><a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $contacts['whatsapp_number_1']); ?>&text= <?php echo $contacts['whatsapp_message']; ?>" target="_blank"><i class="fab fa-whatsapp"></i><span> Whatsapp US &nbsp</span></a></div>

    <!-- start scroll to top -->
    <a href="#!" class="scroll-to-top"><i class="fas fa-angle-up" aria-hidden="true"></i></a>
    <!-- end scroll to top -->

    <!-- all js include start -->

    <!-- jQuery -->
    <script src="<?php echo base_url();?>assets/js/custom/wizard.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- popper js -->
    <script src="<?php echo base_url();?>assets/js/popper.min.js"></script>

    <!-- bootstrap -->
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>

    <!-- jquery -->
    <script src="<?php echo base_url();?>assets/js/core.min.js"></script>

    <!-- Search -->
    <script src="<?php echo base_url();?>assets/search/search.js"></script>

    <!-- custom scripts -->
    <!-- <script src="<?php //echo base_url();?>assets/js/main.js"></script> -->
    <?php include('includes/main_js/main.php'); ?>

    <!-- form plugins js -->
    <script src="<?php echo base_url();?>assets/quform/js/plugins.js"></script>

    <!-- form scripts js -->
    <script src="<?php echo base_url();?>assets/quform/js/scripts.js"></script>

    <!-- all js include end -->
</body>


<!-- Mirrored from loan.websitelayout.net/ by HTTrack Website Copier/3.x [XR&CO'2017], Mon, 22 Jan 2024 09:52:26 GMT -->
</html>