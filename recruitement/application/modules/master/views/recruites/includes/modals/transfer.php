
    <div class="modal fade" id="transferM<?php echo $recruite['rec_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h4 class="m-t-xs m-b-none"> Transfer: " <span class="text system_color_text"><?php echo $recruite['first_name']." ".$recruite['last_name'];?></span> " </h4>
                <form method="post" action="<?php echo base_url();?>master/transfers/transfer_recruite/<?php echo $recruite['rec_id']; ?>" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                
                    <div class="row">

                        <div class="col-lg-12">
                            <input type="hidden" name="passport_number" value="<?php echo $recruite['passport_number']; ?>">
                            <input type="hidden" name="company_name" value="<?php echo $recruite['company_name']; ?>">
                            <input type="hidden" name="company_id" value="<?php echo $recruite['company_id']; ?>">
                            <input type="hidden" name="country_name" value="<?php echo $recruite['our_country_name']; ?>">

                            <input type="hidden" name="total_input" value="<?php echo $recruite['input']; ?>">
                            <input type="hidden" name="paid_amount" value="<?php echo $paid_amount['paid_amount']; ?>">
                            <input type="hidden" name="balance" value="<?php echo $recruite['input']-$paid_amount['paid_amount'];?>">
                            <div class="form-group"><label> Enter Some Reason Bellow<span class="text system_color_text"> * </span></label> <textarea type="text" name="transfer_reason" class="form-control form-control-sm" placeholder="Transfer Reason" required ></textarea></div>
                        </div>

                        <div class="col-lg-12">
                            <h4 class="page-header text-center"> Please confirm a ' <span class="text-success">Transfer</span> ' by providing Host details <br><small class="text-center text-success">This helps you knowing the Employer and the location where your Candidate is going to work ! </small></h4>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> <small> Host Name<span class="text system_color_text"> * </span></small></label> <input type="text" name="host_name" class="form-control form-control-sm" placeholder="Host Name" required ></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label> <small> Phone Number<span class="text system_color_text"> * </span></small></label> <input type="text" name="host_phone_number" class="form-control form-control-sm" placeholder="Phone Number" required ></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label> <small> Phone Number (2)<span class="text system_color_text"> * </span></small></label> <input type="text" name="host_phone_number_2" class="form-control form-control-sm" placeholder="Phone Number (2)" required ></div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group"><label> <small> Email <span class="text system_color_text"> * </span></small></label> <input type="email" name="host_email" class="form-control form-control-sm" placeholder="Email" required ></div>
                        </div>
                        <!-- <div class="col-lg-6">
                            <div class="form-group"><label> <small> Email (2) <span class="text system_color_text"> * </span></small></label> <input type="email" name="host_email_2" class="form-control form-control-sm" placeholder="Email (2)" required ></div>
                        </div> -->
                        <div class="col-lg-12">
                            <div class="form-group"><label> <small> Physical Address<span class="text system_color_text"> * </span></small></label> <textarea type="text" name="host_physical_address" class="form-control form-control-sm" placeholder="Physical Address" required ></textarea></div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group"><label> <small> Host Description<span class="text system_color_text"> * </span></small></label> <textarea type="text" name="host_description" class="form-control form-control-sm" placeholder="Host Description" required ></textarea></div>
                            <input type="hidden" name="company_id" value="<?php echo $recruite['company_id']; ?>">
                            <input type="hidden" name="job_id" value="<?php echo $recruite['job_id']; ?>">
                        </div>
                        <div class="col-lg-12">
                            <label> Please Confirm Job and Company <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="company_if" style="width: 100%" required>
                                <option selected value="<?php echo $recruite['company_id']; ?>"><?php echo $recruite['job_title'];?> ⇒ <?php echo $recruite['company_name']; ?> ⇒ <?php echo $recruite['our_country_name']; ?></option>
                            </select>
                        </div>


                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Confirm recruite transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>