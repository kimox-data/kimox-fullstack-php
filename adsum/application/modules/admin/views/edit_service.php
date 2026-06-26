
<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/services/update_service" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Service title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_title" class="form-control" value="<?php echo $service['service_title']; ?>" placeholder="Service title" style="border-radius: 0px;">
                    <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Service sub title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_sub_title" class="form-control" value="<?php echo $service['service_sub_title']; ?>" placeholder="Service sub title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Interest rate <span class="text text-warning">*</span></label>
                    <input type="number" step="any" name="interest_rate" class="form-control" value="<?php echo $service['interest_rate']; ?>" placeholder="Interest rate" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Interest rate title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_interest_rates_title" class="form-control" value="<?php echo $service['service_interest_rates_title']; ?>" placeholder="Interest rates title" style="border-radius: 0px;">
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-12">
        <div class="card card-outline card-warning">
            <!-- /.card-header -->
            <div class="card-body">
            <label for="">Main Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_description" style="border-radius: 0px;"> <?php echo $service['service_description']; ?></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Sub Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_sub_description" style="border-radius: 0px;"><?php echo $service['service_sub_description']; ?></textarea>
            </div>
            <hr>
            <div class="card-body">
            <label for="">Service Features Description <span class="text text-warning">*</span></label>
            <textarea class="summernote" name="service_features_description" style="border-radius: 0px;"><?php echo $service['service_features_description']; ?></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Update Service</button>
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
                        <option value="choose_service_main_image">Service main image</option>
                        <option value="choose_service_sub_image">Service sub image</option>
                        <option value="choose_service_featured_image">Service featured image</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">

        <div class="row" id="service_main_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/services/update_service_image/<?php echo $service['service_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                <input type="hidden" name="img" value="main">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Main Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_image']; ?>" width="300px" alt="">
                        <button class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="service_sub_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/services/update_service_image/<?php echo $service['service_sub_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                <input type="hidden" name="img" value="sub">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Sub Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_sub_image']; ?>" width="300px" alt="">
                        <button class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="service_featured_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/services/update_service_image/<?php echo $service['service_featured_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="service_id" value="<?php echo $service['service_id']; ?>">
                <input type="hidden" name="img" value="featured">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Featured Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_featured_image']; ?>" width="300px" alt="">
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
                    <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Sub </label>
                    <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_sub_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> F (1) </label>
                    <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_featured_image']; ?>" width="70px" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var choose_image = document.getElementById('choose_image');
    var service_main_image = document.getElementById('service_main_image');
    var service_sub_image = document.getElementById('service_sub_image');
    var service_featured_image = document.getElementById('service_featured_image');

    choose_image.onchange = function(){
        var c = this.value;
        if(c === 'choose_service_main_image'){
            service_main_image.style.display = 'unset';
            service_sub_image.style.display = 'none';
            service_featured_image.style.display = 'none';
        }else if(c === 'choose_service_sub_image'){
            service_main_image.style.display = 'none';
            service_sub_image.style.display = 'unset';
            service_featured_image.style.display = 'none';
        }else if(c === 'choose_service_featured_image'){
            service_main_image.style.display = 'none';
            service_sub_image.style.display = 'none';
            service_featured_image.style.display = 'unset';
        }else{
            service_main_image.style.display = 'none';
            service_sub_image.style.display = 'none';
            service_featured_image.style.display = 'none';
        }
    }
</script>