<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> Add Blog Category </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/blogs/add_blog_category" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Category Name <span class="text text-warning">*</span></label>
                    <input type="text" name="category_name" class="form-control" placeholder="Category Name" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm" style="border-radius: 0px;">Update Content</button>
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
                <h3 class="card-title"> Blogs List </h3>
                <!-- <a href="<?php echo base_url(); ?>admin/blogs/blog_categories" class="btn btn-outline-warning btn-sm float-right" style="margin-left: 10px;"> Blog categories </a>
                <a href="<?php echo base_url(); ?>admin/blogs/add_blog" class="btn btn-outline-warning btn-sm float-right"> Add blog </a> -->
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Category Name</th>
                      <th>Date Created</th>
                      <th>Options</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($blog_categories as $category): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $category->category_name; ?></td>
                        <td class="text text-warning"><small><?php echo $category->date_created; ?></small></td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/blogs/edit_blog_category/<?php echo $category->category_id; ?>" class="badge badge-info" onclick="return confirm('You\'re about to edit this Category, continue?'); ">Edit</a>
                            <a href="<?php echo base_url(); ?>admin/blogs/delete_blog_category/<?php echo $category->category_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this Category, continue?');">Delete</a>
                        </td>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>