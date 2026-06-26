




	<!-- video -->
	<div id="quote" class="modal fade" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>	
				</div>
				<div class="modal-body">
					<!-- <input type="hidden" value="https://www.youtube.com/embed/Bujv7Rr210s" id="videoinput">
					<iframe id="vidframe"></iframe> -->



						<!-- START GET A QUOTE -->
						<!-- <div id="get-quote" class="get-quote-bg">
							<div class="container">
								<div class="row"> -->

									<!-- <div class="col-lg-12">
										<div class="mb-30px">
											<div class="section-heading theme-text-center">
												<h1 class="head-back-light">Preparing</h1>
												<h2 class="head-after head-after-white">Quote</h2>
											</div>
										</div>
									</div> -->

									<div class="col-lg-12">
										<div class="get-quote-item">

											<form id="get_quote_form" class="col-form" action="<?php echo base_url();?>contact/get_quote" method="post">
												<div class="row">
													<div class="col-lg-12">
														<div class="form-group">
															<input type="text" class="form-control" name="name" placeholder="Name" required>
														</div>
													</div>
													<div class="col-lg-6">
														<div class="form-group">
															<input type="text" class="form-control" name="phone" placeholder="Phone" required>
														</div>
													</div>
													<div class="col-lg-6">
														<div class="form-group">
															<input type="text" class="form-control" name="email" placeholder="Email" required>
														</div>
													</div>
													<div class="col-lg-12">
														<div class="form-group">
															<div class="select-scroll">
																<select class="form-control" name="subject" required>
																		<option disabled selected>Choose Service Here</option>
																	<?php foreach($general_services as $data): ?>
																		<option value="<?php echo $data->service_title; ?>"><?php echo $data->service_title; ?></option>
																	<?php endforeach; ?>
																</select>
															</div>
														</div>
													</div>
													<div class="col-lg-12">
														<div class="form-group">
															<textarea class="form-control" name="message" rows="4" placeholder="Messages" required></textarea>
														</div>
													</div>
													<div class="col-lg-12">
														<div class="form-group">
															<label class="form-label">Verify you're human: <span class="text text-warning">3+5</span> Type in the answer !</label>
															<input name="answer" id="answer" placeholder="Answer" class="form-control" type="number" required>
														</div>
													</div>
													<div class="col-lg-12">
														<button type="submit" class="btn theme-btn-default btn-icon">
															<span>Submit</span>
														</button>
													</div>
												</div>
											</form>
										</div>
									</div>

								<!-- </div>
							</div>
						</div> -->
						<!-- END GET A QUOTE -->




				</div>
			</div>
		</div>
	</div>
	<!-- START FOOTER -->
	<div id="footer" class="theme-bg-default">
		<div class="container">
			<div class="row">

				<div class="col-lg-4">
					<div class="footer-item">
						<div class="footer-logo">
							<a class="navbar-brand logo" href="<?php echo base_url();?>">
								<span class="logo-text"><?php echo $home_data['developer_name']; ?></span>
								<span class="logo-icon mdi-bg mdi-bg-sm theme-bg-white"><?php echo $home_data['home_sub_title']; ?></span>
							</a>
						</div>
						<!-- <div class="footer-about-content">
							<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
						</div> -->
						<ul class="smedia-icons">
							<li><a href="<?php echo $page_contacts['facebook']; ?>"><i class="mdi mdi-facebook mdi-bg mdi-bg-sm theme-btn-default-two"></i></a></li>
							<!-- <li><a href="#"><i class="mdi mdi-twitter mdi-bg mdi-bg-sm theme-btn-default-two"></i></a></li> -->
							<li><a href="<?php echo $page_contacts['github']; ?>"><i class="mdi mdi-git mdi-bg mdi-bg-sm theme-btn-default-two"></i></a></li>
							<li><a href="<?php echo $page_contacts['linkedin']; ?>"><i class="mdi mdi-linkedin mdi-bg mdi-bg-sm theme-btn-default-two"></i></a></li>
							<li><a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $page_contacts['whatsapp_number_1']); ?>&text= <?php echo $page_contacts['whatsapp_message']; ?>"><i class="mdi mdi-whatsapp mdi-bg mdi-bg-sm theme-btn-default-two"></i></a></li>
						</ul>
					</div>
				</div>

				<div class="col-lg-5">
					<div class="footer-item-list">
						<div class="mb-30px">
							<h3 class="head-after head-after-white">Useful Links</h3>
						</div>
						<div class="footer-list">
							<div class="row">
								<div class="col-lg-5">
									<ul>
										<li><a class="btn-icon" href="<?php echo base_url();?>"><span>Home</span></a></li>
										<li><a class="btn-icon" href="<?php echo base_url();?>about"><span>About Me</span></a></li>
										<li><a class="btn-icon" href="<?php echo base_url();?>services"><span>Services</span></a></li>
										<!-- <li><a class="btn-icon" href="portfolio.html"><span>Portfolio</span></a></li>
										<li><a class="btn-icon" href="team.html"><span>Team</span></a></li>
										<li><a class="btn-icon" href="blog-grid.html"><span>Blog</span></a></li>
										<li><a class="btn-icon" href="contact-us.html"><span>Contact Us</span></a></li> -->
									</ul>
								</div>
								<div class="col-lg-7">
									<ul>
										<li><a class="btn-icon" href="<?php echo base_url();?>projects"><span>Projects</span></a></li>
										<li><a class="btn-icon" href="<?php echo base_url();?>blogs"><span>Blog</span></a></li>
										<li><a class="btn-icon" href="<?php echo base_url();?>contact"><span>Contact</span></a></li>
										<!-- <li><a class="btn-icon" href="service-single.html"><span>Website Design</span></a></li>
										<li><a class="btn-icon" href="service-single.html"><span>Branding Design</span></a></li>
										<li><a class="btn-icon" href="service-single.html"><span>Revamp Design</span></a></li>
										<li><a class="btn-icon" href="service-single.html"><span>Social Media Design</span></a></li>
										<li><a class="btn-icon" href="service-single.html"><span>App Design</span></a></li> -->
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-3">
					<div class="footer-item">
						<div class="mb-30px">
							<h3 class="head-after head-after-white">Contact Me</h3>
						</div>
						<div class="footer-contact">
							<!-- <div class="footer-contact-info-div">
								<h6><i class="mdi mdi-map-marker mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> Address</h6>
								<p>#123, Country, Pincode.</p>
							</div> -->
							<div class="footer-contact-info-div">
								<h6><i class="mdi mdi-phone mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> Phone</h6>
								<p><?php echo $page_contacts['mobile_number']; ?></p>
							</div>
							<div class="footer-contact-info-div">
								<h6><i class="mdi mdi-email-open mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> Email</h6>
								<p><?php echo $page_contacts['main_email']; ?></p>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END FOOTER -->

	<!-- START SUB FOOTER -->
	<div id="sub-footer" class="theme-bg-dark">
		
		<div class="col-lg-12">
			<div class="text-center">
				<a class="mdi mdi-bg mdi-bg-sm theme-btn-default backto-top-btn easing-click" href="#body-top">
					<i class="mdi mdi-chevron-double-up"></i>
				</a>
			</div>
		</div>

		<div class="container">
			<div class="row">

				<!-- <div class="col-lg-6">
					<div class="sub-footer-left">
						<ul>
							<li><a href="#">Support</a></li>
							<li><a href="#">Chat</a></li>
							<li><a href="#">Privacy Policy</a></li>
							<li><a href="#">Terms and Conditions</a></li>
						</ul>
					</div>
				</div> -->

				<div class="col-lg-12">
					<div class="sub-footer-center">
						<p><?php echo $page_contacts['copyright_message']; ?></p>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END SUB FOOTER -->

	<!-- START COLOR CHANGE -->
	<div id="color-change">
		<div class="card active">
			<div class="cardcard">
				<button class="chg-theme-bg-default" onclick="swapStyleSheet('<?php echo base_url();?>assets/css/colors/default-color.css')"></button>
				<button class="chg-theme-bg-primary" onclick="swapStyleSheet('<?php echo base_url();?>assets/css/colors/primary-color.css')"></button>
				<button class="chg-theme-bg-success" onclick="swapStyleSheet('<?php echo base_url();?>assets/css/colors/success-color.css')"></button>
				<button class="chg-theme-bg-info" onclick="swapStyleSheet('<?php echo base_url();?>assets/css/colors/info-color.css')"></button>
				<button class="chg-theme-bg-orange" onclick="swapStyleSheet('<?php echo base_url();?>assets/css/colors/orange-color.css')"></button>
			</div>
			<div class="btn theme-btn-default-two tbtn"><i class="mdi mdi-settings mdi-spin"></i></div>
		</div>
	</div>
	<!-- END COLOR CHANGE -->

