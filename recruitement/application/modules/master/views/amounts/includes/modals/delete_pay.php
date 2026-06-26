


    <div class="modal fade" id="deleteModalPay<?php echo $payment->pay_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $payment->job_title; ?>
                </h5>
                <form method="post" action="<?php echo base_url();?>master/amounts/delete_pay/tbl_master_pay" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <p>
                        <small class="text text-danger">
                            Action will remove <strong class="text system_color_text"><?php echo $payment->first_name." ".$payment->last_name; ?></strong> payment from the system parmanently, Are you sure you want to delete the record? the available balance is <strong class="text text-primary"><?php echo number_format($payment->balance, 2); ?></strong> only !
                        </small>
                    </p>
                </div>
                    <input type="hidden" value="pay_id" name="column_name">
                    <input type="hidden" value="<?php echo $payment->pay_id; ?>" name="caller_value">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>