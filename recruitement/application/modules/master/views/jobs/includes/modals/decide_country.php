


    <div class="modal fade" id="decideModalCountry<?php echo $country->our_country_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $country->our_country_name; ?>
                </h5>
                </div>
                <div class="modal-body">
                    <center>
                        <p>
                            <small class="text system_color_text">
                                Action will Decide if you want to Delete or Change the Country, Choose!
                            </small>
                        </p>
                        <form method="post" action="<?php echo base_url();?>master/jobs/delete/tbl_master_our_countries" enctype="multipart/form-data">
                                <input type="hidden" name="hidden_id" value="<?php echo $country->our_country_id; ?>">
                                <input type="hidden" name="hidden_column" value="<?php echo "our_country_id"; ?>">
                                <input type="hidden" name="hidden_table" value="<?php echo "tbl_master_our_countries" ?>">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModalCountry<?php echo $country->our_country_id; ?>" data-dismiss="modal">Update</button>
                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </center>

                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                    </div>
            </div>
        </div>
    </div>