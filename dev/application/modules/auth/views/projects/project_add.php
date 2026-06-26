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

                <form method="POST" action="<?php echo base_url();?>auth/projects/project_add/<?php echo TRUE; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Name</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_name" id="input1" required placeholder="Project Name" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Show/Hide URL</label>
                        <div class="col-sm-6">
                            <select name="has_url" id="has_url" class="form-control">
                                <option disabled selected><?php echo 'Choose: Show / Hide the URL'; ?></option>
                                <option value="<?php echo 1; ?>"><?php echo 'Allowe URL' ?></option>
                                <option value="<?php echo 0; ?>"><?php echo 'Deny URL' ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project URL/Link</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_url" id="input1" required placeholder="Project URL" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Icon</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="project_icon" id="input1" placeholder="Project Icon" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Project Description</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="project_description" id="editor"></textarea>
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
                            <button type="submit" class="btn btn-primary">Save Project</button>
                        </div>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>