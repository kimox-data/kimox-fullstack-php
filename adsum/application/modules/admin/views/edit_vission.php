
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/vission/update_vission/<?php echo $vission['vission_image']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-5">
                <div class="form-group">
                    <label for=""> Item title <span class="text text-warning">*</span></label>
                    <input type="text" name="vission_title" class="form-control" value="<?php echo $vission['vission_title']; ?>" placeholder="Item title" style="border-radius: 0px;">
                    <input type="hidden" name="vission_id" class="form-control" value="<?php echo $vission['vission_id']; ?>">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Item Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for=""> Current Image<span class="text text-warning">*</span></label>
                    <img src="<?php echo base_url(); ?>assets/img/about/vission/<?php echo $vission['vission_image']; ?>" width="160px" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Item Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="vission_description" style="border-radius: 0px;"><?php echo $vission['vission_description']; ?></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Update item</button>
    </div>
</div>
</form>