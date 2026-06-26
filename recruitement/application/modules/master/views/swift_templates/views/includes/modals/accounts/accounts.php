


    <div class="modal fade" id="accountModal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <!-- <div class="modal-header text-center">
                    <h3>Account Name</h3>
                </div> -->
                <div class="modal-body">
                    <ul class="nav luna-nav">
                        <li>
                            <a href="#account" data-toggle="collapse" aria-expanded="false">
                                Action<span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                            </a>
                            <ul id="account" class="nav nav-second collapse">
                                <?php if($this->session->userdata('master_logged_in')): ?>
                                    <?php //if($this->session->userdata('user_access') == 1): ?>
                                        <li><a href="<?php echo base_url();?>master/settings">SETTINGS <i class="fa fa-cog fa-spin" style="float: right;"></i></a></li>
                                    <?php //endif; ?>
                                <?php endif; ?>
                                <li><a href="<?php echo base_url();?>master_users/logout">LOGOUT <i class="pe-7s-back" style="float: right;"></i></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                </div> -->
            </div>
        </div>
    </div>
