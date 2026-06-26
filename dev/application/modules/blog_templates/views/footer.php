<footer id="footer" class="footer">
      <div class="footer-info">
         <div class="container">
            <div class="row">
               <div class="col-lg-3 col-md-12">
                  <div class="footer-info-content">
                     <div class="footer-logo">
                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/logos/news1.png" alt="" />
                     </div>
                  </div>
               </div>
               <div class="col-lg-5 col-md-12">
                  <div class="footer-info-content">
                     <p>
                     I create impactful digital content and provide tech solutions for a global audience. From web development and graphics design to database management, my work is driven by clarity, innovation, and reliability. Subscribe now to stay updated with fresh insights and digital trends.
                     </p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-12">
                  <div class="footer-info-content">
                     <p class="footer-info-phone"><i class="fa fa-phone"></i>  +(974) 6674 4374 </p>
                     <p class="footer-info-email"><i class="fa fa-envelope-o"></i> <a href="mailto:hakim@samexsaffco.com" class="__cf_email__" data-cfemail="d3b6abb2bea3bfb693b6abb2bea3bfb6fdb0bcbe">[email&#160;protected]</a></p>
                     <!-- <ul class="unstyled footer-social">
                        <li>
                           <a title="Rss" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-rss"></i></span>
                           </a>
                           <a title="Facebook" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-facebook"></i></span>
                           </a>
                           <a title="Twitter" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-twitter"></i></span>
                           </a>
                           <a title="Google+" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-google-plus"></i></span>
                           </a>
                           <a title="Linkdin" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-linkedin"></i></span>
                           </a>
                           <a title="Skype" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-skype"></i></span>
                           </a>
                           <a title="Skype" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-dribbble"></i></span>
                           </a>
                           <a title="Skype" href="<?php echo base_url();?>sss/blogs/#">
                              <span class="social-icon"><i class="fa fa-pinterest"></i></span>
                           </a>
                        </li>
                     </ul> -->
                  </div><!-- Footer info content end -->
               </div><!-- Col end -->
            </div><!-- Row end -->
         </div><!-- Container end -->
      </div><!-- Footer info end -->




	</footer><!-- Footer end -->

	<div class="copyright">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-md-12">
						<div class="copyright-info">
							<!-- <span>Copyright &copy; 2018 NewsOne. All Rights Reserved. Designed By Tripples</span> -->
                            <span><?php echo $page_contacts['copyright_message']; ?></span>
						</div>
					</div>

					<div class="col-lg-6 col-md-12">
						<!-- <div class="footer-menu">
							<ul class="nav unstyled">
								<li><a href="<?php echo base_url();?>sss/blogs/#">Site Terms</a></li>
								<li><a href="<?php echo base_url();?>sss/blogs/#">Privacy</a></li>
								<li><a href="<?php echo base_url();?>sss/blogs/#">Advertisement</a></li>
								<li><a href="<?php echo base_url();?>sss/blogs/#">Cookies Policy</a></li>
								<li><a href="<?php echo base_url();?>sss/blogs/#">Contact Us</a></li>
							</ul>
						</div> -->
					</div>
				</div><!-- Row end -->

				<div id="back-to-top" class="back-to-top">
					<button class="btn btn-primary" title="Back to Top">
						<i class="fa fa-angle-up"></i>
					</button>
				</div>

			</div><!-- Container end -->
   </div><!-- Copyright end -->


	<!-- Javascript Files
	================================================== -->

	<!-- initialize jQuery Library -->
	<!-- <script data-cfasync="false" src="<?php echo base_url();?>sss/blogs/../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> -->
   <script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/jquery.js"></script>
	<!-- Popper Jquery -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/popper.min.js"></script>
	<!-- Bootstrap jQuery -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/bootstrap.min.js"></script>
	<!-- Owl Carousel -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/owl.carousel.min.js"></script>
	<!-- Color box -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/jquery.colorbox.js"></script>
	<!-- Smoothscroll -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/smoothscroll.js"></script>
	<!-- Template custom -->
	<script type="text/javascript" src="<?php echo base_url();?>sss/blogs/js/custom.js"></script>
	
	</div><!-- Body inner end -->


    <script>
$(document).ready(function() {
    function animateAdBanner() {
        $(".ad-banner")
            .removeClass("fade-out") // Reset animation
            .css({ right: "0", opacity: "1" }) // Slide in
            .delay(5000) // Stay visible for 5 seconds
            .queue(function(next) {
                $(this).addClass("fade-out"); // Fade out
                next();
            })
            .delay(5000) // Wait 5 seconds before restarting
            .queue(function(next) {
                $(this).css({ right: "-100%" }).removeClass("fade-out"); // Reset position
                next();
            });
    }

    // Run animation every 10 seconds
    setInterval(animateAdBanner, 10000);

    // Run the animation initially
    animateAdBanner();
});
</script>

<script>
    $(document).ready(function() {
        function toggleAd() {
            $("#sidebar-ad").fadeIn(500).delay(5000).fadeOut(500); // Shows for 5 seconds, then hides
        }

        // Run immediately on page load
        toggleAd();

        // Repeat every 15 seconds
        setInterval(toggleAd, 15000);
    });
</script>

</body>

<!-- Mirrored from demo.themewinter.com/html/newsone/ by HTTrack Website Copier/3.x [XR&CO'2017], Sun, 09 Feb 2025 23:47:52 GMT -->
</html>