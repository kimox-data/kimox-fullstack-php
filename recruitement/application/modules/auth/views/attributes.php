<form action="<?php echo base_url();?>auth/attributes/update_attributes_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Our Attributes: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Attributes background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $attributes_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="attribute_header_id" value="<?php echo $attributes_header['attribute_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page header</label>
          <input type="text" class="form-control" name="header_title" value="<?php echo $attributes_header['header_title'];?>" placeholder="Page header" required>
        </div>
        <div>
          <label class="form-label">Attributes top title</label>
          <input type="text" class="form-control" name="attribute_top_title" value="<?php echo $attributes_header['attribute_top_title'];?>" placeholder="Attributes top title" required>
        </div>
        <div>
          <label class="form-label">Attributes main title</label>
          <input type="text" class="form-control" name="attribute_main_title" value="<?php echo $attributes_header['attribute_main_title'];?>" placeholder="Attributes main title" required>
        </div>
        <div>
          <label class="form-label">Attributes Description</label>
          <textarea class="form-control summernote" name="attribute_description" placeholder="Attributes Description" required><?php echo $attributes_header['attribute_description'];?></textarea>
        </div>
          

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
            <div class="container">
                <label class="form-label">Current background image</label>
                <img src="<?php echo base_url();?>assets/img/attributes/bg/<?php echo $attributes_header['header_bg'];?>" width="100%;" alt="">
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


<!--  BLOGS  -->
<div class="row g-5">
  <div class="col-12">
    <hr>
    <h5 class="fw-black">Our Ten Attributes <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAttribute">Add item</button></small></h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Attribute title</th>
            <th scope="col">Attribute description</th>
            <th scope="col">Attribute Image</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($attributes as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->attribute_title; ?></h6></td>
              <td><h6 class="mb-0"><?php echo $data->attribute_description; ?></h6></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/attributes/<?php echo $data->attribute_bg_image;?>" width="80px;" alt=""></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex" data-bs-toggle="modal" data-bs-target="#editAttribute<?php echo $data->attribute_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/attributes/delete_attribute/<?php echo $data->attribute_id; ?>/<?php echo $data->attribute_bg_image; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="editAttribute<?php echo $data->attribute_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Attribute data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/attributes/update_attribute" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $data->attribute_bg_image; ?>">
                                    <input type="hidden" class="form-control" name="attribute_id" value="<?php echo $data->attribute_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Attribute title</label>
                                    <input type="text" class="form-control" name="attribute_title" value="<?php echo $data->attribute_title;?>" placeholder="Attribute title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Attribute description</label>
                                    <textarea type="text" class="form-control summernote" name="attribute_description" placeholder="Attribute description" required><?php echo $data->attribute_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <img src="<?php echo base_url();?>assets/img/attributes/<?php echo $data->attribute_bg_image;?>" width="100%;" alt="">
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







<div class="col-md-6">
    <div class="modal fade" id="addAttribute" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Attribute item</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/attributes/add_attribute" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                        <div>
                        <label class="form-label">Attribute title</label>
                        <input type="text" class="form-control" name="attribute_title" placeholder="Attribute title" required>
                        </div>
                        <div>
                        <label class="form-label">Attribute description</label>
                        <textarea type="text" class="form-control summernote" name="attribute_description" placeholder="Attribute description" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Save data</button>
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