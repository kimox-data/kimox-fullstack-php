<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="theme-color" content="#333">

    <title>EVENT LINK</title>
    <meta name="author" content="KimoX / Kimo Quotes">
    <meta name="description" content="KimoX UI Designs">
    <meta name="keywords" content="Event, Happiness, Birthdays, Enjoyments, Celebrations, Adventure, Explore, Highligts, Fun, Wedding, Honeymoon">
    <meta property="og:title" content="Welcome to EventLink" />
    <meta property="og:description" content="Discover, book, and manage events effortlessly with EventLink – your smart ticketing solution for Standard, VIP, and VVIP experiences." />
    <meta property="og:image" content="<?php echo base_url(); ?>assets/img/main/fav1.png" />
    <meta property="og:url" content="<?php echo base_url(); ?>" />
    <meta property="og:type" content="website" />

    <!-- Optional but recommended for better display -->
    <meta property="og:site_name" content="EventLink">

    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/img/main/fav1.png">

    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/preload.min.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/summernote/summernote-bs4.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.light-blue-500.min.css">


        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/width-boxed.min.css" id="ms-boxed" disabled="">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/alerts.css" id="ms-boxed">

        <!-- EventLink Ad -->
        <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/ad/ad.css" id="ms-boxed"> -->
        <!-- EventLink Ad -->

    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
</head>

<body>

<a href="javascript:void(0)" class="ms-conf-btn ms-configurator-btn btn-circle btn-circle-raised btn-circle-primary animated rubberBand"><i class="fa fa-gears"></i></a>

<div id="ms-configurator" class="ms-configurator">
    <div class="ms-configurator-title">
        <h3><i class="fa fa-gear"></i> Theme Configurator</h3>
        <a href="javascript:void(0);" class="ms-conf-btn withripple"><i class="zmdi zmdi-close"></i></a>
    </div>
    <div class="panel-group" id="accordion_conf" role="tablist" aria-multiselectable="true">
        


        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="ms-conf-header-headers">
                <h4 class="panel-title">
                    <a class="collapsed withripple" role="button" data-bs-toggle="collapse" href="index.html#ms-collapse-conf-2" aria-expanded="false" aria-controls="ms-collapse-conf-2">
                        <i class="zmdi zmdi-view-compact"></i> Header Styles
                    </a>
                </h4>
            </div>
            <div id="ms-collapse-conf-2" class="card-collapse collapse" role="tabpanel" aria-labelledby="ms-conf-header-headers" data-bs-parent="#accordion_conf">
                <div class="panel-body">
                    <!--<h5>Preset Options</h5>
                    <form class="form-inverse ms-conf-radio">
                        <div class="form-group">
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked="">Default Style
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">Pure Material
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="optionsRadios" id="optionsRadios3" value="option3">Navbar Mode
                                </label>
                            </div>
                        </div>
                    </form>
                    <h5>Custom Header</h5>-->
                    <h6>Header Options</h6>
                    <form class="form-inverse ms-conf-radio" id="header-config">
                        <div class="form-group">
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customHeader" id="whiteHeader" value="white" checked="cheked"> Light Color
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customHeader" id="primaryHeader" value="primary"> Primary Color
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customHeader" id="darkHeader" value="dark"> Dark Color
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customHeader" id="noHeader" value="hidden"> No Header (Navbar Mode)
                                </label>
                            </div>
                        </div>
                    </form>
                    <h6>Navbar Options</h6>
                    <form class="form-inverse ms-conf-radio" id="navbar-config">
                        <div class="form-group">
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customNavbar" id="whiteNavbar" value="white" checked=""> Light Color
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customNavbar" id="primaryNavbar" value="primary"> Primary Color
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customNavbar" id="darkNavbar" value="dark"> Dark Color
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="ms-conf-header-container">
                <h4 class="panel-title">
                    <a class="collapsed withripple" role="button" data-bs-toggle="collapse" href="index.html#ms-conf-collapse-3" aria-expanded="false" aria-controls="ms-conf-collapse-3">
                        <i class="zmdi zmdi-grid"></i> Container Options
                    </a>
                </h4>
            </div>
            <div id="ms-conf-collapse-3" class="card-collapse collapse" role="tabpanel" aria-labelledby="ms-conf-header-container" data-bs-parent="#accordion_conf">
                <div class="panel-body">
                    <form class="form-inverse ms-conf-radio" id="boxed-config">
                        <div class="form-group">
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customWidth" id="fullWidth" value="full" checked=""> Full Width
                                </label>
                            </div>
                            <div class="radio radio-primary">
                                <label>
                                    <input type="radio" name="customWidth" id="boxedWidth" value="boxed"> Boxed Mode
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ms-preload" class="ms-preload">
    <div id="status">
        <div class="spinner">
            <div class="dot1"></div>
            <div class="dot2"></div>
        </div>
    </div>
