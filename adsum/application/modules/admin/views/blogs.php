<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> blogs Header Section </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/blogs/update_blog_header/<?php echo $blogs_header['blog_header_background_image']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-9">
        <div class="row">
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Page Title <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_header_title" value="<?php echo $blogs_header['blog_header_title']; ?>" class="form-control" placeholder="Page Title" style="border-radius: 0px;">
                    <input type="hidden" name="blog_header_id" value="<?php echo $blogs_header['blog_header_id']; ?>" >
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Blogs Header <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_header" value="<?php echo $blogs_header['blog_header']; ?>" class="form-control" placeholder="Blogs Header" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Other recent posts (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_other_recent_blog_title" value="<?php echo $blogs_header['blog_other_recent_blog_title']; ?>" class="form-control" placeholder="Recent Posts" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog categories (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_categories_title" value="<?php echo $blogs_header['blog_categories_title']; ?>" class="form-control" placeholder="Blog categories" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog tags (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_tags_title" value="<?php echo $blogs_header['blog_tags_title']; ?>" class="form-control" placeholder="Blog tags" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog media (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_media_title" value="<?php echo $blogs_header['blog_media_title']; ?>" class="form-control" placeholder="Blog media" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog comment (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_comments_title" value="<?php echo $blogs_header['blog_comments_title']; ?>" class="form-control" placeholder="Blog comment" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog repply (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_reply_title" value="<?php echo $blogs_header['blog_reply_title']; ?>" class="form-control" placeholder="Blog repply" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12 text text-center">
                <label for="">Choose background</label>
                <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
            </div>
            <div class="col-lg-12 text text-center">
                <label for="">Current Blogs background</label>
                <img src="<?php echo base_url();?>assets/img/blogs/bg/<?php echo $blogs_header['blog_header_background_image']; ?>" width="200px" alt="">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-lg-12 text text-center">
                <button type="submit" class="btn btn-outline-warning">Update Content</button>
            </div>
        </div>
    </div>
    
</div>
</form>

<div class="row">
    <div class="col-lg-12">
        <hr>
            <h4 class="page-header text-center text-muted">Blogs list</h4>
        <hr>
    </div>
</div>



        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> blogs List </h3>
                <a href="<?php echo base_url(); ?>admin/blogs/blog_categories" class="btn btn-outline-warning btn-sm float-right" style="margin-left: 10px;"> Blog categories </a>
                <a href="<?php echo base_url(); ?>admin/blogs/add_blog" class="btn btn-outline-warning btn-sm float-right"> Add blog </a>
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>blog Name</th>
                      <th>Date Created</th>
                      <th>Image</th>
                      <th>Category</th>
                      <th>Options</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($blogs as $blog): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $blog->blog_title; ?></td>
                        <td class="text text-warning"><small><?php echo $blog->date_created; ?></small></td>
                        <td class="text text-center"><a href="<?php echo base_url(); ?>assets/img/blogs/<?php echo $blog->blog_image; ?>"><img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog->blog_image; ?>" width="70px" alt=""></a></td>
                        <td> <span class="badge badge-warning"><?php echo $blog->category_name; ?></span></td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/blogs/edit_blog/<?php echo $blog->blog_id; ?>" class="badge badge-info" onclick="return confirm('You\'re about to edit this blog, continue?'); ">Edit</a>
                            <a href="<?php echo base_url(); ?>admin/blogs/delete_blog/<?php echo $blog->blog_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this blog, continue?');">Delete</a>
                        </td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="6">
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Main Description</h5>
                            <p>
                                <?php echo $blog->blog_description?>
                            </p>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Sub Description</h5>
                            <p>
                                <?php echo $blog->blog_sub_description?>
                            </p>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Blog Quote</h5>
                            <p>
                                <?php echo $blog->blog_quote?>
                            </p>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
