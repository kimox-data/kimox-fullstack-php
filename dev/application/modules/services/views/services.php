	<!-- START BREADCRUMB -->
    <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?php echo $home_data['services_title']; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item active">What I Offer</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->




    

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