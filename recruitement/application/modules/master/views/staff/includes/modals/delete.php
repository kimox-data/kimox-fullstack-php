


    <div class="modal fade" id="deleteModalStaff<?php echo $staff->stf_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $staff->first_name." ".$staff->last_name; ?>
                </h5>
                <form method="post" action="<?php echo base_url();?>master/staff/delete/<?php echo $staff->stf_id; ?>" enctype="multipart/form-data">
                </div>
                <div class="modal-body">
                    <p>
                        <small class="text text-danger">
                            Action will remove this person from the system parmanently, Are you sure you want to delete? 
                        </small>
                    </p>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>