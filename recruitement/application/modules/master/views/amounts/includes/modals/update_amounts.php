


    <div class="modal fade" id="updateAmountModal<?php echo $amount->payment_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Update Input Amount</h3>
                <form method="post" action="<?php echo base_url();?>master/amounts/update_amount/<?php echo $amount->payment_id; ?>" enctype="multipart/form-data">
                </div>
                <div class="modal-body">

                <input type="hidden" name="column_name" value="payment_id" id="">
                    <div class="row">
                        <div class="col-lg-12">
                            <label> Select Job <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="job_id" style="width: 100%" required />
                                <option selected value="<?php echo $amount->job_id; ?>-<?php echo $amount->our_country_id; ?>-<?php echo $amount->company_id; ?>"><?php echo $amount->job_title; ?> &nbsp | &nbsp <?php echo $amount->our_country_name; ?> &nbsp | &nbsp <?php echo $amount->company_name; ?></option>
                                <?php foreach($jobs->result() as $job): ?>
                                    <option value="<?php echo $job->job_id; ?>-<?php echo $job->our_country_id; ?>-<?php echo $job->company_id; ?>"><?php echo $job->job_title; ?> &nbsp | &nbsp <?php echo $job->our_country_name; ?> &nbsp | &nbsp <?php echo $job->company_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- <div class="col-lg-6">
                            <label> Select Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="our_country_id" style="width: 100%" required />
                                <option class="text text-success" selected value="<?php //echo $amount->our_country_id; ?>"><?php //echo $amount->our_country_name; ?></option>
                                <?php //foreach($our_countries->result() as $country): ?>
                                <option value="<?php //echo $country->our_country_id; ?>"><?php //echo $country->our_country_name; ?></option>
                                <?php //endforeach; ?>
                            </select>
                        </div> -->

                        <div class="col-lg-6">
                            <div class="form-group"><label> Input Amount <span class="text system_color_text">*</span></label> <input type="number" name="input_amount" value="<?php echo $amount->input; ?>" class="form-control form-control-sm" placeholder="Input Amount" required /></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label> Salary Range <span class="text system_color_text">*</span></label> <input type="number" name="salary_range" value="<?php echo $amount->salary_range; ?>" class="form-control form-control-sm" placeholder="Salary Range" required /></div>
                        </div>

                    </div>


                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Update Amount</button>
                    </div>
                </form>
            </div>
        </div>
    </div>