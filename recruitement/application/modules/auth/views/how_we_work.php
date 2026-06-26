<form action="<?php echo base_url();?>auth/how_we_work/update_main_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">How we work: header section</h5>
    </div>
    
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">header background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $headers['how_we_work_bg_image'];?>">
          <input type="hidden" class="form-control" name="how_we_work_id" value="<?php echo $headers['how_we_work_id'];?>">
        </div>
        <div>
          <label class="form-label">Header</label>
          <input type="text" class="form-control" name="how_we_work_title" value="<?php echo $headers['how_we_work_title'];?>" placeholder="Header" required>
        </div>

          

      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/how_we_work/bg/<?php echo $headers['how_we_work_bg_image'];?>" width="100%;" alt="">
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



<form action="<?php echo base_url();?>auth/how_we_work/update_no_image_headers" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">How we work: moments of joy / our history / Pricing plans headers</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
          <strong>Moments of joy</strong>
          <input type="hidden" class="form-control" name="moments_id" value="<?php echo $moments['moments_of_joy_header_id'];?>">
          <input type="hidden" class="form-control" name="moments_column" value="moments_of_joy_header_id">
          <input type="hidden" class="form-control" name="moments_table" value="tbl_moments_of_joy_headers">
        <div>
          <label class="form-label">Moments of joy 'top header'</label>
          <input type="text" class="form-control" name="top_title" value="<?php echo $moments['top_title'];?>" placeholder="Top header" required>
        </div>
        <div>
          <label class="form-label">Moments of joy 'main header'</label>
          <input type="text" class="form-control" name="main_title" value="<?php echo $moments['main_title'];?>" placeholder="Main header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
            <strong>Successful stories</strong>
            <input type="hidden" class="form-control" name="stories_id" value="<?php echo $stories['history_header_id'];?>">
            <input type="hidden" class="form-control" name="stories_column" value="history_header_id">
            <input type="hidden" class="form-control" name="stories_table" value="tbl_our_history_headers">
        <div>
          <label class="form-label">Successful stories 'top header'</label>
          <input type="text" class="form-control" name="top_header" value="<?php echo $stories['top_header'];?>" placeholder="Top header" required>
        </div>
        <div>
          <label class="form-label">Successful stories 'main header'</label>
          <input type="text" class="form-control" name="main_header" value="<?php echo $stories['main_header'];?>" placeholder="Main header" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
            <strong>Pricing plans</strong>
            <input type="hidden" class="form-control" name="pricing_id" value="<?php echo $pricing['pricing_tables_id'];?>">
            <input type="hidden" class="form-control" name="pricing_column" value="pricing_tables_id">
            <input type="hidden" class="form-control" name="pricing_table" value="tbl_pricing_tables_header">
        <div>
          <label class="form-label">Pricing plans 'top header'</label>
          <input type="text" class="form-control" name="pricing_top_title" value="<?php echo $pricing['top_title'];?>" placeholder="Top header" required>
        </div>
        <div>
          <label class="form-label">Pricing plans 'main header'</label>
          <input type="text" class="form-control" name="pricing_main_title" value="<?php echo $pricing['main_title'];?>" placeholder="Main header" required>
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



