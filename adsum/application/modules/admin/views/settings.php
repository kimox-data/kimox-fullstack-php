<style>
  .switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
  }

  .switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .switch label {
    display: block;
    width: 100%;
    height: 100%;
    background-color: red;
    border-radius: 17px;
    position: absolute;
    cursor: pointer;
  }

  .switch input:checked + label {
    background-color: green;
  }

  .switch label:before {
    content: '';
    width: 26px;
    height: 26px;
    background-color: white;
    border-radius: 50%;
    position: absolute;
    top: 4px;
    left: 4px;
    transition: transform 0.3s ease;
  }

  .switch input:checked + label:before {
    transform: translateX(26px);
  }
</style>
   
   
   
   <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle" id="user" onclick="$('#userImage').click()"
                       src="<?php echo base_url();?>assets/private/users/<?php echo $this->session->userdata('user_image');?>"
                       alt="User profile picture" style="border-radius: 10%;">
                </div>

                <h3 class="profile-username text-center"><?php echo $this->session->userdata('full_name');?></h3>
                <p class="text-muted text-center">Access Key: <span class="text text-primary"><?php echo $this->session->userdata('security_key');?></span></p>

                <!-- <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Followers</b> <a class="float-right">1,322</a>
                  </li>
                  <li class="list-group-item">
                    <b>Following</b> <a class="float-right">543</a>
                  </li>
                  <li class="list-group-item">
                    <b>Friends</b> <a class="float-right">13,287</a>
                  </li>
                </ul> -->

                <!-- <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a> -->
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- About Me Box -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Contact Details</h3>
              </div>
              <div class="card-body">
                <strong><i class="fas fa-phone mr-1"></i> Phone Number</strong>
                <p class="text-muted"><?php echo $this->session->userdata('phone');?></p>
                <hr>
                <strong><i class="fas fa-envelope mr-1"></i> Email Address</strong>
                <p class="text-muted"><small><?php echo strtolower($this->session->userdata('email'));?></small></p>
                <hr>
                <center>
                  <?php if($this->session->userdata('user_access') == 1){?>
                    <p class="text-muted"><small class="badge badge-success"><?php echo "Super Administrator";?></small></p>
                  <?php }elseif($this->session->userdata('user_access') == 2){?>
                    <p class="text-muted"><small class="badge badge-primary"><?php echo "Administrator";?></small></p>
                  <?php }elseif($this->session->userdata('user_access') == 3){?>
                    <p class="text-muted"><small class="badge badge-warning"><?php echo "Second Administrator";?></small></p>
                  <?php }elseif($this->session->userdata('user_access') == 4){?>
                    <p class="text-muted"><small class="badge badge-danger"><?php echo "Staff Member";?></small></p>
                  <?php } ?>
                </center>

                
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#profile" data-toggle="tab">Profile</a></li>
                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2 || $this->session->userdata('user_access') == 3){ ?>
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Page Settings</a></li>
                  <?php }?>
                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2){ ?>
                  <li class="nav-item"><a class="nav-link" href="#staff" data-toggle="tab">Staff</a></li>
                  <?php } ?>
                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2 || $this->session->userdata('user_access') == 3){ ?>
                  <li class="nav-item"><a class="nav-link" href="#meta_data" data-toggle="tab">Meta Data</a></li>
                  <?php }?>

                  <!-- <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Timeline</a></li> -->
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">

                <div class="active tab-pane" id="profile">
                    <form action="<?php echo base_url();?>admin/settings/update_administrator_user/<?php echo $this->session->userdata('user_id');?>/<?php echo $this->session->userdata('user_image');?>" method="POST" enctype="multipart/form-data">
                        <input type="file" name="userfile" id="userImage" style="display: none;">
                        <input type="hidden" name="current_image" value="<?php echo $this->session->userdata('user_image');?>">
                      <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Full name</label>
                        <div class="col-sm-9">
                          <input type="text" name="full_name" class="form-control" value="<?php echo $this->session->userdata('full_name');?>" placeholder="Full Name" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="username" value="<?php echo $this->session->userdata('username');?>" placeholder="Username" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                          <input type="email" class="form-control" name="email" value="<?php echo $this->session->userdata('email');?>" placeholder="Email" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Phone</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="phone" value="<?php echo $this->session->userdata('phone');?>" placeholder="Phone" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Access Key</label>
                        <div class="col-sm-9">
                          <input type="text" readonly class="form-control" name="security_key" value="<?php echo $this->session->userdata('security_key');?>" placeholder="Access Key">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">My Password</label>
                        <div class="col-sm-9">
                          <input type="password" readonly class="form-control" name="password" value="<?php echo $this->session->userdata('password');?>" placeholder="Password">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Current Password</label>
                        <div class="col-sm-9 input-group">
                            <input type="password" class="form-control" name="current_password" id="current_password" placeholder="Current Password">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" onclick="showPasswordCurrent();" type="button"><i id="eyeIconCurrent" class="fa fa-eye-slash"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">New Password</label>
                        <div class="col-sm-9 input-group">
                            <input type="password" class="form-control" name="new_password" id="new_password" placeholder="New Password">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" onclick="showPassword();" type="button"><i id="eyeIcon" class="fa fa-eye-slash"></i></button>
                            </div>
                        </div>
                    </div>

                      <!-- <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <div class="checkbox">
                            <label>
                              <input type="checkbox"> I agree to the <a href="#">terms and conditions</a>
                            </label>
                          </div>
                        </div>
                      </div> -->
                      <div class="form-group row">
                        <div class="offset-sm-3 col-sm-10">
                          <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->



                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2 || $this->session->userdata('user_access') == 3){ ?>
                  <div class="tab-pane" id="settings">
                    <form action="<?php echo base_url();?>admin/settings/page_settings" method="POST" enctype="multipart/form-data">
                      <div class="form-group row">
                        <label class="col-sm-9 col-form-label">Switch service featured images (ON / OFF)</label>
                        <div class="col-sm-3">
                        <!-- <input type="checkbox" name="featured_images_switch" class="form-control bootstrap-switch bootstrap-switch-wrapper" value="1" <?php if($images_switch['featured_images'] == 1){echo 'checked';}else{echo '';}?>> -->
                        <div class="switch">
                          <input type="checkbox" name="featured_images_switch" class="form-control bootstrap-switch bootstrap-switch-wrapper" value="1" id="featured_images_switch" <?php if($images_switch['featured_images'] == 1){echo 'checked';}?>>
                          <label for="featured_images_switch"></label>
                        </div>

                        </div>
                      </div>
                      <!-- <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="username" value="<?php echo $this->session->userdata('username');?>" placeholder="Username">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                          <input type="email" class="form-control" name="email" value="<?php echo $this->session->userdata('email');?>" placeholder="Email" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Access Key</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="security_key" value="<?php echo $this->session->userdata('security_key');?>" placeholder="Access Key">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">My Password</label>
                        <div class="col-sm-9">
                          <input type="password" class="form-control" name="password" value="<?php echo $this->session->userdata('password');?>" placeholder="Password" disabled>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">Current Password</label>
                        <div class="col-sm-9 input-group">
                            <input type="password" class="form-control" name="current_password" id="current_password" placeholder="Current Password">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" onclick="showPasswordCurrent();" type="button"><i id="eyeIconCurrent" class="fa fa-eye-slash"></i></button>
                            </div>
                        </div>
                      </div>
                    <div class="form-group row">
                        <label for="inputName2" class="col-sm-3 col-form-label">New Password</label>
                        <div class="col-sm-9 input-group">
                            <input type="password" class="form-control" name="new_password" id="new_password" placeholder="New Password">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" onclick="showPassword();" type="button"><i id="eyeIcon" class="fa fa-eye-slash"></i></button>
                            </div>
                        </div>
                    </div> -->

                      <!-- <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <div class="checkbox">
                            <label>
                              <input type="checkbox"> I agree to the <a href="#">terms and conditions</a>
                            </label>
                          </div>
                        </div>
                      </div> -->
                      <div class="form-group row">
                        <div class="offset-sm-0 col-sm-10">
                          <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                  <?php } ?>








                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2 || $this->session->userdata('user_access') == 3){ ?>
                  <div class="tab-pane" id="meta_data">
                    <form action="<?php echo base_url();?>admin/settings/update_meta_data/<?php echo $metas['setting_id']; ?>" method="POST" enctype="multipart/form-data">
                      <div class="form-group row">
                        <label for="pageAuthor" class="col-sm-3 col-form-label">Author - <small class="text text-danger">not editable</small></label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="author_name" value="<?php echo $metas['author_name']; ?>" readonly placeholder="Page Author" required>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="metaKeyword1" class="col-sm-3 col-form-label">Meta Keyword 1</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="meta_keyword_1" value="<?php echo $metas['meta_keyword_1']; ?>" placeholder="Keyword 1">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="metaKeyword2" class="col-sm-3 col-form-label">Meta Keyword 2</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="meta_keyword_2" value="<?php echo $metas['meta_keyword_2']; ?>" placeholder="Keyword 2">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="metaKeyword3" class="col-sm-3 col-form-label">Meta Keyword 3</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" name="meta_keyword_3" value="<?php echo $metas['meta_keyword_3']; ?>" placeholder="Keyword 3">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="metaTitle" class="col-sm-3 col-form-label">Meta Title <small class="text text-danger">not editable</small></label>
                        <div class="col-sm-9">
                          <textarea class="form-control" name="meta_title" readonly placeholder="Meta Title" required><?php echo $metas['meta_title']; ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="metaDescription" class="col-sm-3 col-form-label">Meta Description</label>
                        <div class="col-sm-9">
                          <textarea class="form-control" name="meta_description" placeholder="Meta Description" required><?php echo $metas['meta_description']; ?></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="offset-sm-0 col-sm-10">
                          <button type="submit" class="btn btn-primary">Save Meta Changes</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                  <?php } ?>











                  <div class="tab-pane" id="staff">
                    <!-- Post -->
                    <div class="post">

                              <!-- /.row -->
                                <div class="row">
                                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2){ ?>
                                  <div class="col-6">
                                    <div class="card">
                                      <div class="card-header">
                                        <h3 class="card-title"> Staff Names </h3>
                                        <!-- <a href="<?php echo base_url(); ?>admin/faqs/add_faq" class="btn btn-outline-warning btn-sm float-right"> Add faq </a> -->
                                      </div>
                                      <!-- ./card-header -->
                                      <!-- table table-head-fixed text-nowrap -->
                                      <div class="card-body">
  
                                        <table class="table table-bordered table-hover">
                                          <thead>
                                            <tr>
                                              <th class="text text-center">🌄</th>
                                              <th>Staff Names</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <?php foreach($admin_staff as $admin): ?>
                                              <?php if($admin->user_access != 1):?>
                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                <td class="text text-center"><img src="<?php echo base_url();?>assets/private/users/<?php echo $admin->user_image;?>" alt="click me" width="40px" style="border-radius: 10%;" data-toggle="modal" data-target="#modal-default"></td>
                                                <td><?php $name = explode(' ', $admin->full_name); echo $name[0]; ?></td>

                                                <div class="modal fade" id="modal-default">
                                                <div class="modal-dialog modal-lg">
                                                  <div class="modal-content">
                                                    <div class="modal-header">
                                                      <h5 class="modal-title"><?php echo ":" ?></h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                      </button>
                                                    </div>
                                                    <div class="modal-body">

                                                      <div class="row">
                                                        <div class="col-sm-5">
                                                          <div class="position-relative p-6">
                                                            <div class="ribbon-wrapper ribbon-xl">
                                                              <?php if($admin->user_access == 1){?>
                                                                <div class="ribbon bg-success">Super Administrator</div>
                                                              <?php }elseif($admin->user_access == 2){?>
                                                                <div class="ribbon bg-primary">Administrator</div>
                                                              <?php }elseif($admin->user_access == 3){?>
                                                                <div class="ribbon bg-warning">Second Administrator</div>
                                                              <?php }elseif($admin->user_access == 4){?>
                                                                <div class="ribbon bg-danger">Staff Member</div>
                                                              <?php } ?>
                                                            </div>
                                                            <small class="text text-center">
                                                            <img src="<?php echo base_url();?>assets/private/users/<?php echo $admin->user_image;?>" alt="click me" width="100%" style="border-radius: 10%;">
                                                            </small>
                                                          </div>
                                                        </div>
                                                      </div>

                                                      <div class="row">
                                                        <div class="col-sm-12">
                                                          <br>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <h4>Full Name : <small><?php echo $admin->full_name;?></small></h4>
                                                            <h4>Email : <small><a href="mailto:<?php echo $admin->email;?>"><?php echo $admin->email;?></a></small></h4>
                                                            <h4>Phone : <small><a href="tell:<?php echo $admin->phone;?>"><?php echo $admin->phone;?></a></small></h4>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <h4>Username : <small><?php echo $admin->username;?></small></h4>
                                                            <h4>Password : <small><?php echo "************";?></small></h4>
                                                            <h4>Access Key : <small><?php echo $admin->security_key;?></small></h4>
                                                        </div>

                                                        <form action="<?php echo base_url();?>admin/settings/update_staff_access/<?php echo $admin->user_id;?>" method="POST" enctype="multipart/form-data">
                                                          <div class="col-sm-12">
                                                            <br>
                                                            <hr>
                                                            <div class="row">
                                                              <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <select name="user_access" class="form-control">
                                                                      <option selected disabled>Update Staff Access</option>
                                                                      <?php if($this->session->userdata('user_access') == 1){ ?>
                                                                      <option value="1">Super Administrator</option>
                                                                      <?php } ?>
                                                                      <option value="2">Administrator</option>
                                                                      <option value="3">Second Administrator</option>
                                                                      <option value="4">Staff Member</option>
                                                                    </select>
                                                                </div>
                                                              </div>
                                                              <div class="col-md-4">
                                                                  <button type="submit" class="btn btn-outline-info btn-block">Change Access</button>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </form>

                                                      </div>

                                                    </div>
                                                    <div class="modal-footer justify-content-between">
                                                      <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                                      <a href="<?php echo base_url();?>admin/settings/reset_staff_data/<?php echo $admin->user_id;?>" onclick="return confirm('Action will reset this User\'s data such as \'Username and Password\'');" class="btn btn-warning btn-sm">Reset user</a>
                                                      <a href="<?php echo base_url();?>admin/settings/delete_staff_data/<?php echo $admin->user_id;?>" onclick="return confirm('Action will delete this User\'s data');" class="btn btn-danger btn-sm">Delete user</a>
                                                    </div>
                                                  </div>
                                                  <!-- /.modal-content -->
                                                </tr>
                                              <?php endif; ?>
                                            <?php endforeach; ?>
                                          </tbody>
                                        </table>
                                      </div>
                                      <!-- /.card-body -->
                                    </div>
                                    <!-- /.card -->
                                  </div>
                                  <?php } ?>


                                  <?php if($this->session->userdata('user_access') == 1 || $this->session->userdata('user_access') == 2){ ?>
                                  <div class="col-6">
                                    <div class="card">
                                      <div class="card-header">
                                        <h4 class="card-title"> Add staff <small>(Give access to AdSUM)</small> </h4>
                                        <!-- <a href="<?php echo base_url(); ?>admin/faqs/add_faq" class="btn btn-outline-warning btn-sm float-right"> Add faq </a> -->
                                      </div>
                                      <!-- ./card-header -->
                                      <!-- table table-head-fixed text-nowrap -->
                                      <div class="card-body">
                                      
                                      <form action="<?php echo base_url();?>admin/settings/give_staff_access" method="POST" enctype="multipart/form-data">
                                      <?php echo validation_errors();?>
                                      <div class="row">

                                          <div class="col-lg-12">
                                             <div class="text-center">
                                              <img class="profile-user-img img-fluid img-circle" id="mystaff" onclick="$('#otherStaff').click()"
                                                  src="<?php echo base_url();?>assets/private/users/avt.png"
                                                  alt="User profile picture" style="border-radius: 10%;">
                                                  <input type="file" name="userfile" id="otherStaff" style="display: none;">
                                            </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Full Name <span class="text text-warning">*</span></label>
                                                  <input type="text" name="full_name" class="form-control" placeholder="Full Name" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Email <span class="text text-warning">*</span></label>
                                                  <input type="email" name="email" class="form-control" placeholder="Email" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Phone <span class="text text-warning">*</span></label>
                                                  <input type="text" name="phone" class="form-control" placeholder="Phone" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Username <span class="text text-warning">*</span></label>
                                                  <input type="text" name="username" class="form-control" placeholder="Username" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Password <span class="text text-warning">*</span></label>
                                                  <input type="password" name="password" class="form-control" placeholder="Password" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Confirm Password <span class="text text-warning">*</span></label>
                                                  <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" style="border-radius: 0px;">
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <div class="form-group">
                                                  <label for=""> Give Parmissions <span class="text text-warning">*</span></label>
                                                  <select name="user_access" class="form-control">
                                                    <?php if($this->session->userdata('user_access') == 1){ ?>
                                                    <option value="1">Super Administrator</option>
                                                    <?php } ?>
                                                    <option value="2">Administrator</option>
                                                    <option value="3">Second Administrator</option>
                                                    <option value="4">Staff Member</option>
                                                  </select>
                                              </div>
                                          </div>
                                          <div class="col-lg-12">
                                              <button type="submit" class="btn btn-outline-info btn-sm btn-block" style="border-radius: 0px;">Add Staff</button>
                                          </div>
                                              
                                      </div>
                                      </form>
                                      </div>
                                      <!-- /.card-body -->
                                    </div>
                                    <!-- /.card -->
                                  </div>
                                  <?php } ?>



                                  
                                </div>

                    </div>
                  </div>
                  <!-- /.tab-pane -->




                  <!-- <div class="tab-pane" id="timeline">
                    <div class="timeline timeline-inverse">
                      <div class="time-label">
                        <span class="bg-danger">
                          10 Feb. 2014
                        </span>
                      </div>
                      <div>
                        <i class="fas fa-envelope bg-primary"></i>

                        <div class="timeline-item">
                          <span class="time"><i class="far fa-clock"></i> 12:05</span>

                          <h3 class="timeline-header"><a href="#">Support Team</a> sent you an email</h3>

                          <div class="timeline-body">
                            Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles,
                            weebly ning heekya handango imeem plugg dopplr jibjab, movity
                            jajah plickers sifteo edmodo ifttt zimbra. Babblely odeo kaboodle
                            quora plaxo ideeli hulu weebly balihoo...
                          </div>
                          <div class="timeline-footer">
                            <a href="#" class="btn btn-primary btn-sm">Read more</a>
                            <a href="#" class="btn btn-danger btn-sm">Delete</a>
                          </div>
                        </div>
                      </div>
                      <div>
                        <i class="fas fa-user bg-info"></i>

                        <div class="timeline-item">
                          <span class="time"><i class="far fa-clock"></i> 5 mins ago</span>

                          <h3 class="timeline-header border-0"><a href="#">Sarah Young</a> accepted your friend request
                          </h3>
                        </div>
                      </div>
                      <div>
                        <i class="fas fa-comments bg-warning"></i>

                        <div class="timeline-item">
                          <span class="time"><i class="far fa-clock"></i> 27 mins ago</span>

                          <h3 class="timeline-header"><a href="#">Jay White</a> commented on your post</h3>

                          <div class="timeline-body">
                            Take me to your leader!
                            Switzerland is small and neutral!
                            We are more like Germany, ambitious and misunderstood!
                          </div>
                          <div class="timeline-footer">
                            <a href="#" class="btn btn-warning btn-flat btn-sm">View comment</a>
                          </div>
                        </div>
                      </div>
                      <div class="time-label">
                        <span class="bg-success">
                          3 Jan. 2014
                        </span>
                      </div>
                      <div>
                        <i class="fas fa-camera bg-purple"></i>

                        <div class="timeline-item">
                          <span class="time"><i class="far fa-clock"></i> 2 days ago</span>

                          <h3 class="timeline-header"><a href="#">Mina Lee</a> uploaded new photos</h3>

                          <div class="timeline-body">
                            <img src="https://placehold.it/150x100" alt="...">
                            <img src="https://placehold.it/150x100" alt="...">
                            <img src="https://placehold.it/150x100" alt="...">
                            <img src="https://placehold.it/150x100" alt="...">
                          </div>
                        </div>
                      </div>
                      <div>
                        <i class="far fa-clock bg-gray"></i>
                      </div>
                    </div>
                  </div> -->
                  <!-- /.tab-pane -->















                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->




    <script>
        var new_password = document.querySelector('#new_password');
        var eyeIcon = document.querySelector('#eyeIcon');

        function showPassword() {
            if (eyeIcon.classList.contains('fa-eye-slash')) {
                new_password.type = 'text';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                new_password.type = 'password';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
        var current_password = document.querySelector('#current_password');
        var eyeIconCurrent = document.querySelector('#eyeIconCurrent');

        function showPasswordCurrent() {
            if (eyeIconCurrent.classList.contains('fa-eye-slash')) {
                current_password.type = 'text';
                eyeIconCurrent.classList.remove('fa-eye-slash');
                eyeIconCurrent.classList.add('fa-eye');
            } else {
                current_password.type = 'password';
                eyeIconCurrent.classList.remove('fa-eye');
                eyeIconCurrent.classList.add('fa-eye-slash');
            }
        }


        userImage.onchange = evt => {
            const [file] = userImage.files;
                if(file){
                    user.src = URL.createObjectURL(file);
                }
        }
        otherStaff.onchange = evt => {
            const [file] = otherStaff.files;
                if(file){
                  mystaff.src = URL.createObjectURL(file);
                }
        }
    </script>