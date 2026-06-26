
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/blogs/add_blog" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Blog title <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_title" class="form-control" placeholder="blog title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Blog Date <span class="text text-warning">*</span></label>
                    <input type="date" name="blog_date" class="form-control" placeholder="Blog date" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Blog Category <span class="text text-warning">*</span></label>
                    <select required name="category_id" id="" class="form-control" style="border-radius: 0px;">
                        <option selected disabled>Select Category</option>
                        <?php foreach($blog_categpries as $category):?>
                        <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                        <?php endforeach;?>
                    </select>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> blog Featured Image (1)<span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blog Featured Image (2)<span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Blog Main Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_description" style="border-radius: 0px;"></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Blog Sub Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_sub_description" style="border-radius: 0px;"></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Blog Quote <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_quote" style="border-radius: 0px;"></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Update blog</button>
    </div>
</div>
</form>