</div>

<div class="ms-site-container">
    <!-- Modal -->
<?php if(!$this->session->userdata('logged_in')): ?>
<div class="modal modal-primary" id="ms-account-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog animated zoomIn animated-3x" role="document">
        <div class="modal-content">
            <div class="modal-header d-block shadow-2dp no-pb">
                <button type="button" class="close d-inline pull-right mt-2" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                <div class="modal-title text-center">
                    <span class="ms-logo ms-logo-white ms-logo-sm mr-1">E</span>
                    <h3 class="no-m ms-site-title">Event<span>Link</span></h3>
                </div>
                <div class="modal-header-tabs">
                    <ul class="nav nav-tabs nav-tabs-full nav-tabs-3 nav-tabs-primary" role="tablist">
                        <li class="nav-item" role="presentation"><a href="index.html#ms-login-tab" aria-controls="ms-login-tab" role="tab" data-bs-toggle="tab" class="nav-link active withoutripple"><i class="zmdi zmdi-account"></i> Login</a></li>
                        <li class="nav-item" role="presentation"><a href="index.html#ms-register-tab" aria-controls="ms-register-tab" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="zmdi zmdi-account-add"></i> Register</a></li>
                        <li class="nav-item" role="presentation"><a href="index.html#ms-recovery-tab" aria-controls="ms-recovery-tab" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="zmdi zmdi-key"></i> Recovery Pass</a></li>
                    </ul>
                </div>
            </div>
            <div class="modal-body">
                <div class="tab-content">




                    <div role="tabpanel" class="tab-pane fade active show" id="ms-login-tab">
                        <form autocomplete="off" action="<?php echo base_url();?>users/login" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user">Username</label>
                                        <input type="text" id="ms-form-user" name="username" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass">Password</label>
                                        <input type="password" name="password" id="ms-form-pass" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group no-mt">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="show-password"> Show Password
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-raised btn-primary pull-right">Login</button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>

                        <script>
                            document.getElementById("show-password").addEventListener("change", function () {
                                const passInput = document.getElementById("ms-form-pass");
                                passInput.type = this.checked ? "text" : "password";
                            });
                        </script>

                        <!-- <div class="text-center">
                            <h3>Login with</h3>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-facebook"><i class="zmdi zmdi-facebook"></i> Facebook</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-twitter"><i class="zmdi zmdi-twitter"></i> Twitter</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-google"><i class="zmdi zmdi-google"></i> Google</a>
                        </div> -->
                    </div>





                    
                    <div role="tabpanel" class="tab-pane fade" id="ms-register-tab">
                        <form autocomplete="off" action="<?php echo base_url();?>users/enroll_user" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Full Name</label>
                                        <input type="text" id="ms-form-user-r" name="full_name" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Username</label>
                                        <input type="text" id="ms-form-user-r" name="username" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Email</label>
                                        <input type="email" name="user_email" id="ms-form-email-r" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon ion-ios-body"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Select Gender</label>
                                        <select name="gender" class="form-control" required>
                                            <option></option>
                                            <option value="Male"> Male </option>
                                            <option value="Female"> Female </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon ion-ios-switch"></i></span>
                                        <label class="control-label" for="ms-form-email-r"> I'm enroling as </label>
                                        <select name="role" class="form-control" required>
                                            <option></option>
                                            <option value="Attendee"> Attendee </option>
                                            <option value="Organizer"> Organizer </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-r">Password</label>
                                        <input type="password" name="password" id="ms-form-pass-sign" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-rn">Re-type Password</label>
                                        <input type="password" id="ms-form-pass-sign-confirm" name="confirm_password" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group no-mt">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="show-password-sign"> Show Passwords
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-raised btn-primary pull-right">Sign Up</button>
                                    </div>
                                </div>
                                 <!-- <button class="btn btn-raised btn-block btn-primary">Register Now</button> -->
                            </fieldset>
                        </form>
                        <script>
                            document.getElementById("show-password-sign").addEventListener("change", function () {
                                const passInput = document.getElementById("ms-form-pass-sign");
                                const passInputConfirm = document.getElementById("ms-form-pass-sign-confirm");
                                passInput.type = this.checked ? "text" : "password";
                                passInputConfirm.type = this.checked ? "text" : "password";
                            });
                        </script>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="ms-recovery-tab">
                        <form autocomplete="off" action="<?php echo base_url();?>users/recover_password" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-re">Username</label>
                                        <input type="text" id="ms-form-user-re" name="username" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                                        <label class="control-label" for="ms-form-email-re">Email</label>
                                        <input type="email" name="user_email" id="ms-form-email-re" class="form-control">
                                    </div>
                                </div>

                                 <button class="btn btn-raised btn-block btn-primary">Request New Password</button>
                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if($this->session->userdata('role') == 'Admin' || $this->session->userdata('role') == 'Organizer'): ?>
