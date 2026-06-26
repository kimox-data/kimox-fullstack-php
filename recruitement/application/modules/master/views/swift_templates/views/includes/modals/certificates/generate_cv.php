


    <div class="modal fade" id="generateCVModalNew" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <form method="post" action="<?php echo base_url();?>master/certificates/generate_certificate" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-12">
                            <center>
                                <input type="file" name="userfile" id="generateCVm" style="display: none;">
                                <div class="col-lg-12 rounded">
                                    <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <img id="genarate_cv_blah"  style="border-radius: 10%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/recruites_img/avt.png" width="200px" onclick="$('#generateCVm').click()">
                                    </center>
                                
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                
                    <div class="row">

                            <div class="col-lg-12">
                                <h4 class="text text-center">Personal Info</h4>
                                <hr>
                            </div>
                            <!-- Personal Info Starts here -->
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Full Name <span class="text system_color_text">*</span></label> <input type="text" name="name" class="form-control form-control-sm" placeholder="Full Name" required /></div>
                                </div>
                                <input type="hidden" value="tbl_master_cv_generator_personal_info" name="info">
                                <div class="col-lg-12">
                                    <label>Gender <span class="text system_color_text">*</span></label>
                                    <select class="select2_demo_1 form-control form-control-sm" name="gender" style="width: 100%" required />
                                        <option selected disabled >Gender...</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Date of Birth <span class="text system_color_text">*</span></label> <input type="date" name="date_of_birth" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm" placeholder="Date of Birth" required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label> Nationality <span class="text system_color_text">*</span></label> <input type="text" name="nationality" class="form-control form-control-sm" placeholder="Nationality" required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label> Passport No <span class="text system_color_text">*</span></label> <input type="text" name="passport_number" class="form-control form-control-sm" placeholder="Passport No" required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Mobile Number <span class="text system_color_text">*</span></label> <input type="text" name="mobile" class="form-control form-control-sm" placeholder="Mobile Number" required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Email <span class="text system_color_text">*</span></label> <input type="email" name="email" class="form-control form-control-sm" placeholder="Email"  required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Career Objective <span class="text system_color_text">*</span></label> <textarea type="text" name="career_objective" class="form-control form-control-sm" placeholder="Career Objective" required ></textarea></div>
                                </div>
                                <br>
                            <!-- Personal Info ends here -->



                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Personal Skills</h4>
                            <hr>
                        </div>
                        <!-- Personal Skills starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="skill_1">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_skills" name="skills">
                                    <div class="form-group"><label>Skill Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_1_title" class="form-control form-control-sm" placeholder="Skill Title" required /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_1_description" class="form-control form-control-sm" placeholder="Skill Description" required ></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_1_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_2" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 2 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_2_title" class="form-control form-control-sm" placeholder="Skill 2 Title" /></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 2 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_2_description" class="form-control form-control-sm" placeholder="Skill 2 Description" ></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_2_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_3" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 3 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_3_title" class="form-control form-control-sm" placeholder="Skill 3 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 3 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_3_description" class="form-control form-control-sm" placeholder="Skill 3 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_3_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_4" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 4 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_4_title" class="form-control form-control-sm" placeholder="Skill 4 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 4 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_4_description" class="form-control form-control-sm" placeholder="Skill 4 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_4_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_5" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 5 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_5_title" class="form-control form-control-sm" placeholder="Skill 5 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 5 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_5_description" class="form-control form-control-sm" placeholder="Skill 5 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_5_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_6" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 6 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_6_title" class="form-control form-control-sm" placeholder="Skill 6 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 6 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_6_description" class="form-control form-control-sm" placeholder="Skill 6 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="skill_6_add" type="button">+</button>
                                </div>
                            </div>
                            <div class="row" id="skill_7" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 7 Title <span class="text system_color_text">*</span></label> <input type="text" name="skill_7_title" class="form-control form-control-sm" placeholder="Skill 7 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Skill 7 Description <span class="text system_color_text">*</span></label> <textarea type="text" name="skill_7_description" class="form-control form-control-sm" placeholder="Skill 7 Description"></textarea></div>
                                </div>
                            </div>
                        </div>
                        <!-- Personal Skills ends here -->



                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Personal Experience</h4>
                            <hr>
                        </div>
                        <!-- Personal Experience starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="experience_1">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_experience" name="experience">
                                    <div class="form-group"><label>Experience Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_1_title" class="form-control form-control-sm" placeholder="Experience Title" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_1_date_from" class="form-control form-control-sm" placeholder="Experience Date From" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_1_date_to" class="form-control form-control-sm" placeholder="Experience Date To" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience Description <span class="text system_color_text">*</span></label> <textarea name="experience_1_description" class="form-control form-control-sm" placeholder="Experience Description" required ></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_1_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_2" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 2 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_2_title" class="form-control form-control-sm" placeholder="Experience 2 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 2 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_2_date_from" class="form-control form-control-sm" placeholder="Experience 2 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 2 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_2_date_to" class="form-control form-control-sm" placeholder="Experience 2 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 2 Description <span class="text system_color_text">*</span></label> <textarea name="experience_2_description" class="form-control form-control-sm" placeholder="Experience 2 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_2_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_3" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 3 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_3_title" class="form-control form-control-sm" placeholder="Experience 3 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 3 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_3_date_from" class="form-control form-control-sm" placeholder="Experience 3 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 3 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_3_date_to" class="form-control form-control-sm" placeholder="Experience 3 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 3 Description <span class="text system_color_text">*</span></label> <textarea name="experience_3_description" class="form-control form-control-sm" placeholder="Experience 3 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_3_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_4" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 4 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_4_title" class="form-control form-control-sm" placeholder="Experience 4 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 4 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_4_date_from" class="form-control form-control-sm" placeholder="Experience 4 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 4 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_4_date_to" class="form-control form-control-sm" placeholder="Experience 4 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 4 Description <span class="text system_color_text">*</span></label> <textarea name="experience_4_description" class="form-control form-control-sm" placeholder="Experience 4 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_4_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_5" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 5 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_5_title" class="form-control form-control-sm" placeholder="Experience 5 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 5 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_5_date_from" class="form-control form-control-sm" placeholder="Experience 5 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 5 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_5_date_to" class="form-control form-control-sm" placeholder="Experience 5 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 5 Description <span class="text system_color_text">*</span></label> <textarea name="experience_5_description" class="form-control form-control-sm" placeholder="Experience 5 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_5_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_6" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 6 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_6_title" class="form-control form-control-sm" placeholder="Experience 6 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 6 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_6_date_from" class="form-control form-control-sm" placeholder="Experience 6 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 6 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_6_date_to" class="form-control form-control-sm" placeholder="Experience 6 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 6 Description <span class="text system_color_text">*</span></label> <textarea name="experience_6_description" class="form-control form-control-sm" placeholder="Experience 6 Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="experience_6_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="experience_7" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 7 Title <span class="text system_color_text">*</span></label> <input type="text" name="experience_7_title" class="form-control form-control-sm" placeholder="Experience 7 Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 7 Date From <span class="text system_color_text">*</span></label> <input type="date" name="experience_7_date_from" class="form-control form-control-sm" placeholder="Experience 7 Date From"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 7 Date To <span class="text system_color_text">*</span></label> <input type="date" name="experience_7_date_to" class="form-control form-control-sm" placeholder="Experience 7 Date To"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Experience 7 Description <span class="text system_color_text">*</span></label> <textarea name="experience_7_description" class="form-control form-control-sm" placeholder="Experience 7 Description"></textarea></div>
                                </div>
                            </div>
                        </div>
                        <!-- Personal Experience ends here -->



                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Education</h4>
                            <hr>
                        </div>
                        <!-- Education starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="primary_school">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_education" name="education">
                                    <div class="form-group"><label>Primary School Name <span class="text system_color_text">*</span></label> <input type="text" name="primary_school_name" class="form-control form-control-sm" placeholder="Primary School Name" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Date From <span class="text system_color_text">*</span></label> <input type="date" name="primary_date_from" class="form-control form-control-sm" placeholder="Date From" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Date To <span class="text system_color_text">*</span></label> <input type="date" name="primary_date_to" class="form-control form-control-sm" placeholder="Date To" required/></div>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="secondary_school">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Secondary School Name <span class="text system_color_text">*</span></label> <input type="text" name="secondary_school_name" class="form-control form-control-sm" placeholder="Secondary School Name" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Date From <span class="text system_color_text">*</span></label> <input type="date" name="secondary_date_from" class="form-control form-control-sm" placeholder="Date From" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Date To <span class="text system_color_text">*</span></label> <input type="date" name="secondary_date_to" class="form-control form-control-sm" placeholder="Date To" required/></div>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="certification">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Certification Title <span class="text system_color_text">*</span></label> <input type="text" name="certification_title" class="form-control form-control-sm" placeholder="Certification Title" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Certification Date <span class="text system_color_text">*</span></label> <input type="date" name="certification_date" class="form-control form-control-sm" placeholder="Date To" required/></div>
                                </div>
                            </div>
                        </div>
                        <!-- Education ends here -->



                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Languages</h4>
                            <hr>
                        </div>
                        <!-- Languages starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="languages">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_languages" name="languages">
                                    <div class="form-group"><label>First Language <span class="text system_color_text">*</span></label> <input type="text" name="first_language" class="form-control form-control-sm" placeholder="First Language" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Second Language <span class="text system_color_text">*</span></label> <input type="text" name="second_language" class="form-control form-control-sm" placeholder="Second Language"/></div>
                                </div>
                                <br>
                            </div>
                        </div>
                        <!-- Languages ends here -->



                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Duties and Responsibilities</h4>
                            <hr>
                        </div>
                        <!-- Responsibilities starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="responsibility_1">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_responsibility" name="responsibility">
                                    <div class="form-group"><label>Responsibility Title<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_1" class="form-control form-control-sm" placeholder="Responsibility Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_1" class="form-control form-control-sm" placeholder="Responsibility Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_1" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_2" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 2<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_2" class="form-control form-control-sm" placeholder="Responsibility Title 2"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 2<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_2" class="form-control form-control-sm" placeholder="Responsibility Description 2"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_2" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_3" style="display: none">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 3<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_3" class="form-control form-control-sm" placeholder="Responsibility Title 3"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 3<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_3" class="form-control form-control-sm" placeholder="Responsibility Description 3"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_3" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_4" style="display: none">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 4<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_4" class="form-control form-control-sm" placeholder="Responsibility Title 4"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 4<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_4" class="form-control form-control-sm" placeholder="Responsibility Description 4"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_4" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_5" style="display: none">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 5<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_5" class="form-control form-control-sm" placeholder="Responsibility Title 5"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 5<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_5" class="form-control form-control-sm" placeholder="Responsibility Description 5"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_5" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_6" style="display: none">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 6<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_6" class="form-control form-control-sm" placeholder="Responsibility Title 6"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 6<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_6" class="form-control form-control-sm" placeholder="Responsibility Description 6"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="responsibility_add_6" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="responsibility_7" style="display: none">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Title 7<span class="text system_color_text">*</span></label> <input type="text" name="responsibility_title_7" class="form-control form-control-sm" placeholder="Responsibility Title 7"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Responsibility Description 7<span class="text system_color_text">*</span></label> <textarea name="responsibility_description_7" class="form-control form-control-sm" placeholder="Responsibility Description 7"></textarea></div>
                                </div>
                                <br>
                            </div>
                        </div>
                        <!-- Responsibilities ends here -->




                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Projects</h4>
                            <hr>
                        </div>
                        <!-- Projects starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="project_1">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_projects" name="project">
                                    <div class="form-group"><label>Project Title<span class="text system_color_text">*</span></label> <input type="text" name="project_title_1" class="form-control form-control-sm" placeholder="Project Title"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description<span class="text system_color_text">*</span></label> <textarea name="project_description_1" class="form-control form-control-sm" placeholder="Project Description"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_1" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_2" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 2<span class="text system_color_text">*</span></label> <input type="text" name="project_title_2" class="form-control form-control-sm" placeholder="Project Title 2"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 2<span class="text system_color_text">*</span></label> <textarea name="project_description_2" class="form-control form-control-sm" placeholder="Project Description 2"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_2" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_3" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 3<span class="text system_color_text">*</span></label> <input type="text" name="project_title_3" class="form-control form-control-sm" placeholder="Project Title 3"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 3<span class="text system_color_text">*</span></label> <textarea name="project_description_3" class="form-control form-control-sm" placeholder="Project Description 3"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_3" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_4" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 4<span class="text system_color_text">*</span></label> <input type="text" name="project_title_4" class="form-control form-control-sm" placeholder="Project Title 4"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 4<span class="text system_color_text">*</span></label> <textarea name="project_description_4" class="form-control form-control-sm" placeholder="Project Description 4"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_4" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_5" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 5<span class="text system_color_text">*</span></label> <input type="text" name="project_title_5" class="form-control form-control-sm" placeholder="Project Title 5"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 5<span class="text system_color_text">*</span></label> <textarea name="project_description_5" class="form-control form-control-sm" placeholder="Project Description 5"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_5" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_6" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 6<span class="text system_color_text">*</span></label> <input type="text" name="project_title_6" class="form-control form-control-sm" placeholder="Project Title 6"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 6<span class="text system_color_text">*</span></label> <textarea name="project_description_6" class="form-control form-control-sm" placeholder="Project Description 6"></textarea></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="project_add_6" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="project_7" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Title 7<span class="text system_color_text">*</span></label> <input type="text" name="project_title_7" class="form-control form-control-sm" placeholder="Project Title 7"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Project Description 7<span class="text system_color_text">*</span></label> <textarea name="project_description_7" class="form-control form-control-sm" placeholder="Project Description 7"></textarea></div>
                                </div>
                                <br>
                            </div>
                        </div>
                        <!-- Projects ends here -->




                        <div class="col-lg-12">
                            <hr>
                            <h4 class="text text-center">Reference</h4>
                            <hr>
                        </div>
                        <!-- Reference starts here -->
                        <div class="col-lg-12">
                            <div class="row" id="reference_1">
                                <div class="col-lg-12">
                                    <input type="hidden" value="tbl_master_cv_generator_reference" name="reference">
                                    <div class="form-group"><label>Reference Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_1_company" class="form-control form-control-sm" placeholder="Reference Company name" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_1_admin" class="form-control form-control-sm" placeholder="Reference Admin Name" required/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_1_contacts" class="form-control form-control-sm" placeholder="Phone or Email" required/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_1_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_2" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 2 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_2_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 2 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_2_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 2 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_2_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_2_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_3" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 3 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_3_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 3 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_3_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 3 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_3_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_3_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_4" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 4 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_4_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 4 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_4_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 4 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_4_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_4_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_5" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 5 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_5_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 5 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_5_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 5 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_5_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_5_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_6" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 6 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_6_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 6 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_6_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 6 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_6_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <div class="col-lg-1">
                                    <button class="btn system_color_button_outline" id="reference_6_add" type="button">+</button>
                                </div>
                                <br>
                            </div>
                            <div class="row" id="reference_7" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 7 Company Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_7_company" class="form-control form-control-sm" placeholder="Reference Company name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 7 Admin Name <span class="text system_color_text">*</span></label> <input type="text" name="reference_7_admin" class="form-control form-control-sm" placeholder="Reference Admin Name"/></div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group"><label>Reference 7 Contact <span class="text system_color_text">*</span></label> <input type="text" name="reference_7_contacts" class="form-control form-control-sm" placeholder="Phone or Email"/></div>
                                </div>
                                <br>
                            </div>
                        </div>
                        <!-- Reference ends here -->


                    </div>

                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Generate CV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        generateCVm.onchange = evt => {
            const [file] = generateCVm.files;
                if(file){
                    genarate_cv_blah.src = URL.createObjectURL(file);
                }
        }
    </script>

<script src="<?php echo base_url(); ?>master_assets/assets/custom/js/cv_generator.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/custom/js/cv_generator_pro.js"></script>

