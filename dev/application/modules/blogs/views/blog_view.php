<style>
	.image-shadow-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 30px; /* space below image */
    }

    .image-shadow-wrapper::after {
        content: "";
        position: absolute;
        bottom: -10px; /* space between image and shadow */
        left: 10%;
        width: 80%;
        height: 15px;
        background: blue; /* reddish shadow */
        filter: blur(10px);
        z-index: -1;
        border-radius: 50%;
    }

    #video-ad-popup {
        position: fixed;
        bottom: -400px;
        right: 20px;
        width: 300px;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        border-radius: 10px;
        overflow: hidden;
        background: #000;
        animation: slideIn 1s ease forwards;
        animation-delay: 2s;
    }

    @keyframes slideIn {
        to {
            bottom: 20px;
        }
    }

    #video-ad-popup video {
        width: 100%;
        height: auto;
        display: block;
        pointer-events: none;
    }

    #video-ad-close {
        position: absolute;
        top: 5px;
        right: 8px;
        color: white;
        background: rgba(0,0,0,0.6);
        border: none;
        font-size: 16px;
        cursor: pointer;
        z-index: 10000;
    }
</style>


<section class="block-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					
					<div class="single-post">
						
						<div class="post-title-area">
							<a class="post-cat" href="#"><?php echo $blog['category_name']; ?></a>
							<h2 class="post-title"><?php echo $blog['blog_title']; ?></h2>
				 			<div class="post-meta">
								<span class="post-author">
									By <a href="#!"><?php echo $blog['blog_author']; ?></a>
								</span>
								<!-- <span class="post-date"><i class="fa fa-clock-o"></i> <?php // echo $blog['date_posted']; ?></span> -->
								<span class="post-hits"><i class="fa fa-eye"></i> <?php echo $blog['views_count']; ?></span>
								<span class="post-comment"><i class="fa fa-comments-o"></i>
								<a href="#" class="comments-link"><span><?php echo $blog['comments_count']; ?></span></a></span>
							</div>
						</div><!-- Post title end -->

						<div class="post-content-area">
							<div class="post-media post-featured-image">
								<a href="<?php echo base_url();?>sss/blogs/images/news/<?php echo $blog['blog_image']; ?>" class="gallery-popup"><img src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $blog['blog_image']; ?>" class="img-fluid" alt=""></a>
							</div>
							<div class="entry-content">
								<?php $data = array_slice($quotes, 0, 1); ?>
									<?php foreach($data as $d): ?>
										<blockquote>
											<?php echo $d->quote; ?>
										</blockquote>
									<?php endforeach; ?>
                                <?php echo $blog['blog_description']; ?>
							</div><!-- Entery content end -->

							<div class="share-items clearfix">
								<ul class="post-social-icons unstyled">
									<?php
										$share_url = base_url() . 'blogs/blog_view/' . $blog['blog_id'];
										$encoded_url = urlencode($share_url);
									?>
									<li>
										<i class="fa fa-share"></i> Share
									</li>
									<li class="facebook">
										<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $encoded_url; ?>" target="_blank">
											<i class="fa fa-facebook"></i> <span class="ts-social-title">Facebook</span>
										</a>
									</li>
									<li class="whatsapp bg-success">
										<a href="https://api.whatsapp.com/send?text=<?php echo $encoded_url; ?>" target="_blank">
											<i class="fa fa-whatsapp"></i> <span class="ts-social-title">WhatsApp</span>
										</a>
									</li>
								</ul>
							</div>
                        <!-- Share items end -->

						</div><!-- post-content end -->
					</div><!-- Single post end -->

				<!-- <nav class="post-navigation clearfix">
                  <div class="post-previous">
                      <a href="#">
                          <span><i class="fa fa-angle-left"></i>Previous Post</span>
                          <h3>
                              Deleting fears from the brain means you might never need to face them
                          </h3>
                      </a>
                  </div>
                  <div class="post-next">
                      <a href="#">
                          	<span>Next Post <i class="fa fa-angle-right"></i></span>
                          <h3>
                              Smart packs parking sensor tech and beeps when collisions
                          </h3>
                      </a>
                  </div>       
               </nav> -->
               <!-- Post navigation end -->






                    <!-- AUTHOR -->
					<div class="author-box">
						<div class="author-img pull-left">
							<img src="<?php echo base_url();?>sss/blogs/images/avatars/avatar.png" alt="">
						</div>
						<div class="author-info">
							<h3>ABDUL HAKIM BUYONDO</h3>
							<p class="author-url"><a href="mailto:hakim@samexsaffco.com">hakim@samexsaffco.com</a></p>
							<p>As the author of this blog, I always strive to bring you insightful and valuable content. Your feedback means the world to me! Drop your thoughts below, and let’s keep the conversation going.</p>
							<div class="authors-social">
                        <span>Follow Me: </span>
                        <a href="<?php echo $page_contacts['facebook']; ?>"><i class="fa fa-facebook"></i></a>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $page_contacts['whatsapp_number_1']); ?>&text= <?php echo $page_contacts['whatsapp_message']; ?>"><i class="fa fa-whatsapp"></i></a>
                        <a href="#!"><i class="fa fa-linkedin"></i></a>
                        <a href="#!"><i class="fa fa-git"></i></a>
                    </div>

						</div>
					</div>
                    <!-- AUTHOR -->






					<div class="related-posts block">
						<h3 class="block-title"><span>Related Posts</span> <?php // echo $blog['category_id']; ?></h3>

						<div id="latest-news-slide" class="owl-carousel owl-theme latest-news-slide">
                            <?php foreach($blogs as $data): ?>
                                <?php if($data->category_id == $blog['category_id'] && $data->blog_id != $blog['blog_id']): ?>
                                    <div class="item">
                                        <div class="post-block-style clearfix">
                                            <div class="post-thumb">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $data->blog_id; ?>"><img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $data->blog_image; ?>" alt="" /></a>
                                            </div>
                                            <a class="post-cat" href=""><?php echo $data->category_name; ?></a>
                                            <div class="post-content">
                                                <h2 class="post-title title-medium">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $data->blog_id; ?>"><?php echo $data->blog_title; ?></a>
                                                </h2>
                                                <div class="post-meta">
                                                    <span class="post-author"><a href="#!"><?php echo $data->blog_author; ?></a></span>
                                                    <span class="post-date"><?php echo $data->date_posted; ?></span>
                                                </div>
                                            </div><!-- Post content end -->
                                        </div><!-- Post Block style end -->
                                    </div><!-- Item 1 end -->
                                <?php endif; ?>
                            <?php endforeach; ?>




						</div><!-- Carousel end -->

					</div><!-- Related posts end -->

					<!-- Post comment start -->
					<div id="comments" class="comments-area block">
						<h3 class="block-title"><span><?php if($count_comments < 10){ echo "0".$count_comments;}else{ echo $$count_comments; } ?> Comments</span></h3>

						<ul class="comments-list">


							<li>
                                <?php $counter = 0; ?>
                                <?php foreach($blog_comments as $comment): ?>
									<?php if($comment->blog_id == $blog['blog_id']){ ?>
                                    <?php $counter++; if(($counter % 2) == 1): ?>
                                        <div class="comment">
                                            <img class="comment-avatar pull-left" alt="" src="<?php echo base_url();?>sss/blogs/images/avatars/avatar.png">
                                            <div class="comment-body">
                                                <div class="meta-data">
                                                    <span class="comment-author"><?php echo $comment->name; ?></span>
                                                    <span class="comment-date pull-right"><?php echo $comment->date_created; ?> at <?php echo $comment->time; ?></span>
                                                </div>
                                                <div class="comment-content">
                                                <p><?php echo $comment->comment; ?></p></div>
                                                <div class="text-left">
                                                    <!-- <a class="comment-reply" href="#">Reply</a> -->
                                                </div>	
                                            </div>
                                        </div><!-- Comments end -->
                                    <?php else: ?>

                                        <ul class="comments-reply">
                                            <li>
                                                <div class="comment">
                                                    <img class="comment-avatar pull-left" alt="" src="<?php echo base_url();?>sss/blogs/images/avatars/avatar.png">
                                                    <div class="comment-body">
                                                        <div class="meta-data">
                                                            <span class="comment-author"><?php echo $comment->name; ?></span>
                                                            <span class="comment-date pull-right"><?php echo $comment->date_created; ?> at <?php echo $comment->time; ?></span>
                                                        </div>
                                                        <div class="comment-content">
                                                        <p><?php echo $comment->comment; ?></p></div>
                                                        <div class="text-left">
                                                            <!-- <a class="comment-reply" href="#">Reply</a> -->
                                                        </div>	
                                                    </div>
                                                </div><!-- Comments end -->
                                            </li>
                                        </ul><!-- comments-reply end -->

                                    <?php endif; ?>
                                    <?php } ?>
                                <?php endforeach?>



							</li><!-- Comments-list li end -->






						</ul><!-- Comments-list ul end -->
					</div><!-- Post comment end -->

					<div class="comments-form">
						<h3 class="title-normal">Leave a comment</h3>

						<form role="form" action="<?php echo base_url();?>blogs/add_comment" method="POST">
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<textarea class="form-control required-field" id="comment" name="comment" placeholder="Your Comment" rows="10" required></textarea>
									</div>
								</div><!-- Col end -->

								<div class="col-md-12">
									<div class="form-group">
										<input class="form-control" name="name" id="name" placeholder="Your Name" type="text" required>
									</div>
								</div><!-- Col end -->

								<div class="col-md-12">
									<div class="form-group">
										<input class="form-control" name="email" id="email" placeholder="Your Email" type="email" required>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<input class="form-control" name="website" placeholder="Your Website / Optional" type="text">
									</div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
										<input class="form-control" name="chars" placeholder="Human Verifier / Please type in the text you see Bellow" type="text" required>
										<input type="hidden" name="blog_id" value="<?php echo $blog['blog_id']; ?>>">
									</div>
								</div>
								<div class="col-md-12">
									<div class="form-group">
										<p><strong class="text text-danger"><?php echo "NeWz".$blog['blog_id'];?></strong></p>
									</div>
								</div>
							</div><!-- Form row end -->
							<div class="clearfix">
								<button class="comments-btn btn btn-primary" type="submit">Post Comment</button> 
							</div>
						</form><!-- Form end -->
					</div><!-- Comments form end -->

				</div><!-- Content Col end -->

				<div class="col-lg-4 col-md-12">
					<div class="sidebar sidebar-right">
						<div class="widget">
							<h3 class="block-title"><span>Follow Us</span></h3>

							<ul class="social-icon">
								<!-- <li><a href="#" target="_blank"><i class="fa fa-rss"></i></a></li> -->
								<li><a href="<?php echo $page_contacts['facebook']; ?>" target="_blank"><i class="fa fa-facebook"></i></a></li>
								<li><a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $page_contacts['whatsapp_number_1']); ?>&text= <?php echo $page_contacts['whatsapp_message']; ?>" target="_blank"><i class="fa fa-whatsapp bg bg-success"></i></a></li>
								<li><a href="<?php echo $page_contacts['linkedin']; ?>" target="_blank"><i class="fa fa-linkedin bg bg-primary"></i></a></li>
								<li><a href="#!" ><i class="fa fa-twitter"></i></a></li>
								<li><a href="<?php echo $page_contacts['github']; ?>" target="_blank"><i class="fa fa-git"></i></a></li>

								<!-- <li><a href="#" target="_blank"><i class="fa fa-google-plus"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-vimeo-square"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-youtube"></i></a></li> -->
							</ul>
						</div><!-- Widget Social end -->

						<div class="widget color-default">
							<h3 class="block-title"><span>Latest Posts</span></h3>



							<div class="list-post-block">
								<ul class="list-post">
                                    <?php foreach($blogs as $data): ?>
                                        <?php //if($data->blog_id != $blog['blog_id']): ?>
                                            <li class="clearfix">
                                                <div class="post-block-style post-float clearfix">
                                                    <div class="post-thumb">
                                                        <a href="<?php echo base_url(); ?>blogs/blog_view/<?php echo $data->blog_id; ?>">
                                                            <img class="img-fluid" src="<?php echo base_url(); ?>sss/blogs/images/news/<?php echo $data->blog_image; ?>" alt="" />
                                                        </a>
                                                        <a class="post-cat" href="#!"><?php echo $data->category_name; ?></a>
                                                    </div><!-- Post thumb end -->

                                                    <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                            <a href="<?php echo base_url(); ?>blogs/blog_view/<?php echo $data->blog_id; ?>"><?php echo word_limiter($data->blog_title, 11); ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                            <span class="post-date"><?php echo $data->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                                </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php //endif; ?>
                                    <?php endforeach; ?>



								</ul><!-- List post end -->
							</div><!-- List post block end -->

						</div><!-- Popular news widget end -->

						<div class="widget text-center" id="sidebar-ad">
							<div class="image-shadow-wrapper">
								<img class="banner img-fluid" src="<?php echo base_url(); ?>sss/blogs/ads/pic_ad.png" alt="" />
							</div>
						</div>

						<div id="video-ad-popup">
                            <button id="video-ad-close">✕</button>
                            <a href="<?php echo base_url(); ?>contact" target="_blank">
                                <video autoplay muted loop playsinline>
                                    <source src="<?php echo base_url(); ?>sss/blogs/ads/ad.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </a>
                        </div>
						<!-- Sidebar Ad end -->

						<div class="widget widget-tags">
							<h3 class="block-title"><span>Tags</span></h3>
							<ul class="unstyled clearfix">
			              	<li><a href="#!">Apps</a></li>
			              	<li><a href="#!">Architechture</a></li>
			              	<li><a href="#!">Food</a></li>
			              	<li><a href="#!">Gadgets</a></li>
			              	<li><a href="#!">Games</a></li>
			              	<li><a href="#!">Health</a></li>
			              	<li><a href="#!">Lifestyles</a></li>
			              	<li><a href="#!">Robotics</a></li>
			              	<li><a href="#!">Software</a></li>
			              	<li><a href="#!">Tech</a></li>
			              	<li><a href="#!">Travel</a></li>
			              	<li><a href="#!">Video</a></li>
			            </ul>
						</div><!-- Tags end -->

						<div class="widget m-bottom-0">
							<h3 class="block-title"><span>Subscribe to our News Blog</span></h3>
							<div class="ts-newsletter">
								<div class="newsletter-introtext">
									<h4>Get Updates</h4>
									<p>Subscribe to our newsletter or join us on WhatsApp to get the best stories!</p>
								</div>

								<div class="newsletter-form">
									<!-- <form action="#" method="post">
										<div class="form-group">
											<input type="email" name="email" id="newsletter-form-email" class="form-control form-control-lg" placeholder="E-mail" autocomplete="off">
											<button class="btn btn-primary">Subscribe</button>
										</div>
									</form> -->

									<!-- WhatsApp Subscription Button -->
									<div class="text-center mt-3">
										<a href="https://wa.me/256788015374?text=Hello%2C%20I%20would%20like%20to%20subscribe%20to%20your%20blog%20updates" target="_blank" class="btn btn-success">
											<i class="fa fa-whatsapp"></i> Subscribe via WhatsApp
										</a>
									</div>
								</div>
							</div><!-- Newsletter end -->
						</div><!-- Newsletter widget end -->

					</div><!-- Sidebar right end -->
				</div><!-- Sidebar Col end -->

			</div><!-- Row end -->
		</div><!-- Container end -->
	</section><!-- First block end -->



<script>
    function showPopup() {
        const popup = document.getElementById("video-ad-popup");
        popup.style.display = "block";
        popup.style.animation = "slideIn 1s ease forwards";
    }

    // Close and reappear once per session
    document.getElementById("video-ad-close").addEventListener("click", function () {
        const popup = document.getElementById("video-ad-popup");
        popup.style.display = "none";

        // Only reappear if not already done this session
        if (!sessionStorage.getItem("adReappeared")) {
            setTimeout(() => {
                showPopup();
                sessionStorage.setItem("adReappeared", "true");
            }, 30000); // Reappear after 30 seconds
        }
    });
</script>