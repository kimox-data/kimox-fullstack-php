


    <div class="modal fade" id="deleteModalCountry<?php echo $country->our_country_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                <?php echo $country->our_country_name; ?>
                </h5>
                <form method="post" action="<?php echo base_url();?>master/jobs/delete" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <p>
                        <small class="text system_color_text">
                            Action will delete this Country from your list parmanently, 
                            <strong class="text text-danger">
                                Note: All data associated with this Country such as "Paid amounts, Input, Jobs, Companies, and Recruites" will be lost 
                                you're advised to check before pressing the 'Delete' button...
                            </strong> Are you sure you want to delete? 
                        </small>
                    </p>
                    <input type="hidden" name="hidden_id" value="<?php echo $country->our_country_id; ?>">
                    <input type="hidden" name="hidden_column" value="<?php echo "our_country_id" ?>">
                    <input type="hidden" name="hidden_table" value="<?php echo "tbl_our_countries" ?>">
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>