<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> About Header Section </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/about/update_about_no_image" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">

        <div class="row">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> About Us Title <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_title" value="<?php echo $about['about_us_title']; ?>" class="form-control" style="border-radius: 0px;">
                    <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> About As Header <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_header" value="<?php echo $about['about_us_header']; ?>" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> About Us Description<span class="text text-warning">*</span></label>
                    <textarea type="text" name="about_us_description" class="form-control" style="border-radius: 0px;"><?php echo $about['about_us_description']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us switch 1 (button)<span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_switch_1_text" class="form-control" value="<?php echo $about['about_us_switch_1_text']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> About Us switch 1 (Message)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="about_us_message_1" class="form-control" style="border-radius: 0px;"><?php echo $about['about_us_message_1']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us switch 2 (button)<span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_switch_2_text" class="form-control" value="<?php echo $about['about_us_switch_2_text']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> About Us switch 2 (Message)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="about_us_message_2" class="form-control" style="border-radius: 0px;"><?php echo $about['about_us_message_2']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Years of experience (numder) <span class="text text-warning">*</span></label>
                    <input type="number" name="about_us_years_of_experience_number" class="form-control" value="<?php echo $about['about_us_years_of_experience_number']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Years of experience (Description) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_years_of_experience_text" class="form-control" value="<?php echo $about['about_us_years_of_experience_text']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us (Founder name) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_founder_name" class="form-control" value="<?php echo $about['about_us_founder_name']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us (Founder Rol) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_founder_rol" class="form-control" value="<?php echo $about['about_us_founder_rol']; ?>" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us Button (text) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_button_text" class="form-control" value="<?php echo $about['about_us_button_text']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> About Us Button(page) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_button_url" class="form-control" value="<?php echo $about['about_us_button_url']; ?>" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> Video Section </h4>
                <hr>
            </div>

            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> About Us (video header) <span class="text text-warning">*</span></label>
                    <input type="text" name="about_us_video_header" class="form-control" value="<?php echo $about['about_us_video_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> Vission Section </h4>
                <hr>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> About Us Vission (title) <span class="text text-warning">*</span></label>
                    <input type="text" name="vission_title" class="form-control" value="<?php echo $about['vission_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> About Us Vission(header) <span class="text text-warning">*</span></label>
                    <input type="text" name="vission_header" class="form-control" value="<?php echo $about['vission_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> About Us Vission(description)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="vission_description" class="form-control" style="border-radius: 0px;"><?php echo $about['vission_description']; ?></textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="form-group">
                    <button class="btn btn-outline-warning btn-sm" style="border-radius: 0px;"> Update Data</button>
                </div>
            </div>

        </div>

    </div>
</div>
</form>

<div class="row">
    <div class="col-lg-12">
        <hr>
            <h4 class="page-header text-center text-muted">Images Section</h4>
        <hr>
    </div>
</div>
<div class="row">

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Choose Image </label>
                    <select name="image" id="choose_about_image" class="form-control" style="border-radius: 0px;">
                        <option value="none">Select none</option>
                        <option value="about_us_header_image">About us header background image</option>
                        <option value="about_us_main_image">About us main image</option>
                        <option value="about_us_sub_image">About us sub image</option>
                        <option value="about_us_founder_image">About us founder image</option>
                        <option value="about_us_video_bg">About us video backgroud image</option>
                        <option value="about_us_video">About us video</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">

        <div class="row" id="about_us_header_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_header_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="header">
                <input type="hidden" name="path" value="./assets/img/about/bg/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose about BG Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/about/bg/<?php echo $about['about_us_header_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="about_us_main_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_main_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="main">
                <input type="hidden" name="path" value="./assets/img/about/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Apply Process BG </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['about_us_main_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="about_us_sub_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_sub_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="sub">
                <input type="hidden" name="path" value="./assets/img/about/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Quick Notes Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['about_us_sub_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>






        <div class="row" id="about_us_founder_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_founder_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="founder">
                <input type="hidden" name="path" value="./assets/img/about/founder/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Founder Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/about/founder/<?php echo $about['about_us_founder_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="about_us_video_bg" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_video_bg']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="video_bg">
                <input type="hidden" name="path" value="./assets/img/about/video/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Video BG </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/about/video/<?php echo $about['about_us_video_bg']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="about_us_video" style="display: none;">
            <form action="<?php echo base_url();?>admin/about/update_about_file/<?php echo $about['about_us_video']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="about_id" value="<?php echo $about['about_id']; ?>">
                <input type="hidden" name="img" value="video">
                <input type="hidden" name="path" value="./assets/img/about/video/">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Video </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <video src="<?php echo base_url();?>assets/img/about/video/<?php echo $about['about_us_video']; ?>" controls="controls" width="340px" ></video>
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Video</button>
                    </div>
                </div>
            </form>
        </div>
        
    </div>

    <div class="col-lg-4">
        <div class="row">
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for="">  Header </label>
                    <img src="<?php echo base_url();?>assets/img/about/bg/<?php echo $about['about_us_header_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Main </label>
                    <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['about_us_main_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Sub </label>
                    <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['about_us_sub_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for="">  Founder </label>
                    <img src="<?php echo base_url();?>assets/img/about/founder/<?php echo $about['about_us_founder_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Video BG </label>
                    <img src="<?php echo base_url();?>assets/img/about/video/<?php echo $about['about_us_video_bg']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Video </label>
                    <video src="<?php echo base_url();?>assets/img/about/video/<?php echo $about['about_us_video']; ?>" controls="controls" width="70px"></video>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var choose_about_image = document.getElementById('choose_about_image');
    var about_us_header_image = document.getElementById('about_us_header_image');
    var about_us_main_image = document.getElementById('about_us_main_image');
    var about_us_sub_image = document.getElementById('about_us_sub_image');
    var about_us_founder_image = document.getElementById('about_us_founder_image');
    var about_us_video_bg = document.getElementById('about_us_video_bg');
    var about_us_video = document.getElementById('about_us_video');

    choose_about_image.onchange = function(){
        var c = this.value;
        if(c === 'about_us_header_image'){
            about_us_header_image.style.display = 'unset';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'none';
        }else if(c === 'about_us_main_image'){
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'unset';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'none';
        }else if(c === 'about_us_sub_image'){
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'unset';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'none';
        }else if(c === 'about_us_founder_image'){
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'unset';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'none';
        }else if(c === 'about_us_video_bg'){
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'unset';
            about_us_video.style.display = 'none';
        }else if(c === 'about_us_video'){
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'unset';
        }else{
            about_us_header_image.style.display = 'none';
            about_us_main_image.style.display = 'none';
            about_us_sub_image.style.display = 'none';
            about_us_founder_image.style.display = 'none';
            about_us_video_bg.style.display = 'none';
            about_us_video.style.display = 'none';
        }
    }
</script>