<div class="modal modal-primary" id="ms-account-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog animated zoomIn animated-3x" role="document">
        <div class="modal-content">
            <div class="modal-header d-block shadow-2dp no-pb">
                <button type="button" class="close d-inline pull-right mt-2" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                <div class="modal-title text-center">
                    <span class="ms-logo ms-logo-white ms-logo-sm mr-1">E</span>
                    <h3 class="no-m ms-site-title">Event<span>Link</span></h3>
                </div>
                <div class="modal-header-tabs">
                    <ul class="nav nav-tabs nav-tabs-full nav-tabs-1 nav-tabs-primary" role="tablist">
                        <li class="nav-item" role="presentation"><a href="index.html#ms-login-tab" aria-controls="ms-login-tab" role="tab" data-bs-toggle="tab" class="nav-link active withoutripple"><i class="zmdi zmdi-account-add"></i> Add Entrance Staff </a></li>
                    </ul>
                </div>
            </div>
            <div class="modal-body">
                <div class="tab-content">




                    <div role="tabpanel" class="tab-pane fade active show" id="ms-login-tab">
                    <form autocomplete="off" action="<?php echo base_url();?>users/add_entrence_staff" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Full Name</label>
                                        <input type="text" id="ms-form-user-r" name="full_name" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Username</label>
                                        <input type="text" id="ms-form-user-r" name="username" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Email</label>
                                        <input type="email" name="user_email" id="ms-form-email-r" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon ion-ios-body"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Select Gender</label>
                                        <select name="gender" class="form-control" required>
                                            <option></option>
                                            <option value="Male"> Male </option>
                                            <option value="Female"> Female </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon ion-ios-switch"></i></span>
                                        <label class="control-label" for="ms-form-email-r"> Select Method </label>
                                        <select name="role" class="form-control" required>
                                            <option></option>
                                            <option value="On_door"> Entrance Staff </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-r">Password</label>
                                        <input type="password" name="password" id="ms-form-pass-sign" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-rn">Re-type Password</label>
                                        <input type="password" id="ms-form-pass-sign-confirm" name="confirm_password" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group no-mt">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="show-password-sign"> Show Passwords
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <button class="btn btn-raised btn-primary pull-right">Add Entrence Staff</button>
                                    </div>
                                </div>
                                 <!-- <button class="btn btn-raised btn-block btn-primary">Register Now</button> -->
                            </fieldset>
                        </form>
                        <script>
                            document.getElementById("show-password-sign").addEventListener("change", function () {
                                const passInput = document.getElementById("ms-form-pass-sign");
                                const passInputConfirm = document.getElementById("ms-form-pass-sign-confirm");
                                passInput.type = this.checked ? "text" : "password";
                                passInputConfirm.type = this.checked ? "text" : "password";
                            });
                        </script>

                        <!-- <div class="text-center">
                            <h3>Login with</h3>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-facebook"><i class="zmdi zmdi-facebook"></i> Facebook</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-twitter"><i class="zmdi zmdi-twitter"></i> Twitter</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-google"><i class="zmdi zmdi-google"></i> Google</a>
                        </div> -->
                    </div>



                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if($this->session->userdata('role') == 'Admin'): ?>