<!-- START SCRIPTS -->
	<!-- Jquery -->
    <script src="<?php echo base_url();?>assets/js/jquery/jquery-2.2.4.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery/jquery.easing.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery/jquery.touchSwipe.min.js"></script>

    <!-- Bootstrap -->
    <script src="<?php echo base_url();?>assets/js/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/bootstrap/bootstrap-touch-slider.js"></script>

    <!-- Isotope -->
	<script src="<?php echo base_url();?>assets/js/magnific/jquery.magnific-popup.min.js"></script>

	 <!-- Waypoints -->
    <script src="<?php echo base_url();?>assets/js/waypoints.min.js"></script>

    <!-- Jquery Validate -->
    <script src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/additional-methods.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/custom-jquery.validate.js"></script>

    <!-- Counter -->
    <script src="<?php echo base_url();?>assets/js/counter/jquery.counterup.min.js"></script>

    <!-- Isotope -->
	<script src="<?php echo base_url();?>assets/js/isotope.pkgd.min.js"></script>

	<!-- Shuffle -->
	<script src='<?php echo base_url();?>assets/js/shuffle.min.js'></script>
	<script src='<?php echo base_url();?>assets/js/custom-shuffle.js'></script>

    <!-- Owl Carousel -->
    <script src="<?php echo base_url();?>assets/js/owl.carousel.min.js"></script>

    <!-- Wow Min -->
    <script src="<?php echo base_url();?>assets/js/wow.min.js"></script>

    <!-- Slick Carousel -->
    <script src="<?php echo base_url();?>assets/js/slick.min.js"></script>

    <!-- Custom Script -->
    <script src="<?php echo base_url();?>assets/js/custom.js"></script>

    <!-- Color Change -->
    <script src="<?php echo base_url();?>assets/js/custom-colorchange.js"></script>
<!-- END SCRIPTS -->

</body>

<!-- Mirrored from denthemes.com/themes/html/pixoraz/ by HTTrack Website Copier/3.x [XR&CO'2017], Sat, 10 Feb 2024 23:57:31 GMT -->
</html>