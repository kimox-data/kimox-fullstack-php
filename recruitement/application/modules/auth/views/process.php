<form action="<?php echo base_url();?>auth/process/update_process_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Our process: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Process background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $process_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="process_header_id" value="<?php echo $process_header['process_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page header</label>
          <input type="text" class="form-control" name="header_title" value="<?php echo $process_header['header_title'];?>" placeholder="Page header" required>
        </div>
        <div>
          <label class="form-label">Process top title</label>
          <input type="text" class="form-control" name="process_top_title" value="<?php echo $process_header['process_top_title'];?>" placeholder="Process top title" required>
        </div>
        <div>
          <label class="form-label">Process main title</label>
          <input type="text" class="form-control" name="process_main_title" value="<?php echo $process_header['process_main_title'];?>" placeholder="Process main title" required>
        </div>
        <div>
          <label class="form-label">Process Description</label>
          <textarea class="form-control summernote" name="process_description" placeholder="Process Description" required><?php echo $process_header['process_description'];?></textarea>
        </div>
          

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
            <div class="container">
                <label class="form-label">Current background image</label>
                <img src="<?php echo base_url();?>assets/img/process/bg/<?php echo $process_header['header_bg'];?>" width="100%;" alt="">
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


<!--  PROCESS  -->
<div class="row g-5">
  <div class="col-12">
    <hr>
    <h5 class="fw-black">Process <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProcess">Add item</button></small></h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Process title</th>
            <th scope="col">Process description</th>
            <th scope="col">Process Image</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($process as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->process_title; ?></h6></td>
              <td><h6 class="mb-0"><?php echo $data->process_description; ?></h6></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/process/<?php echo $data->process_bg_image;?>" width="80px;" alt=""></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex" data-bs-toggle="modal" data-bs-target="#editProcess<?php echo $data->process_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/process/delete_process/<?php echo $data->process_id; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="editProcess<?php echo $data->process_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit process data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/process/update_process" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $data->process_bg_image; ?>">
                                    <input type="hidden" class="form-control" name="process_id" value="<?php echo $data->process_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Process title</label>
                                    <input type="text" class="form-control" name="process_title" value="<?php echo $data->process_title;?>" placeholder="Process title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Process description</label>
                                    <textarea type="text" class="form-control summernote" name="process_description" placeholder="Process description" required><?php echo $data->process_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <img src="<?php echo base_url();?>assets/img/process/<?php echo $data->process_bg_image;?>" width="100%;" alt="">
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
    <div class="modal fade" id="addProcess" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add process item</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/process/add_process" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                        <div>
                        <label class="form-label">Process title</label>
                        <input type="text" class="form-control" name="process_title" placeholder="Process title" required>
                        </div>
                        <div>
                        <label class="form-label">Process description</label>
                        <textarea type="text" class="form-control summernote" name="process_description" placeholder="Process description" required></textarea>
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