<div class="modal modal-primary" id="set-charges" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog animated zoomIn animated-3x" role="document">
        <div class="modal-content">
            <div class="modal-header d-block shadow-2dp no-pb">
                <button type="button" class="close d-inline pull-right mt-2" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                <div class="modal-title text-center">
                    <span class="ms-logo ms-logo-white ms-logo-sm mr-1">E</span>
                    <h3 class="no-m ms-site-title">Event<span>Link</span></h3>
                </div>
                <div class="modal-header-tabs">
                    <ul class="nav nav-tabs nav-tabs-full nav-tabs-1 nav-tabs-primary" role="tablist">
                        <li class="nav-item" role="presentation"><a href="index.html#ms-login-tab" aria-controls="ms-login-tab" role="tab" data-bs-toggle="tab" class="nav-link active withoutripple"><i class="zmdi zmdi-account-add"></i> SET TICKET CHARGES </a></li>
                    </ul>
                </div>
            </div>
            <div class="modal-body">
                <div class="tab-content">




                    <div role="tabpanel" class="tab-pane fade active show" id="ms-login-tab">
                    <form autocomplete="off" action="<?php echo base_url();?>admin/set_ticket_charges" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-money-box"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Ticket Charges</label>
                                        <input type="number" id="ms-form-user-r" name="charges" min="1" max="10000" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-card"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Account Number</label>
                                        <input type="text" id="ms-form-user-r" name="account_number" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                        <label class="control-label" for="ms-form-user-r">Account Names</label>
                                        <input type="text" id="ms-form-user-r" name="account_names" class="form-control" required>
                                    </div>
                                </div>

                                <!-- <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Email</label>
                                        <input type="email" name="user_email" id="ms-form-email-r" class="form-control" required>
                                    </div>
                                </div> -->

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-balance"></i></span>
                                        <label class="control-label" for="ms-form-email-r">Platform Name</label>
                                        <select name="platform_name" class="form-control" required>
                                            <option></option>
                                            <option value="Airtel Uganda"> Airtel Uganda </option>
                                            <option value="MTN Uganda"> MTN Uganda </option>
                                            <option disabled> <hr class="color-dark"> </option>
                                            <option value="Pay Pal"> Pay Pal </option>
                                            <option value="Send Wave"> Send Wave </option>
                                            <option value="M-Pesa"> M-Pesa </option>
                                            <option disabled> <hr class="color-dark"> </option>
                                            <option value="Centenary Bank"> Centenary Bank </option>
                                            <option value="Equity Bank"> Equity Bank </option>
                                            <option value="Crane Bank"> Crane Bank </option>
                                            <option value="Stanbic Bank"> Stanbic Bank </option>
                                            <option value="Standard Chatard Bank"> Standard Chatard Bank </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-money"></i></span>
                                        <label class="control-label" for="ms-form-email-r">CURRENCY</label>
                                        <select name="currency" class="form-control" required>
                                            <option></option>
                                            <option value="UGX"> UGX </option>
                                            <option value="USD"> USD </option>
                                            <option value="GBP"> GBP </option>
                                            <option value="QR"> QR </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="icon ion-ios-switch"></i></span>
                                        <label class="control-label" for="ms-form-email-r"> Select Method </label>
                                        <select name="role" class="form-control" required>
                                            <option></option>
                                            <option value="On_door"> Entrance Staff </option>
                                        </select>
                                    </div>
                                </div> -->

                                <!-- <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-r">Password</label>
                                        <input type="password" name="password" id="ms-form-pass-sign" class="form-control" required>
                                    </div>
                                </div> -->

                                <!-- <div class="form-group label-floating">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                                        <label class="control-label" for="ms-form-pass-rn">Re-type Password</label>
                                        <input type="password" id="ms-form-pass-sign-confirm" name="confirm_password" class="form-control" required>
                                    </div>
                                </div> -->

                                <div class="row mt-2">
                                    <!-- <div class="col-md-6">
                                        <div class="form-group no-mt">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="show-password-sign"> Show Passwords
                                                </label>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="col-md-6">
                                        <button class="btn btn-raised btn-primary pull-right">Set Ticket Charges</button>
                                    </div>
                                </div>
                                 <!-- <button class="btn btn-raised btn-block btn-primary">Register Now</button> -->
                            </fieldset>
                        </form>
                        <script>
                            document.getElementById("show-password-sign").addEventListener("change", function () {
                                const passInput = document.getElementById("ms-form-pass-sign");
                                const passInputConfirm = document.getElementById("ms-form-pass-sign-confirm");
                                passInput.type = this.checked ? "text" : "password";
                                passInputConfirm.type = this.checked ? "text" : "password";
                            });
                        </script>

                        <!-- <div class="text-center">
                            <h3>Login with</h3>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-facebook"><i class="zmdi zmdi-facebook"></i> Facebook</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-twitter"><i class="zmdi zmdi-twitter"></i> Twitter</a>
                            <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-google"><i class="zmdi zmdi-google"></i> Google</a>
                        </div> -->
                    </div>



                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<?php
