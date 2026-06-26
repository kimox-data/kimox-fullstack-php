<div class="box shadow-sm border rounded bg-white mb-3">
                     <div class="box-title border-bottom p-3">
                        <h6 class="m-0">Friends and Requests</h6>
                     </div>
                     <div class="box-body p-3">


                           <!-- Scrollable container -->
                           <div style="max-height: 400px; overflow-y: auto;">
                              <?php foreach($friends as $friend): ?>
                              <?php if($friend->friend_id == $this->session->userdata('user_id') || $friend->user_id == $this->session->userdata('user_id')): ?>
                              <div class="d-flex align-items-center osahan-post-header mb-3 people-list">
                                 <?php if($friend->status == 'Pending' && $friend->user_id != $this->session->userdata('user_id')): ?>
                                 <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->user_id; ?>">
                                    <div class="dropdown-list-image mr-3">
                                       <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $friend->profile_image; ?>" alt="">
                                    </div>
                                 </a>
                                 <div class="font-weight-bold mr-2">
                                    <div class="text-truncate">
                                       <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->user_id; ?>">
                                          <?php echo $friend->first_name.' '.$friend->last_name; ?>
                                       </a>
                                    </div>
                                    <?php elseif($friend->status == 'Friends' && $friend->user_id != $this->session->userdata('user_id')): ?>
                                       <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->user_id; ?>">
                                       <div class="dropdown-list-image mr-3">
                                          <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $friend->profile_image; ?>" alt="">
                                       </div>
                                    </a>
                                    <div class="font-weight-bold mr-2">
                                       <div class="text-truncate">
                                          <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->user_id; ?>">
                                             <?php echo $friend->first_name.' '.$friend->last_name; ?>
                                          </a>
                                       </div>
                                    <?php else: ?>
                                       <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->friend_id; ?>">
                                          <div class="dropdown-list-image mr-3">
                                             <img class="rounded-circle" src="<?php echo base_url();?>assets/img/users/profile/<?php echo $friend->friend_image; ?>" alt="">
                                          </div>
                                       </a>
                                       <div class="font-weight-bold mr-2">
                                          <div class="text-truncate">
                                             <a class="text text-light" href="<?php echo base_url();?>profile/user_profile/<?php echo $friend->friend_id; ?>">
                                                <?php echo $friend->full_name; ?>
                                             </a>
                                          </div>
                                    <?php endif; ?>
                                    <?php if($friend->status === 'Pending' && $friend->user_id != $this->session->userdata('user_id')): ?>
                                       <div class="small text-gray-500"><span class="text text-warning">Request <?php echo $friend->status; ?></span></div>
                                       </div>
                                          <span class="ml-auto">
                                             <form action="<?php echo base_url();?>friends/accept_friend" method="POST">
                                                <input type="hidden" name="tag" value="/">
                                                <input type="hidden" name="id" value="<?php echo $friend->id; ?>">
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                   <!-- <i class="feather-user-plus"></i> -->
                                                   <small>Accept</small>
                                                </button>
                                             </form>
                                          </span>
                                    <?php elseif($friend->status === 'Pending' && $friend->user_id == $this->session->userdata('user_id')): ?>
                                       <div class="small text-gray-500"><small class="text text-warning"><?php echo "Request Sent" ?></small></div>
                                       </div>
                                          <span class="ml-auto">
                                             <!-- <form action="<?php echo base_url();?>friends/accept_friend" method="POST">
                                                <input type="hidden" name="tag" value="/">
                                                <input type="hidden" name="friend_id" value="<?php echo $friend->user_id; ?>">
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                   <i class="feather-user-plus"></i>
                                                   <small>Accept</small>
                                                </button>
                                             </form> -->
                                             <a href="#!" class="btn btn-danger btn-sm"><i class="feather-x"></i></a>
                                          </span>
                                    <?php else: ?>
                                       <div class="small text-gray-500"><span class="text text-success"><?php echo $friend->status; ?></span></div>
                                       </div>
                                          <span class="ml-auto">
                                             <!-- <form action="<?php echo base_url();?>friends/accept_friend" method="POST">
                                                <input type="hidden" name="tag" value="/">
                                                <input type="hidden" name="friend_id" value="<?php echo $friend->user_id; ?>">
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                   <i class="feather-user-plus"></i>
                                                </button>
                                             </form> -->
                                             <a href="#!" class="btn btn-success btn-sm"><i class="feather-check"></i></a>
                                          </span>
                                    <?php endif; ?>

                              </div>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </div>





                     </div>
                  </div>