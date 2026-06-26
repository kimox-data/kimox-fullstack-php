


    <div class="modal fade" id="editModalCountry<?php echo $country->our_country_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Change Country</h3>
                <form method="post" action="<?php echo base_url();?>master/jobs/update/tbl_master_our_countries" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                
                    <div class="row">
                        <input type="hidden" name="hidden_id" value="<?php echo $country->our_country_id; ?>">
                        <div class="col-lg-6">
                            <div class="form-group"><label> Current Country <span class="text system_color_text">*</span></label> <input type="text" value="<?php echo $country->our_country_name; ?>" class="form-control form-control-sm" placeholder="Current Country" disabled /></div>
                        </div>

                        <div class="col-lg-6">
                            <label>Country <span class="text system_color_text">*</span></label>
                            <select class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required />
                                <option selected >Select Country</option>
                                <?php foreach($countries->result() as $country): ?>
                                <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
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