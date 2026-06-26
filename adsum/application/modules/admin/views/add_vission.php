
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/vission/add_vission" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Item title <span class="text text-warning">*</span></label>
                    <input type="text" name="vission_title" class="form-control" placeholder="Item title" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Item Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Item Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="vission_description" style="border-radius: 0px;"></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Add item</button>
    </div>
</div>
</form>