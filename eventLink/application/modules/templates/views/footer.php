






<aside class="ms-footbar">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 ms-footer-col">
                <div class="ms-footbar-block">
                    <h3 class="ms-footbar-title">EventLink Map</h3>
                    <ul class="list-unstyled ms-icon-list three_cols">
                        <li><a href="<?php echo base_url(); ?>"><i class="zmdi zmdi-home"></i> Home </a></li>
                        <li><a href="<?php echo base_url(); ?>about"><i class="zmdi zmdi-info"></i> About </a></li>
                    </ul>
                </div>
                <div class="ms-footbar-block">
                    <h3 class="ms-footbar-title">Subscribe</h3>
                    <p class="">Never miss an event again! Subscribe to EventLink and be the first to know when new events are posted.</p>
                    <form action="<?php echo base_url(); ?>subscription/subscribe" method="POST">
                        <div class="form-group label-floating mt-2 mb-1">
                            <div class="input-group ms-input-subscribe">
                                <label class="control-label" for="ms-subscribe"><i class="zmdi zmdi-email"></i> Email Address</label>
                                <input type="email" name="email" id="ms-subscribe" class="form-control" required>
                            </div>
                        </div>
                        <button class="ms-subscribre-btn" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <!-- <div class="col-lg-5 col-md-7 ms-footer-col ms-footer-alt-color">
                <div class="ms-footbar-block">
                    <h3 class="ms-footbar-title text-center mb-2">Last Articles</h3>
                    <div class="ms-footer-media">


                        <div class="media">
                            <div class="media-left media-middle">
                                <a href="javascript:void(0)">
                                    <img class="media-object media-object-circle" src="<?php echo base_url(); ?>assets/img/demo/p75.jpg" alt="...">
                                </a>
                            </div>
                            <div class="media-body">
                                <h4 class="media-heading"><a href="javascript:void(0)">Lorem ipsum dolor sit expedita cumque amet consectetur adipisicing repellat cumque amet consectetur</a></h4>
                                <div class="media-footer">
                                    <span><i class="zmdi zmdi-time color-info-light"></i> August 18, 2016</span>
                                    <span><i class="zmdi zmdi-folder-outline color-warning-light"></i> <a href="javascript:void(0)">Design</a></span>
                                </div>
                            </div>
                        </div>
                        
                        
                    </div>
                </div>
            </div> -->
            <div class="col-lg-6 col-md-5 ms-footer-col ms-footer-text-right">
                <div class="ms-footbar-block">
                    <div class="ms-footbar-title">
                        <span class="ms-logo ms-logo-white ms-logo-sm mr-1">E</span>
                        <h3 class="no-m ms-site-title">Event<span>Link</span></h3>
                    </div>
                    <address class="no-mb">
                        <!-- <p><i class="color-danger-light zmdi zmdi-pin mr-1"></i> 795 Folsom Ave, Suite 600</p> -->
                        <!-- <p><i class="color-warning-light zmdi zmdi-map mr-1"></i> San Francisco, CA 94107</p> -->
                        <p><i class="color-info-light zmdi zmdi-email mr-1"></i> <a href="mailto:event@kimox.net">event@kimox.net</a></p>
                        <p><i class="color-royal-light zmdi zmdi-phone mr-1"></i> <a href="tel:+256 788 015 374">+256 788 015 374</a></p>
                        <p><i class="color-royal-light zmdi zmdi-phone mr-1"></i> <a href="tel:+974 6674 4360">+974 6674 4360</a></p>
                    </address>
                </div>

                <!-- <div class="ms-footbar-block">
                    <h3 class="ms-footbar-title">Social Media</h3>
                    <div class="ms-footbar-social">
                        <a href="javascript:void(0)" class="btn-circle btn-facebook"><i class="zmdi zmdi-facebook"></i></a>
                        <a href="javascript:void(0)" class="btn-circle btn-twitter"><i class="zmdi zmdi-twitter"></i></a>
                        <a href="javascript:void(0)" class="btn-circle btn-youtube"><i class="zmdi zmdi-youtube-play"></i></a><br>
                        <a href="javascript:void(0)" class="btn-circle btn-google"><i class="zmdi zmdi-google"></i></a>
                        <a href="javascript:void(0)" class="btn-circle btn-instagram"><i class="zmdi zmdi-instagram"></i></a>
                        <a href="javascript:void(0)" class="btn-circle btn-github"><i class="zmdi zmdi-github"></i></a>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</aside>


