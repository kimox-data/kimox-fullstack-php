<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/contact/bg/<?php echo $contact_header['header_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $contact_header['main_header']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $contact_header['main_header']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

        <?php
        
            $addresses = array(
                $global_data['address_1'],
                $global_data['address_2'],
                $global_data['address_3'],
                $global_data['address_4'],
                $global_data['address_5'],
                $global_data['address_6'],
            );

            $phones = array(
                $global_data['phone_1'],
                $global_data['phone_2'],
                $global_data['phone_3'],
                $global_data['phone_4'],
                $global_data['phone_5'],
                $global_data['phone_6'],
                $global_data['phone_7'],
                $global_data['phone_8'],
                $global_data['phone_9'],
                $global_data['phone_10'],
            );

            $emails = array(
                $global_data['email_1'],
                $global_data['email_2'],
                $global_data['email_3'],
                $global_data['email_4'],
                $global_data['email_5'],
                $global_data['email_6'],
                $global_data['email_7'],
                $global_data['email_8'],
                $global_data['email_9'],
                $global_data['email_10'],
            );
        
        ?>

        <!-- CONTACT 
        ================================================== -->
        <section>
            <div class="container">
                <div class="row g-5">
                    <div class="col-sm-6 col-lg-4">
                        <div class="text-center">
                            <i class="ti-location-pin text-primary display-4 mb-1-9 d-inline-block"></i>
                            <h4 class="mb-1-6"><?php echo $contact_header['address_title']; ?></h4>
                            <?php foreach($addresses as $address): ?>
                                <?php if(!empty($address)){?>
                                    <span class="d-block display-27"><?php echo $address; ?></span>
                                <?php } ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="text-center">
                            <i class="ti-mobile text-primary display-4 mb-1-9 d-inline-block"></i>
                            <h4 class="mb-1-6"><?php echo $contact_header['phones_title']; ?></h4>
                            <?php foreach($phones as $phone): ?>
                                <?php if(!empty($phone)){?>
                                    <span class="d-block display-27"> <a href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a></span>
                                <?php } ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="text-center">
                            <i class="ti-email text-primary display-4 mb-1-9 d-inline-block"></i>
                            <h4 class="mb-1-6"><?php echo $contact_header['emails_title']; ?></h4>
                            <?php foreach($emails as $email): ?>
                                <?php if(!empty($email)){?>
                                    <span class="d-block display-27"> <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></span>
                                <?php } ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row p-0">
                    <div class="col-lg-8 mb-2 mb-lg-0">
                        <div class="position-relative">
                            <div class="h-100 w-100 content-shadow">
                                <div class="px-1-6 py-2-9 ps-md-6 ps-xl-8 pe-md-6 pe-xl-8 h-100 w-100 clearfix">
                                    <div class="mb-2-3 mb-lg-2-6">
                                        <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $contact_header['contact_form_top_header']; ?></span>
                                        <h2 class="mb-0 display-5 font-weight-800"><?php echo $contact_header['contact_form_main_header']; ?></h2>
                                    </div>
                                    <form class="content-section" action="<?php echo base_url();?>contact/contact_message" method="post" enctype="multipart/form-data" onclick="">
                                        <div class="quform-elements">
                                            <div class="row">
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">

                                                        <div class="quform-input">
                                                            <input class="form-control" id="name" type="text" name="name" required/>
                                                            <label class="text-dark">Name</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="email" type="text" name="email" required/>
                                                            <label class="text-dark">Email</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="subject" type="text" name="subject" required/>
                                                            <label class="text-dark">Subject</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Text input element -->
                                                <div class="col-md-6">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <input class="form-control" id="phone" type="text" name="contact_number"  required/>
                                                            <input class="form-control" type="hidden" name="catch_name" value="<?php echo $selected_catch['name']; ?>"/>
                                                            <label class="text-dark">Contact Number</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Text input element -->
                                                <!-- Begin Textarea element -->
                                                <div class="col-md-12">
                                                    <div class="quform-element form-group">
                                                        <div class="quform-input">
                                                            <textarea class="form-control h-auto p-0" id="message" name="message" rows="1" required></textarea>
                                                            <label class="text-dark">Message</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Textarea element -->
                                                <!-- Begin Captcha element -->
                                                <div class="col-md-12">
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
                    <div class="col-lg-4">
                        <div class="bg-img cover-background h-100" data-background="<?php echo base_url();?>assets/img/contact/<?php echo $global_data['contact_image']; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </section>