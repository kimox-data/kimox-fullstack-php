 	<!-- START BREADCRUMB -->
     <div id="breadcrumb" class="breadcrumb-bg">
        <div class="container">
            <h2 class="head-after"><?php echo $home_data['contact_main_header']; ?></h2>
            <nav>
                <ul>
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="mdi mdi-home"></i> Home </a></li>
                    <li class="breadcrumb-item active">Contact Me</li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- END BREADCRUMB -->
 





<!-- START CONTACT US -->
<div id="contact-us">

<!-- <div class="col-lg-12 contact-us-col">
    <iframe src="../../../../external.html?link=https://maps.google.com/maps?width=700&amp;height=440&amp;hl=en&amp;q=Pixoraz%20Kingdom+(Title)&amp;ie=UTF8&amp;t=&amp;z=7&amp;iwloc=B&amp;output=embed"></iframe>
</div> -->

<div class="container">
    <div id="bottom-contact-us" class="row d-flex align-items-center">

        <div class="col-lg-5">
            <div class="bottom-contact-us-item">

                <div class="bottom-contact-us-item-info">
                    <div class="card">
                        <div class="bottom-contact-us-item-info-head">
                            <h3 class="head-after"><?php echo $page_contacts['contact_title']; ?></h3>
                        </div>
                        <div class="bottom-contact-us-item-info-div">
                            <h6><i class="mdi mdi-map-marker mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> <?php echo $page_contacts['location_title']; ?></h6>
                            <p><?php echo $page_contacts['main_location']; ?></p>
                        </div>
                        <div class="bottom-contact-us-item-info-div">
                            <h6><i class="mdi mdi-phone mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> <?php echo $page_contacts['call_title']; ?></h6>
                            <p><a href="tel:<?php echo $page_contacts['mobile_number']; ?>" class="btn btn-sm theme-btn-default"><?php echo $page_contacts['mobile_number']; ?></a></p>
                        </div>
                        <div class="bottom-contact-us-item-info-div">
                            <h6><i class="mdi mdi-whatsapp mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> <?php echo $page_contacts['chat_title']; ?></h6>
                            <p>
                                <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $page_contacts['whatsapp_number_1']); ?>&text= <?php echo $page_contacts['whatsapp_message']; ?>" target="_blank" class="btn btn-sm theme-btn-default"><?php echo $page_contacts['whatsapp_number_1']; ?></a>
                                <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $page_contacts['whatsapp_number_2']); ?>&text= <?php echo $page_contacts['whatsapp_message']; ?>" target="_blank" class="btn btn-sm theme-btn-default"><?php echo $page_contacts['whatsapp_number_2']; ?></a>
                            </p>
                        </div>
                        <div class="bottom-contact-us-item-info-div">
                            <h6><i class="mdi mdi-email-open mdi-bg mdi-bg-sm-sm theme-bg-dark"></i> <?php echo $page_contacts['email_title']; ?></h6>
                            <p><a href="mailto:<?php echo $page_contacts['main_email']; ?>" class="btn btn-sm theme-btn-default"><?php echo $page_contacts['main_email']; ?></a></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-7">
            <div class="bottom-contact-us-item">
                <form id="contact_form" class="col-form" action="<?php echo base_url();?>contact/send_message" method="POST">
                <div class="contact-head">
                                    <h4><?php echo $page_contacts['contact_form_title']; ?></h4>
                                    <p><?php echo $page_contacts['contact_form_description']; ?></p>
                                </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name="phone" placeholder="Phone" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="email" class="form-control"  name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <textarea class="form-control" name="message" rows="4" placeholder="Messages" required></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Verify you're human: <span class="text text-warning">3+5</span> Type in the answer !</label>
                                <input name="answer" id="answer" placeholder="Answer" class="form-control" type="number" required>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="btn theme-btn-default btn-icon">
                                <span>Submit</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
</div>
<!-- END CONTACT US -->