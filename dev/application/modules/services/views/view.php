	<!-- START BREADCRUMB -->
    <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?= $title; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>services"> Services </a></li>
                    <li class="breadcrumb-item active">View</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->


    <!-- START SERVICES -->
	<div id="services">
		<div class="container">
			<div class="row">

				<div class="col-lg-4">
					<div class="sidebar">

						<div class="sidebar-item">
							<div class="sidebar-card">
								<div class="section-heading">
									<h4 class="head-after">Search</h4>
								</div>
								<form action="#" method="post" id="search_form">
									<div class="input-group">
										<input type="text" name="search_input" class="form-control" placeholder="Enter your keywords...">
										<div class="input-group-append">
											<button type="submit" class="btn theme-btn-default"><i class="mdi mdi-magnify input-group-btn-icon"></i></button>
										</div>
									</div>
								</form>
							</div>
						</div>

						<div class="sidebar-item">
							<div class="sidebar-card">
								<div class="section-heading">
									<h4 class="head-after">Other Services</h4>
								</div>
								<ul class="sidebar-categories">
                                    <?php foreach($services as $data): ?>
                                        <?php if($data->service_id == $service['service_id']): ?>
									        <li><a class="btn-icon btn-icon-active" href="#!"><span><?php echo word_limiter($data->service_title, 4); ?></span></a></li>
                                        <?php else: ?>
									        <li><a class="btn-icon" href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>"><span><?php echo word_limiter($data->service_title, 4); ?></span></a></li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
								</ul>
							</div>
						</div>

						<div class="sidebar-item sidebar-item-tags">
							<div class="sidebar-card">
								<div class="section-heading">
									<h3 class="head-after">Technology We Use</h3>
								</div>
								<ul class="sidebar-tags">
                                    <?php foreach($tools as $t): ?>
									    <li><a href="#!" class="btn btn-sm theme-btn-default"><?php echo $t->tool_name; ?></a></li>
                                    <?php endforeach; ?>
								</ul>
							</div>
						</div>

					</div>
				</div>

				<div class="col-lg-8">
					<div class="service-item-single-item">
						<div class="service-item-single">
							<img src="<?php echo base_url(); ?>assets/images/services/<?php echo $service['service_image']; ?>" alt="">
						</div>
						<div class="service-item-single">
                            <p>
                                <?php echo $service['service_description']; ?>
                            </p>
						</div>
						<div class="service-item-single">
                            <?php foreach($quote as $q): ?>
							<blockquote class="mb-0 theme-bg-default">
								<?php echo $q->quote; ?>
								<span>- <?php echo $q->author; ?></span>
							</blockquote>
                            <?php endforeach; ?>
						</div>
						<!-- <div class="service-item-single">
							<div class="row">
								<div class="col-md-6">
									<img src="assets/images/services/img-2.jpg" alt="">
								</div>
								<div class="col-md-6">
									<p class="mb-30px">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting.</p>
								</div>
							</div>
						</div> -->
						<div class="service-item-single">
							<div class="service-share-content">
								<h6>Share</h6>
							</div>
							<div class="service-share-content">
								<ul class="smedia-icons">
									<li><a href="https://api.whatsapp.com/send?text=<?php echo base_url().'services/view/'.$service['service_id']; ?>" target="_blank"><i class="mdi mdi-whatsapp mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
									<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url().'services/view/'.$service['service_id']; ?>" target="_blank"><i class="mdi mdi-facebook mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
									<li><a href="https://x.com/intent/post?url=<?php echo base_url().'services/view/'.$service['service_id']; ?>&text=Check%20this%20out!" target="_blank"><i class="mdi mdi-twitter mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
									<li><a href="https://www.pinterest.com/pin/create/button/?url=<?php echo base_url().'services/view/'.$service['service_id']; ?>&media=<?php echo base_url().'assets/images/services/'.$service['service_image']; ?>&description=Check%20this%20out!" target="_blank"><i class="mdi mdi-pinterest mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
									<li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo base_url().'services/view/'.$service['service_id']; ?>" target="_blank"><i class="mdi mdi-linkedin mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END SERVICES -->