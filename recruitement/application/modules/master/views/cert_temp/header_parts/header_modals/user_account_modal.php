<div class="modal fade" id="mdl<?php //echo $std->std_id?>">
    <div class="modal-dialog modal-sm">
    <div class="modal-content bg-light">
        <div class="modal-header">
        <h4 class="modal-title">Student ID: <?php //echo $std->student_id?></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body bg-dark">
        
            <center>
                <div class="col-xl-6 rounded">
                <center>
                <img  style="border-radius: 50%;" class="img img-thumbnail" src="<?php //echo base_url(); ?>master_assets/assets/certificate_assets/uploads/images/student_images/<?php //echo $std->student_image?>" width="100px" height="100px" alt="">
                </center>
                <center>
                <h5><?php //echo $std->student_name?></h5>
                </center>
                </div>
            </center>

        </div>
        <div class="modal-footer justify-content-center">
        <div class="btn-group">
            <a href="<?php echo base_url(); ?>students/edit/<?php //echo $std->std_id?>/<?php //echo $std->platform_id?>" type="button" class="btn btn-outline-primary">Logout</a>
            <a href="<?php echo base_url(); ?>students/view/<?php //echo $std->std_id; ?>/<?php //echo $std->platform_id; ?>" type="button" class="btn btn-outline-success">Setting</a>
        </div>
        </div>
    </div>
    <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->