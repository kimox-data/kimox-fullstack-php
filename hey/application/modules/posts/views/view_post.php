<?php if($this->session->userdata('user_id')): ?>
<section class="candidates-profile-bg">
   <div class="bg-overlay"></div>
   <div class="container">
      <div class="row justify-content-center">
            <div class="col-md-6">
               <div class="candidates-profile-details text-center">
                  <!-- <img src="<?php echo base_url();?>assets/img/users/profile/<?php // echo $this->session->userdata('profile_image');?>" class="img-fluid d-block mx-auto rounded-circle img-thumbnail mb-4"> -->
                  <!-- <h4 class="text-white candidates-profile-name mb-2"><?php // echo $this->session->userdata('first_name').' '.$this->session->userdata('last_name');?></h4> -->
                  <!-- <h4 class="text-white candidates-profile-name mb-2">Post Overview</h4> -->
                    <div>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>main">Home</a></li>
                            <li class="breadcrumb-item active"><?= $title; ?></li>
                        </ol>
                    </div>
               </div>
            </div>
      </div>
   </div>
</section>
<!-- end home -->
<?php endif; ?>






    <!-- BLOG LIST START -->
    <section class="section">
        <div class="container">
            <div class="row">


            
                <!-- <div class="col-lg-4">
                    <div class="job-detail mt-4">
                        <h5 class="text-dark text-center p-2 mb-0">Other Freelancers</h5>
                        <hr class="m-0">
                        <div class="p-3" style="max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                           <?php foreach($users as $other): ?>
                              <?php if($other->user_id != $this->session->userdata('user_id')): ?>
                                    <div class="media">
                                       <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>">
                                                <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $other->profile_image; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                          </a>
                                       </div>
                                       <div class="media-body ml-2">
                                          <p class="mb-0 text-muted mb-0 f-13">
                                                <strong><a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>" class="text-dark"><?php echo $other->first_name.' '.$other->last_name; ?></a></strong>
                                          </p>
                                          <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                   <a href="<?php echo base_url();?>profile/user_profile/<?php echo $other->user_id; ?>" class="text-dark">
                                                      <p class="mb-0"><?php echo $other->user_roll; ?></p>
                                                   </a>
                                                </li>
                                          </ul>
                                       </div>
                                    </div>
                                    <hr>
                              <?php endif; ?>
                           <?php endforeach; ?>
                        </div>
                    </div>
                </div> -->



                <div class="col-lg-8">


                  <?php // foreach($posts as $post): ?>
                  <?php if($post['privacy'] == strtolower('public') || $post['user_id'] == $this->session->userdata('user_id')): ?>
                    <div class="job-detail mt-4 p-2">
                    
                        <div class="blog-details meta mt-2">
                        <div class="media">
                           <div class="blog-list-img mr-2 rounded-circle">
                              <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post['user_id']; ?>">
                                    <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $post['profile_image']; ?>" alt="" class="img-fluid mx-auto d-block rounded" style="width: 50px; height: 50px; object-fit: cover;">
                              </a>
                           </div>
                           <div class="media-body ml-2">
                              <p class="mb-0 text-muted mb-0 f-13">Posted By</p>
                              <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <?php if($post['user_id'] == $this->session->userdata('user_id')): ?>
                                          <p class="mb-0 text-custom mb-0 f-13"><strong><?php echo "You"; ?></strong></p>
                                       <?php else: ?>
                                          <p class="mb-0 text-custom mb-0 f-13"><strong><a href="<?php echo base_url();?>profile/user_profile/<?php echo $post['user_id']; ?>" class="text-dark"><?php echo $post['first_name'].' '.$post['last_name']; ?></a></strong></p>
                                       <?php endif; ?>
                                    </li>
                                    
                              </ul>
                           </div>
                        </div>
                        </div>
                        <hr>
                        <div class="blog-details-img">
                           <?php if($post['post_image'] != 'no_image.png'): ?>
                              <img src="<?php echo base_url(); ?>assets/img/posts/<?php echo $post['post_image'];?>"  alt="Post image" class="img-fluid mx-auto d-block">
                           <?php endif;?>
                        </div>
                        <?php $data = explode(' ', $post['created_at']); ?>
                        <div class="blog-details meta mt-2">
                            <ul class="list-inline mb-1">
                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-calendar-range mr-1"></i><?php echo date("d-M-Y", strtotime($data[0])); ?></p>
                                </li>

                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-clock mr-1"></i><?php echo $data[1]; ?></p>
                                </li>

                                <li class="list-inline-item mr-4">
                                    <p class="text-muted mb-0"><i class="mdi mdi-message-reply-text mr-1"></i><?php echo $post['comments_count'];?> Comments</p>
                                </li>

                                <!-- <li class="list-inline-item">
                                    <p class="text-muted mb-0"><i class="mdi mdi-layers mr-1"></i>IT Jobs</p>
                                </li> -->
                            </ul>
                        </div>
                        <div class="blog-details-desc p-2">
                            <!-- <h6 class="mb-3 f-18"><a href="#" class="text-dark">A small river named Duden flows by their place and supplies regelialia.</a></h6> -->
                            <?php // if(str_word_count(strip_tags($post['post_description'])) > 50): ?>
                              <p class="mb-0">
                                 <?php //echo word_limiter($post['post_description'], 50); ?>
                                 <!-- <a href="<?php // echo base_url();?>posts/view_post/<?php // echo $post['post_id']; ?>">More</a> -->
                              </p>
                           <?php //else: ?>
                              <p class="mb-0"><?//= $post['post_description']; ?></p>
                           <?php //endif; ?>
                           <?= $post['post_description']; ?>

                            <!-- <div class="blog-blockquote-desc mb-5 mt-4">
                                <blockquote class="blockquote position-relative">
                                    <i class="fas fa-quote-left text-custom"></i>
                                    <p class="mb-2 font-italic f-14 text-dark">It is a paradisematic country in which roasted parts of sentences fly into your mouth Even the all-powerful Pointing has control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name as of Lorem Ipsum decided to leave.</p>
                                    <h6 class="mb-0"><a href="#" class="text-dark">By : Maude J. McDowell</a></h6>
                                </blockquote>
                            </div> -->

                            <?php //if($post->user_id == $this->session->userdata('user_id')): ?>
                           <?php if(!$this->session->userdata('company_logged_in')): ?>
                              <form action="<?php echo base_url();?>posts/post_comment" method="POST" enctype="multipart/form-data">
                                 <hr>
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="blog-list-img mr-2 rounded-circle">
                                          <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                                                <img src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="" class="img-fluid mx-auto d-block">
                                          </a>
                                       </div>
                                    </div>
                                    <input type="hidden" name="c_count" value="<?php echo $post['comments_count'];?>">
                                    <input type="hidden" name="post_id" value="<?php echo $post['post_id'];?>">
                                    <div class="col-md-10">
                                        <div class="form-group blog-details-form">
                                            <i class="mdi mdi-comment-processing text-muted f-17"></i>
                                            <textarea name="post_comment" placeholder="Comment..." maxlength="250" id="comment" rows="4" class="form-control blog-details" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                       <button type="submit" class="btn btn-secondary btn-sm float-right">Comment</button>
                                    </div>
                                 </div>
                            </form>
                            <?php endif; ?>

                            <hr class="mb-2">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item mt-1">
                                    <p class="mb-0 f-17"><i class="mdi mdi-comment-processing text-custom f-17"></i> <?php echo $post['comments_count']; ?></p>
                                </li>
                                <!-- <li class="list-inline-item mt-1">
                                    <a href="#" class="text-dark">
                                        <p class="mb-0 f-17"><i class="mdi mdi-heart-outline mr-1 text-custom"></i>Like</p>
                                    </a>
                                </li> -->

                                <li class="list-inline-item float-right">
                                    <ul class="blog-details-icons list-inline">
                                        <li class="list-inline-item f-16">Share :</li>
                                        <li class="list-inline-item"><a href="https://wa.me/?text=<?php echo 'Your next big chapter starts here. Come join the freelancers community.!'; ?>%0A<?php echo base_url();?>posts/view_post/<?php echo $post['post_id']; ?>" target="_blank" class=""><i class="mdi mdi-whatsapp"></i></a></li>
                                    </ul>
                                </li>
                            </ul>
                            <hr class="mt-2 mb-2">
                            <?php if($post['user_id'] == $this->session->userdata('user_id')): ?>
                            <div class="p-3">
                                 <form action="<?php echo base_url();?>posts/delete_post/" method="POST">
                                    <input type="hidden" name="post_id" value="<?php echo $post['post_id']; ?>">
                                    <input type="hidden" name="img" value="<?php echo $post['post_image']; ?>">
                                    <button onclick="return confirm('Are you sure you want to delete this post?')" type="submit" class="btn btn-outline-danger btn-sm mr-1">Delete Post</button>
                                 </form>
                            </div>
                           <?php else: ?>
                              <div class="p-3">
                                    <!-- <button type="button" class="btn btn-outline-primary btn-sm mr-1">Follow Creator</button> -->
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $post['user_id']; ?>" class="btn btn-outline-danger btn-sm mr-1">Visit Creator</a>
                                    <!-- <a href="<?php echo base_url();?>posts/view_post/<?php // echo $post['post_id']; ?>" class="btn btn-outline-secondary btn-sm mr-1">View Post</a> -->
                              </div>
                           <?php endif; ?>
                        </div>
                    </div>
                  <?php endif; ?>
                  <?php // endforeach; ?>




                
                    <h6 class="text-dark mt-4"><i class="mdi mdi-comment-multiple mr-2"></i>Comments</h6>
                    <div class="job-detail p-4">

                    <?php foreach($comments as $comment): ?>
                        <?php if($comment->user_id == $this->session->userdata('user_id')): ?>
                        <div class="media">
                            <div class="blog-comment-img">
                                <a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>">
                                    <img class="img-fluid d-block mx-auto rounded-circle" alt="" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>">
                                </a>
                            </div>
                            <div class="media-body ml-3">
                                <h6 class="mb-0"><a href="<?php echo base_url();?>profile/my_profile/<?php echo $this->session->userdata('user_id'); ?>" class="text-dark"> Me </a></h6>
                                <?php $data = explode(' ', $comment->created_at); ?>
                                <p class="text-muted mb-0"><?php echo date('Y-M-d', strtotime($data[0])).' - '.$data[1]; ?></p>
                                <p class="text-muted f-14 mb-2"><?php echo $comment->post_comment; ?></p>
                            </div>
                            <form action="<?php echo base_url();?>posts/delete_comment/" method="POST">
                                <div>
                                    <input type="hidden" name="c_count" value="<?php echo $post['comments_count'];?>">
                                    <input type="hidden" name="post_id" value="<?php echo $post['post_id'];?>">
                                    <input type="hidden" name="comment_id" value="<?php echo $comment->comment_id;?>">
                                    <input type="hidden" name="tag" value="posts/view_post/<?php echo $post['post_id'];?>">
                                </div>
                                <div class="p-3">
                                    <button onclick="return confirm('Are you sure you want to delete this comment?')" type="submit" class="btn btn-outline-danger btn-sm mr-1">Del</button>
                                </div>
                            </form>
                        </div>
                        <hr>
                        <?php else: ?>
                            <div class="media">
                                <div class="blog-comment-img">
                                    <a href="<?php echo base_url();?>profile/user_profile/<?php echo $comment->user_id;?>">
                                        <img class="img-fluid d-block mx-auto rounded-circle" alt="" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $comment->profile_image;?>">
                                    </a>
                                </div>
                                <div class="media-body ml-3">
                                    <h6 class="mb-0"><a href="<?php echo base_url();?>profile/user_profile/<?php echo $comment->user_id;?>" class="text-dark"> <?php echo $comment->first_name.' '.$comment->last_name; ?> </a></h6>
                                    <?php $data = explode(' ', $comment->created_at); ?>
                                    <p class="text-muted mb-0"><?php echo date('Y-M-d', strtotime($data[0])).' - '.$data[1]; ?></p>
                                    <p class="text-muted f-14 mb-2"><?php echo $comment->post_comment; ?></p>
                                </div>
                                <form action="<?php echo base_url();?>posts/delete_comment/" method="POST">
                                    <div>
                                        <input type="hidden" name="c_count" value="<?php echo $post['comments_count'];?>">
                                        <input type="hidden" name="post_id" value="<?php echo $post['post_id'];?>">
                                        <input type="hidden" name="comment_id" value="<?php echo $comment->comment_id;?>">
                                        <input type="hidden" name="tag" value="posts/view_post/<?php echo $post['post_id'];?>">
                                    </div>
                                </form>
                            </div>
                            <hr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </div>
                    </div>




                        <div class="col-lg-4">
                        <div class="job-detail mt-4">
                            <h5 class="text-dark text-center p-2 mb-0">Older Posts</h5>
                            <hr class="m-0">
                            <!-- Added style for height and scrolling -->
                            <div class="p-3" style="max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                            <?php foreach($posts as $list): ?>
                                <?php if($list->user_id == $post['user_id'] && $list->privacy == 'public' && $list->post_id != $post['post_id']): ?>
                                        <div class="media">
                                        <div class="blog-list-img mr-2 rounded-circle">
                                            <a href="<?php echo base_url();?>posts/view_post/<?php echo $list->post_id; ?>">
                                                <img src="<?php echo base_url();?>assets/img/posts/<?php echo $list->post_image; ?>" alt="" class="img-fluid mx-auto d-block" style="width: 50px; height: 50px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="media-body ml-2">
                                            <p class="mb-0 text-muted mb-0 f-13">
                                                <strong><a href="<?php echo base_url();?>posts/view_post/<?php echo $list->post_id; ?>" class="text-dark"><?php echo word_limiter($list->post_description, 5); ?></a></strong>
                                            </p>
                                        </div>
                                        </div>
                                        <hr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </div>
                        </div>


                <!-- </div> -->
            </div>
        </div>
    </section>
    <!-- BLOG LIST END -->