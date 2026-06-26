


    <div class="modal fade" id="addModalCountry" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h3>Add Country</h3>
                <form method="post" action="<?php echo base_url();?>master/jobs/add/tbl_master_our_countries" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <center>
                        <p><small class="text system_color_text">Action will add a selected country to your country list, Continue?</small></p>
                    </center>
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" name="hidden_country" value="count">
                            <label> Please add from the list <span class="text system_color_text">*</span></label>
                            <select id="country_select" class="select2_demo_1 form-control form-control-sm" name="country_id" style="width: 100%" required>
                                <option selected disabled >Country...</option>
                                <?php foreach($countries->result() as $country): ?>
                                <option value="<?php echo $country->country_id; ?>"><?php echo $country->country_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Add Country</button>
                    </div>
                </form>
            </div>
        </div>
    </div>