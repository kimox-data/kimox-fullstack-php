	<!-- START BREADCRUMB -->
    <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?= $title; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>projects"> Projects </a></li>
                    <li class="breadcrumb-item active">View</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->




    	<!-- START BLOG -->
	<div id="blog">
		<div class="container">
			<div class="row">

				<div class="col-lg-8">
					<div class="row">

						<div class="col-md-12">
							<div class="blog-img">
								<img src="<?php echo base_url();?>assets/images/projects/<?php echo $project['project_image']; ?>" alt="">
								<!-- <div class="blog-date">
									<a href="#" class="btn theme-bg-default">10 Oct 2017</a>
								</div> -->
							</div>
							<div class="blog-content pl-0 pr-0">

								<div class="blog-item">
                                    <?php foreach($quote as $q): ?>
                                        <blockquote class="mb-0 theme-bg-default">
                                            <?php echo $q->quote; ?>
                                            <span>- <?php echo $q->author; ?></span>
                                        </blockquote>
                                    <?php endforeach; ?>
								</div>
								<div class="blog-item">
									<!-- <ul class="blog-list">
										<li><a href="#">Admin</a></li>
										<li><a href="#">2 Min Ago</a></li>
										<li><a href="#">4 Comments</a></li>
									</ul> -->
                                    <!-- <p> -->
										<?php echo $project['project_description']; ?>
									<!-- </p> -->
									<!-- <p class="m-0">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p> -->
								</div>


								<div class="blog-item">
									<div class="blog-share-content">
										<h6>Share</h6>
									</div>
									<div class="blog-share-content">
										<ul class="smedia-icons">
											<li><a href="https://api.whatsapp.com/send?text=<?php echo base_url().'projects/view/'.$project['project_id']; ?>" target="_blank"><i class="mdi mdi-whatsapp mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
											<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url().'projects/view/'.$project['project_id']; ?>" target="_blank"><i class="mdi mdi-facebook mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
											<li><a href="https://x.com/intent/post?url=<?php echo base_url().'projects/view/'.$project['project_id']; ?>&text=Check%20this%20out!" target="_blank"><i class="mdi mdi-twitter mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
											<li><a href="https://www.pinterest.com/pin/create/button/?url=<?php echo base_url().'projects/view/'.$project['project_id']; ?>&media=<?php echo base_url().'assets/images/projects/'.$project['project_image']; ?>&description=Check%20this%20out!" target="_blank"><i class="mdi mdi-pinterest mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
											<li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo base_url().'projects/view/'.$project['project_id']; ?>" target="_blank"><i class="mdi mdi-linkedin mdi-bg mdi-bg-sm-sm theme-btn-default-two"></i></a></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="blog-item">
								<div class="section-heading">
									<h4 class="head-after">Comments</h4>
								</div>
								<ul class="blog-comments-list">

									<?php $count = 1; ?>
									<?php foreach($comments as $comment): ?>
										<?php $count++; ?>
										<li class="<?php if($count % 2 == 0){ echo '';}else{echo 'pl-60px';} ?>">
											<div class="blog-comments-flex">
												<div class="blog-comments-img">
													<img src="<?php echo base_url();?>assets/images/icons/avt2.png" width="40" alt="">
												</div>
												<div class="blog-comments-content">
													<h5 class="blog-comments-head"><?php echo $comment->client_name; ?> <span><?php echo date('Y-M-d', strtotime($comment->created_at));?></span></h5>
													<!-- <a href="#" class="blog-comments-reply badge theme-badge-default-two">Reply</a> -->
													<p><?php echo $comment->comment; ?></p>
												</div>
											</div>
										</li>
									<?php endforeach; ?>


                                </ul>
							</div>
							<div class="blog-item">
								<div class="blog-comment-form">
									<div class="blog-comment-form-head">
										<div class="section-heading">
											<h4 class="head-after">Drop a Comment</h4>
										</div>
									</div>
									<form action="<?php echo base_url(); ?>projects/drop_comment" method="post" id="comment_form">
										<div class="row">
											<div class="col-lg-12">
												<div class="form-group">
													<textarea name="comment" class="form-control" rows="5" placeholder="Enter your comment..." required></textarea>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="form-group">
													<input type="text" name="client_name" class="form-control" placeholder="Name" required>
												</div>
											</div>
											<div class="col-lg-12">
												<div class="form-group">
													<input type="email" name="email" class="form-control" placeholder="Email" required>
												</div>
											</div>
											<div class="col-lg-12">
												<button type="submit" class="btn theme-btn-default btn-icon">
													<span>Drop Comment</span>
												</button>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>

					</div>
				</div>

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
									<h4 class="head-after">OTHER PROJECTS</h4>
								</div>
								<ul class="sidebar-categories">
									<?php foreach($projects as $data): ?>
                                        <?php if($data->project_id == $project['project_id']): ?>
									        <li><a class="btn-icon btn-icon-active" href="#!"><span><?php echo word_limiter($data->project_name, 2); ?></span></a></li>
                                        <?php else: ?>
									        <li><a class="btn-icon" href="<?php echo base_url();?>projects/view/<?php echo $data->project_id; ?>"><span><?php echo word_limiter($data->project_name, 2); ?></span></a></li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
								</ul>
							</div>
						</div>


						<?php if($project['has_url'] == 1): ?>
							<div class="sidebar-item sidebar-item-tags">
								<div class="sidebar-card">
									<div class="section-heading">
										<h3 class="head-after">Visit This Project</h3>
									</div>
									<ul class="sidebar-tags">
										<li><a href="<?php echo $project['project_url']; ?>" target="_blank" class="btn btn-sm theme-btn-default">Visit Project</a></li>
									</ul>
								</div>
							</div>
						<?php endif; ?>




					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END BLOG -->