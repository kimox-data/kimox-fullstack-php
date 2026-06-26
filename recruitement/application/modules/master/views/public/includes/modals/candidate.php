    <!-- Scrollable modal -->
    <div class="modal fade" id="candidate" tabindex="-1" aria-labelledby="scrollableLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-body" style="background: url('<?php echo base_url();?>master_assets/assets/img/modals/bg/apply-bg.png');">
                    
                <style>
                    body {
                        font-family: Arial, sans-serif;
                    }
                    .wizard {
                        width: 100%;
                        margin: auto;
                    }
                    .step {
                        display: none;
                    }
                    .step.active {
                        display: block;
                    }
                    .button {
                        display: inline-block;
                        padding: 10px 20px;
                        background-color: #007bff;
                        color: #fff;
                        border: none;
                        cursor: pointer;
                    }
                </style>

                <div class="wizard">
                <form method="post" action="<?php echo base_url();?>master/recruites/enroll" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-12">
                            <center>
                                <input type="file" name="userfile" id="photoEnrollCandidate" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="enrollCandidate"  style="border-radius: 14%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/recruites_img/avt.png" width="260px" onclick="$('#photoEnrollCandidate').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>

                <div class="row">

                <div class="col-lg-4">
                    <div class="form-group"><label>First Name <span class="text text-warning">*</span></label> <input type="text" name="first_name" class="form-control form-control-sm" placeholder="First Name" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Last Name <span class="text text-warning">*</span></label> <input type="text" name="last_name" class="form-control form-control-sm" placeholder="Last Name" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Phone Number <span class="text text-warning">*</span></label> <input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone Number" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Gender <span class="text text-warning">*</span></label>
                    <select class="select2_demo_1 form-control form-control-sm" name="gender" style="width: 100%" required />
                        <option selected disabled >Gender...</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Date of Birth <span class="text text-warning">*</span></label> <input type="date" name="date_of_birth" class="form-control form-control-sm" max="<?php echo date('Y-m-d'); ?>" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Email <span class="text text-warning">*</span></label> <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>National ID / NIN <span class="text text-warning">*</span></label> <input type="text" name="nin" class="form-control form-control-sm" placeholder="National ID" required /></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>Education Level <span class="text text-warning">*</span></label>
                    <select class="select2_demo_1 form-control form-control-sm" name="education_id" style="width: 100%" required />
                        <option selected disabled >Education Level...</option>
                        <?php foreach($education->result() as $edu): ?>
                        <option value="<?php echo $edu->education_id; ?>"><?php echo $edu->education_level; ?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label>I am from (Country) <span class="text text-warning">*</span></label>
                    <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                        <option selected disabled >Country...</option>
                        <?php foreach($countries->result() as $country): ?>
                        <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>

                <div class="col-lg-8">
                    <div class="form-group"><label> Select a Job from the list bellow <span class="text text-warning">*</span></label>
                    <select class="select2_demo_1 form-control form-control-sm" name="job_id" style="width: 100%" required='required' />
                        <option selected disabled>Job</option>
                        <?php foreach($jobs->result() as $job): ?>
                        <option value="<?php echo $job->job_id; ?>-<?php echo $job->our_country_id; ?>"><?php echo $job->job_title; ?> &nbsp | &nbsp <?php echo $job->our_country_name; ?> &nbsp  &nbsp <?php // echo $job->company_name; ?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group"><label> Passport Number <span class="text text-warning">*</span></label> <input type="text" name="passport_number" class="form-control form-control-sm" placeholder="Passport Number" required /></div>
                </div>

                <div class="col-lg-12">
                    <div class="form-group"><label>Address <span class="text text-warning">*</span></label> <textarea type="text" name="address" class="form-control form-control-sm" placeholder="Address" required ></textarea></div>
                </div>

                <div class="col-lg-12">
                    <div class="form-group"><label>Description <span class="text text-warning">*</span></label> <textarea type="text" name="description" class="form-control form-control-sm" placeholder="Description" required ></textarea></div>
                    <input type="hidden" name="from_public" value="1">
                </div> 
                
                <?php $val = ''; ?>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label class="mb-1">Please type what you see in the image into the box bellow : <img class="ml-5" src="<?php echo base_url();?>master_public/public/catch/<?php echo $get_catch['path']; ?>" width="110px" alt=""> </label>
                        <div class="position-relative icon-form-control">
                            <i class="feather-at-number position-absolute"></i>
                            <input type="hidden" name="catch" value="<?php echo $get_catch['name']; ?>">
                            <input type="text" placeholder="This input requires the value" name="answer" class="form-control" required>
                        </div>
                    </div>
                </div> 

                </div>



                    <div class="row">
                        <!-- <div class="col-lg-2">
                            <button class="butn secondary small"  data-bs-dismiss="modal" style="border-radius: 0px;"> Close </button>
                        </div> -->
                        <div class="col-lg-6">
                            <button class="butn secondary small" type="submit" style="border-radius: 0px;"> Enroll As Candidate </button>
                            <button class="butn secondary small"  data-bs-dismiss="modal" style="border-radius: 0px;"> Close </button>
                        </div>
                    </div>
                </div>
            </form>

    <script>
        let currentStep = 1;
        const totalSteps = 10;

        function showStep(step) {
            document.querySelectorAll('.step').forEach(function(el) {
                el.classList.remove('active');
            });
            document.getElementById('step' + step).classList.add('active');
        }

        function nextStep() {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }

        // Show the first step initially
        showStep(currentStep);
        // Wizard JS ends here


        var choose_employment_method = document.getElementById('choose_employment_method');
            choose_employment_method.onchange = function(){
                if(this.value === 'employed'){
                    document.getElementById('company_employed').style.display = "unset";
                    document.getElementById('self_employed').style.display = "none";
                }else if(this.value === 'own_business'){
                    document.getElementById('company_employed').style.display = "none";
                    document.getElementById('self_employed').style.display = "unset";
                }else{
                    document.getElementById('company_employed').style.display = "none";
                    document.getElementById('self_employed').style.display = "none";
                }
            }

        var apply_button = document.getElementById('apply_button');
            apply_button.onclick = function (){
                // alert('Button Clicked');
            }

    </script>
    <script>
        photoEnrollCandidate.onchange = evt => {
            const [file] = photoEnrollCandidate.files;
                if(file){
                    enrollCandidate.src = URL.createObjectURL(file);
                }
        }
    </script>

                </div>
            </div>
        </div>    
    </div>