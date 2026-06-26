


    <div class="modal fade" id="updateModalStaffId" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h4><?php echo $latest_staff['first_name']." ".$latest_staff['first_name']; ?></h4>
                <form id="update_form_id" method="post" action="<?php echo base_url();?>master/staff/update" enctype="multipart/form-data">

                </div>
                    <div class="modal-body">
                        <p> <small> Action will update the ID for, <strong class="text text-success"><?php echo $latest_staff['first_name']." ".$latest_staff['last_name']; ?></strong>. are you sure you want to Update It? </small></p>
                        <input type="hidden" name="hidden_id" value="<?php echo $latest_staff['stf_id']; ?>">
                        <input type="hidden" name="only_id" value="only">
                        <input class="form-control form-control-sm" type="text" name="staff_id" value="<?php echo $latest_staff['staff_id']; ?>">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm">Confirm Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        var update_form_id = document.querySelector('#update_form_id');
        var hidden_staff_id = document.querySelector('#hidden_staff_id');
        var update_active_id = document.querySelector('#update_active_id');
            update_form_id.onsubmit = function(){
                var active = update_active_id.value;
                var hidden.value = active;
            }
    </script>