$url  = urlencode(base_url());
$text = urlencode("Check this out!");

?>
<header class="ms-header ms-header-primary"> <!--ms-header-primary-->
    <div class="container container-full">
        <div class="ms-title">
            <a href="<?php echo base_url();?>">
                <!-- <img src="assets/img/demo/logo-header.png" alt=""> -->
                <span class="ms-logo animated zoomInDown animation-delay-5">E</span>
                <h1 class="animated fadeInRight animation-delay-6">Event <span>Link</span></h1>
            </a>
        </div>
        <div class="header-right">
            <div class="share-menu">
            <ul class="share-menu-list">
                <!-- WhatsApp -->
                <li class="animated fadeInRight animation-delay-1">
                    <a href="https://wa.me/?text=Book%20your%20event%20tickets%20online%20with%20EventLink.%20Fast,%20secure,%20and%20simple.%20<?php echo urlencode(base_url()); ?>" 
                    target="_blank" 
                    class="btn-circle btn-whatsapp">
                        <i class="zmdi zmdi-whatsapp"></i>
                    </a>
                </li>

                <!-- Gmail -->
                <li class="animated fadeInRight animation-delay-3">
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&su=EventLink%20-%20Smart%20Event%20Booking&body=Book%20your%20event%20tickets%20online%20with%20EventLink.%20Fast,%20secure,%20and%20simple.%0A<?php echo urlencode(base_url()); ?>" 
                    target="_blank" 
                    class="btn-circle btn-google">
                        <i class="zmdi zmdi-google"></i>
                    </a>
                </li>

                <!-- Facebook -->
                <li class="animated fadeInRight animation-delay-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(base_url()); ?>" 
                    target="_blank" 
                    class="btn-circle btn-facebook">
                        <i class="zmdi zmdi-facebook"></i>
                    </a>
                </li>

                <!-- Twitter -->
                <li class="animated fadeInRight animation-delay-1">
                    <a href="https://twitter.com/intent/tweet?text=EventLink%20makes%20events%20simple.%20Organisers%20set%20ticket%20types.%20Attendees%20book%20online.%20Every%20ticket%20gets%20a%20unique%20code.%20Fast,%20clean,%20secure%20—%20that’s%20EventLink.&url=<?php echo urlencode(base_url()); ?>" 
                    target="_blank" 
                    class="btn-circle btn-twitter">
                        <i class="zmdi zmdi-twitter"></i>
                    </a>
                </li>
            </ul>
                <a href="javascript:void(0)" class="btn-circle btn-circle-primary animated zoomInDown animation-delay-7"><i class="zmdi zmdi-share"></i></a>
            </div>

            <a href="javascript:void(0)" class="btn-circle btn-circle-primary no-focus animated zoomInDown animation-delay-8" data-bs-toggle="modal" data-bs-target="#ms-account-modal"><i class="zmdi zmdi-account"></i></a>



            <form class="search-form animated zoomInDown animation-delay-9">

                <input id="search-box" type="text" class="search-input" placeholder="Search..." name="q" />
                <label for="search-box"><i class="zmdi zmdi-search"></i></label>
            </form>
            <a href="javascript:void(0)" class="btn-ms-menu btn-circle btn-circle-primary ms-toggle-left animated zoomInDown animation-delay-10"><i class="zmdi zmdi-menu"></i></a>
        </div>
    </div>
