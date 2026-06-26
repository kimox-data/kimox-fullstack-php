<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> Edit Blog Category </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/blogs/update_blog_category/<?php echo $blog['category_id']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Category Name <span class="text text-warning">*</span></label>
                    <input type="text" name="category_name" class="form-control" value="<?php echo $blog['category_name']; ?>" placeholder="Category Name" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm" style="border-radius: 0px;">Update Content</button>
    </div>
    
</div>
</form>