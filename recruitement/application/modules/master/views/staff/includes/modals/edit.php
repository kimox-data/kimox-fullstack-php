


    <div class="modal fade" id="editModalStaff<?php echo $staff->stf_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <form method="post" action="<?php echo base_url();?>master/staff/update/<?php echo $staff->image; ?>" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <center>
                                <input type="file" name="userfile" id="editStaffPhotoChange<?php echo $staff->stf_id; ?>" style="display: none;">
                                <div class="col-lg-4 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="editStaffPhotoBlah"  style="border-radius: 10%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $staff->image; ?>" width="200px" onclick="$('#editStaffPhotoChange<?php echo $staff->stf_id; ?>').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">

                        <div class="col-lg-4">
                            <input type="hidden" name="hidden_id" value="<?php echo $staff->stf_id; ?>">
                            <div class="form-group"><label>First Name <span class="text system_color_text">*</span></label> <input type="text" name="first_name" value="<?php echo $staff->first_name; ?>" class="form-control form-control-sm" placeholder="First Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Last Name <span class="text system_color_text">*</span></label> <input type="text" name="last_name" value="<?php echo $staff->last_name; ?>" class="form-control form-control-sm" placeholder="Last Name" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Phone Number <span class="text system_color_text">*</span></label> <input type="text" name="phone" value="<?php echo $staff->phone; ?>" class="form-control form-control-sm" placeholder="Phone Number" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label>Gender <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="gender" style="width: 100%" required="required" >
                                <option class="text system_color_text" selected value="<?php echo $staff->gender; ?>" ><?php echo $staff->gender; ?></option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Date of Birth <span class="text system_color_text">*</span></label> <input type="date" name="date_of_birth" value="<?php echo $staff->date_of_birth; ?>" class="form-control form-control-sm" max="<?php echo date('Y-m-d'); ?>" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Email <span class="text system_color_text">*</span></label> <input type="email" name="email" value="<?php echo $staff->email; ?>" class="form-control form-control-sm" placeholder="Email" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>National ID / NIN <span class="text system_color_text">*</span></label> <input type="text" name="nin" value="<?php echo $staff->nin; ?>" class="form-control form-control-sm" placeholder="National ID" required /></div>
                        </div>

                        <div class="col-lg-4">
                            <label>Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                                <option class="text system_color_text" selected value="<?php echo $staff->country_id; ?>"><?php echo $staff->country_name; ?></option>
                                <?php foreach($countries->result() as $country): ?>
                                <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group"><label>Staff ID <span class="text system_color_text">*</span></label> <input type="text" name="staff_id" value="<?php echo $staff->staff_id; ?>" class="form-control form-control-sm" placeholder="Staff_id" required /></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Address <span class="text system_color_text">*</span></label> <textarea type="text" name="address" class="form-control form-control-sm" placeholder="Address" required ><?php echo $staff->address; ?></textarea></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Description <span class="text system_color_text">*</span></label> <textarea type="text" name="description" class="form-control form-control-sm" placeholder="Description" required ><?php echo $staff->description; ?></textarea></div>
                        </div> 

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>