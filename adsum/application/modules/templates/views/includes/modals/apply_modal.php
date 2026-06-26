    <!-- Scrollable modal -->
    <div class="modal fade" id="applyLoan" tabindex="-1" aria-labelledby="scrollableLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-body" style="background: url('<?php echo base_url();?>assets/img/modals/bg/apply-bg1.png');">
                    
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

    <div class="step" id="step1">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Borrower Details
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <!-- <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button> -->
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                            <form id="borrower_details" action="<?php echo base_url();?>loans/submit_loan_application" method="post" enctype="multipart/form-data">
                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                                <!-- <label>Image <span class="quform-required">*</span></label> -->
                                                <div class="quform-input">
                                                    <input class="form-control" type="file" name="userfile" style="display: none;"/>
                                                    <input class="form-control" type="hidden" name="table_name" value="tbl_applicant"/>
                                                    <input class="form-control" type="hidden" name="table_check" value="applicant"/>
                                                </div>
                                            <!-- </div>
                                        </div> -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Select Country <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <select name="select_borrower_country" class="form-control" id="select_borrower_country" required="required">
                                                        <?php foreach($countries as $country): ?>
                                                        <option value="<?php echo strtolower($country->country_name); ?>"><?php echo strtoupper($country->country_name); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Surname <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_surname" placeholder="Surname" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Names <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_names" placeholder="Names" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label id="borrower_id_picker_label"> </label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_id_number" id="borrower_id_picker_input" placeholder="" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control h-auto" name="borrower_address" rows="3" placeholder="Address" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>House / RL No <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_house_number" placeholder="House / RL No" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Estate <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_estate" placeholder="Estate" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Area <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_area" placeholder="Area" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Road/Street <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_street" placeholder="Road / Street" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Town <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_town" placeholder="Town" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Age <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_age" placeholder="Age" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Marital Status <span class="quform-required">*</span></label>
                                                <select name="borrower_marital_status" class="form-control" id="" required>
                                                    <option>Single</option>
                                                    <option>Married</option>
                                                    <option>Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Postal Address</h5>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>P.O Box <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_pobox" placeholder="P.O Box" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Code <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_postal_code" placeholder="Code" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Town <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_postal_town" placeholder="Town" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Phone No. 1 <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_phone_number_1" placeholder="Phone No. 1" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Phone No. 2 <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="borrower_phone_number_2" placeholder="Phone No. 2" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Email Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="email" name="borrower_email_address" placeholder="Email Address" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Loan Amount <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="loan_amount" placeholder="Loan Amount" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="step" id="step2">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Education Details
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Disbursement Fees <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="disbursment_fees" placeholder="Disbursement Fees" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Processing Fee <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="processing_fee" placeholder="Processing Fee" required/>
                                                </div>
                                            </div>
                                        </div> -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Chattels <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="chattels" placeholder="Chattels" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Tracking Installation <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="number" class="form-control h-auto" name="tracking_installation" rows="3" placeholder="Tracking Installation" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Legal Fees <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="legal_fees" placeholder="Legal Fees" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="step" id="step3">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Collateral Details - Vehicle LOG
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                                <div class="col-md-12">
                                    <div class="quform-element form-group">
                                        <label> <h5>Do you have a Vehicle?</h5></label>
                                        <select class="form-control" name="have_car" id="have_car">
                                            <option value="">Select an option</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="do_you_have_car" style="display: none;">
                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Registered Owner <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="registered_owner" id="registered_owner" placeholder="Registered Owner"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Other Names <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="other_names" id="other_names" placeholder="Other Names"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Vehicle Make <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="vehicle_make" placeholder="Vehicle Make"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Reg. Number <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="reg_number" rows="3" placeholder="Reg. Number">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Body Type <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="body_type" id="body_type" rows="3" placeholder="Body Type">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Colour <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="color" id="color" rows="3" placeholder="Colour">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Engine No <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="engine_number" id="engine_number" rows="3" placeholder="Engine No">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Chassis No <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="chassis_number" rows="3" placeholder="Chassis No">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Policy No <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="policy_number" rows="3" placeholder="Policy No">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="quform-element form-group">
                                                <label> Insurer <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="insurer" placeholder="Insurer"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Value Ush <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="number" class="form-control h-auto" name="value" id="car_value" rows="3" placeholder="Value Ush">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Valued By <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="valued_by" rows="3" placeholder="Valued By">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label> Tracked By <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="tracked_by" rows="3" placeholder="Tracked By">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>
                                </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="step" id="step4">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Referees
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <!-- Begin Text input element -->
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (1) Names <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_1" placeholder="Referee (1) Names" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (1) Mobile <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_mobile_1" placeholder="Referee (1) Mobile" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (1) House Phone <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_house_phone_1" placeholder="Referee (1) House Phone"/>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (2) Names <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_2" placeholder="Referee (2) Names" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (2) Mobile <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_mobile_2" placeholder="Referee (2) Mobile" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Referee (2) House Phone <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="ref_house_phone_2" placeholder="Referee (2) House Phone"/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="step" id="step5">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Next Of Kin details
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Select Country <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <select name="select_kin_country" class="form-control" id="select_kin_country" required="required">
                                                        <?php foreach($countries as $country): ?>
                                                        <option value="<?php echo strtolower($country->country_name); ?>"><?php echo strtoupper($country->country_name); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Surname <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_surname" placeholder="Surname" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Names <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_names" placeholder="Names" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label id="kin_id_picker_label"></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_id_number" id="kin_id_picker_input" placeholder="" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control h-auto" name="kin_address" rows="3" placeholder="Address" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>House / RL No <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_house_number" placeholder="House / RL No" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Estate <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_estate" placeholder="Estate" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Area <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_area" placeholder="Area" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Road/Street <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_street" placeholder="Road / Street" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Town <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_town" placeholder="Town" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Age <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_age" placeholder="Age" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Marital Status <span class="quform-required">*</span></label>
                                                <select name="kin_marital_status" class="form-control" id="" required>
                                                    <option>Single</option>
                                                    <option>Married</option>
                                                    <option>Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Postal Address</h5>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>P.O Box <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_pobox" placeholder="P.O Box" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Code <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_postal_code" placeholder="Code" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Town <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_postal_town" placeholder="Town" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Phone No. 1 <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_phone_number_1" placeholder="Phone No. 1" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Phone No. 2 <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="kin_phone_number_2" placeholder="Phone No. 2" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Email Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="email" name="kin_email_address" placeholder="Email Address" required/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="step" id="step6">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                            <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0"> Employment details
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button>
                                </div>
                            </div>

                                <div class="col-md-12">
                                    <div class="quform-element form-group">
                                        <label> Select employment option <span class="quform-required">*</span></label>
                                        <select class="form-control" name="choose_employment_type" id="choose_employment_method">
                                            <option value="none">None</option>
                                            <option value="employed">Employed</option>
                                            <option value="own_business">Self Employed</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="employer_details" style="display: none;">
                                <div class="quform-elements">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Working Under Company</h5>
                                            </div>
                                        </div>

                                        <!-- Begin Text input element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Employer <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="employer" placeholder="Employer"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>P.O Box <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="employer_pobox" placeholder="P.0 Box"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Code <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="employer_code" placeholder="Code"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Town <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input type="text" class="form-control h-auto" name="employer_town" placeholder="Town">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Tell <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="employer_tell" placeholder="Tell"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Fax <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="employer_fax" placeholder="Fax"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Date Employed <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="date_employed" placeholder="Date Employed"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Current Position <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="current_position" placeholder="Current Position"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Physical Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control" type="text" name="employer_physical_address" col="3" placeholder="Physical Address"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Total Income Details</h5>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Net Salary <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="net_salary" placeholder="Net Salary"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Other Income <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="other_income" placeholder="Other Income"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Total Income <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="total_income" placeholder="Other Income"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Total Monthly Expenses <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="employer_total_monthly_expenses" placeholder="Total Monthly Expenses"/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>
                            </div>


                            <div id="self_employed" style="display: none;">
                                <div class="quform-elements">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Self Employed / Business Owner Applicant</h5>
                                            </div>
                                        </div>

                                        <!-- Begin Text input element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Business Name <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="business_name" placeholder="Business Name"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Physical Business Address <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control" name="physical_business_address" placeholder="Physical Business Address"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Products / Services <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="products" placeholder="Products / Services"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Monthly Income <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control h-auto" type="number" name="self_monthly_income" placeholder="Monthly Income">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Monthly Rent <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="self_monthly_rent" placeholder="Monthly Rent"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="quform-element form-group">
                                                <label>Monthly Expenses <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="self_monthly_expenses" placeholder="Monthly Expenses"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Number of years in Operation <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="number_of_years_in_operation" placeholder="Number of years in Operation"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Number Of Employees (Management) <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="number_of_employees" placeholder="Number Of Employees (Management)"/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                    </div>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </section>
    </div>




    <div class="step" id="step7">
        <!-- FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <div class="position-relative elements-block">

                            <div class="inner-title">
                                <div class="main-title title-left mb-0">Other Loan Facilities
                                    <span class="line-left"></span>
                                </div>
                                <div class="content float-rirght">
                                    <button class="butn small" onclick="prevStep()" style="border-radius: 0px;">Previous</button>
                                    <!-- <button class="butn small" onclick="nextStep()" style="border-radius: 0px;">Next</button> -->
                                </div>
                            </div>

                                <div class="col-md-12">
                                    <div class="quform-element form-group">
                                        <label> Have you ever had a Loan before <span class="quform-required">*</span></label>
                                        <select class="form-control" id="other-loans-decider" name="select_facility">
                                            <option value="no">Select</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="quform-element form-group">
                                        <label>CRB Number<span class="quform-required">* This filed can not be empty !</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" type="text" name="crb_number" placeholder="CRB Number" required="required"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="quform-elements" id="other-loans" style="display: none;">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Lender <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="text" name="lender" placeholder="Lender"/>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Amount <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="amount" placeholder="Amount"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>Current Status of Loan <span class="quform-required">*</span></label>
                                                <select name="current_status_of_loan" class="form-control">
                                                    <option value="Paid Off">Paid Off</option>
                                                    <option value="In Progress">In Progress</option>
                                                    <option value="Defaulted">Defaulted</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- End Text input element -->

                                    </div>
                                </div>

                                <div class="quform-elements">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>Purpose Of The Loan (Please check a switch bellow) </h5>
                                            </div>
                                        </div>

                                        <!-- Begin Text input element -->
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Business">
                                                    <label class="form-check-label">Business</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="School Fees">
                                                    <label class="form-check-label">School Fees</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Medical">
                                                    <label class="form-check-label">Medical</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Holiday">
                                                    <label class="form-check-label">Holiday</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Furniture">
                                                    <label class="form-check-label">Furniture</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Property Purchase">
                                                    <label class="form-check-label">Property Purchase</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="purpose[]" value="Other Loan Repayment">
                                                    <label class="form-check-label">Other Loan Repayment</label>
                                                </div>
                                            </div>
                                        </div>


                                        <!-- End Text input element -->

                                    </div>
                                </div>


                                <div class="quform-elements">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <h5>How did you get to know about Adsum Capital (Please check a switch bellow) </h5>
                                            </div>
                                        </div>


                                        <!-- Begin Text input element -->
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Newspaper">
                                                    <label class="form-check-label">Newspaper</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="newspaper_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Internet">
                                                    <label class="form-check-label">Internet</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="internet_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Fliers">
                                                    <label class="form-check-label">Fliers</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="fliers_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Loan Agent">
                                                    <label class="form-check-label">Loan Agent</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="loan_agent_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-3">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Personnel Referral">
                                                    <label class="form-check-label">Personnel Referral</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="personnel_referral_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="SMS">
                                                    <label class="form-check-label">SMS</label>
                                                </div>
                                            </div>
                                            <!-- <div class="quform-element form-group">
                                                <label>Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="sms_date" placeholder="Date"/>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-2">
                                            <div class="quform-element form-group">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="how_did_you_know_us[]" value="Other">
                                                    <label class="form-check-label">Other</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label>When did you get to know about Us? <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="date" name="which_date" placeholder="Date"/>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label>Please complete the math challenge to verify you are human: <span class="quform-required">* 3 + 3 + 3 ?</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" type="number" name="verify" placeholder="Verify you are human" required="required"/>
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <!-- End Text input element -->

                                    </div>
                                </div>
                            </form>

                            <div class="row">
                                <div class="col-lg-12">
                                    <button class="butn secondary small" id="" style="border-radius: 0px;"> Apply Now</button>
                                    <button class="butn secondary small"  data-bs-dismiss="modal" style="border-radius: 0px;"> Close </button>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <!-- <a href="<?php echo base_url();?>loans/drop_data" class="butn secondary small"> X </a> -->
        </div>
    </div>
