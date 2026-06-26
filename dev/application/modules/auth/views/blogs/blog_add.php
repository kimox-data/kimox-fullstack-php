<div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title">Blog Post: Add</h3>
                                <div class="actions pull-right">
                                    <i class="fa fa-chevron-down"></i>
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                            <div class="panel-body">

                                <form method="POST" action="<?php echo base_url();?>auth/blogs/blog_add/<?php echo TRUE; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Title</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_title" id="input1" required placeholder="Blog Title">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Category</label>
                                        <div class="col-sm-6">
                                            <select name="category_id" id="blog_category" class="form-control">
                                                <?php foreach($blog_categories as $category): ?>
                                                <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Status</label>
                                        <div class="col-sm-6">
                                            <select name="blog_status" id="blog_status" class="form-control">
                                                <option value="0"><?php echo "Not Approved"; ?></option>
                                                <option value="1"><?php echo "Approved"; ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Author</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_author" id="input1" placeholder="Blog Author">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Icon</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_icon" id="input1" placeholder="Blog Icon">
                                        </div>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Views</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="views_count" id="input1" placeholder="Blog Views" readonly value="Blog Views">
                                        </div>
                                    </div> -->
                                    <!-- <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Comments Count</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="comments_count" id="input1" placeholder="Comments Count" readonly value="Comments Count">
                                        </div>
                                    </div> -->
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Description</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" name="blog_description" id="editor" placeholder="Blog Description"></textarea>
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
                                        </div>
                                    </div>
                                </form>


                            </div>
                        </div>
                    </div>
                </div>