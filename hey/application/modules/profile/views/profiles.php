






                <!-- <div class="mb-3 shadow-sm rounded box bg-white osahan-slider-main">
                    <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                        <div class="font-weight-bold">
                            <div class="text-truncate"><h6>Trending Jobs</h6></div>
                        </div>
                    </div>
                    <div class="osahan-slider">



                        <div class="osahan-slider-item">
                           <a href="job-profile.html">
                              <div class="shadow-sm border rounded bg-white job-item job-item mr-2 mt-3 mb-3">
                                 <div class="d-flex align-items-center p-3 job-item-header">
                                    <div class="overflow-hidden mr-2">
                                       <h6 class="font-weight-bold text-dark mb-0 text-truncate">UI/UX designer</h6>
                                       <div class="text-truncate text-primary">Envato</div>
                                       <div class="small text-gray-500"><i class="feather-map-pin"></i> India, Punjab</div>
                                    </div>
                                    <img class="img-fluid ml-auto" src="img/l1.png" alt="">
                                 </div>
                                 <div class="d-flex align-items-center p-3 border-top border-bottom job-item-body">
                                    <div class="overlap-rounded-circle d-flex">
                                       <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p1.png" alt="" data-original-title="Sophia Lee">
                                       <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p2.png" alt="" data-original-title="John Doe">
                                       <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p3.png" alt="" data-original-title="Julia Cox">
                                       <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p4.png" alt="" data-original-title="Robert Cook">
                                       <img class="rounded-circle shadow-sm" data-toggle="tooltip" data-placement="top" title="" src="img/p5.png" alt="" data-original-title="Sophia Lee">
                                    </div>
                                    <span class="font-weight-bold text-primary">18 connections</span>
                                 </div>
                                 <div class="p-3 job-item-footer">
                                    <small class="text-gray-500"><i class="feather-clock"></i> Posted 3 Days ago</small>
                                 </div>
                              </div>
                           </a>
                        </div>
                        
                        
                    </div>
                </div> -->




                <?php foreach($posts as $post): ?>
                <?php if($post->privacy == strtolower('public')): // || $post->user_id == $this->session->userdata('user_id')): ?>
                    <?php $data = explode(' ', $post->created_at); ?>
                     <?php if($data[0] == date('Y-m-d')): ?>
                    <div class="box shadow-sm border rounded bg-white mb-3 osahan-post">
                        <div class="p-3 d-flex align-items-center border-bottom osahan-post-header">
                            <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $post->profile_image;?>" alt="">
                            <!-- <div class="status-indicator bg-success"></div> -->
                            </div>
                            <div class="font-weight-bold">
                                <div class="small text-gray-500"><?php echo "Posted By :";?></div>
                                <?php if($post->user_id == $this->session->userdata('user_id')): ?>
                                    <div class="text-truncate"><strong><?php echo "You";?></strong></div>
                                <?php else: ?>
                                    <div class="text-truncate"><strong><?php echo $post->first_name." ".$post->last_name;?></strong></div>
                                <?php endif; ?>
                                <div class="small text-gray-500"><?php // echo $post->user_roll;?></div>
                            </div>
                            <?php $data = explode(' ', $post->created_at); ?>
                            <span class="ml-auto small"><?php echo $data[0];?></span>
                        </div>
                        <div class="p-3 border-bottom osahan-post-body">
                            <div class="p-3 border-bottom osahan-post-body">
                                <img src="<?php echo base_url();?>assets/img/posts/<?php echo $post->post_image;?>" class="img-fluid" width="200px" alt="Post image">
                            </div>
                            <p class="mb-0">
                                <?php echo $post->post_description; ?>
                            </p>
                        </div>

                        <?php if($post->user_id == $this->session->userdata('user_id')): ?>
                            <form action="">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <div class="p-3 d-flex align-items-center w-100" href="#">
                                            <div class="dropdown-list-image mr-3">
                                                <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $this->session->userdata('profile_image');?>" alt="">
                                                <!-- <div class="status-indicator bg-success"></div> -->
                                            </div>
                                            <div>
                                                <input type="hidden" name="user_id" value="<?php echo $this->session->userdata('user_id');?>">
                                                <input type="hidden" name="hey_key" value="<?php echo $this->session->userdata('hey_key');?>">
                                            </div>
                                            <div class="w-100">
                                                <textarea name="post_comment" placeholder="Comment..." maxlength="250" class="form-control border-0 p-0 shadow-none" rows="3"></textarea>
                                            </div>
                                            <div class="flex-shrink-1">
                                                <button type="submit" class="btn btn-outline-primary btn-sm">Comment</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="p-3 border-bottom osahan-post-footer">
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-heart text-danger"></i> <?php echo $post->likes_count; ?></a>
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-message-square"></i> <?php echo $post->comments_count; ?></a>
                                <a href="#!" class="mr-3 text-secondary"><i class="feather-share-2"></i> <?php echo $post->shares_count; ?></a>
                            </div>
                        <?php else: ?>
                            <div class="p-3">
                                <button type="button" class="btn btn-outline-primary btn-sm mr-1">Follow Creator</button>
                                <!-- <button type="button" class="btn btn-light btn-sm mr-1">😍</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm mr-1">Whats it about?</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm mr-1">Oooo Great Wow</button> -->
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php endif; ?>
                <?php endforeach; ?>

