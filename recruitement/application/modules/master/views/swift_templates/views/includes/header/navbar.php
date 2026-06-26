        
        <div id="navbar" class="navbar-collapse collapse">
            <div class="left-nav-toggle">
                <a href="#">
                    <i class="stroke-hamburgermenu"></i>
                </a>
            </div>
            <form class="navbar-form  mr-auto">
                <!-- <input type="text" class="form-control" placeholder="Search data for analysis" style="width: 175px"> -->
            </form>
            <ul class="nav navbar-nav">
                <li class="nav-item profil-link">
                    <a href="" data-toggle="modal" data-target="#accountModal">
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <span class="profile"><?php echo $this->session->userdata('full_name'); ?></span>
                            <img src="<?php echo base_url(); ?>master_assets/assets/files/img/staff_img/<?php echo $this->session->userdata('user_image'); ?>" class="rounded-circle" alt="">
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>