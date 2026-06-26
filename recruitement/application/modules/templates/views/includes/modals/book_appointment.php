<!-- Book Appointment Modal -->
<div id="bookAppointmentModal" class="modal">
  <div class="modal-content" style="background-image: url('<?php echo base_url();?>assets/img/modals/bg/bg0-remove-me.png'); background-size: cover; background-position: center;">
    <span class="close">&times;</span>
    <h3 class="text-primary">Book Appointment</h3>
    <?php $current_url = $this->uri->uri_string(); ?>
    <form class="content-section" action="<?php echo base_url();?>appointment/book_appointment/<?php if($current_url === ''){echo 'home'; }else{ echo $current_url;} ?>" method="post" enctype="multipart/form-data" onclick="">
        <div class="quform-elements">
            <div class="row">
                <!-- Begin Text input element -->
                <div class="col-md-6">
                    <div class="quform-element form-group">

                        <div class="quform-input">
                            <input class="form-control" id="name" type="text" name="full_name" />
                            <label class="text-dark">Full Name</label>
                        </div>
                    </div>
                </div>
                <!-- End Text input element -->
                <!-- Begin Text input element -->
                <div class="col-md-6">
                    <div class="quform-element form-group">
                        <div class="quform-input">
                            <input class="form-control" id="phone" type="text" name="phone_number" />
                            <label class="text-dark">Phone Number</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="quform-element form-group">
                        <div class="quform-input">
                            <input class="form-control" id="email" type="email" name="email" />
                            <label class="text-dark">Email</label>
                        </div>
                    </div>
                </div>
                <!-- End Text input element -->
                <!-- Begin Text input element -->
                <div class="col-md-6">
                    <div class="quform-element form-group">
                        <div class="quform-input">
                            <input class="form-control" id="date" type="date" name="date" />
                            <label class="text-dark">Date</label>
                        </div>
                    </div>
                </div>
                <!-- End Text input element -->
                <!-- Begin Text input element -->
                <div class="col-md-6">
                    <div class="quform-element form-group">
                        <div class="quform-input">
                            <input class="form-control" id="time" type="time" name="time" />
                            <label class="text-dark">Time</label>
                        </div>
                    </div>
                </div>
                <!-- End Text input element -->
                <!-- Begin Textarea element -->
                <div class="col-md-12">
                    <div class="quform-element form-group">
                        <div class="quform-input">
                            <textarea class="form-control h-auto p-0" id="message" name="message" rows="1"></textarea>
                            <label class="text-dark">Message</label>
                        </div>
                    </div>
                </div>
                <!-- End Textarea element -->
                <!-- Begin Submit button -->
                <div class="col-md-12">
                    <div class="quform-submit-inner">
                        <button class="butn-style1 fill secondary" type="submit"><span>Book Appointment</span></button>
                    </div>
                    <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                </div>
                <!-- End Submit button -->
            </div>
        </div>
    </form>
  </div>
</div>