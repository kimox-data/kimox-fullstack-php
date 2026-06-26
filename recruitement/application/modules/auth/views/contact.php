<form action="<?php echo base_url();?>auth/contact/update_contact_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Contact: header section</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Contact header background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $contact_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $contact_header['contact_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page header</label>
          <input type="text" class="form-control" name="main_header" value="<?php echo $contact_header['main_header'];?>" placeholder="Page header" required>
        </div>
        <div>
          <label class="form-label">Address title</label>
          <input type="text" class="form-control" name="address_title" value="<?php echo $contact_header['address_title'];?>" placeholder="Address title" required>
        </div>
        <div>
          <label class="form-label">Phones title</label>
          <input type="text" class="form-control" name="phones_title" value="<?php echo $contact_header['phones_title'];?>" placeholder="Phones title" required>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Emails title</label>
          <input type="text" class="form-control" name="emails_title" value="<?php echo $contact_header['emails_title'];?>" placeholder="Emails title" required>
        </div>
        <div>
          <label class="form-label">Form top header</label>
          <input type="text" class="form-control" name="contact_form_top_header" value="<?php echo $contact_header['contact_form_top_header'];?>" placeholder="Form top header" required>
        </div>
        <div>
          <label class="form-label">Form main header</label>
          <input type="text" class="form-control" name="contact_form_main_header" value="<?php echo $contact_header['contact_form_main_header'];?>" placeholder="Form main header" required>
        </div>
        <div>
          <label class="form-label">Form button text</label>
          <input type="text" class="form-control" name="contact_form_button_text" value="<?php echo $contact_header['contact_form_button_text'];?>" placeholder="Form button text" required>
        </div>
      </div>
    </div>


    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/contact/bg/<?php echo $contact_header['header_bg'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>


<form action="<?php echo base_url();?>auth/contact/update_contact_content" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Page contacts</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Choose contact image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $contact['contact_image'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $contact['page_contacts_id'];?>">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current image</label>
            <img src="<?php echo base_url();?>assets/img/contact/<?php echo $contact['contact_image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>



    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Contact Numbers</h6>
        </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 1</label>
          <input type="text" class="form-control" name="phone_1" value="<?php echo $contact['phone_1'];?>" placeholder="Phone 1">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 2</label>
          <input type="text" class="form-control" name="phone_2" value="<?php echo $contact['phone_2'];?>" placeholder="Phone 2">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 3</label>
          <input type="text" class="form-control" name="phone_3" value="<?php echo $contact['phone_3'];?>" placeholder="Phone 3">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 4</label>
          <input type="text" class="form-control" name="phone_4" value="<?php echo $contact['phone_4'];?>" placeholder="Phone 4">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 5</label>
          <input type="text" class="form-control" name="phone_5" value="<?php echo $contact['phone_5'];?>" placeholder="Phone 5">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 6</label>
          <input type="text" class="form-control" name="phone_6" value="<?php echo $contact['phone_6'];?>" placeholder="Phone 6">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 7</label>
          <input type="text" class="form-control" name="phone_7" value="<?php echo $contact['phone_7'];?>" placeholder="Phone 7">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 8</label>
          <input type="text" class="form-control" name="phone_8" value="<?php echo $contact['phone_8'];?>" placeholder="Phone 8">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 9</label>
          <input type="text" class="form-control" name="phone_9" value="<?php echo $contact['phone_9'];?>" placeholder="Phone 9">
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Phone 10</label>
          <input type="text" class="form-control" name="phone_10" value="<?php echo $contact['phone_10'];?>" placeholder="Phone 10">
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Contact Emails</h6>
        </div>
    </div>

    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 1</label>
          <input type="text" class="form-control" name="email_1" value="<?php echo $contact['email_1'];?>" placeholder="Email 1">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 2</label>
          <input type="text" class="form-control" name="email_2" value="<?php echo $contact['email_2'];?>" placeholder="Email 2">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 3</label>
          <input type="text" class="form-control" name="email_3" value="<?php echo $contact['email_3'];?>" placeholder="Email 3">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 4</label>
          <input type="text" class="form-control" name="email_4" value="<?php echo $contact['email_4'];?>" placeholder="Email 4">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 5</label>
          <input type="text" class="form-control" name="email_5" value="<?php echo $contact['email_5'];?>" placeholder="Email 5">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 6</label>
          <input type="text" class="form-control" name="email_6" value="<?php echo $contact['email_6'];?>" placeholder="Email 6">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 7</label>
          <input type="text" class="form-control" name="email_7" value="<?php echo $contact['email_7'];?>" placeholder="Email 7">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 8</label>
          <input type="text" class="form-control" name="email_8" value="<?php echo $contact['email_8'];?>" placeholder="Email 8">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 9</label>
          <input type="text" class="form-control" name="email_9" value="<?php echo $contact['email_9'];?>" placeholder="Email 9">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Email 10</label>
          <input type="text" class="form-control" name="email_10" value="<?php echo $contact['email_10'];?>" placeholder="Email 10">
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Address</h6>
        </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 1</label>
          <textarea type="text" class="form-control" name="address_1" placeholder="Address 1"><?php echo $contact['address_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 2</label>
          <textarea type="text" class="form-control" name="address_2" placeholder="Address 2"><?php echo $contact['address_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 3</label>
          <textarea type="text" class="form-control" name="address_3" placeholder="Address 3"><?php echo $contact['address_3'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 4</label>
          <textarea type="text" class="form-control" name="address_4" placeholder="Address 4"><?php echo $contact['address_4'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 5</label>
          <textarea type="text" class="form-control" name="address_5" placeholder="Address 5"><?php echo $contact['address_5'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Address 6</label>
          <textarea type="text" class="form-control" name="address_6" placeholder="Address 6"><?php echo $contact['address_6'];?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">WhatsApp Numbers</h6>
        </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp Number 1</label>
          <input type="text" class="form-control" name="whatsapp_number_1" value="<?php echo $contact['whatsapp_number_1'];?>" placeholder="WhatsApp Number 1">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp Number 2</label>
          <input type="text" class="form-control" name="whatsapp_number_2" value="<?php echo $contact['whatsapp_number_2'];?>" placeholder="WhatsApp Number 2">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp Number 3</label>
          <input type="text" class="form-control" name="whatsapp_number_3" value="<?php echo $contact['whatsapp_number_3'];?>" placeholder="WhatsApp Number 3">
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp message 1</label>
          <textarea type="text" class="form-control" name="whatsapp_1_message" placeholder="Default message 1"><?php echo $contact['whatsapp_1_message'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp message 2</label>
          <textarea type="text" class="form-control" name="whatsapp_2_message" placeholder="Default message 2"><?php echo $contact['whatsapp_2_message'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">WhatsApp message 3</label>
          <textarea type="text" class="form-control" name="whatsapp_3_message" placeholder="Default message 3"><?php echo $contact['whatsapp_3_message'];?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Facebook URL's</h6>
        </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Facebook url 1</label>
          <textarea type="text" class="form-control" name="facebook_1" placeholder="Facebook url 1"><?php echo $contact['facebook_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Facebook url 2</label>
          <textarea type="text" class="form-control" name="facebook_2" placeholder="Facebook url 2"><?php echo $contact['facebook_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Youtube URL's</h6>
        </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Youtube 1</label>
          <textarea type="text" class="form-control" name="youtube_1" placeholder="Youtube 1"><?php echo $contact['youtube_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Youtube 2</label>
          <textarea type="text" class="form-control" name="youtube_2" placeholder="Youtube 2"><?php echo $contact['youtube_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">LinkedIn URL's</h6>
        </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">LinkedIn 1</label>
          <textarea type="text" class="form-control" name="linkedin_1" placeholder="LinkedIn 1"><?php echo $contact['linkedin_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">LinkedIn 2</label>
          <textarea type="text" class="form-control" name="linkedin_2" placeholder="LinkedIn 2"><?php echo $contact['linkedin_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <hr>
            <h6 class="text text-center">Twitter URL's</h6>
        </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Twitter 1</label>
          <textarea type="text" class="form-control" name="twitter_1" placeholder="Twitter 1"><?php echo $contact['twitter_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Twitter 2</label>
          <textarea type="text" class="form-control" name="twitter_2" placeholder="Twitter 2"><?php echo $contact['twitter_2'];?></textarea>
        </div>
      </div>
    </div>



    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>