</header>




    <nav class="navbar navbar-expand-md  navbar-static ms-navbar ms-navbar-primary">
    <div class="container container-full">
        <div class="navbar-header">
            <a class="navbar-brand" href="<?php echo base_url();?>">
                <!-- <img src="assets/img/demo/logo-navbar.png" alt=""> -->
                <span class="ms-logo ms-logo-sm">E</span>
                <span class="ms-title">Event <strong>Link</strong></span>
            </a>
        </div>

        <div class="collapse navbar-collapse" id="ms-navbar">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a href="<?php echo base_url();?>" class="nav-link dropdown-toggle animated fadeIn animation-delay-7" data-hover="dropdown" data-name="home"> Home </a>
                </li>
                <!-- <li class="nav-item dropdown">
                    <a href="<?php echo base_url();?>events" class="nav-link dropdown-toggle animated fadeIn animation-delay-7" data-hover="dropdown" data-name="home"> All Events </a>
                </li> -->
                <li class="nav-item dropdown">
                    <a href="index.html#" class="nav-link dropdown-toggle animated fadeIn animation-delay-7" data-bs-toggle="dropdown" data-hover="dropdown" role="button" aria-haspopup="true" aria-expanded="false" data-name="page">Events <i class="zmdi zmdi-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="<?php echo base_url();?>events">Current and Incoming Events</a>
                        </li> 
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="<?php echo base_url();?>events/historical">Historical Activities</a>
                        </li> 
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="index.html#" class="nav-link dropdown-toggle animated fadeIn animation-delay-7" data-bs-toggle="dropdown" data-hover="dropdown" role="button" aria-haspopup="true" aria-expanded="false" data-name="page">Pages <i class="zmdi zmdi-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="<?php echo base_url();?>about">About Event Link</a>
                        </li> 
                    </ul>
                </li>





            </ul>
        </div>
        <?php // if($this->session->flashdata('logged_in')): ?>
            <a href="javascript:void(0)" class="ms-toggle-left btn-navbar-menu"><i class="zmdi zmdi-menu"></i></a>
        <?php // endif; ?>
    </div> <!-- container -->
</nav>

