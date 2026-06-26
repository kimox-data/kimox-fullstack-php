<form action="<?php echo base_url();?>auth/places/update_places_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Places: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Places background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $header['header_bg'];?>">
          <input type="hidden" class="form-control" name="places_header_id" value="<?php echo $header['places_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Main header</label>
          <input type="text" class="form-control" name="main_header" value="<?php echo $header['main_header'];?>" placeholder="Main header" required>
        </div>
        <div>
          <label class="form-label">Sub header</label>
          <input type="text" class="form-control" name="sub_header" value="<?php echo $header['sub_header'];?>" placeholder="Sub header" required>
        </div>
          
      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
            <div class="container">
                <label class="form-label">Current background image</label>
                <img src="<?php echo base_url();?>assets/img/places/bg/<?php echo $header['header_bg'];?>" width="100%;" alt="">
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


<!--  PLACES  -->
<div class="row g-5">
  <div class="col-12">
    <hr>
    <h5 class="fw-black">Places <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPlace">Add place</button></small></h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Place Name</th>
            <th scope="col">Place Image</th>
            <th scope="col">Date Added</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($places as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->place_title; ?></h6></td>
              <td class="align-middle"><a href="<?php echo base_url();?>assets/img/places/<?php echo $data->place_image;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/places/<?php echo $data->place_image;?>" width="100px;" alt=""></a></td>
              <td><?php echo $data->date_created; ?></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex" data-bs-toggle="modal" data-bs-target="#editPlace<?php echo $data->place_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/places/delete_place/<?php echo $data->place_id; ?>/<?php echo $data->place_image;?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="editPlace<?php echo $data->place_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Place data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/places/update_place" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $data->place_image; ?>">
                                    <input type="hidden" class="form-control" name="place_id" value="<?php echo $data->place_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Place name</label>
                                    <input type="text" class="form-control" name="place_title" value="<?php echo $data->place_title;?>" placeholder="Place name" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Date added</label>
                                    <input type="date" class="form-control" name="date_created" value="<?php echo $data->date_created;?>" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Button text</label>
                                    <input type="text" class="form-control" name="place_button_text" value="<?php echo $data->place_button_text;?>" placeholder="Place button text" required>
                                  </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="vstack gap-3">
                                <div>
                                    <div class="container">
                                    <label class="form-label">Current image</label>
                                    <a href="<?php echo base_url();?>assets/img/places/<?php echo $data->place_image;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/places/<?php echo $data->place_image;?>" width="100%;" alt=""></a>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Place description</label>
                                    <textarea class="form-control summernote" name="place_description" placeholder="Place description" required><?php echo $data->place_description;?></textarea>
                                  </div>
                                  <div>
                                    <label class="form-label">Place sub description</label>
                                    <textarea class="form-control summernote" name="place_sub_description" placeholder="Place sub description"><?php echo $data->place_sub_description;?></textarea>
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











<div class="col-md-6">
    <div class="modal fade" id="addPlace" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Place</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/places/add_place" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile" required>
                        </div>
                        <div>
                        <label class="form-label">Place name</label>
                        <input type="text" class="form-control" name="place_title" placeholder="Place name" required>
                        </div>
                        <div>
                        <label class="form-label">Date added</label>
                        <input type="date" class="form-control" name="date_created" required>
                        </div>
                        <div>
                        <label class="form-label">Button text</label>
                        <input type="text" class="form-control" name="place_button_text" placeholder="Place button text" required>
                        </div>
                        <div>
                        <label class="form-label">Place description</label>
                        <textarea class="form-control summernote" name="place_description" placeholder="Place description" required></textarea>
                        </div>
                        <div>
                        <label class="form-label">Place sub description</label>
                        <textarea class="form-control summernote" name="place_sub_description" placeholder="Place sub description"></textarea>
                        </div>
                    </div>
                    </div>


                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Place</button>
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