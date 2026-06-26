


	<!-- START SLIDER -->
	<div id="slider-carousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="7000">
		<ol class="carousel-indicators">
			<li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
			<li data-target="#slider-carousel" data-slide-to="1"></li>
			<li data-target="#slider-carousel" data-slide-to="2"></li>
		</ol>
		<div class="carousel-inner" role="listbox">


            <?php foreach($home_sliders as $slider):?>
			<!-- Slider 1 -->
			<div class="carousel-item <?php echo $slider->status; ?>" style="background-image: url('<?php echo base_url();?>assets/images/slider/<?php echo $slider->bg_image; ?>')">
				<div class="carousel-caption">
					<div class="container">
						<div class="row">
							<div class="col-lg-12">
								<h1 class="animated fadeInDown"><?php echo $slider->main_title; ?> <br>
                                <span class="theme-text-default"><?php echo $slider->sub_title; ?></span> • <span class="theme-text-default"><?php echo $slider->sub_title_1; ?></span></h1>
								<!-- <p class="animated fadeIn"><?php // echo $slider->description; ?></p> -->
								<div class="slider-btn animated fadeInUp">
									<a href="<?php echo base_url($slider->button_url);?>" class="btn theme-btn-default btn-icon"><span><?php echo $slider->button_text;?></span></a>
									<!-- <a href="#" class="btn theme-btn-default-two btn-icon"><span>Get Start</span></a> -->
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
            <?php endforeach; ?>




		</div>

		<div class="slider-after"></div>

		<!-- Previous Btn -->
		<a class="carousel-control-prev" href="#slider-carousel" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<!-- Next Btn -->
		<a class="carousel-control-next" href="#slider-carousel" role="button" data-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	</div>
	<!-- END SLIDER -->









	<!-- START WHO WE ARE -->
	<div id="who-we-are">
		<div class="container">
			<div class="row d-flex align-items-center">

                <div class="col-lg-8">
					<div class="whoweare-item">
						<div class="whoweare-left">
							<h5 class="head-after"><?php echo $home_data['home_main_title'].' '.$home_data['developer_name']; ?> <span class="theme-text-default"><?php echo $home_data['home_sub_title']; ?></span></h5>
							<h1><span><?php echo $home_data['services_main_header']; ?></span> </h1>
							<p><?php echo $home_data['home_description']; ?></p>
							<a href="<?php echo base_url($home_data['hire_button_url']); ?>" class="btn theme-btn-default btn-icon"><span><?php echo $home_data['hire_button_text']; ?></span></a>
						</div>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="whoweare-item pb-60px">
						<div class="whoweare-center">
							<div class="whoweare-center-img1">
								<img src="<?php echo base_url(); ?><?php //echo $home_data['developer_image']; ?>assets/images/img-1.jpg" alt="">
								<div class="whoweare-play-video">
									<button type="button" id="clickplay" class="theme-btn-none" data-toggle="modal" data-target="#video">
										<i class="flaticon-play-button theme-text-default"></i>
									</button>
								</div>
							</div>
							<!-- video -->
							<div id="video" class="modal fade" role="dialog">
						        <div class="modal-dialog modal-lg">
						            <div class="modal-content">
						                <div class="modal-header">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>	
						                </div>
						                <div class="modal-body">
						                	<input type="hidden" value="https://www.youtube.com/embed/Bujv7Rr210s" id="videoinput">
						                    <iframe id="vidframe"></iframe>
						                </div>
						            </div>
						        </div>
						    </div>
						    <div class="whoweare-center-img2">
								<img src="<?php echo base_url(); ?>assets/images/about/<?php echo $home_data['developer_image']; ?>" alt="">
							</div>
						</div>
					</div>
				</div>


				<!-- <div class="col-lg-3">
					<div class="whoweare-item">
						<div class="whoweare-right">
							<div class="card">
								<h6><i class="flaticon-checked theme-text-default"></i> Preparing to <b>Planing</b></h6>
							</div>
							<div class="card">
								<h6><i class="flaticon-checked theme-text-default"></i> Preparing to <b>Work</b></h6>
							</div>
							<div class="card">
								<h6><i class="flaticon-checked theme-text-default"></i> Preparing to <b>Delivery</b></h6>
							</div>
						</div>
						<div class="whoweare-right-btn">
							<a href="#" class="btn btn-block theme-btn-default-two btn-icon btn-icon-active"><span>Download Profile</span></a>
						</div>
					</div>
				</div> -->

			</div>
		</div>
	</div>
	<!-- END WHO WE ARE -->




    <!-- START SERVICES -->
	<div id="services">
		<div class="container">
			<div class="row d-flex align-items-center">

				<div class="col-lg-12">
					<div class="mb-30px">
						<div class="section-heading theme-text-center">
							<h1 class="head-back-light"><?php echo $home_data['services_main_header']; ?></h1>
							<h2 class="head-after"><?php echo $home_data['services_title']; ?></h2>
						</div>
					</div>
				</div>

                <?php $count = 0;?>
                <?php foreach($services as $data): ?>
				<div class="col-lg-4">
					<div class="service-item">
						<div class="card">
							<div class="service-count-text">
								<span><?php echo $count+=1;?></span>
							</div>
							<div class="service-icon">
								<i class="<?php echo $data->service_icon; ?>"></i>
							</div>
							<h4><?php echo $data->service_title; ?></h4>
							<p><?php echo word_limiter($data->service_description, 12); ?></p>
							<a href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>" class="btn btn-icon"><span><?php echo 'Read More'; ?></span></a>
						</div>
					</div>
				</div>
                <?php endforeach; ?>



			</div>
		</div>
	</div>
	<!-- END SERVICES -->




    <!-- START PEOPLE SAYS -->
	<div id="people-says">
		<div class="container">
			<div class="row">

				<div class="col-lg-12">
					<div class="section-heading theme-text-center">
						<h1 class="head-back-light"><?php echo $t_header['sub_title'];?></h1>
						<h2 class="head-after"><?php echo $t_header['main_title'];?></h2>
					</div>
				</div>

				<div class="col-lg-12">
					<div class="row people-says-carousel">


                        <?php foreach($testimonials as $comment): ?>
						<div class="people-says-item">
							<div class="people-says-content">
								<div class="card">
									<p><?php echo $comment->comment; ?></p>
								</div>
							</div>
							<div class="people-says-bottom">
								<div class="people-says-bottom-icon">
									<img src="<?php echo base_url(); ?>assets/images/icons/<?php echo $comment->client_image; ?>" width="100px" alt="">
								</div>
								<div class="people-says-bottom-title">
									<h5><?php echo $comment->client_name; ?></h5>
								</div>
							</div>
						</div>
                        <?php endforeach; ?>




					</div>
				</div>
				
			</div>
		</div>
	</div>
	<!-- END PEOPLE SAYS -->
