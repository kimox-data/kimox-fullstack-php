<form action="<?php echo base_url();?>auth/employers/update_employers_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Employers: header section</h5>
    </div>
    
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Employers background image</label>
          <input type="file" class="form-control" name="userfile" placeholder="Employers background image">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $employers_header['header_bg'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $employers_header['companies_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Page title</label>
          <input type="text" class="form-control" name="header_title" value="<?php echo $employers_header['header_title'];?>" placeholder="Page title" required>
        </div>
        <div>
          <label class="form-label">Top employers header</label>
          <input type="text" class="form-control" name="employers_top_title" value="<?php echo $employers_header['employers_top_title'];?>" placeholder="Top employers header" required>
        </div>
        <div>
            <label class="form-label">Main employers header</label>
            <input type="text" class="form-control" name="employers_main_title" value="<?php echo $employers_header['employers_main_title'];?>" placeholder="Main employers header" required>
        </div>
        <div>
            <label class="form-label">Main employers header</label>
            <textarea class="form-control summernote" name="employers_description" placeholder="Description" required><?php echo $employers_header['employers_description'];?></textarea>
        </div>
          

      </div>
    </div>
    <div class="col-md-6">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/employers/bg/<?php echo $employers_header['header_bg'];?>" width="100%;" alt="">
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
    <!-- <h3 class="fw-black">Employers 'List' <small><button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployer">Add one</button></small></h3> -->
    <h3 class="fw-black">Employers 'List' <small><a href="<?php echo base_url();?>master/companies" class="btn btn-outline-primary btn-sm">Add one</a></small></h3>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">Description</th>
            <th scope="col">Image</th>
            <th scope="col">Date</th>
            <!-- <th scope="col">Action</th> -->
          </tr>
        </thead>
        <tbody>

          <?php $count = 1; ?>
          <?php foreach($employers as $employer): ?>
            <tr>
              <td><h6 class="mb-0"><?php echo $employer->company_name; ?></h6></td>
              <td><small class="text-secondary"><?php echo $employer->company_description; ?></small></td>
              <td class="align-middle"><img src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $employer->company_logo;?>" width="100px" alt=""></td>
              <td><small class="text-secondary"><?php echo $employer->date_created; ?></small></td>



              <!-- <td class="align-middle">
                  <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button type="button" class="btn btn-light d-flex btn-sm" data-bs-toggle="modal" data-bs-target="#editEmployer<?php echo $employer->employer_id; ?>">
                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </button>
                    <a onclick="return confirm('NOTE: Action will detele all data for this item, press OK to continue !');" href="<?php echo base_url();?>auth/employers/delete_employer/<?php echo $employer->employer_id; ?>/<?php echo $employer->employer_logo; ?>" class="btn btn-light d-flex btn-sm btn-danger">
                        <svg class="text-muted" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="col-md-6">
                <div class="modal fade" id="editEmployer<?php echo $employer->employer_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Employer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        
                      <form action="<?php echo base_url();?>auth/employers/update_employer" method="POST" enctype="multipart/form-data">
                          <div class="row g-5">
                              
                              <div class="col-md-8">
                                <div class="vstack gap-3">
                                  <div>
                                    <label class="form-label">Choose image</label>
                                    <input type="file" class="form-control" name="userfile">
                                    <input type="hidden" class="form-control" name="current_image" value="<?php echo $employer->employer_logo; ?>">
                                    <input type="hidden" class="form-control" name="employer_id" value="<?php echo $employer->employer_id; ?>">
                                  </div>
                                  <div>
                                    <label class="form-label">Employer Name</label>
                                    <input type="text" class="form-control" name="employer_name" value="<?php echo $employer->employer_name;?>" placeholder="Employer Name" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Employer Phone</label>
                                    <input type="text" class="form-control" name="employer_phone" value="<?php echo $employer->employer_phone;?>" placeholder="Employer Phone" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Employer Email</label>
                                    <input type="email" class="form-control" name="employer_email" value="<?php echo $employer->employer_email;?>" placeholder="Employer Email" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Country</label>
                                    <input type="text" class="form-control" name="country" value="<?php echo $employer->country;?>" placeholder="Country" required>
                                  </div>
                                  <div>
                                    <label class="form-label">Employer Address</label>
                                    <textarea class="form-control" name="employer_address" placeholder="Employer Address" required><?php echo $employer->employer_address;?></textarea>
                                  </div>
                                  <div>
                                    <label class="form-label">Employer Description</label>
                                    <textarea class="form-control summernote" name="employer_description" placeholder="Employer Description" required><?php echo $employer->employer_description;?></textarea>
                                  </div>
                                    
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="vstack gap-3">
                                  <div>
                                    <div class="container">
                                      <label class="form-label">Current image</label>
                                      <a href="<?php echo base_url();?>assets/img/employers/<?php echo $employer->employer_logo;?>" target="_blank"><img src="<?php echo base_url();?>assets/img/employers/<?php echo $employer->employer_logo;?>" width="100%;" alt=""></a>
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
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </td> -->
            </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
    </div>
  </div>

</div>





<!-- <div class="col-md-6">
    <div class="modal fade" id="addEmployer" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Employer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/employers/add_employer" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Choose image</label>
                        <input type="file" class="form-control" name="userfile" required>
                        </div>
                        <div>
                        <label class="form-label">Employer Name</label>
                        <input type="text" class="form-control" name="employer_name" placeholder="Employer Name" required>
                        </div>
                        <div>
                        <label class="form-label">Employer Phone</label>
                        <input type="text" class="form-control" name="employer_phone" placeholder="Employer Phone" required>
                        </div>
                        <div>
                        <label class="form-label">Employer Email</label>
                        <input type="email" class="form-control" name="employer_email" placeholder="Employer Email" required>
                        </div>
                        <div>
                        <label class="form-label">Country</label>
                        <input type="text" class="form-control" name="country" placeholder="Country" required>
                        </div>
                        <div>
                        <label class="form-label">Employer Address</label>
                        <textarea class="form-control" name="employer_address" placeholder="Employer Address" required></textarea>
                        </div>
                        <div>
                        <label class="form-label">Employer Description</label>
                        <textarea class="form-control summernote" name="employer_description" placeholder="Employer Description" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Employer</button>
                        </div>
                    </div>
                    </div>

                </div>
                </form>


            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
        </div>
    </div>
</div> -->