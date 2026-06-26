<form action="<?php echo base_url();?>auth/about/update_about_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">About header background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $about_header['about_header_image'];?>">
          <input type="hidden" class="form-control" name="about_header_id" value="<?php echo $about_header['about_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Header</label>
          <input type="text" class="form-control" name="about_header_title" value="<?php echo $about_header['about_header_title'];?>" placeholder="Header" required>
        </div>

          

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/bg/<?php echo $about_header['about_header_image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>



<form action="<?php echo base_url();?>auth/about/update_about_content" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: content</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">About content image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $about['image'];?>">
          <input type="hidden" class="form-control" name="about_id" value="<?php echo $about['about_id'];?>">
        </div>
        <div>
          <label class="form-label">Top title</label>
          <input type="text" class="form-control" name="about_top_title" value="<?php echo $about['about_top_title'];?>" placeholder="Top title" required>
        </div>
        <div>
          <label class="form-label">Main title</label>
          <input type="text" class="form-control" name="about_main_title" value="<?php echo $about['about_main_title'];?>" placeholder="Main title" required>
        </div>
        <div>
          <label class="form-label">Main Description</label>
          <textarea type="text" class="form-control summernote" name="about_main_description" placeholder="Main Description" required><?php echo $about['about_main_description'];?></textarea>
        </div>
        <div>
          <label class="form-label">Sub Description</label>
          <textarea type="text" class="form-control summernote" name="about_sub_description" placeholder="Sub Description" required><?php echo $about['about_sub_description'];?></textarea>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div>
                    <label class="form-label">Button text</label>
                    <input type="text" class="form-control" name="about_button_text" value="<?php echo $about['about_button_text'];?>" placeholder="Button text" required>
                </div>
            </div>
            <div class="col-lg-6">
                <div>
                    <label class="form-label">Button url</label>
                    <input type="text" class="form-control" name="about_button_url" readonly value="<?php echo $about['about_button_url'];?>" placeholder="Button url">
                </div>
            </div>
        </div>

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/<?php echo $about['image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>




<form action="<?php echo base_url();?>auth/about/update_no_image_data" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: 'vision and mission' headers section</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
          <input type="hidden" class="form-control" name="id" value="<?php echo $vision_header['vision_id'];?>">
        <div>
          <label class="form-label">Top header</label>
          <input type="text" class="form-control" name="vision_top_header" value="<?php echo $vision_header['vision_top_header'];?>" placeholder="Top header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Main header</label>
          <input type="text" class="form-control" name="vision_main_header" value="<?php echo $vision_header['vision_main_header'];?>" placeholder="Main header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Vision tab text</label>
          <input type="text" class="form-control" name="vision_tab_text" value="<?php echo $vision_header['vision_tab_text'];?>" placeholder="Vision tab text" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Mission tab text</label>
          <input type="text" class="form-control" name="mission_tab_text" value="<?php echo $vision_header['mission_tab_text'];?>" placeholder="Mission tab text" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Values tab text</label>
          <input type="text" class="form-control" name="values_tab_text" value="<?php echo $vision_header['values_tab_text'];?>" placeholder="Values tab text" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Vision content header</label>
          <input type="text" class="form-control" name="vision_content_header" value="<?php echo $vision_header['vision_content_header'];?>" placeholder="Vision content header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Mission content header</label>
          <input type="text" class="form-control" name="mission_content_header" value="<?php echo $vision_header['mission_content_header'];?>" placeholder="Mission content header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Values content header</label>
          <input type="text" class="form-control" name="values_content_header" value="<?php echo $vision_header['values_content_header'];?>" placeholder="Values content header" required>
        </div>
      </div>
    </div>


    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>



<form action="<?php echo base_url();?>auth/about/update_vision_and_mission_data" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: vision content</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Choose about vision image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $vision['image'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $vision['vis_id'];?>">
          <input type="hidden" class="form-control" name="table_name" value="tbl_vision">
          <input type="hidden" class="form-control" name="column_name" value="vis_id">
          <input type="hidden" class="form-control" name="image_path" value="./assets/img/about/vision/">
        </div>
        <div>
          <label class="form-label">Item 1</label>
          <textarea class="form-control summernote" name="item_1" required><?php echo $vision['item_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Button text</label>
          <input type="text" class="form-control" name="button_text" readonly value="<?php echo $vision['button_text'];?>" required>
        </div>
        <div>
          <label class="form-label">Item 2</label>
          <textarea class="form-control" name="item_2" required><?php echo $vision['item_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/vision/<?php echo $vision['image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 3</label>
          <textarea class="form-control" name="item_3"><?php echo $vision['item_3'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 4</label>
          <textarea class="form-control" name="item_4"><?php echo $vision['item_4'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 5</label>
          <textarea class="form-control" name="item_5"><?php echo $vision['item_5'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 6</label>
          <textarea class="form-control" name="item_6"><?php echo $vision['item_6'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 7</label>
          <textarea class="form-control" name="item_7"><?php echo $vision['item_7'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 8</label>
          <textarea class="form-control" name="item_8"><?php echo $vision['item_8'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 9</label>
          <textarea class="form-control" name="item_9"><?php echo $vision['item_9'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 10</label>
          <textarea class="form-control" name="item_10"><?php echo $vision['item_10'];?></textarea>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>




<form action="<?php echo base_url();?>auth/about/update_vision_and_mission_data" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: mission content</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Choose about mission image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $mission['image'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $mission['miss_id'];?>">
          <input type="hidden" class="form-control" name="table_name" value="tbl_mission">
          <input type="hidden" class="form-control" name="column_name" value="miss_id">
          <input type="hidden" class="form-control" name="image_path" value="./assets/img/about/mission/">
        </div>
        <div>
          <label class="form-label">Item 1</label>
          <textarea class="form-control summernote" name="item_1" required><?php echo $mission['item_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Button text</label>
          <input type="text" class="form-control" name="button_text" readonly value="<?php echo $mission['button_text'];?>" required>
        </div>
        <div>
          <label class="form-label">Item 2</label>
          <textarea class="form-control" name="item_2" required><?php echo $mission['item_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/mission/<?php echo $mission['image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 3</label>
          <textarea class="form-control" name="item_3"><?php echo $mission['item_3'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 4</label>
          <textarea class="form-control" name="item_4"><?php echo $mission['item_4'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 5</label>
          <textarea class="form-control" name="item_5"><?php echo $mission['item_5'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 6</label>
          <textarea class="form-control" name="item_6"><?php echo $mission['item_6'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 7</label>
          <textarea class="form-control" name="item_7"><?php echo $mission['item_7'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 8</label>
          <textarea class="form-control" name="item_8"><?php echo $mission['item_8'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 9</label>
          <textarea class="form-control" name="item_9"><?php echo $mission['item_9'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 10</label>
          <textarea class="form-control" name="item_10"><?php echo $mission['item_10'];?></textarea>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>


<form action="<?php echo base_url();?>auth/about/update_vision_and_mission_data" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: values content</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Choose about values image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $values['image'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $values['value_id'];?>">
          <input type="hidden" class="form-control" name="table_name" value="tbl_values">
          <input type="hidden" class="form-control" name="column_name" value="value_id">
          <input type="hidden" class="form-control" name="image_path" value="./assets/img/about/values/">
        </div>
        <div>
          <label class="form-label">Item 1</label>
          <textarea class="form-control summernote" name="item_1" required><?php echo $values['item_1'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Button text</label>
          <input type="text" class="form-control" name="button_text" readonly value="<?php echo $values['button_text'];?>" required>
        </div>
        <div>
          <label class="form-label">Item 2</label>
          <textarea class="form-control" name="item_2" required><?php echo $values['item_2'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/values/<?php echo $values['image'];?>" width="100%;" alt="">
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 3</label>
          <textarea class="form-control" name="item_3"><?php echo $values['item_3'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 4</label>
          <textarea class="form-control" name="item_4"><?php echo $values['item_4'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 5</label>
          <textarea class="form-control" name="item_5"><?php echo $values['item_5'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 6</label>
          <textarea class="form-control" name="item_6"><?php echo $values['item_6'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 7</label>
          <textarea class="form-control" name="item_7"><?php echo $values['item_7'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 8</label>
          <textarea class="form-control" name="item_8"><?php echo $values['item_8'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 9</label>
          <textarea class="form-control" name="item_9"><?php echo $values['item_9'];?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Item 10</label>
          <textarea class="form-control" name="item_10"><?php echo $values['item_10'];?></textarea>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>








<form action="<?php echo base_url();?>auth/about/update_testimonial_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">About: testimonial section headers</h5>
    </div>
    
    <div class="col-md-6">
      <div class="vstack gap-3">
        <input type="hidden" class="form-control" name="id" value="<?php echo $testimonial_headers['testimonial_header_id'];?>">
        <div>
          <label class="form-label">Top header</label>
          <input type="text" class="form-control" name="top_title" value="<?php echo $testimonial_headers['top_title'];?>" placeholder="Top header" required>
        </div>

          

      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
            <div>
            <label class="form-label">Main header</label>
            <input type="text" class="form-control" name="main_title" value="<?php echo $testimonial_headers['main_title'];?>" placeholder="Main header" required>
            </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <button type="submit" class="btn btn-secondary">Save changes</button>
        </div>
      </div>
    </div>
    <hr>
</div>
</form>




<!--  TESTIMONIALS  -->
<div class="row g-5">
  <div class="col-12">
    <!-- <hr> -->
    <h3 class="fw-black">Comments </h3>
    <div class="table-responsive">
      <table class="table table-hover">
        <tbody>
          
          <?php if (!empty($comments)): ?>
          <form class="content-section" action="" method="post" enctype="multipart/form-data" id="myForm">
          <?php foreach(array_reverse($comments) as $data): ?>
            <tr>
              <td>
                <input class="form-check-input checkboxes<?php echo $data->comment_id; ?>" type="checkbox" name="cmt[]" id="cmt<?php echo $data->comment_id; ?>" value="<?php echo $data->comment_id; ?>">
                <input type="hidden" name="column_name" value="comment_id">
              </td>
              <!-- <td data-bs-toggle="modal" data-bs-target="#readComment<?php echo $data->comment_id; ?>">
              <?php if($data->status == 0): ?>
              <span class="badge rounded-pill bg-success d-none d-sm-inline-block align-text-top">Unread</span>
              <?php endif; ?>
              </td> -->
              <td data-bs-toggle="modal" data-bs-target="#readComment<?php echo $data->comment_id; ?>"><small class="fw-bold text-primary text-left"><?php echo $data->name; ?></small></td>
              <td>
                <?php if($data->status == 0): ?>
                  <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/1" onclick="return confirm('Action will Approve the following comment so it will be visible to the public users as a Testimonial, press OK to continue !');" data-bs-toggle="tooltip" title="Approve Comment"><small class="text-secondary fw-bold text-left badge bg-danger text-light"><?php echo "Comment Not Approved"; ?></small></a>
                <?php elseif($data->status == 1): ?>
                  <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/0" onclick="return confirm('Action will Disapprove the following comment so it will not be visible to the public users such as in Testimonials, press OK to continue !');" data-bs-toggle="tooltip" title="Disapprove Comment"><small class="text-secondary fw-bold text-left badge bg-success text-light"><?php echo "Comment Approved"; ?></small></a>
                <?php else: ?>
                  <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/1" onclick="return confirm('Action will Approve the following comment so it will be visible to the public users as a Testimonial, press OK to continue !');" data-bs-toggle="tooltip" title="Approve Comment"><small class="text-secondary fw-bold text-left badge bg-secondary text-light"><?php echo "Status Undefined"; ?></small></a>
                <?php endif; ?>
              </td>
              <td data-bs-toggle="modal" data-bs-target="#readComment<?php echo $data->comment_id; ?>"><small class="text-secondary fw-bold text-left badge bg-primary text-light"><?php echo $data->section; ?></small></td>
              <td data-bs-toggle="modal" data-bs-target="#readComment<?php echo $data->comment_id; ?>"><small class="text-secondary text text-right"><?php echo $data->date_created; ?></small></td>
            </tr>
          <div class="col-md-6">
                <div class="modal fade" id="readComment<?php echo $data->comment_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h6 class="modal-title" id="exampleCenteredModalLabel"><?php echo $data->name; ?></h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">


                        
                        <div class="card-header d-flex align-items-center gap-3 navbar-light"><button class="btn link-secondary px-0 d-none d-lg-flex shadow-none" type="button" data-toggle="inner-sidebar-collapse">
                        <?php if($data->status == 0): ?>
                          <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/1" onclick="return confirm('Action will Approve the following comment so it will be visible to the public users as a Testimonial, press OK to continue !');" data-bs-toggle="tooltip" title="Approve Comment">
                              <svg class="text-danger" xmlns="http://www.w3.org/2000/svg" fill="red" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                              </svg>
                          </a>
                        <?php elseif($data->status == 1): ?>
                          <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/0" onclick="return confirm('Action will Disapprove the following comment so it will not be visible to the public users such as in Testimonials, press OK to continue !');" data-bs-toggle="tooltip" title="Disapprove Comment">
                            <svg class="text-success" xmlns="http://www.w3.org/2000/svg" fill="green" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                          </a>
                        <?php else: ?>
                          <a href="<?php echo base_url();?>auth/about/switch_comment/<?php echo $data->comment_id; ?>/1" onclick="return confirm('Action will Approve the following comment so it will be visible to the public users as a Testimonial, press OK to continue !');" data-bs-toggle="tooltip" title="Approve Comment">
                            <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="grey" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                          </a>
                        <?php endif; ?>
                            <a href="<?php echo base_url();?>auth/about/delete_comment/<?php echo $data->comment_id; ?>" onclick="return confirm('Action will delete the following comment, press OK to continue !');" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip" title="Delete Comment">
                              <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                              </svg>
                            </a>
                          </nav>
                        </div>
                        <div class="card-body" data-simplebar>
                          <div class="d-flex align-items-center mb-3 small">
                            <img src="<?php echo base_url();?>auth_data/assets/img/contact/client_avatar/img.png" alt="Image" width="57" height="57" class="rounded-circle" loading="lazy">
                            <div class="text-secondary ms-3">
                              <div class="text-dark fw-bold"><strong class="text text-primary">From: </strong><?php echo $data->name; ?></div>
                              <div class="text-dark fw-bold"><strong class="text text-primary">Email: </strong><?php echo $data->email; ?></div>
                              <div class="small"><strong class="text text-primary">To: </strong> Robinson Recruitments (RRS)</div>
                              <div class="small">
                              <strong class="text text-primary">Date: </strong><?php echo $data->date_created; ?>
                              </div>
                            </div>
                          </div>
                          <h6><strong class="text text-primary">Section: </strong><?php echo $data->section; ?></h6>
                          <h6><strong class="text text-primary">Job Title: </strong><?php echo $data->job_title; ?></h6>
                          <hr>
                          <div class="small">
                            <div align="justify">
                              <p><?php echo $data->comment; ?></p>
                            </div>
                          </div>
                          <hr>
                        </div>
                      <!-- </div> -->





                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary">Awesome</button> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          <?php endforeach; ?>
          </form>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text text-center"><h4>No Comments Found</h4></td>
            </tr>
          <?php endif; ?>

        </tbody>
        <?php if (!empty($comments)): ?>
        <tfooter>
          <tr>
            <th scope="col" colspan="5" class="text text-right">
                <button class="btn btn-outline-info btn-sm" onclick="toggleCheckboxes();">All</button>
                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button id="btn" class="d-flex btn btn-sm btn-outline-danger float-left" onclick="confirmAction();" data-bs-toggle="tooltip" title="Delete"> Delete comments </button>
                  <button id="approve" class="d-flex btn btn-sm btn-outline-success float-left" onclick="confirmApprove();" data-bs-toggle="tooltip" title="Approve Comments"> Approve comments </button>
                  <button id="disapprove" class="d-flex btn btn-sm btn-outline-warning float-left" onclick="confirmDisapprove();" data-bs-toggle="tooltip" title="Disapprove Comments"> Disapprove comments </button>
                </div>
            </th>
          </tr>
        </tfooter>
        <?php endif; ?>
      </table>
    </div>
  </div>

</div>

<script>
        function toggleCheckboxes() {
            // Get all checkboxes within the table
            var checkboxes = document.querySelectorAll('input[type="checkbox"]');
            
            // Check if all checkboxes are already checked
            var allChecked = true;
            checkboxes.forEach(function(checkbox) {
                if (!checkbox.checked) {
                    allChecked = false;
                }
            });

            // Toggle the checked state of all checkboxes
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = !allChecked;
            });
        }



       var form = document.getElementById('myForm');

        function confirmAction() {
            var userConfirmed = confirm("Action will delete all selected comments, press ok to continue");
            if (userConfirmed) {
                form.action = "<?php echo base_url();?>auth/about/delete_contact_comments";
                form.submit();
            } else {
                alert("You chose to cancel.");
            }
        }

        function confirmApprove() {
            var approveConfirmed = confirm("Action will approve all selected comments, NOTE: once the comment is approved they're visible to public users, press ok to continue");
            if (approveConfirmed) {
              form.action = "<?php echo base_url();?>auth/about/approve_comments";
              form.submit();
            } else {
                alert("You chose to cancel.");
            }
        }

        function confirmDisapprove() {
            var disApproveConfirmed = confirm("Action will disapprove all selected comments, NOTE: once the comment is disapproved they're not visible to public users, press ok to continue");
            if (disApproveConfirmed) {
              form.action = "<?php echo base_url();?>auth/about/disapprove_comments";
              form.submit();
            } else {
                alert("You chose to cancel.");
            }
        }
</script>