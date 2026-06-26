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

                <form method="POST" action="<?php echo base_url();?>auth/projects/project_update/<?php echo $project['project_id']; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Name</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_name" id="input1" required placeholder="Project Name" value="<?php echo $project['project_name'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Show/Hide URL</label>
                        <div class="col-sm-6">
                            <select name="has_url" id="hass_url" class="form-control">
                                <option selected value="<?php echo $project['has_url']; ?>"><?php echo 'Choose: Show / Hide the URL'; ?></option>
                                <?php if($project->has_url == 0): ?>
                                <option value="<?php echo 1; ?>"><?php echo 'Allowe URL' ?></option>
                                <?php else:?>
                                <option value="<?php echo 0; ?>"><?php echo 'Deny URL' ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project URL/Link</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_url" id="input1" required placeholder="Project URL" value="<?php echo $project['project_url'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Date Created</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="date_created" id="input1" placeholder="Date Created" readonly value="<?php echo $project['date_created'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Icon</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_icon" id="input1" placeholder="Project Icon" value="<?php echo $project['project_icon'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Description</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="project_description" id="editor"><?php echo $project['project_description']; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <input type="hidden" value="<?php echo $project['project_image']; ?>" name="img">
                            <!-- <label class="control-label">Current Image</label> -->
                            <img src="<?php echo base_url();?>assets/images/projects/<?php echo $project['project_image']; ?>" alt="" width="120">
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
                            <a href="<?php echo base_url();?>auth/projects/project_delete/<?php echo $project['project_id']; ?>/<?php echo $project['project_image']; ?>" class="btn btn-danger">Delete Project</a>
                        </div>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>