<?php if ($this->session->flashdata('username_exist')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-ios-hand"></i></strong> <?php echo $this->session->flashdata('username_exist'); ?>
    </div>
    <?php $this->session->unset_userdata('username_exist'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('email_exist')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-ios-hand"></i></strong> <?php echo $this->session->flashdata('email_exist'); ?>
    </div>
    <?php $this->session->unset_userdata('email_exist'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('user_registered')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-ios-person"></i></strong> <?php echo $this->session->flashdata('user_registered'); ?>
    </div>
    <?php $this->session->unset_userdata('user_registered'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('registration_error')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('registration_error'); ?>
    </div>
    <?php $this->session->unset_userdata('registration_error'); ?>
<?php endif; ?>

<!-- Login flash messages -->
<?php if ($this->session->flashdata('logged_in')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('logged_in'); ?>
    </div>
    <?php $this->session->unset_userdata('logged_in'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('login_failed')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('login_failed'); ?>
    </div>
    <?php $this->session->unset_userdata('login_failed'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('not_recovered')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('not_recovered'); ?>
    </div>
    <?php $this->session->unset_userdata('not_recovered'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('password_recovered')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('password_recovered'); ?>
    </div>
    <?php $this->session->unset_userdata('password_recovered'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('user_logged_in')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('user_logged_in'); ?>
    </div>
    <?php $this->session->unset_userdata('user_logged_in'); ?>
<?php endif; ?>
<!-- Logout Flash messages -->
<?php if ($this->session->flashdata('logged_out')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('logged_out'); ?>
    </div>
    <?php $this->session->unset_userdata('logged_out'); ?>
<?php endif; ?>

<!-- Book tickets -->
<?php if ($this->session->flashdata('missing_fileds')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('missing_fileds'); ?>
    </div>
    <?php $this->session->unset_userdata('missing_fileds'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('no_image')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('no_image'); ?>
    </div>
    <?php $this->session->unset_userdata('no_image'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('ticket_booked')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('ticket_booked'); ?>
    </div>
    <?php $this->session->unset_userdata('ticket_booked'); ?>
<?php endif; ?>

<!-- Printing and sending tickets -->
<?php if ($this->session->flashdata('ticket_sent')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('ticket_sent'); ?>
    </div>
    <?php $this->session->unset_userdata('ticket_sent'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('no_ticket_sent')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('no_ticket_sent'); ?>
    </div>
    <?php $this->session->unset_userdata('no_ticket_sent'); ?>
<?php endif; ?>

<!-- Upload event data -->
<?php if ($this->session->flashdata('fields_missing')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('fields_missing'); ?>
    </div>
    <?php $this->session->unset_userdata('fields_missing'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('image_missing')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('image_missing'); ?>
    </div>
    <?php $this->session->unset_userdata('image_missing'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('data_uploaded')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('data_uploaded'); ?>
    </div>
    <?php $this->session->unset_userdata('data_uploaded'); ?>
<?php endif; ?>

<!-- QR Code -->
<?php if ($this->session->flashdata('invalid_code')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('invalid_code'); ?>
    </div>
    <?php $this->session->unset_userdata('invalid_code'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('not_organizer')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('not_organizer'); ?>
    </div>
    <?php $this->session->unset_userdata('not_organizer'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('correct_code')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('correct_code'); ?>
    </div>
    <?php $this->session->unset_userdata('correct_code'); ?>
<?php endif; ?>

<?php if ($this->session->flashdata('no_task')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('no_task'); ?>
    </div>
    <?php $this->session->unset_userdata('no_task'); ?>
<?php endif; ?>

<?php if ($this->session->flashdata('organizer_and_admin')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('organizer_and_admin'); ?>
    </div>
    <?php $this->session->unset_userdata('organizer_and_admin'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('role_changed')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('role_changed'); ?>
    </div>
    <?php $this->session->unset_userdata('role_changed'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('for_admin')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('for_admin'); ?>
    </div>
    <?php $this->session->unset_userdata('for_admin'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('user_deleted')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('user_deleted'); ?>
    </div>
    <?php $this->session->unset_userdata('user_deleted'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('event_deleted')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('event_deleted'); ?>
    </div>
    <?php $this->session->unset_userdata('event_deleted'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('event_activated')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('event_activated'); ?>
    </div>
    <?php $this->session->unset_userdata('event_activated'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('category_added')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('category_added'); ?>
    </div>
    <?php $this->session->unset_userdata('category_added'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('category_deleted')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('category_deleted'); ?>
    </div>
    <?php $this->session->unset_userdata('category_deleted'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('sub_deleted')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('sub_deleted'); ?>
    </div>
    <?php $this->session->unset_userdata('sub_deleted'); ?>
<?php endif; ?>

<?php if ($this->session->flashdata('staff_unknown')): ?>
    <div class="floating-alert alert alert-danger alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('staff_unknown'); ?>
    </div>
    <?php $this->session->unset_userdata('staff_unknown'); ?>
<?php endif; ?>
<?php if ($this->session->flashdata('staff_added')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('staff_added'); ?>
    </div>
    <?php $this->session->unset_userdata('staff_added'); ?>
<?php endif; ?>

<?php if ($this->session->flashdata('charges_updated')): ?>
    <div class="floating-alert alert alert-success alert-dismissible alert-animated" role="alert">
        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
            <i class="zmdi zmdi-close"></i>
        </button>
        <strong><i class="icon ion-md-alert"></i></strong> <?php echo $this->session->flashdata('charges_updated'); ?>
    </div>
    <?php $this->session->unset_userdata('charges_updated'); ?>
<?php endif; ?>