
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/services/add_service" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Service title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_title" class="form-control" placeholder="Service title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Service sub title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_sub_title" class="form-control" placeholder="Service sub title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Interest rate <span class="text text-warning">*</span></label>
                    <input type="number" step="any" name="interest_rate" class="form-control" placeholder="Interest rate" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Interest rate title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_interest_rates_title" class="form-control" placeholder="Interest rates title" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Service Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Service Sub Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Service Featured Image <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile[]" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Main Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_description" style="border-radius: 0px;"></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Sub Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_sub_description" style="border-radius: 0px;"></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Service Features Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_features_description" style="border-radius: 0px;"></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Add Service</button>
    </div>
</div>
</form>