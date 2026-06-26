


    <!-- subscribe start -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="float-left position-relative notification-icon mr-2">
                        <i class="mdi mdi-bell-outline text-custom h2"></i>
                        <span class="badge badge-pill badge-danger">1</span>
                    </div>
                    <h5 class="mt-2 mb-0">Your Job Notification</h5>
                </div>
                <div class="col-lg-8">
                    <div class="subscribe">
                        <form action="<?php echo base_url();?>subscriptions/public_subscription" method="POST">
                            <div class="row">
                                <div class="col-md-9">
                                    <input type="email" name="email" class="form-control" required placeholder="Enter your E-mail address">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-custom">Subscribe Us</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- subscribe end -->

    <!-- footer start -->
    <!-- <footer class="footer pt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="text-dark">
                        <h3 class="mb-4 footer-list-title text-white f-17">Joobsy</h3>
                        <p class="footer-desc">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium</p>
                        <ul class="footer-icons list-inline mb-4">
                            <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-facebook"></i></a></li>
                            <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-twitter"></i></a></li>
                            <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-instagram"></i></a></li>
                            <li class="list-inline-item"><a href="#" class=""><i class="mdi mdi-google"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-3">
                            <div>
                                <p class="text-white mb-4 footer-list-title f-17">Company</p>
                                <ul class="list-unstyled footer-list-menu">
                                    <li><a href="#">About Us</a></li>
                                    <li><a href="#">Media & Press</a></li>
                                    <li><a href="#">Career</a></li>
                                    <li><a href="#">Blog</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div>
                                <p class="text-white mb-4 footer-list-title f-17">Resources</p>
                                <ul class="list-unstyled footer-list-menu">
                                    <li><a href="#">Help & Support</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Terms & Conditions</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div>
                                <p class="text-white mb-4 footer-list-title f-17">More Info</p>
                                <ul class="list-unstyled footer-list-menu">
                                    <li><a href="#">Pricing</a></li>
                                    <li><a href="#">For Marketing</a></li>
                                    <li><a href="#">For CEOs </a></li>
                                    <li><a href="#">For Agencies</a></li>
                                    <li><a href="#">Our Apps</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div>
                                <p class="text-white mb-4 footer-list-title f-17">Help center</p>
                                <ul class="list-unstyled footer-list-menu">
                                    <li><a href="#">Accounting </a></li>
                                    <li><a href="#">Billing</a></li>
                                    <li><a href="#">General Question</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer> -->
    <!-- footer end -->

    <!-- footer-alt start -->
    <section class="footer-alt pt-3 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p class="copyright mb-0">2026 © Career HQ. Designed with <i class="fa fa-heart text text-light"></i> By KimoX</p>
                </div>
            </div>
        </div>
    </section>
    <!-- footer-alt end -->

    <?php if(!$this->session->userdata('logged_in')): ?>
    <!-- Include modals here -->
        <?php 
            $register = 'includes/footer_parts/modals/register.php';
            include($register);
        ?>
        <?php 
            $login = 'includes/footer_parts/modals/login.php';
            include($login);
        ?>
        <?php 
            $forgottenP = 'includes/footer_parts/modals/forgotten_password.php';
            include($forgottenP);
        ?>
    <!-- Include modals here -->
    <?php endif; ?>

    <!-- javascript -->
    <script src="<?php echo base_url();?>assets/public/js/jquery.min.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/jquery.easing.min.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/plugins.js"></script>

    <!-- selectize js -->
    <script src="<?php echo base_url();?>assets/public/js/selectize.min.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/jquery.nice-select.min.js"></script>

    <script src="<?php echo base_url();?>assets/public/js/owl.carousel.min.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/counter.int.js"></script>

    <script src="<?php echo base_url();?>assets/public/js/app.js"></script>
    <script src="<?php echo base_url();?>assets/public/js/home.js"></script>

    <script src="<?php echo base_url();?>assets/vendor/summernote/summernote-bs4.js"></script>

    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 170,
                tabsize: 2
            });
        });
    </script>


</body>

<!-- Mirrored from themesdesign.in/joobsy/index.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 14 Nov 2023 23:18:53 GMT -->
</html>