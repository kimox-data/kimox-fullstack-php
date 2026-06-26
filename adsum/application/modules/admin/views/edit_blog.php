
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/blogs/update_blog" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Blog title <span class="text text-warning">*</span></label>
                    <input type="text" name="blog_title" class="form-control" value="<?php echo $blog['blog_title']; ?>" placeholder="Blog title" style="border-radius: 0px;">
                    <input type="hidden" name="blog_id" value="<?php echo $blog['blog_id']; ?>">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Blog Date <span class="text text-warning">*</span></label>
                    <input type="date" name="blog_date" class="form-control" value="<?php echo $blog['blog_date']; ?>" placeholder="Blog date" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Blog Category <span class="text text-warning">*</span></label>
                    <select name="category_id" id="" class="form-control" style="border-radius: 0px;">
                        <option selected value="<?php echo $current_category['category_id']; ?>"><?php echo $current_category['category_name']; ?></option>
                        <?php foreach($blog_categpries as $category):?>
                        <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                        <?php endforeach;?>
                    </select>
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Blog Main Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_description" style="border-radius: 0px;"> <?php echo $blog['blog_description']; ?></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Blog Sub Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_sub_description" style="border-radius: 0px;"><?php echo $blog['blog_sub_description']; ?></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Blog Quote <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="blog_quote" style="border-radius: 0px;"><?php echo $blog['blog_quote']; ?></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Update blog</button>
    </div>
</div>
</form>

<hr>
<div class="row">

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Choose Image </label>
                    <select name="image" id="choose_image" class="form-control" style="border-radius: 0px;">
                        <option value="none">Select none</option>
                        <option value="choose_blog_main_image">Blog main image</option>
                        <option value="choose_blog_sub_image">Blog featured image (1)</option>
                        <option value="choose_blog_featured_image">Blog featured image (2)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">

        <div class="row" id="blog_main_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/blogs/update_blog_image/<?php echo $blog['blog_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="blog_id" value="<?php echo $blog['blog_id']; ?>">
                <input type="hidden" name="img" value="main">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Main Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_image']; ?>" width="300px" alt="">
                        <button class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="blog_sub_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/blogs/update_blog_image/<?php echo $blog['blog_feature_image_1']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="blog_id" value="<?php echo $blog['blog_id']; ?>">
                <input type="hidden" name="img" value="f1">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Sub Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_1']; ?>" width="300px" alt="">
                        <button class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="blog_featured_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/blogs/update_blog_image/<?php echo $blog['blog_feature_image_2']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="blog_id" value="<?php echo $blog['blog_id']; ?>">
                <input type="hidden" name="img" value="f2">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Featured Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_2']; ?>" width="300px" alt="">
                        <button class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        
    </div>

    <div class="col-lg-4">
        <div class="row">
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for="">  Main </label>
                    <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> F (1) </label>
                    <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_1']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> F (2) </label>
                    <img src="<?php echo base_url();?>assets/img/blogs/<?php echo $blog['blog_feature_image_2']; ?>" width="70px" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var choose_image = document.getElementById('choose_image');
    var blog_main_image = document.getElementById('blog_main_image');
    var blog_sub_image = document.getElementById('blog_sub_image');
    var blog_featured_image = document.getElementById('blog_featured_image');

    choose_image.onchange = function(){
        var c = this.value;
        if(c === 'choose_blog_main_image'){
            blog_main_image.style.display = 'unset';
            blog_sub_image.style.display = 'none';
            blog_featured_image.style.display = 'none';
        }else if(c === 'choose_blog_sub_image'){
            blog_main_image.style.display = 'none';
            blog_sub_image.style.display = 'unset';
            blog_featured_image.style.display = 'none';
        }else if(c === 'choose_blog_featured_image'){
            blog_main_image.style.display = 'none';
            blog_sub_image.style.display = 'none';
            blog_featured_image.style.display = 'unset';
        }else{
            blog_main_image.style.display = 'none';
            blog_sub_image.style.display = 'none';
            blog_featured_image.style.display = 'none';
        }
    }
</script>