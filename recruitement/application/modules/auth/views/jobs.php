<form action="<?php echo base_url();?>auth/jobs/update_jobs_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Team: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Jobs background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $jobs_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="jobs_header_id" value="<?php echo $jobs_header['jobs_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page header</label>
          <input type="text" class="form-control" name="header_title" value="<?php echo $jobs_header['header_title'];?>" placeholder="Page header" required>
        </div>
        <div>
          <label class="form-label">Jobs top header</label>
          <input type="text" class="form-control" name="jobs_top_title" value="<?php echo $jobs_header['jobs_top_title'];?>" placeholder="Jobs top header" required>
        </div>
        <div>
          <label class="form-label">Jobs main header</label>
          <input type="text" class="form-control" name="jobs_main_title" value="<?php echo $jobs_header['jobs_main_title'];?>" placeholder="Jobs main header" required>
        </div>
          

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
            <div class="container">
                <label class="form-label">Current background image</label>
                <img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/bg/<?php echo $jobs_header['header_bg'];?>" width="100%;" alt="">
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
    <h5 class="fw-black">Jobs: <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addJob">Add job</button></small> <small><button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addCategory">Add Category</button></small> <small><button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#openCategoriesList">Open Job Categorie</button></small> </h5>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Job Title</th>
            <th scope="col">Job Description</th>
            <th scope="col">Job Image</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php $jb = array_reverse($jobs); ?>
          <?php foreach($jb as $data): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $data->job_title; ?></h6></td>
              <td><div align="justify"><h6 class="mb-0"><?php echo $data->job_description; ?></h6></td>
              <td><a href="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $data->job_image; ?>" target="_blank"><img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $data->job_image; ?>" width="50px;" alt=""></a></td>
              <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex" data-bs-toggle="modal" data-bs-target="#editJob<?php echo $data->job_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/jobs/delete_job/<?php echo $data->job_id; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="editJob<?php echo $data->job_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Job data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/jobs/update_job" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-5">
                              <div class="vstack gap-3">
                                  <div>
                                  <label class="form-label">Update Image</label>
                                  <input type="file" class="form-control" name="userfile">
                                  </div>
                              </div>
                              </div>

                              <div class="col-md-7">
                              <div class="vstack gap-3">
                                  <div>
                                  <label class="form-label">Select Job Category</label>
                                    <select name="category_id" class="form-control" id="">
                                      <option selected value="<?php echo $data->category_id; ?>"><?php echo $data->category_name;?></option>
                                      <?php foreach($categories as $cat): ?>
                                      <option value="<?php echo $cat->category_id; ?>"><?php echo $cat->category_name; ?></option>
                                      <?php endforeach; ?>
                                    </select>
                                  </div>
                              </div>
                              </div>

                              <div class="col-md-12">
                                <div class="vstack gap-3">
                                  <div>
                                    <input type="hidden" class="form-control" name="job_id" value="<?php echo $data->job_id; ?>">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $data->job_image; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Job title</label>
                                    <input type="text" class="form-control" name="job_title" value="<?php echo $data->job_title;?>" placeholder="Job title" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Job description</label>
                                    <textarea class="form-control" name="job_description" placeholder="Job description" required><?php echo $data->job_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <a href="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $data->job_image; ?>" target="_blank"><img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $data->job_image;?>" width="100%;" alt=""></a>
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






<!-- Add Job -->
<div class="col-md-6">
    <div class="modal fade" id="addJob" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add job</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/jobs/add_jobs" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-5">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose Image</label>
                        <input type="file" class="form-control" name="userfile">
                        </div>
                    </div>
                    </div>

                    <div class="col-md-7">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Select Job Category</label>
                          <select name="category_id" class="form-control" id="">
                            <option selected disabled>Categories</option>
                            <?php foreach($categories as $data): ?>
                            <option value="<?php echo $data->category_id; ?>"><?php echo $data->category_name; ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                    </div>
                    </div>

                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Job title</label>
                        <input type="text" class="form-control" name="job_title" placeholder="Job title" required>
                        </div>
                        <div>
                        <label class="form-label">Job description</label>
                        <textarea class="form-control" name="job_description" placeholder="Job description" required></textarea>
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
<!-- Add Job -->




<!-- Add Category -->
<div class="col-md-6">
    <div class="modal fade" id="addCategory" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/jobs/add_category" method="POST" enctype="multipart/form-data">
                <div class="row g-5">

                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="category_name" placeholder="Category Name" required>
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
<!-- Add Category -->




<!-- Open Categories list -->
<div class="col-md-6">
    <div class="modal fade" id="openCategoriesList" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Job Categories</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            


              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th scope="col">±</th>
                      <th scope="col">Job Description</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; ?>
                    <?php foreach($categories as $category): ?>
                      <tr>
                      <form action="<?php echo base_url();?>auth/jobs/update_category" method="POST" enctype="multipart/form-data">
                        <td><h6 class="mb-0"><?php echo $count++; ?></h6></td>
                        <td>
                          <input type="text" name="category_name" class="form-control" value="<?php echo $category->category_name; ?>">
                          <input type="hidden" name="id" class="form-control" value="<?php echo $category->category_id; ?>">
                        </td>
                        <td class="align-middle">
                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                            <button type="submit" class="btn btn-outline-success d-flex btn-sm"> Update</button>
                              <a onclick="return confirm('NOTE: Action will detele the following Category, press OK to continue !');" href="<?php echo base_url();?>auth/jobs/delete_category/<?php echo $category->category_id; ?>" class="btn btn-outline-danger d-flex btn-sm btn-sm">
                              Delete
                              </a>
                          </div>
                          
                        </div>
                        </td>
                      </form>
                      </tr>
                    <?php endforeach; ?>

                  </tbody>
                </table>
              </div>




            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <!-- <button type="button" class="btn btn-primary">Awesome</button> -->
            </div>
        </div>
        </div>
    </div>
</div>
<!-- Open Categories list -->