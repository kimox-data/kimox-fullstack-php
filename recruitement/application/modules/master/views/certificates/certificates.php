<!-- <div class="row">
    <div class="col-lg-12">
        <div class="panel panel-filled">
            <div class="panel-body">

                <form method="post" action="<?php echo base_url();?>master/recruites/enroll" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="input-group">
                                <input type="text" value="<?php //echo $latest_staff['first_name']." ".$latest_staff['last_name']; ?>"  class="form-control" disabled />
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="input-group">
                                <input id="update_active_id" type="text" value="<?php //echo $latest_staff['staff_id']; ?>" class="form-control" placeholder="Update Staff ID" disabled/>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#updateModalStaffId">Update ID</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div> -->

<div class="row">
    <?php if(empty($certificates->result())): ?>
        <div class="col-md-12">
            <center>
                <p class="text text-danger"><strong> There are No Certificates now !!!</strong></p>
            </center>
        </div>
    <?php endif; ?>
    <?php foreach($certificates->result() as $certificate): ?>
    <div class="col-md-3">
            <div class="panel panel-filled panel-c-accent">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="panel-toggle"><i class="fa fa-chevron-up"></i></a>
                        <a class="panel-close"><i class="fa fa-times"></i></a>
                    </div>
                    <small>
                    <?php echo $certificate->first_name." ".$certificate->last_name; ?>
                    </small>
                    
                </div>
                <a href="" data-toggle="modal" data-target="#certificateModalConfirm<?php echo $certificate->certificate_id; ?>">
                    <div class="panel-body">
                        <center>
                            <i class="pe-7s-file text system_color_text" style="font-size: 46px;"></i>
                        </center>
                    </div>
                </a>
            <div class="panel-footer"></div>
        </div>
    </div>
    <?php
        include('includes/modals/certificate_confirm.php');
        include('includes/modals/certificate_update.php');
    ?>
    <?php endforeach; ?>
</div>