<!-- Book Appointment Modal -->
<div id="be_partner" class="modal">
  <div class="modal-content" style="background-image: url('<?php echo base_url();?>assets/img/modals/bg/bg0-remove-me.png'); background-size: cover; background-position: center;">
    <span class="closeP">&times;</span>
    <h4 class="text text-center">Become one of our Partners</h4>
    <form id="appointmentForm">
            <div class="row">

        <div class="col-lg-12">
            <center>
                <input type="file" name="userfile" id="photoEnrollCandidate2" style="display: none;">
                <div class="col-lg-4 rounded">
                    <center>
                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                    <img id="enrollCandidate2"  style="border-radius: 10%;" class="img img-thumbnail" src="<?php echo base_url();?>assets/files/img/recruites_img/avt.png" width="100px" onclick="$('#photoEnrollCandidate2').click()" ait="...">
                    </center>
                
                </div>
            </center>
        </div>

        <div class="col-md-12">
        <div class="form-group">
        <label for="full_name" class="text-dark">Company Name:</label>
        <input type="text" class="form-control border-primary" name="company_name" required style="border-radius: 0px;" required>
        </div>
        </div>
        <div class="col-md-6">
        <div class="form-group">
        <label for="phone_number" class="text-dark">Phone Number:</label>
        <input type="text" class="form-control border-primary" name="phone_number" required style="border-radius: 0px;" required>
        </div>
        </div>
        <div class="col-md-6">
        <div class="form-group">
        <label for="phone_number" class="text-dark">Other Number:</label>
        <input type="text" class="form-control border-primary" name="other_number" required style="border-radius: 0px;">
        </div>
        </div>
        <div class="col-md-12">
        <div class="form-group">
        <label for="email" class="text-dark">Email:</label>
        <input type="email" class="form-control border-primary" name="email" required style="border-radius: 0px;" required>
        </div>
        </div>
        <div class="col-md-12">
        <div class="form-group">
        <label for="purpose" class="text-dark">Company Address:</label>
        <textarea class="form-control border-primary" name="company_address" required style="border-radius: 0px;" required></textarea>
        </div>
        </div>
        <div class="col-md-12">
        <div class="form-group">
        <label for="purpose" class="text-dark">Company Description:</label>
        <textarea class="form-control border-primary" name="company_description" required style="border-radius: 0px;" required></textarea>
        </div>
        </div>
        <div class="col-md-12">
        <div class="form-group">
        <label for="purpose" class="text-dark">Your Message:</label>
        <textarea class="form-control border-primary" name="message" required style="border-radius: 0px;" required></textarea>
        </div>
        </div>
        <div class="col-md-12">
        <div class="form-group">
        <button type="submit" class="butn-style1 fill secondary md text-white">SUBMIT</button>
        </div>
        </div>

        </div>
    </form>
  </div>
</div>


<script>
    photoEnrollCandidate2.onchange = evt => {
        const [file] = photoEnrollCandidate2.files;
            if(file){
                enrollCandidate2.src = URL.createObjectURL(file);
            }
    }
</script>