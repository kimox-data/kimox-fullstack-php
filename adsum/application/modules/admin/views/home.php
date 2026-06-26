<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> Home Header Section </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/home/update_home_header" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">

        <div class="row">
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Home Main Header <span class="text text-warning">*</span></label>
                    <input type="text" name="home_main_header" value="<?php echo $home_header['home_main_header']; ?>" class="form-control" style="border-radius: 0px;">
                    <input type="hidden" name="home_header_id" value="<?php echo $home_header['home_header_id']; ?>">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Home Sub Header <span class="text text-warning">*</span></label>
                    <input type="text" name="home_sub_header" value="<?php echo $home_header['home_sub_header']; ?>" class="form-control" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> What We Offer (Title)<span class="text text-warning">*</span></label>
                    <input type="text" name="home_what_we_offer_title" class="form-control" value="<?php echo $home_header['home_what_we_offer_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> What We Offer (Header)<span class="text text-warning">*</span></label>
                    <input type="text" name="home_what_we_offer_header" class="form-control" value="<?php echo $home_header['home_what_we_offer_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> What We Offer (Description)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_what_we_offer_description" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_what_we_offer_description']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Button Text <span class="text text-warning">*</span></label>
                    <input type="text" name="home_button_text" class="form-control" value="<?php echo $home_header['home_button_text']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Point page (page name) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_button_url" class="form-control" value="<?php echo $home_header['home_button_url']; ?>" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> Apply Process </h4>
                <hr>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Apply Process (Title) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_apply_process_title" class="form-control" value="<?php echo $home_header['home_apply_process_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Apply Process (Header) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_apply_process_header" class="form-control" value="<?php echo $home_header['home_apply_process_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Apply Process (Description)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_apply_process_description" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_apply_process_description']; ?></textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> Quick Notes (Urgent Notes) </h4>
                <hr>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Quick Notes (Title) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_quick_notes_title" class="form-control" value="<?php echo $home_header['home_quick_notes_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Quick Notes (Header) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_quick_notes_header" class="form-control" value="<?php echo $home_header['home_quick_notes_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Quick Notes (Description)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_quick_notes_description" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_quick_notes_description']; ?></textarea>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Quick Notes (Question 1) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_quick_notes_question_1" class="form-control" value="<?php echo $home_header['home_quick_notes_question_1']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Quick Notes (Answer 1)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_quick_notes_answer_1" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_quick_notes_answer_1']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Quick Notes (Question 2) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_quick_notes_question_2" class="form-control" value="<?php echo $home_header['home_quick_notes_question_2']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Quick Notes (Answer 2)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_quick_notes_answer_2" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_quick_notes_answer_2']; ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Quick Notes (Question 3) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_quick_notes_question_3" class="form-control" value="<?php echo $home_header['home_quick_notes_question_3']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Quick Notes (Answer 3)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_quick_notes_answer_3" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_quick_notes_answer_3']; ?></textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> What People Say (Testimonials) </h4>
                <hr>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Testimonials (Title) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_testimonials_title" class="form-control" value="<?php echo $home_header['home_testimonials_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Testimonials (Header) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_testimonials_header" class="form-control" value="<?php echo $home_header['home_testimonials_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>

            <div class="col-lg-12">
                <hr>
                    <h4 class="page-header text-center text-muted"> Blogs </h4>
                <hr>
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <label for=""> Blogs (Title) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_blogs_title" class="form-control" value="<?php echo $home_header['home_blogs_title']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="form-group">
                    <label for=""> Blogs (Header) <span class="text text-warning">*</span></label>
                    <input type="text" name="home_blogs_header" class="form-control" value="<?php echo $home_header['home_blogs_header']; ?>" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Blogs (Description)<span class="text text-warning">*</span></label>
                    <textarea type="text" name="home_blogs_description" class="form-control" style="border-radius: 0px;"><?php echo $home_header['home_blogs_description']; ?></textarea>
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


        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> faqs List </h3>
                <a href="<?php echo base_url(); ?>admin/faqs/add_faq" class="btn btn-outline-warning btn-sm float-right"> Add faq </a>
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Feature Title</th>
                      <th>Date Created</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($features as $data): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $data->feature_title; ?></td>
                        <td class="text text-warning"><small><?php echo $data->date_created; ?></small></td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="3">
                            <div class="container">
                            <hr>
                            <form action="<?php echo base_url();?>admin/home/update_adsum_features" method="POST" enctype="multipart/form-data">
                                <h5 class="text text-warning" style="padding-left: 20px;"> AdSUM Feature Title </h5>
                                <div class="form-group">
                                    <input type="hidden" name="id" value="<?php echo $data->feature_id; ?>">
                                    <input type="text" class="form-control" name="feature_title" value="<?php echo $data->feature_title; ?>" style="border-radius: 0px;" required>
                                </div>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;"> AdSUM Feature Description </h5>
                            <div class="form-group">
                                <textarea class="form-control" name="feature_description" style="border-radius: 0px;" required><?php echo $data->feature_description; ?></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-outline-warning btn-sm">Update Data</button>
                            </div>
                            </form>
                            </div>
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

<div class="row">
    <div class="col-lg-12">
        <hr>
            <h4 class="page-header text-center text-muted">Home Images</h4>
        <hr>
    </div>
</div>
<div class="row">

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Choose Image </label>
                    <select name="image" id="choose_home_image" class="form-control" style="border-radius: 0px;">
                        <option value="none">Select none</option>
                        <option value="home_main_background">Home Background Image</option>
                        <option value="home_apply_process_background_image">AdSUM Features Background Image</option>
                        <option value="home_quick_notes_image">Quick Notes Image</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">

        <div class="row" id="home_main_background" style="display: none;">
            <form action="<?php echo base_url();?>admin/home/update_home_header_image/<?php echo $home_header['home_main_background']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="home_header_id" value="<?php echo $home_header['home_header_id']; ?>">
                <input type="hidden" name="img" value="main">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Home BG Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_main_background']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="home_apply_process_background_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/home/update_home_header_image/<?php echo $home_header['home_apply_process_background_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="home_header_id" value="<?php echo $home_header['home_header_id']; ?>">
                <input type="hidden" name="img" value="process">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Apply Process BG </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_apply_process_background_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="row" id="home_quick_notes_image" style="display: none;">
            <form action="<?php echo base_url();?>admin/home/update_home_header_image/<?php echo $home_header['home_quick_notes_image']; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="home_header_id" value="<?php echo $home_header['home_header_id']; ?>">
                <input type="hidden" name="img" value="notes">
                <div class="col-lg-12">
                    <div class="form-group text text-center">
                        <label for=""> Choose Quick Notes Image </label>
                        <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                        <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_quick_notes_image']; ?>" width="340px" alt="">
                        <button type="submit" class="btn btn-outline-warning btn-xs">Update Image</button>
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
                    <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_main_background']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> Sub </label>
                    <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_apply_process_background_image']; ?>" width="70px" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group text text-center">
                    <label for=""> F (1) </label>
                    <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_quick_notes_image']; ?>" width="70px" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var choose_home_image = document.getElementById('choose_home_image');
    var home_main_background = document.getElementById('home_main_background');
    var home_apply_process_background_image = document.getElementById('home_apply_process_background_image');
    var home_quick_notes_image = document.getElementById('home_quick_notes_image');

    choose_home_image.onchange = function(){
        var c = this.value;
        if(c === 'home_main_background'){
            home_main_background.style.display = 'unset';
            home_apply_process_background_image.style.display = 'none';
            home_quick_notes_image.style.display = 'none';
        }else if(c === 'home_apply_process_background_image'){
            home_main_background.style.display = 'none';
            home_apply_process_background_image.style.display = 'unset';
            home_quick_notes_image.style.display = 'none';
        }else if(c === 'home_quick_notes_image'){
            home_main_background.style.display = 'none';
            home_apply_process_background_image.style.display = 'none';
            home_quick_notes_image.style.display = 'unset';
        }else{
            home_main_background.style.display = 'none';
            home_apply_process_background_image.style.display = 'none';
            home_quick_notes_image.style.display = 'none';
        }
    }
</script>