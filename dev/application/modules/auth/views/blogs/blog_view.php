<div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title">Blog Post: View</h3>
                                <div class="actions pull-right">
                                    <i class="fa fa-chevron-down"></i>
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                            <div class="panel-body">

                                <form method="POST" action="<?php echo base_url();?>auth/blogs/blog_update/<?php echo $blog['blog_id']; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Title</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_title" id="input1" required placeholder="Blog Title" value="<?php echo $blog['blog_title'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Category</label>
                                        <div class="col-sm-6">
                                            <select name="category_id" id="blog_category" class="form-control">
                                                <option selected value="<?php echo $blog['category_id']; ?>"><?php echo $blog['category_name']; ?></option>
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
                                                <option selected value="<?php if($blog['blog_status'] == 0){ echo 0;}else{ echo 1; }?>"><?php if($blog['blog_status'] == 0){ echo "Not Approved";}else{ echo "Approved"; }?></option>
                                                <option value="0"><?php echo "Not Approved"; ?></option>
                                                <option value="1"><?php echo "Approved"; ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Author</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_author" id="input1" placeholder="Blog Author" value="<?php echo $blog['blog_author'];?>">
                                            <input type="hidden" name="img" value="<?php echo $blog['blog_image'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Date</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="date_created" id="input1" placeholder="Blog Date" readonly value="<?php echo $blog['date_created'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Icon</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="blog_icon" id="input1" placeholder="Blog Icon" value="<?php echo $blog['blog_icon'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Views</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="views_count" id="input1" placeholder="Blog Views" readonly value="<?php echo $blog['views_count'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Comments Count</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="comments_count" id="input1" placeholder="Comments Count" readonly value="<?php echo $blog['comments_count'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Blog Description</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" name="blog_description" id="editor"><?php echo $blog['blog_description']; ?></textarea>
                                        </div>
                                        <div class="col-sm-6">
                                            <!-- <label class="control-label">Current Image</label> -->
                                            <img src="<?php echo base_url();?>assets/blogs/images/news/<?php echo $blog['blog_image']; ?>" alt="">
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
                                            <a href="<?php echo base_url();?>sss/blogs/images/news/<?php echo $blog['blog_id']; ?>/<?php echo $blog['blog_image']; ?>" class="btn btn-danger">Delete Post</a>
                                        </div>
                                    </div>
                                </form>


                            </div>
                        </div>
                    </div>
                </div>