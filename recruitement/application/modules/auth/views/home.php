<form action="<?php echo base_url();?>auth/home/update_home_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Home header section</h5>
    </div>
    
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Home background image</label>
          <input type="file" class="form-control" name="userfile" placeholder="Home background image">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $home_header['home_background_image'];?>">
          <input type="hidden" class="form-control" name="home_header_id" value="<?php echo $home_header['home_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Top header</label>
          <input type="text" class="form-control" name="home_top_header" value="<?php echo $home_header['home_top_header'];?>" placeholder="Top header" required>
        </div>
        <div>
          <label class="form-label">Main header</label>
          <input type="text" class="form-control" name="home_main_header" value="<?php echo $home_header['home_main_header'];?>" placeholder="Main header" required>
        </div>

          <div class="row">
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Featured header 1</label>
                  <input type="text" class="form-control" name="home_featured_header_1" value="<?php echo $home_header['home_featured_header_1'];?>" placeholder="Featured header 1" required>
              </div>
            </div>
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Featured header 2</label>
                  <input type="text" class="form-control" name="home_featured_header_2" value="<?php echo $home_header['home_featured_header_2'];?>" placeholder="Featured header 2" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Button text</label>
                  <input type="text" class="form-control" name="home_button_text" value="<?php echo $home_header['home_button_text'];?>" placeholder="Button text" required>
              </div>
            </div>
            <div class="col-lg-6">
              <div>
                <label class="form-label">Button url</label>
                <input type="text" class="form-control" name="home_button_url" value="<?php echo $home_header['home_button_url'];?>" readonly placeholder="Button url">
              </div>
            </div>
          </div>
          

      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/home/bg/<?php echo $home_header['home_background_image'];?>" width="100%;" alt="">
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

</div>
</form>



<!--  WHY CHOOSE US SECTION  -->

<form action="<?php echo base_url();?>auth/home/update_home" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <hr>
      <h5 class="fw-black">Home: why choose us section 'headers'</h5>
    </div>
    
    <div class="col-md-12">
      <div class="vstack gap-3">
        <div>
          <input type="hidden" class="form-control" name="choose_us_header_id" value="<?php echo $why_choose_us['choose_us_header_id'];?>">
        </div>

          <div class="row">
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Top header</label>
                  <input type="text" class="form-control" name="choose_top_header" value="<?php echo $why_choose_us['choose_top_header'];?>" placeholder="Top header" required>
              </div>
            </div>
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Main header</label>
                  <input type="text" class="form-control" name="choose_main_header" value="<?php echo $why_choose_us['choose_main_header'];?>" placeholder="Main header" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div>
                  <label class="form-label">Animated text</label>
                  <input type="text" class="form-control" name="choose_rolling_text" value="<?php echo $why_choose_us['choose_rolling_text'];?>" placeholder="Animated text" required>
              </div>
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

</div>
</form>


<!--  WHY CHOOSE US SECTION  -->
<div class="row g-5">
  <div class="col-12">
    <hr>
    <h5 class="fw-black">Why choose us content</h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Image</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($choose_us as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->item_title; ?></h6></td>
              <td><small class="text-secondary"><?php echo $data->item_description; ?></small></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/choose_us/<?php echo $data->item_image;?>" alt=""></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex" data-bs-toggle="modal" data-bs-target="#exampleCenteredModal<?php echo $data->choose_us_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="exampleCenteredModal<?php echo $data->choose_us_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Content</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/home/update_home_sections" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="item_image" value="<?php echo $data->item_image; ?>">
                                    <input type="hidden" class="form-control" name="choose_us_id" value="<?php echo $data->choose_us_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="item_title" value="<?php echo $data->item_title;?>" placeholder="Title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control summernote" name="item_description" placeholder="Description" required><?php echo $data->item_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <img src="<?php echo base_url();?>assets/img/choose_us/<?php echo $data->item_image;?>" width="80%;" alt="">
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <div class="col-md-6">
                                <div class="vstack gap-3">
                                  <div>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                  </div>
                                </div>
                              </div>

                          </div>
                          </form>


                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary">Awesome</button> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </td>
            </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
    </div>
  </div>


        </div>