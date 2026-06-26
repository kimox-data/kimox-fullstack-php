	<!-- START BREADCRUMB -->
    <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?= $title; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item active">Projects</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->



	<!-- START BLOG -->
	<div id="blog">
		<div class="container">
			<div class="row">




                <?php foreach($projects as $project): ?>
				<div class="col-lg-6">
					<div class="blog-item">
						<div class="card">
							<div class="blog-img">
								<img src="<?php echo base_url();?>assets/images/projects/<?php echo $project->project_image; ?>" alt="" width="100">
								<!-- <div class="blog-icon">
									<a class="mfpclick" href="#blog1">
										<i class="mdi mdi-plus mdi-bg mdi-bg-sm theme-btn-default"></i>
									</a>
								</div> -->
								<!-- <div class="blog-date">
									<a href="#" class="btn theme-bg-default">10 Oct 2017</a>
								</div> -->
								<!-- <div id="blog1" class="mfp-hide">
									<a href="assets/images/blog/img-1.jpg"></a>
									<a href="assets/images/blog/img-2.jpg"></a>
								</div> -->
							</div>
							<div class="blog-content">
                                <h5><a href="<?php echo base_url();?>projects/view/<?php echo $project->project_id; ?>"><?php echo $project->project_name; ?></a></h5>
								<!-- <ul class="blog-list">
									<li><a href="#">Admin</a></li>
									<li><a href="#">2 Min Ago</a></li>
									<li><a href="#">4 Comments</a></li>
								</ul> -->
								<div class="blog-title">
									<p><?php echo $project->project_description; ?></p>
								</div>
								<div class="blog-btn">
									<a href="<?php echo base_url();?>projects/view/<?php echo $project->project_id; ?>" class="btn-icon"><span>Read More</span></a>
								</div>
							</div>
						</div>
					</div>
				</div>
                <?php endforeach; ?>




			</div>
		</div>
	</div>
	<!-- END BLOG -->