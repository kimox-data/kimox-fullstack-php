<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= $title; ?></h3>
                <div class="actions pull-right">
                    <i class="fa fa-chevron-down"></i>
                    <i class="fa fa-times"></i>
                </div>
            </div>
            <div class="panel-body">

                <form method="POST" action="<?php echo base_url();?>auth/services/service_update/<?php echo $service['service_id']; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Service Title</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="service_title" id="input1" required placeholder="Service Title" value="<?php echo $service['service_title'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Service Icon</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="service_icon" id="input1" required placeholder="Service Icon" value="<?php echo $service['service_icon'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Date Created</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="date_created" id="input1" placeholder="Date Created" readonly value="<?php echo $service['date_created'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Service Description</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="service_description" id="editor"><?php echo $service['service_description']; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <input type="hidden" value="<?php echo $service['service_image']; ?>" name="img">
                            <!-- <label class="control-label">Current Image</label> -->
                            <img src="<?php echo base_url();?>assets/images/services/<?php echo $service['service_image']; ?>" alt="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Choose Image</label>
                        <div class="col-sm-6">
                            <input type="file" class="form-control" name="userfile" placeholder="Choose Image">
                        </div>
                    </div>



                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-10">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="<?php echo base_url();?>auth/services/service_delete/<?php echo $service['service_id']; ?>/<?php echo $service['service_image']; ?>" class="btn btn-danger">Delete Service</a>
                        </div>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>