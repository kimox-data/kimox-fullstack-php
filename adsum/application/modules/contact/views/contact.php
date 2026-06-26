<style>

.my-anim-right {
    animation-name: slideFromRight;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromRight {
    0% {
        transform: translateX(100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

.my-anim-left {
    animation-name: slideFromLeft;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromLeft {
    0% {
        transform: translateX(-100%);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}


.my-anim-bottom {
    animation-name: slideFromBottom;
    animation-duration: 2s; /* Change this to adjust the duration */
    animation-timing-function: ease-in-out;
    animation-iteration-count: 1;
}

@keyframes slideFromBottom {
    0% {
        transform: translateY(100%);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}


</style>
<section class="page-title-section top-position1 bg-img cover-background" data-overlay-dark="55" data-background="<?php echo base_url();?>assets/img/contact/bg/<?php echo $contact_headers['contact_header_background_image']; ?>">
    <div class="container">

        <div class="row">
            <div class="col-md-12 my-anim-right">
                <h1><?= $title; ?></h1>
                <ul class="ps-0">
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><a href="#!"><?= $title; ?></a></li>
                </ul>
            </div>
        </div>

    </div>
</section>


<?php
    $addresses = array(
        $contacts['address_1'],
        $contacts['address_2'],
        $contacts['address_3'],
        $contacts['address_4'],
        $contacts['address_5']
    );

    $phones = array(
        $contacts['phone_1'],
        $contacts['phone_2'],
        $contacts['phone_3'],
        $contacts['phone_4'],
        $contacts['phone_5'],
        $contacts['phone_6']
    );

    $emails = array(
        $contacts['email_1'],
        $contacts['email_2'],
        $contacts['email_3'],
        $contacts['email_4'],
        $contacts['email_5'],
        $contacts['email_6']
    );

    $websites = array(
        $contacts['website_1'],
        $contacts['website_2'],
        $contacts['website_3'],
        $contacts['website_4']
    );

    $websites = array(
        $contacts['website_1'],
        $contacts['website_2'],
        $contacts['website_3'],
        $contacts['website_4']
    );
?>





<!-- CONTACT INFO
================================================== -->
<section>
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-6 mb-4 mb-lg-0">
                <div class="pe-xl-7">
                    <div class="main-title title-left my-anim-left"><?= $title; ?><span class="line-left"></span></div>
                    <h2 class="w-md-80 mb-4 my-anim-left"><?php echo $contact_headers['contact_header_main_header']; ?></h2>
                    <p class="mb-1-9 my-anim-left"><?php echo $contact_headers['contact_header_main_description']; ?></p>
                    <!-- <ul class="social-icon-style1 ps-0 mb-0">
                        <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#!"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#!"><i class="fab fa-youtube"></i></a></li>
                        <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul> -->
                </div>
            </div>
            <div class="col-md-6 col-xl-6">
                <div class="contact-box p-1-9 p-lg-5 rounded">
                    <div class="media mb-1-6 mb-md-1-9">
                        <i class="fas fa-map-marker-alt my-anim-left"></i>
                        <div class="media-body ps-3 ps-sm-4">
                            <h3 class="h5 my-anim-right"><?php echo $contacts['addresses_title']; ?></h3>
                            <?php foreach($addresses as $addr): ?>
                            <p class="mb-0 w-sm-80 my-anim-right"><?php echo $addr?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="media mb-1-6 mb-md-1-9">
                        <i class="fas fa-phone-alt my-anim-left"></i>
                        <div class="media-body ps-3 ps-sm-4">
                            <h3 class="h5 my-anim-right"><?php echo $contacts['phones_title']; ?></h3>
                            <?php foreach($phones as $phn): ?>
                            <p class="mb-1 my-anim-right"> <a href="tel:<?php echo $phn?>"><?php echo $phn?></a></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="media">
                        <i class="far fa-envelope my-anim-left"></i>
                        <div class="media-body ps-3 ps-sm-4">
                            <h3 class="h5 my-anim-right"><?php echo $contacts['contact_emails_title']; ?></h3>
                            <?php foreach($emails as $eml): ?>
                            <p class="mb-1 my-anim-right"> <a href="mailto:<?php echo $eml?>"><?php echo $eml?></a></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT FORM
================================================== -->
<section class="p-0">
    <div class="container-fuild">
        <div class="row p-0">
            <!-- <div class="col-lg-6 p-0">
                <div>
                    <iframe width="100%" height="750" id="gmap_canvas" src="../external.html?link=https://maps.google.com/maps?q=london&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>
                </div>
            </div> -->
            <div class="col-lg-12 p-0">
                <div class="bg-light px-1-9 px-sm-6 px-xl-8 py-1-9 py-sm-8">
                    <div class="main-title title-left my-anim-bottom"><?php echo $contact_headers['contact_header_form_title']; ?><span class="line-left"></span></div>
                    <h2 class="w-md-80 w-xl-50 mb-1-9 mb-xl-4 my-anim-bottom"><?php echo $contact_headers['contact_header_form_header']; ?></h2>
                    <form action="<?php echo base_url();?>contact/send_contact_message" method="POST" enctype="multipart/form-data" class="my-anim-bottom">
                        <input type="hidden" name="human_catch" value="<?php echo $selected_catch['name']; ?>">
                        <div class="quform-elements">
                            <div class="row">

                                <!-- Begin Text input element -->
                                <div class="col-md-6">
                                    <div class="quform-element form-group">
                                        <label for="name">Your Name <span class="quform-required">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="name" type="text" name="name" placeholder="Your name here" required />
                                        </div>
                                    </div>
                                </div>
                                <!-- End Text input element -->

                                <!-- Begin Text input element -->
                                <div class="col-md-6">
                                    <div class="quform-element form-group">
                                        <label for="email">Your Email <span class="quform-required">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="email" type="email" name="email" placeholder="Your email here" />
                                        </div>
                                    </div>
                                </div>
                                <!-- End Text input element -->

                                <!-- Begin Text input element -->
                                <div class="col-md-6">
                                    <div class="quform-element form-group">
                                        <label for="subject">Your Subject <span class="quform-required">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="subject" type="text" name="subject" placeholder="Your subject here" required />
                                        </div>
                                    </div>
                                </div>
                                <!-- End Text input element -->

                                <!-- Begin Text input element -->
                                <div class="col-md-6">
                                    <div class="quform-element form-group">
                                        <label for="phone">Contact Number</label>
                                        <div class="quform-input">
                                            <input class="form-control" id="phone" type="text" name="phone" placeholder="Your phone here" required />
                                        </div>
                                    </div>
                                </div>
                                <!-- End Text input element -->

                                <!-- Begin Textarea element -->
                                <div class="col-md-12">
                                    <div class="quform-element form-group">
                                        <label for="message">Message <span class="quform-required">*</span></label>
                                        <div class="quform-input">
                                            <textarea class="form-control" id="message" name="message" rows="3" placeholder="Your message here" required ></textarea>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Textarea element -->

                                <!-- Begin Captcha element -->
                                <div class="col-md-12">

                                    <?php //include('alert_includes.php'); ?>

                                    <div class="quform-element">
                                        <div class="form-group">
                                            <div class="quform-input">
                                                <input class="form-control" id="type_the_word" type="text" name="catch" placeholder="Type in the word picture bellow" required />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="quform-captcha">
                                                <div class="quform-captcha-inner">
                                                    <?php //$catch_data = array_slice($selected_catch, 0, 1); ?>
                                                    <?php //foreach($catch_data as $data): ?>
                                                    <img src="<?php echo base_url();?>assets/img/contact/catch/<?php echo $selected_catch['path']; ?>" alt="...">
                                                    <?php //endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Captcha element -->

                                <!-- Begin Submit button -->
                                <div class="col-md-12">
                                    <div class="quform-submit-inner">
                                        <button class="butn" type="submit"><span>Send Message</span></button>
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
</section>