</div>


                </div>
            </div>
        </div>    
    </div>






    <script>
        var submitAll = document.getElementById('submitAll');
        var borrower_details = document.querySelector('#borrower_details');
        submitAll.addEventListener('click', function(){
            borrower_details.submit();
        });
    </script>

    <script>
    var other_loans_decider = document.getElementById('other-loans-decider');
    var other_loans = document.getElementById('other-loans');

    other_loans_decider.onchange = function(){
        if(this.value === 'no'){
            other_loans.style.display = 'none';
        }else if(this.value === 'yes'){
            other_loans.style.display = 'unset';
        }else{
            other_loans.style.display = 'none';
        }
    }

    var have_car = document.getElementById('have_car');
    var do_you_have_car = document.getElementById('do_you_have_car');
    var registered_owner = document.getElementById('registered_owner');
    var other_names = document.getElementById('other_names');
    var body_type = document.getElementById('body_type');
    var color = document.getElementById('color');
    var engine_number = document.getElementById('engine_number');
    var car_value = document.getElementById('car_value');

    have_car.addEventListener('change', function() {
        if (this.value === 'yes') {
            do_you_have_car.style.display = "unset";
            registered_owner.setAttribute('required', 'required');
            other_names.setAttribute('required', 'required');
            body_type.setAttribute('required', 'required');
            color.setAttribute('required', 'required');
            engine_number.setAttribute('required', 'required');
            car_value.setAttribute('required', 'required');
        } else {
            do_you_have_car.style.display = "none";
        }
    });

    var select_borrower_country = document.getElementById('select_borrower_country');
    var borrower_id_picker_label = document.getElementById('borrower_id_picker_label');
    var borrower_id_picker_input = document.getElementById('borrower_id_picker_input');

        select_borrower_country.addEventListener('change', function(){
            var data = this.value;
            if(data === 'uganda'){
                borrower_id_picker_label.innerHTML = "National ID Number <span class='quform-required'>*</span>";
                borrower_id_picker_input.setAttribute('placeholder', 'National ID Number');
            }else{
                borrower_id_picker_label.innerHTML = "Passport Number <span class='quform-required'>*</span>";
                borrower_id_picker_input.setAttribute('placeholder', 'Passport Number');
            }
        });

    var select_kin_country = document.getElementById('select_kin_country');
    var kin_id_picker_label = document.getElementById('kin_id_picker_label');
    var kin_id_picker_input = document.getElementById('kin_id_picker_input');

        select_kin_country.addEventListener('change', function(){
            var data = this.value;
            if(data === 'uganda'){
                kin_id_picker_label.innerHTML = "National ID Number <span class='quform-required'>*</span>";
                kin_id_picker_input.setAttribute('placeholder', 'National ID Number');
            }else{
                kin_id_picker_label.innerHTML = "Passport Number <span class='quform-required'>*</span>";
                kin_id_picker_input.setAttribute('placeholder', 'Passport Number');
            }
        });
</script>