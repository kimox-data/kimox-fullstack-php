<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/partners/bg/<?php echo $partners_header['partners_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php $partners_header['top_title'] = "Become Our Parnter";?>
                <h1><?php echo $partners_header['top_title']; ?></h1>
                <ul>
                    <li><a href="index-2.html">Home</a></li>
                    <li><?php echo $partners_header['top_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>



    <!-- CONTACT 
        ================================================== -->
        <section>
            <div class="container">

                <div class="row p-0">
                    <div class="col-lg-12 mb-2 mb-lg-0">
                        <div class="position-relative">
                            <div class="h-100 w-100 content-shadow">
                                <div class="px-1-6 py-2-9 ps-md-6 ps-xl-8 pe-md-6 pe-xl-8 h-100 w-100 clearfix">
                                    <div class="mb-2-3 mb-lg-2-6">
                                        <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php //echo $contact_header['contact_form_top_header']; ?></span>
                                        <h2 class="mb-0 display-5 font-weight-800"><?php //echo $contact_header['contact_form_main_header']; ?></h2>
                                    </div>
                                    <form class="content-section" action="<?php echo base_url();?>partners/add_partner" method="post" enctype="multipart/form-data" onclick="">
                                        <div class="quform-elements">
                                            <div class="row">
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="name" type="text" name="partner_name" required/>
                                                            <label class="text-dark">Company Name </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="name" type="text" name="tel_number" required/>
                                                            <label class="text-dark">Tel Number </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Text input element -->
                                                <div class="col-md-12">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="email" type="text" name="email" required/>
                                                            <input type="hidden" name="catch" value="<?php echo $selected_catch['name']; ?>"/>
                                                            <label class="text-dark">Email</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Textarea element -->
                                                <div class="col-md-12">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <textarea class="form-control h-auto p-0" id="partner_description" name="partner_description" rows="1" required></textarea>
                                                            <label class="text-dark">Description</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Textarea element -->
                                                <!-- Begin Captcha element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element">
                                                        <div class="form-group">
                                                            <div class="quform-input">
                                                                <input class="form-control" id="type_the_word" type="text" name="get_catch" required/>
                                                                <label class="text-dark">Type the below word</label>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="quform-captcha">
                                                                <div class="quform-captcha-inner">
                                                                    <img src="<?php echo base_url();?>assets/img/contact/catch/<?php echo $selected_catch['path']; ?>" alt="...">
                                                                </div>
                                                                <?php if($er == 1): ?>
                                                                    <div class="">
                                                                        <label class="text-danger">You have to select an image please</label>
                                                                    </div>
                                                                <?php elseif($er == 2): ?>
                                                                    <div class="">
                                                                        <label class="text-danger">The inserted text is invalid, please try again</label>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Captcha element -->
                                                <!-- Begin Captcha element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element">
                                                        <div class="form-group">
                                                            <div class="quform-input">
                                                                <input class="form-control" id="type_the_word" type="file" name="userfile"/>
                                                                <label class="text-dark">Logo</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Captcha element -->
                                                <!-- Begin Submit button -->
                                                <div class="col-md-12">
                                                    <div class="quform-submit-inner">
                                                        <button class="butn-style1 fill secondary" type="submit"><span>Send Message</span></button>
                                                    </div>
                                                    <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                                                </div>
                                                <!-- End Submit button -->
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-4">
                        <div class="bg-img cover-background h-100" data-background="<?php echo base_url();?>assets/img/contact/<?php echo $global_data['contact_image']; ?>">
                        </div>
                    </div> -->
                </div>
            </div>
        </section>