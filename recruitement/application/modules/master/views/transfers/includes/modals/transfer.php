
<div class="modal fade" id="transferR<?php echo $transfer->transfer_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
            <h4 class="m-t-xs m-b-none"> Recruite name: " <span class="text text-warning"><?php echo $transfer->first_name." ".$transfer->last_name;?></span> " </h4>
            <form method="post" action="<?php echo base_url();?>transfers/transfer_recruite_update/<?php echo $transfer->transfer_id; ?>" enctype="multipart/form-data">
            </div>
            <div class="modal-body">
            
                <div class="row">

                    <div class="col-lg-12">
                        <div class="form-group"><label> Enter Some Reason Bellow<span class="text text-warning">*</span></label> <textarea type="text" name="transfer_reason" class="form-control form-control-sm" placeholder="Transfer Reason" required ></textarea></div>
                    </div>

                </div>


                
            </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-accent btn-sm">Confirm recruite transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>