<form action="<?php echo base_url();?>auth/services/update_services_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Services: header section</h5>
    </div>
    
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Services background image</label>
          <input type="file" class="form-control" name="userfile" placeholder="Home background image">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $services_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $services_header['service_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page title</label>
          <input type="text" class="form-control" name="header_title" value="<?php echo $services_header['header_title'];?>" placeholder="Page title" required>
        </div>
        <div>
          <label class="form-label">Top services header</label>
          <input type="text" class="form-control" name="services_top_title" value="<?php echo $services_header['services_top_title'];?>" placeholder="Top services header" required>
        </div>
        <div>
            <label class="form-label">Main services header</label>
            <input type="text" class="form-control" name="services_main_title" value="<?php echo $services_header['services_main_title'];?>" placeholder="Main services header" required>
        </div>
          

      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/services/bg/<?php echo $services_header['header_bg'];?>" width="100%;" alt="">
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


<!--  Our history data  -->
<div class="row g-5">
  <div class="col-12">
    <!-- <hr> -->
    <h3 class="fw-black">Our services <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addService">Add one</button></small></h3>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Service Title</th>
            <th scope="col">Service Description</th>
            <th scope="col">Service Image</th>
            <th scope="col">Date Created</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($services as $service): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $service->service_title; ?></h6></td>
              <td><small class="text-secondary"><?php echo $service->service_description; ?></small></td>
              <td class="align-middle"><img src="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image;?>" width="100px" alt=""></td>
              <td><small class="text-secondary"><?php echo $service->date_created; ?></small></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex btn-sm" data-bs-toggle="modal" data-bs-target="#exampleCenteredService<?php echo $service->service_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/services/delete_services/<?php echo $service->service_id; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="exampleCenteredService<?php echo $service->service_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Service</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/services/update_service" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $service->service_image; ?>">
                                    <input type="hidden" class="form-control" name="service_id" value="<?php echo $service->service_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Service title</label>
                                    <input type="text" class="form-control" name="service_title" value="<?php echo $service->service_title;?>" placeholder="Service Title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Service Description</label>
                                    <textarea class="form-control summernote" name="service_description" placeholder="Service Description" required><?php echo $service->service_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <a href="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image;?>" width="100%;" alt=""></a>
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
    <div class="modal fade" id="addService" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Service</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/services/add_service" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                        <div>
                        <label class="form-label">Service title</label>
                        <input type="text" class="form-control" name="service_title" placeholder="Service Title" required>
                        </div>
                        <div>
                        <label class="form-label">Service Description</label>
                        <textarea class="form-control summernote" name="service_description" placeholder="Service Description" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Service</button>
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