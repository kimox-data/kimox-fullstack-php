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

    #sidebar-ad {
    position: relative;
    padding-top: 20px;
    }

    #sidebar-ad .dismiss-btn {
        position: absolute;
        top: 5px;
        right: 10px;
        background: rgba(0,0,0,0.6);
        color: white;
        border: none;
        font-size: 16px;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        line-height: 23px;
        text-align: center;
        cursor: pointer;
        z-index: 999;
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
            
    <section class="featured-post-area no-padding">
		<div class="container">
			<div class="row">



				<div class="col-lg-12 col-md-12 pad-r">
					<div id="featured-slider" class="owl-carousel owl-theme featured-slider content-bottom">

                        <?php $data = array_slice($blogs, 0, 5);?>
                        <?php foreach($data as $blog): ?>
						<div class="item" style="background-image:url(<?php echo base_url();?>sss/blogs/images/news/<?php echo $blog->blog_image; ?>)">
							<div class="featured-post">
						 		<div class="post-content">
						 			<a class="post-cat" href="#!"><?php echo $blog->category_id; ?></a>
						 			<h2 class="post-title title-extra-large">
						 				<a href="<?php echo base_url();?>blogs/blog_view/<?php echo $blog->blog_id; ?>"><?php echo $blog->blog_title; ?></a>
						 			</h2>
						 			<span class="post-date"><?php echo $blog->date_posted; ?></span>
						 		</div>
						 	</div><!--/ Featured post end -->
						</div><!-- Item 1 end -->
                        <?php endforeach; ?>




					</div><!-- Featured owl carousel end-->
				</div><!-- Col 7 end -->

			</div><!-- Row end -->
		</div><!-- Container end -->
	</section><!-- Trending post end -->

	<section class="block-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
               <!--- Featured Tab startet -->
               <div class="featured-tab color-orange">
                  <h3 class="block-title"><span>News</span></h3>
                  <ul class="nav nav-tabs">


                    <?php foreach($categories as $category): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php if($category->tab_id == strtolower('technology')){ echo 'active';} ?>" href="#<?php echo $category->tab_id; ?>" data-toggle="tab">
                           <span class="tab-head">
                           <span class="tab-text-title"><?php echo $category->category_name; ?></span>					
                        </span>
                        </a>
                     </li>
                     <hr>
                    <?php endforeach; ?>
                    

                  </ul>
                  
                  <div class="tab-content">

                  




                        <!-- TECHNOLOGY -->
                     <div class="tab-pane animated fadeInRight active" id="<?php echo 'technology'; ?>">
                        <div class="row">

                            <?php  $data = array_slice(array_reverse($technology), 0, 1);?>
                            <?php foreach($data as $tech): ?>
                                <?php if($tech->tab_id === 'technology'){ ?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $tech->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $tech->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="<?php echo base_url();?>blogs/blog_view/<?php echo $tech->blog_id; ?>"><?php echo $tech->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $tech->blog_id; ?>"><?php echo $tech->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $tech->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $tech->date_posted; ?></span>
                                            </div>
                                            <p><?php echo word_limiter($tech->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($technology), 0, 5);?>
                                    <?php foreach($data as $tech): ?>
                                        <?php if($tech->tab_id === 'technology'){ ?>
                                    <li class="clearfix">
                                       <div class="post-block-style post-float clearfix">
                                          <div class="post-thumb">
                                             <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $tech->blog_id; ?>">
                                                <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $tech->blog_image; ?>" alt="" />
                                             </a>
                                          </div><!-- Post thumb end -->
                                          <!-- <a class="post-cat" href="#!"><?php //echo $tech->category_name; ?></a> -->

                                          <div class="post-content">
                                                <h2 class="post-title title-small">
                                                   <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $tech->blog_id; ?>"><?php echo $tech->blog_title; ?></a>
                                                </h2>
                                                <div class="post-meta">
                                                   <span class="post-date"><?php echo $tech->date_posted; ?></span>
                                                </div>
                                             </div><!-- Post content end -->
                                       </div><!-- Post block style end -->
                                    </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>



                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->






                    <!-- LIFESTYLE -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'lifestyle'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($lifestyle), 0, 2);?>
                            <?php foreach($data as $life): ?>
                                <?php if($life->tab_id === 'lifestyle'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $life->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $life->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#"><?php echo $life->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $life->blog_id; ?>"><?php echo $life->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $life->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $life->date_posted; ?></span>
                                            </div>
                                            <p><?php echo word_limiter($life->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($lifestyle), 0, 5);?>
                                    <?php foreach($data as $life): ?>
                                        <?php if($life->tab_id === 'lifestyle'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $life->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $life->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php // echo $life->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $life->blog_id; ?>"><?php echo $life->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $life->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->





                    <!-- HEALTH -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'health'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($health), 0, 2);?>
                            <?php foreach($data as $heal): ?>
                                <?php if($heal->tab_id === 'health'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="#">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $heal->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $heal->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $heal->blog_id; ?>"><?php echo $heal->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $heal->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $heal->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($heal->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($health), 0, 5);?>
                                    <?php foreach($data as $heal): ?>
                                        <?php if($heal->tab_id === 'health'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $heal->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $heal->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php // echo $heal->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $heal->blog_id; ?>"><?php echo $heal->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $heal->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->




                     


                    <!-- POLITICS -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'politics'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($politics), 0, 1);?>
                            <?php foreach($data as $political): ?>
                                <?php if($political->tab_id === 'politics'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $political->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $political->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $political->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $political->blog_id; ?>"><?php echo $political->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $political->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $political->date_posted; ?></span>
                                            </div>
                                            <p><?php echo word_limiter($political->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($politics), 0, 5);?>
                                    <?php foreach($data as $political): ?>
                                        <?php if($political->tab_id === 'politics'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $political->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $political->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php // echo $political->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $political->blog_id; ?>"><?php echo $political->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $political->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->


              



                    <!-- BUSINESS -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'business'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($business), 0, 1);?>
                            <?php foreach($data as $biz): ?>
                                <?php if($biz->tab_id === 'business'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $biz->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $biz->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $biz->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $biz->blog_id; ?>"><?php echo $biz->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $biz->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $biz->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($biz->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($business), 0, 5);?>
                                    <?php foreach($data as $biz): ?>
                                        <?php if($biz->tab_id === 'business'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $biz->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $biz->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php //echo $biz->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $biz->blog_id; ?>"><?php echo $biz->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $biz->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->






                    <!-- TRAVEL -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'travel'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($travel), 0, 1);?>
                            <?php foreach($data as $trav): ?>
                                <?php if($trav->tab_id === 'travel'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $trav->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $trav->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $trav->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $trav->blog_id; ?>"><?php echo $trav->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $trav->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $trav->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($trav->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($travel), 0, 5);?>
                                    <?php foreach($data as $trav): ?>
                                        <?php if($trav->tab_id === 'travel'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $trav->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $trav->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php //echo $trav->category_id; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $trav->blog_id; ?>"><?php echo $trav->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $trav->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->






                    <!-- SPORTS -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'sports'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($sports), 0, 1);?>
                            <?php foreach($data as $sport): ?>
                                <?php if($sport->tab_id === 'sports'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $sport->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $sport->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $sport->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $sport->blog_id; ?>"><?php echo $sport->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $sport->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $sport->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($sport->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($sports), 0, 5);?>
                                    <?php foreach($data as $sport): ?>
                                        <?php if($sport->tab_id === 'sports'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $sport->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $sport->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php echo $sport->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $sport->blog_id; ?>"><?php echo $sport->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $sport->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->









                    <!-- ENTERTAINMENT -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'entertainment'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($entertainment), 0, 1);?>
                            <?php foreach($data as $ent): ?>
                                <?php if($ent->tab_id === 'entertainment'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $ent->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $ent->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $ent->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $ent->blog_id; ?>"><?php echo $ent->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $ent->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $ent->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($ent->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($entertainment), 0, 5);?>
                                    <?php foreach($data as $sport): ?>
                                        <?php if($ent->tab_id === 'entertainment'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $ent->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $ent->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php // echo $ent->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $ent->blog_id; ?>"><?php echo $ent->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $ent->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->






                    <!-- Education -->
                    <div class="tab-pane animated fadeInRight" id="<?php echo 'education'; ?>">
                        <div class="row">

                            <?php $data = array_slice(array_reverse($education), 0, 1);?>
                            <?php foreach($education as $edu): ?>
                                <?php if($edu->tab_id === 'education'){ ?>
                                    <?php?>
                                    <div class="col-lg-6 col-md-6">
                                    <div class="post-block-style clearfix">
                                        <div class="post-thumb">
                                            <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $edu->blog_id; ?>">
                                            <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $edu->blog_image; ?>" alt="" />
                                            </a>
                                        </div>
                                        <a class="post-cat" href="#!"><?php echo $edu->category_name; ?></a>
                                        <div class="post-content">
                                            <h2 class="post-title">
                                                <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $edu->blog_id; ?>"><?php echo $edu->blog_title; ?></a>
                                            </h2>
                                            <div class="post-meta">
                                                <span class="post-author"><a href="#!"><?php echo $edu->blog_author; ?></a></span>
                                                <span class="post-date"><?php echo $edu->date_posted; ?></span>
                                            </div>
                                            <p><?php echo  word_limiter($edu->blog_description, 100); ?></p>
                                            </div><!-- Post content end -->
                                    </div><!-- Post Block style end -->
                                    </div><!-- Col end -->
                                <?php } ?>
                            <?php endforeach; ?>


                           <div class="col-lg-6 col-md-6">
                              <div class="list-post-block">
                                 <ul class="list-post">


                                    <?php $data = array_slice(array_reverse($education), 0, 5);?>
                                    <?php foreach($data as $edu): ?>
                                        <?php if($edu->tab_id === 'education'){ ?>
                                            <li class="clearfix">
                                            <div class="post-block-style post-float clearfix">
                                                <div class="post-thumb">
                                                    <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $edu->blog_id; ?>">
                                                        <img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $edu->blog_image; ?>" alt="" />
                                                    </a>
                                                </div><!-- Post thumb end -->
                                                <!-- <a class="post-cat" href="#!"><?php echo $edu->category_name; ?></a> -->

                                                <div class="post-content">
                                                        <h2 class="post-title title-small">
                                                        <a href="<?php echo base_url();?>blogs/blog_view/<?php echo $edu->blog_id; ?>"><?php echo $edu->blog_title; ?></a>
                                                        </h2>
                                                        <div class="post-meta">
                                                        <span class="post-date"><?php echo $edu->date_posted; ?></span>
                                                        </div>
                                                    </div><!-- Post content end -->
                                            </div><!-- Post block style end -->
                                            </li><!-- Li 1 end -->
                                        <?php } ?>
                                    <?php endforeach; ?>


                                 </ul><!-- List post end -->
                              </div><!-- List post block end -->
                           </div><!-- List post Col end -->
                        </div><!-- Tab pane Row 1 end -->
                     </div><!-- Tab pane 1 end -->






                  </div><!-- tab content -->
               </div><!-- Technology Tab end -->

               <!-- <div class="gap-20"></div> -->
               









               <div class="gap-40"></div>
               
               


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
							<h3 class="block-title"><span>Most Viewed</span></h3>

							<!-- <div class="post-overaly-style clearfix">
								<div class="post-thumb" id="sidebar-ad">
									<a href="#">
										<img class="img-fluid" src="<?php echo base_url(); ?>sss/blogs/images/banner-ads/ad-sidebar.png" alt="" />
									</a>
								</div>
							</div> -->
                            <!-- Post Overaly Article end -->



                            
							<div class="list-post-block">
								<ul class="list-post">


                                <?php $data = array_slice($blogs_view_count, 0, 10);?>
                                    <?php foreach($data as $count): ?>
									<li class="clearfix">
										<div class="post-block-style post-float clearfix">
											<div class="post-thumb">
												<a href="<?php echo base_url();?>blogs/blog_view/<?php echo $count->blog_id; ?>">
													<img class="img-fluid" src="<?php echo base_url();?>sss/blogs/images/news/<?php echo $count->blog_image; ?>" alt="" />
												</a>
												<a class="post-cat" href="<?php echo base_url();?>blogs/blog_view/<?php echo $count->blog_id; ?>"><?php echo $count->category_name; ?></a>
											</div><!-- Post thumb end -->

											<div class="post-content">
									 			<h2 class="post-title title-small">
									 				<a href="<?php echo base_url();?>blogs/blog_view/<?php echo $count->blog_id; ?>"><?php echo word_limiter($count->blog_title, 11);?></a>
									 			</h2>
									 			<div class="post-meta">
									 				<span class="post-date"><?php echo $count->date_posted;?></span>
									 			</div>
								 			</div><!-- Post content end -->
										</div><!-- Post block style end -->
									</li><!-- Li 1 end -->
                                    <?php endforeach; ?>



								</ul><!-- List post end -->
							</div><!-- List post block end -->

						</div><!-- Popular news widget end -->

						<div class="widget text-center" id="sidebar-ad">
                            <!-- <button class="dismiss-btn" onclick="document.getElementById('sidebar-ad').style.display='none';">✕</button> -->
                            <a href="<?php echo base_url();?>contact">
                                <div class="image-shadow-wrapper">
                                    <img class="banner img-fluid" src="<?php echo base_url(); ?>sss/blogs/ads/pic_ad.png" alt="" />
                                </div>
                            </a>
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