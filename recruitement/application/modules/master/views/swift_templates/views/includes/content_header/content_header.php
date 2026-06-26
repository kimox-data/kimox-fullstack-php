          
          
<!-- Set Flash message -->
<?php if($this->session->flashdata('login_passed')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('login_passed'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('login_passed'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('user_data_changed')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('user_data_changed'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('user_data_changed'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('user_data_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('user_data_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('user_data_updated'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('user_data_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('user_data_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('user_data_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('user_data_reset')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('user_data_reset'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('user_data_reset'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('wrong_password')):?>
    <div class="alert alert-danger alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('wrong_password'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('wrong_password'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('timeup')):?>
    <div class="alert alert-danger alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('timeup'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('timeup'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('Current_password_wrong')):?>
    <div class="alert alert-danger alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('Current_password_wrong'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('Current_password_wrong'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('staff_passed')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('staff_passed'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('staff_passed'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('item_added')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('item_added'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('item_added'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('item_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('item_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('item_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('payments')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('payments'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('payments'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('amounts_add')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('amounts_add'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('amounts_add'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('amounts_update')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('amounts_update'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('amounts_update'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('amounts_delete')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('amounts_delete'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('amounts_delete'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('delete_pay')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('delete_pay'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('delete_pay'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('certificate_impoted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('certificate_impoted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('certificate_impoted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('certificate_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('certificate_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('certificate_updated'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('certificate_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('certificate_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('certificate_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('generated_certificate_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('generated_certificate_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('generated_certificate_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('company_registered')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('company_registered'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('company_registered'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('company_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('company_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('company_updated'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('company_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('company_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('company_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('job_added')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('job_added'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('job_added'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('job_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('job_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('job_updated'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('job_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('job_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('job_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('rec_enrolled')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('rec_enrolled'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('rec_enrolled'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('rec_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('rec_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('rec_updated'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('rec_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('rec_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('rec_deleted'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('staff_enrolled')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('staff_enrolled'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('staff_enrolled'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('staff_updated')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('staff_updated'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('staff_updated'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('staff_deleted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('staff_deleted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('staff_deleted'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('base_country_added')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('base_country_added'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('base_country_added'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('update_base_country')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('update_base_country'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('update_base_country'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('recruite_transfered')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('recruite_transfered'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('recruite_transfered'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('recruite_update_transfered')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('recruite_update_transfered'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('recruite_update_transfered'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('user_data_inserted')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('user_data_inserted'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('user_data_inserted'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('system_changed')):?>
    <div class="alert alert-success alert-dismissable fade show p-3">
        <div class="row">
            <div class="col-lg-1">
                <button type="button" class="btn btn-close btn-outline-warning btn-xs" data-dismiss="alert">x</button>
            </div>
            <div class="col-lg-11">
                <center>
                    <p class="mb-0"><?php echo $this->session->flashdata('system_changed'); ?></p>
                </center>
            </div>
        </div>
    </div>
    <?php $this->session->unset_userdata('system_changed'); ?>
<?php endif ;?>
       
       
       <!-- Content Header -->
        <div class="row">
            <div class="col-lg-12">
                <div class="view-header">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small>
                            <!-- Table design -->
                            <!-- <br><br>  -->
                            <span class="c-white"><a href="<?= $refresh; ?>"><i class="pe page-header-icon pe-7s-refresh-2  fa-spin system_color_text" style="font-size: 20px;"></i></a></span>
                        </small>
                    </div>
                    <div class="header-icon">
                        <i class="pe page-header-icon <?= $page_icon; ?> system_color_text"></i>
                    </div>
                    <div class="header-title">
                        <h3><?= $title; ?></h3>
                        <small><?= $sub_title; ?></small>
                    </div>
                </div>
                <hr>
            </div>
        </div>