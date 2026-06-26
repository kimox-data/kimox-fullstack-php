


    <div class="modal fade" id="deleteModalAmounts<?php echo $amount->payment_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $amount->job_title; ?>
                </h5>
                <form method="post" action="<?php echo base_url();?>master/amounts/delete_amount/tbl_master_payments" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <p>
                        <small class="text text-danger">
                            Action will remove this Payment Method from the system parmanently, Are you sure you want to delete? 
                        </small>
                    </p>
                </div>
                    <input type="hidden" value="payment_id" name="column_name">
                    <input type="hidden" value="<?php echo $amount->payment_id; ?>" name="caller_value">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>