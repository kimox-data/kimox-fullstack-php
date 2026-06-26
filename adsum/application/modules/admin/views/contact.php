

<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted">contact Header Section</h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/contact/update_contact_header/<?php echo $contact_header['contact_header_background_image']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-9">
        <div class="row">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> contact Background <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                    <input type="hidden" name="contact_header_id" value="<?php echo $contact_header['contact_header_id']; ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Contact Title <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_header_title" value="<?php echo $contact_header['contact_header_title']; ?>" class="form-control" placeholder="Contact Title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Contact Header <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_header_main_header" value="<?php echo $contact_header['contact_header_main_header']; ?>" class="form-control" placeholder="Contact Header" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Contact Description <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="contact_header_main_description" placeholder="Contact Description" style="border-radius: 0px;"><?php echo $contact_header['contact_header_main_description']; ?></textarea>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Get in touch (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_header_form_title" value="<?php echo $contact_header['contact_header_form_title']; ?>" class="form-control" placeholder="Get in touch (title)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Get in touch (header) <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_header_form_header" value="<?php echo $contact_header['contact_header_form_header']; ?>" class="form-control" placeholder="Get in touch (header)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> contact_header_form_description <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="contact_header_form_description" placeholder="contact_header_form_description" style="border-radius: 0px;"><?php echo $contact_header['contact_header_form_description']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                <button type="submit" class="btn btn-outline-warning" style="border-radius: 0px;">Update Contact Header Content</button>
                </div>
            </div>
            
        </div>

    </div>

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12 text text-center">
                <label for="">Current contact Background</label>
                <img src="<?php echo base_url();?>assets/img/contact/bg/<?php echo $contact_header['contact_header_background_image']; ?>" width="200px" alt="">
            </div>
        </div>
    </div>
    
</div>
</form>



<form action="<?php echo base_url();?>admin/contact/update_contacts/<?php echo $contacts['contact_id']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">

    <div class="col-lg-12">
        <hr>
        <h4 class="page-header text-center text-muted">Contacts Addresses Section</h4><hr>
    </div>

    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="addresses_title" value="<?php echo $contacts['addresses_title']; ?>" class="form-control" placeholder="Address title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (1) <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="address_1" placeholder="Address (1)" style="border-radius: 0px;"><?php echo $contacts['address_1']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (2) <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="address_2" placeholder="Address (2)" style="border-radius: 0px;"><?php echo $contacts['address_2']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (3) <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="address_3" placeholder="Address (3)" style="border-radius: 0px;"><?php echo $contacts['address_3']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (4) <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="address_4" placeholder="Address (4)" style="border-radius: 0px;"><?php echo $contacts['address_4']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Address (5) <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="address_5" placeholder="Address (5)" style="border-radius: 0px;"><?php echo $contacts['address_5']; ?></textarea>
                </div>
            </div>


        </div>
    </div>


    <div class="col-lg-12">
        <hr>
        <h4 class="page-header text-center text-muted">Contacts Phones Section</h4><hr>
    </div>


    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phones (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="phones_title" value="<?php echo $contacts['phones_title']; ?>" class="form-control" placeholder="Phones title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_1" value="<?php echo $contacts['phone_1']; ?>" class="form-control" placeholder="Phone (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_2" value="<?php echo $contacts['phone_2']; ?>" class="form-control" placeholder="Phone (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (3) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_3" value="<?php echo $contacts['phone_3']; ?>" class="form-control" placeholder="Phone (3)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (4) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_4" value="<?php echo $contacts['phone_4']; ?>" class="form-control" placeholder="Phone (4)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (5) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_5" value="<?php echo $contacts['phone_5']; ?>" class="form-control" placeholder="Phone (5)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Phone No (6) <span class="text text-warning">*</span></label>
                    <input type="text" name="phone_6" value="<?php echo $contacts['phone_6']; ?>" class="form-control" placeholder="Phone (6)" style="border-radius: 0px;">
                </div>
            </div>

        </div>
    </div>


    <div class="col-lg-12">
        <hr>
        <h4 class="page-header text-center text-muted">Contacts Emails Section</h4><hr>
    </div>


    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Emails (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_emails_title" value="<?php echo $contacts['contact_emails_title']; ?>" class="form-control" placeholder="Emails title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_1" value="<?php echo $contacts['email_1']; ?>" class="form-control" placeholder="Email (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_2" value="<?php echo $contacts['email_2']; ?>" class="form-control" placeholder="Email (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (3) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_3" value="<?php echo $contacts['email_3']; ?>" class="form-control" placeholder="Email (3)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (4) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_4" value="<?php echo $contacts['email_4']; ?>" class="form-control" placeholder="Email (4)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (5) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_5" value="<?php echo $contacts['email_5']; ?>" class="form-control" placeholder="Email (5)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Email (6) <span class="text text-warning">*</span></label>
                    <input type="text" name="email_6" value="<?php echo $contacts['email_6']; ?>" class="form-control" placeholder="Email (6)" style="border-radius: 0px;">
                </div>
            </div>

        </div>
    </div>


    <div class="col-lg-12">
        <hr>
        <h4 class="page-header text-center text-muted">Contacts Websites Section</h4><hr>
    </div>


    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Websites (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_websites_title" value="<?php echo $contacts['contact_websites_title']; ?>" class="form-control" placeholder="Websites title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Website (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="website_1" value="<?php echo $contacts['website_1']; ?>" class="form-control" placeholder="Website (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Website (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="website_2" value="<?php echo $contacts['website_2']; ?>" class="form-control" placeholder="Website (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Website (3) <span class="text text-warning">*</span></label>
                    <input type="text" name="website_3" value="<?php echo $contacts['website_3']; ?>" class="form-control" placeholder="Website (3)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Website (4) <span class="text text-warning">*</span></label>
                    <input type="text" name="website_4" value="<?php echo $contacts['website_4']; ?>" class="form-control" placeholder="Website (4)" style="border-radius: 0px;">
                </div>
            </div>


        </div>
    </div>


    <div class="col-lg-12">
        <hr>
        <h4 class="page-header text-center text-muted">Contacts Social Medias Section</h4><hr>
    </div>


    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Social Medias (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="contact_social_accounts_title" value="<?php echo $contacts['contact_social_accounts_title']; ?>" class="form-control" placeholder="Socila media title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Facebook (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="facebook_url_1" value="<?php echo $contacts['facebook_url_1']; ?>" class="form-control" placeholder="Facebook (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Facebook (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="facebook_url_2" value="<?php echo $contacts['facebook_url_2']; ?>" class="form-control" placeholder="Facebook (2)" style="border-radius: 0px;">
                </div>
            </div>            
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Twiiter (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="twiiter_url_1" value="<?php echo $contacts['twiiter_url_1']; ?>" class="form-control" placeholder="Twiiter (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Twiiter (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="twiiter_url_2" value="<?php echo $contacts['twiiter_url_2']; ?>" class="form-control" placeholder="Twiiter (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Instagram (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="instagram_url_1" value="<?php echo $contacts['instagram_url_1']; ?>" class="form-control" placeholder="Instagram (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Instagram (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="instagram_url_2" value="<?php echo $contacts['instagram_url_2']; ?>" class="form-control" placeholder="Instagram (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Youtube (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="youtube_url_1" value="<?php echo $contacts['youtube_url_1']; ?>" class="form-control" placeholder="Youtube (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Youtube (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="youtube_url_2" value="<?php echo $contacts['youtube_url_2']; ?>" class="form-control" placeholder="Youtube (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Linkedin (1) <span class="text text-warning">*</span></label>
                    <input type="text" name="linkedin_url_1" value="<?php echo $contacts['linkedin_url_1']; ?>" class="form-control" placeholder="Linkedin (1)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Linkedin (2) <span class="text text-warning">*</span></label>
                    <input type="text" name="linkedin_url_2" value="<?php echo $contacts['linkedin_url_2']; ?>" class="form-control" placeholder="Linkedin (2)" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> WhatsApp Number <span class="text text-warning">*</span></label>
                    <input type="text" name="whatsapp_number_1" value="<?php echo $contacts['whatsapp_number_1']; ?>" class="form-control" placeholder="WhatsApp Number" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> WhatsApp Message <span class="text text-warning">*</span></label>
                    <textarea class="form-control" name="whatsapp_message" placeholder="WhatsApp Message" style="border-radius: 0px;"><?php echo $contacts['whatsapp_message']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-12">
                <!-- <div class="form-group"> -->
                    <button type="submit" class="btn btn-outline-warning" style="border-radius: 0px;">Update Contacts Data</button>
                <!-- </div> -->
            </div>


        </div>
    </div>
    
</div>
</form>