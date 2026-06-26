
<!-- Set Flash message -->
<?php if($this->session->flashdata('old_password_error')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('old_password_error'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('old_password_error'); ?>
<?php endif ;?>

    <!-- Set Flash message -->
    <?php if($this->session->flashdata('passwords_dont_match')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('passwords_dont_match'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('passwords_dont_match'); ?>
<?php endif ;?>

    <!-- Set Flash message -->
    <?php if($this->session->flashdata('job_application_sent')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_application_sent'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_application_sent'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('job_application_not_sent')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_application_not_sent'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_application_not_sent'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('attach_cv')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('attach_cv'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('attach_cv'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('dont_apply_twice')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('dont_apply_twice'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('dont_apply_twice'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('application_approved')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('application_approved'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('application_approved'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('application_not_approved')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('application_not_approved'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('application_not_approved'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('post_required')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('post_required'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('post_required'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('post_uploaded')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('post_uploaded'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('post_uploaded'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('post_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('post_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('post_deleted'); ?>
<?php endif ;?>

    <!-- Set Flash message -->
    <?php if($this->session->flashdata('validation_error')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('validation_error'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('validation_error'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('no_file_selected')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('no_file_selected'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('no_file_selected'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('email_failed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('email_failed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('email_failed'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('user_subscribed')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('user_subscribed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('user_subscribed'); ?>
<?php endif ;?>

    <!-- Set Flash message -->
    <?php if($this->session->flashdata('please_subscribe')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('please_subscribe'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('please_subscribe'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('not_company_subscription')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('not_company_subscription'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('not_company_subscription'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('not_user_subscription')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('not_user_subscription'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('not_user_subscription'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('login_before_subscribe')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('login_before_subscribe'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('login_before_subscribe'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('posts_limit')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('posts_limit'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('posts_limit'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('only_master_approve_subscription')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('only_master_approve_subscription'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('only_master_approve_subscription'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_approved')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_approved'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_approved'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_not_approved')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_not_approved'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_not_approved'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_pending')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_pending'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_pending'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_not_pending')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_not_pending'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_not_pending'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_rejected')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_rejected'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_rejected'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_not_rejected')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_not_rejected'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_not_rejected'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('subscription_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_deleted'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('no_users_reminded')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('no_users_reminded'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('no_users_reminded'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('users_reminded')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('users_reminded'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('users_reminded'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('password_reset')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('password_reset'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('password_reset'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('password_changed')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('password_changed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('password_changed'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('user_registered')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('user_registered'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('user_registered'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('registration_failed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('registration_failed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('registration_failed'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('login_success')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('login_success'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('login_success'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('login_failed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('login_failed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('login_failed'); ?>
<?php endif ;?>
<?php if($this->session->flashdata('master_login_failed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('master_login_failed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('master_login_failed'); ?>
<?php endif ;?>
<?php if($this->session->flashdata('master_login_passed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('master_login_passed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('master_login_passed'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('logout')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('logout'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('logout'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('company_password_reset')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('company_password_reset'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('company_password_reset'); ?>
<?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('company_password_changed')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('company_password_changed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('company_password_changed'); ?>
<?php endif ;?>
    <!-- Set Flash message -->
    <?php if($this->session->flashdata('incorrect_company_hey_key')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('incorrect_company_hey_key'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('incorrect_company_hey_key'); ?>
    <?php endif ;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('incorrect_hey_key')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('incorrect_hey_key'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('incorrect_hey_key'); ?>
    <?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('password_changed')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('password_changed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('password_changed'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('company_registered')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('company_registered'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('company_registered'); ?>
<?php endif;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('company_registration_failed')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('company_registration_failed'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('company_registration_failed'); ?>
<?php endif ;?>

<!-- Set Flash message -->
<?php if($this->session->flashdata('company_updated')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('company_updated'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('company_updated'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('job_posted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_posted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_posted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('job_updated')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_updated'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_updated'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('comment_added')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('comment_added'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('comment_added'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('comment_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('comment_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('comment_deleted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('job_post_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_post_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_post_deleted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('job_application_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('job_application_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('job_application_deleted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('profile_updated')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('profile_updated'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('profile_updated'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('experience_added')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('experience_added'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('experience_added'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('education_added')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('education_added'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('education_added'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('education_added')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('education_added'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('education_added'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('experience_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('experience_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('experience_deleted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('education_deleted')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('education_deleted'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('education_deleted'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('subscription_reminder_sent')):?>
    <div class="alert alert-success alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_reminder_sent'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_reminder_sent'); ?>
<?php endif;?>
<!-- Set Flash message -->
<?php if($this->session->flashdata('subscription_reminder_not_sent')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; max-width: 300px; width: 100%;">
        <?php echo $this->session->flashdata('subscription_reminder_not_sent'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('subscription_reminder_not_sent'); ?>
<?php endif;?>



<!-- Set Flash message -->
<?php if($this->session->flashdata('server_error')):?>
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed" role="alert" style="top: 100px; right: 100px; z-index: 9999; max-width: 700px; width: 100%;">
        <strong><?php echo $this->session->flashdata('server_error'); ?></strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php $this->session->unset_userdata('server_error'); ?>
<?php endif;?>