<footer class="ms-footer">
    <div class="container">
        <p>Copyright &copy; EventLink 2026</p>
    </div>
</footer>

<div class="btn-back-top">
    <a href="#" data-scroll id="back-top" class="btn-circle btn-circle-primary btn-circle-sm btn-circle-raised "><i class="zmdi zmdi-long-arrow-up"></i></a>
</div>

</div> <!-- ms-site-container -->

<div class="ms-slidebar sb-slidebar sb-left sb-style-overlay" id="ms-slidebar">
    <div class="sb-slidebar-container">
        <header class="ms-slidebar-header" style="background-image: url('<?php echo base_url();?>/assets/img/main/log.jpg'); background-position: center; background-size: cover;">
            <?php if(!$this->session->userdata('logged_in')): ?>
            <div class="ms-slidebar-login">
                <a href="javascript:void(0)" class="withripple" data-bs-toggle="modal" data-bs-target="#ms-account-modal"><i class="zmdi zmdi-account"></i> Login</a>
                <a href="javascript:void(0)" class="withripple" data-bs-toggle="modal" data-bs-target="#ms-account-modal"><i class="zmdi zmdi-account-add"></i> Register</a>
            </div>
            <?php else: ?>
            <div class="ms-slidebar-login">
                <a href="#!" class="withripple bg-success"><i class="zmdi zmdi-refresh"></i><strong> <?php echo strtoupper($this->session->userdata('role'));?> </strong></a>
                <a href="<?php echo base_url();?>users/user_logout" class="withripple"><i class="zmdi zmdi-account"></i> Logout </a>
            </div>
            <?php endif; ?>

            <div class="ms-slidebar-title">
                <!-- <form class="search-form" action="<?php ?>">
                    <input id="search-box-slidebar" type="text" class="search-input" placeholder="Search..." name="q" />
                    <label for="search-box-slidebar"><i class="zmdi zmdi-search"></i></label>
                </form> -->

                <div class="ms-slidebar-t">
                    <span class="ms-logo ms-logo-sm">E</span>
                    <h3>Event<span>Link</span></h3>
                </div>
            </div>
        </header>

        <?php if ($this->session->userdata('logged_in') and $this->session->userdata('role') == 'Admin'): ?>
            <ul class="ms-slidebar-menu" id="slidebar-menu" role="tablist" aria-multiselectable="true">
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" href="<?php echo base_url();?>admin/tickets">
                    <i class="icon ion-md-paper"></i> Manage Tickets
                    </a>
                </li>
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" href="<?php echo base_url();?>tickets/scanner">
                    <i class="icon ion-md-paper"></i> Scan Tickets
                    </a>
                </li>
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" href="<?php echo base_url();?>admin">
                    <i class="icon ion-md-paper"></i> Dashboard
                    </a>
                </li>
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" data-bs-toggle="modal" data-bs-target="#ms-account-modal" href="#!">
                    <i class="zmdi zmdi-account-add"></i> Add Entrence Staff
                    </a>
                </li>
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" data-bs-toggle="modal" data-bs-target="#set-charges" href="#!">
                    <i class="zmdi zmdi-money-box"></i> Set Ticket Charges
                    </a>
                </li>
            </u>
            <hr class="color-dark">
        <?php else: ?>
        <ul class="ms-slidebar-menu" id="slidebar-menu" role="tablist" aria-multiselectable="true">
            <?php if ($this->session->userdata('logged_in') and $this->session->userdata('role') == 'Attendee'): ?>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>profile/my_tickets">
                <i class="icon ion-md-paper"></i> My Tickets
                </a>
            </li>
            <hr class="color-dark">
            <?php endif; ?>
            
            <?php if ($this->session->userdata('logged_in') and $this->session->userdata('role') == 'Organizer'): ?>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>events/my_events">
                <i class="icon ion-md-paper"></i> My Events 
                </a>
            </li>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>events/add_event">
                <i class="icon ion-md-paper"></i> Add Event
                </a>
            </li>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>admin/tickets">
                <i class="icon ion-md-paper"></i> Manage Tickets
                </a>
            </li>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" data-bs-toggle="modal" data-bs-target="#ms-account-modal" href="#!">
                <i class="zmdi zmdi-account-add"></i> Add Entrence Staff
                </a>
            </li>
            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>admin">
                <i class="icon ion-md-paper"></i> Dashboard
                </a>
            </li>
            <hr class="color-dark">
            <?php else: ?>
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" href="<?php echo base_url();?>events">
                    <i class="icon ion-md-paper"></i> All Events 
                    </a>
                </li>
            <?php endif; ?>

            <li class="card" role="tab" id="sch1">
                <a class="collapsed" href="<?php echo base_url();?>about">
                <i class="icon ion-md-paper"></i> About EventLink 
                </a>
            </li>
        </ul>
        <?php endif; ?>

        <?php if ($this->session->userdata('logged_in') and $this->session->userdata('role') == 'On_door'): ?>
            <ul class="ms-slidebar-menu" id="slidebar-menu" role="tablist" aria-multiselectable="true">
                <li class="card" role="tab" id="sch1">
                    <a class="collapsed" href="<?php echo base_url();?>tickets/scanner">
                    <i class="icon ion-md-paper"></i> Scan Tickets
                    </a>
                </li>
            </u>
        <?php endif; ?>


        <!-- <div class="ms-slidebar-social ms-slidebar-block">
            <h4 class="ms-slidebar-block-title">Social Links</h4>
            <div class="ms-slidebar-social">
                <a href="javascript:void(0)" class="btn-circle btn-circle-raised btn-facebook"><i class="zmdi zmdi-facebook"></i> <span class="badge-pill badge-pill-pink">12</span><div class="ripple-container"></div></a>
                <a href="javascript:void(0)" class="btn-circle btn-circle-raised btn-twitter"><i class="zmdi zmdi-twitter"></i> <span class="badge-pill badge-pill-pink">4</span><div class="ripple-container"></div></a>
                <a href="javascript:void(0)" class="btn-circle btn-circle-raised btn-google"><i class="zmdi zmdi-google"></i><div class="ripple-container"></div></a>
                <a href="javascript:void(0)" class="btn-circle btn-circle-raised btn-instagram"><i class="zmdi zmdi-instagram"></i><div class="ripple-container"></div></a>
            </div>
        </div> -->
    </div>
</div>

<!-- Include EventLink Ad -->
<?php 
    // $ad = 'includes/ad.php';
    // Include($ad);
?>
<!-- Emoji CDN -->
<script src=" https://cdn.jsdelivr.net/npm/emoji-picker-element@1.28.0/index.min.js "></script>
<!-- Emoji CDN -->

<script src="<?php echo base_url(); ?>assets/js/plugins.min.js"></script>

<script src="<?php echo base_url(); ?>assets/js/app.min.js"></script>

<script src="<?php echo base_url(); ?>assets/js/configurator.min.js"></script>
<script src="<?php echo base_url(); ?>assets/summernote/summernote-bs4.js"></script>

<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-90917746-2', 'auto');
  ga('send', 'pageview');

</script>

<script src="<?php echo base_url(); ?>assets/js/index.js"></script>
<script src="<?php echo base_url(); ?>assets/js/alerts.js"></script>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 170,
            tabsize: 2
        });
    });
</script>

<!-- EventLink Ad -->
<!-- <script src="<?php echo base_url(); ?>assets/js/ad/ad.js"></script> -->
<!-- EventLink Ad -->

</body>
</html>