


    <div class="modal fade" id="payAmountModal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Make Payment</h3>
                <form method="post" action="<?php echo base_url();?>master/amounts/pay" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                
                    <div class="row">
                        <div class="col-lg-6">
                            <label> Recruites <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="rec_id" style="width: 100%" required />
                                <option selected disabled>Select Recruite</option>
                                <?php foreach($wide_recruites->result() as $rec): ?>
                                <option value="<?php echo $rec->rec_id; ?>"><?php echo $rec->first_name." ".$rec->last_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label> Job <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="job_id" style="width: 100%" required />
                                <option selected disabled>Select Job</option>
                                <?php foreach($jobs->result() as $job): ?>
                                <option value="<?php echo $job->job_id; ?>-<?php echo $job->our_country_id; ?>"><?php echo $job->job_title; ?> &nbsp | &nbsp <?php echo $job->our_country_name; ?> &nbsp | &nbsp <?php echo $job->company_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label> Paid Amount <span class="text system_color_text">*</span></label> <input type="number" name="paid_amount" class="form-control form-control-sm" placeholder="Paid Amount" required /></div>
                        </div>

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Pay Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