<!--  MOMENTS OF JOY  -->
<div class="row g-5">
  <div class="col-12">
    <!-- <hr> -->
    <h5 class="fw-black">Moments of joy <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMomentOfJoy">Add one</button></small></h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Image</th>
            <th scope="col">Date of event</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($moments_of_joy as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->moment_title; ?></h6></td>
              <td><small class="text-secondary"><?php echo $data->moment_description; ?></small></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/about/moments_of_joy/<?php echo $data->moment_image;?>" width="100px" alt=""></td>
              <td><small class="text-secondary"><?php echo $data->date_of_moment; ?></small></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex btn-sm" data-bs-toggle="modal" data-bs-target="#exampleCenteredModal<?php echo $data->moment_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/how_we_work/delete_moment_of_joy/<?php echo $data->moment_id; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="exampleCenteredModal<?php echo $data->moment_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Content</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/how_we_work/update_moment_of_joy" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $data->moment_image; ?>">
                                    <input type="hidden" class="form-control" name="moment_id" value="<?php echo $data->moment_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Moment title</label>
                                    <input type="text" class="form-control" name="moment_title" value="<?php echo $data->moment_title;?>" placeholder="Moment Title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Date of event</label>
                                    <input type="date" class="form-control" name="date_of_moment" value="<?php echo $data->date_of_moment;?>" placeholder="Date of event" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Moment Description</label>
                                    <textarea class="form-control summernote" name="moment_description" placeholder="Moment Description" required><?php echo $data->moment_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <a href="<?php echo base_url();?>assets/img/about/moments_of_joy/<?php echo $data->moment_image;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/about/moments_of_joy/<?php echo $data->moment_image;?>" width="100%;" alt=""></a>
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
<hr>
</div>



<!--  Our history data  -->
<div class="row g-5">
  <div class="col-12">
    <!-- <hr> -->
    <h3 class="fw-black">Our journey through time 'History' <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addOurHistory">Add one</button></small></h3>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Image</th>
            <th scope="col">Date of event</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($our_history as $history): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $history->history_title; ?></h6></td>
              <td><small class="text-secondary"><?php echo $history->history_description; ?></small></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/about/history/<?php echo $history->history_image;?>" width="100px" alt=""></td>
              <td><small class="text-secondary"><?php echo $history->date_of_event; ?></small></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex btn-sm" data-bs-toggle="modal" data-bs-target="#exampleCenteredHistory<?php echo $history->history_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/how_we_work/delete_our_history/<?php echo $history->history_id; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="exampleCenteredHistory<?php echo $history->history_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit History</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/how_we_work/update_our_history" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $history->history_image; ?>">
                                    <input type="hidden" class="form-control" name="history_id" value="<?php echo $history->history_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">History title</label>
                                    <input type="text" class="form-control" name="history_title" value="<?php echo $history->history_title;?>" placeholder="History Title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Date of event</label>
                                    <input type="date" class="form-control" name="date_of_event" value="<?php echo $history->date_of_event;?>" placeholder="Date of event" required>
                                  </div>
                                  <div>
                                    <label class="form-label">History Description</label>
                                    <textarea class="form-control summernote" name="history_description" placeholder="History Description" required><?php echo $history->history_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <a href="<?php echo base_url();?>assets/img/about/history/<?php echo $history->history_image;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/about/history/<?php echo $history->history_image;?>" width="100%;" alt=""></a>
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


<form action="<?php echo base_url();?>auth/how_we_work/update_counters" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">How we work: items counter section</h5>
    </div>
    
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">header background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $item_counter['how_we_work_counter_bg_image'];?>">
          <input type="hidden" class="form-control" name="how_we_work_id" value="<?php echo $item_counter['how_we_work_id'];?>">
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['placements_text'];?></label>
          <input type="text" class="form-control" name="placements_text" value="<?php echo $item_counter['placements_text'];?>" placeholder="Text" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['placements_text'];?>: value number <?php echo $item_counter['placements_number'];?></label>
          <input type="number" class="form-control" name="placements_number" value="<?php echo $item_counter['placements_number'];?>" placeholder="Number" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['partners_text'];?></label>
          <input type="text" class="form-control" name="partners_text" value="<?php echo $item_counter['partners_text'];?>" placeholder="Text" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['partners_text'];?>: value number <?php echo $item_counter['partners_number'];?></label>
          <input type="number" class="form-control" name="partners_number" value="<?php echo $item_counter['partners_number'];?>" placeholder="Number" required>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <label class="form-label"><?php echo $item_counter['jobs_text'];?></label>
          <input type="text" class="form-control" name="jobs_text" value="<?php echo $item_counter['jobs_text'];?>" placeholder="Text" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['jobs_text'];?>: value number <?php echo $item_counter['jobs_number'];?></label>
          <input type="number" class="form-control" name="jobs_number" value="<?php echo $item_counter['jobs_number'];?>" placeholder="Number" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['destinations_text'];?></label>
          <input type="text" class="form-control" name="destinations_text" value="<?php echo $item_counter['destinations_text'];?>" placeholder="Text" required>
        </div>
        <div>
          <label class="form-label"><?php echo $item_counter['destinations_text'];?>: value number <?php echo $item_counter['destinations_number'];?></label>
          <input type="number" class="form-control" name="destinations_number" value="<?php echo $item_counter['destinations_number'];?>" placeholder="Number" required>
        </div>
      </div>
    </div>


    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/about/bg/<?php echo $item_counter['how_we_work_counter_bg_image'];?>" width="100%;" alt="">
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

























<div class="col-md-6">
    <div class="modal fade" id="addMomentOfJoy" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add a moment of joy</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/how_we_work/add_moment_of_joy" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                        <div>
                        <label class="form-label">Moment title</label>
                        <input type="text" class="form-control" name="moment_title" placeholder="Moment Title" required>
                        </div>
                        <div>
                        <label class="form-label">Date of event</label>
                        <input type="date" class="form-control" name="date_of_moment" placeholder="Date of event" required>
                        </div>
                        <div>
                        <label class="form-label">Moment Description</label>
                        <textarea class="form-control summernote" name="moment_description" placeholder="Moment Description" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Save Data</button>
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


<div class="col-md-6">
    <div class="modal fade" id="addOurHistory" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add our history</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/how_we_work/add_our_history" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                        <div>
                        <label class="form-label">History title</label>
                        <input type="text" class="form-control" name="history_title" placeholder="History Title" required>
                        </div>
                        <div>
                        <label class="form-label">Date of event</label>
                        <input type="date" class="form-control" name="date_of_event" placeholder="Date of event" required>
                        </div>
                        <div>
                        <label class="form-label">History Description</label>
                        <textarea class="form-control summernote" name="history_description" placeholder="History Description" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Save Data</button>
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