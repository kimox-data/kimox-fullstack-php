

	<!-- START BREADCRUMB -->
    <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?php echo $about_data['about_main_title']; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item active">About Me</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->






    <!-- START WHO WE ARE -->
	<div id="who-we-are">
		<div class="container">
			<div class="row d-flex align-items-center">

				<div class="col-lg-5">
					<div class="whoweare-item">
						<div class="whoweare-left">
							<h5 class="head-after"> <span class="theme-text-default"><?php echo $about_data['about_sub_title']; ?></span></h5>
							<h1><span><?php echo $about_data['about_third_title']; ?></span></h1>
							<p><?php echo $about_data['about_description']; ?></p>
							<div class="whoweare-play-video">
								<button type="button" id="clickplay" class="theme-btn-none" data-toggle="modal" data-target="#video">
									<i class="flaticon-play-button theme-text-default"></i>Watch Now
								</button>
							</div>
							<!-- video -->
							<div id="video" class="modal fade" role="dialog">
						        <div class="modal-dialog modal-lg">
						            <div class="modal-content">
						                <div class="modal-header">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>	
						                </div>
						                <div class="modal-body">
						                	<input type="hidden" value="https://www.youtube.com/embed/O33uuBh6nXA?autoplay=1&fs=0&iv_load_policy=3&showinfo=0&rel=0&cc_load_policy=0&start=0&end=0&origin=https://youtubeembedcode.com" id="videoinput">
						                    <iframe id="vidframe"></iframe>
						                </div>
						            </div>
						        </div>
						    </div>
						</div>
					</div>
				</div>

				<div class="col-lg-3">
					<div class="whoweare-item pb-60px">
						<div class="whoweare-center">
							<div class="whoweare-center-img1">
								<img src="assets/images/img-1.jpg" alt="">
							</div>
							<div class="whoweare-center-img2">
								<img src="assets/images/about/<?php echo $about_data['developer_image']; ?>" alt="">
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="whoweare-item">
						<div class="whoweare-right">
							<div class="card">
								<h4><?php echo $about_data['vision_title']; ?></h4>
								<p><?php echo $about_data['vision_description']; ?></p>
							</div>
							<div class="card">
								<h4><?php echo $about_data['mission_title']; ?></h4>
								<p><?php echo $about_data['mission_description']; ?></p>
							</div>
						</div>
						<div class="whoweare-right-btn">
                            <?php if (!$this->session->userdata('logged_in')): ?>
							<a href="<?php echo base_url();?>users/login" class="btn btn-block theme-btn-default-two btn-icon btn-icon-active"><span>Download Profile</span></a>
                            <?php else: ?>
                            <a href="<?php echo base_url();?>assets/images/about/cv/<?php echo $about_data['developer_cv']; ?>" class="btn btn-block theme-btn-default-two btn-icon btn-icon-active"><span>Download Profile</span></a>
                            <?php endif; ?>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END WHO WE ARE -->




	<!-- START FAQ -->
	<div id="faq">
		<div class="container">
			<div class="row d-flex align-items-center">

				<div class="col-lg-12">
					<div class="mb-30px">
						<div class="section-heading theme-text-center">
							<h1 class="head-back-light">Questions</h1>
							<h2 class="head-after">Faq's</h2>
						</div>
					</div>
				</div>

                <div class="col-lg-4">
					<div class="faq-item">
						<div class="faq-img">
							<img src="<?php echo base_url();?>assets/images/img-5.png" alt="">
						</div>
					</div>
				</div>

				<div class="col-lg-8">
					<div id="accordion" class="faq-accordion">


                        <?php foreach($faqs as $faq): ?>
						<div class="collapse-head">
							<div class="collapse-btn">
								<button class="collapsed" data-toggle="collapse" data-target="#content-<?php echo $faq->target; ?>" aria-expanded="<?php echo $faq->expanded; ?>"><i class="mdi mdi-plus mdi-24px"></i><?php echo $faq->question; ?></button>
							</div>
							<div id="content-<?php echo $faq->target; ?>" class="collapse <?php echo $faq->collapse; ?>" data-parent="#accordion">
								<div>
									<p><?php echo $faq->answer; ?></p>
								</div>
							</div>
						</div>
                        <?php endforeach; ?>




					</div>
				</div>	
                

				
			</div>
		</div>
	</div>
	<!-- END FAQ -->
