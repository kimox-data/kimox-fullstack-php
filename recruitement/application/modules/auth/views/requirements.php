<form action="<?php echo base_url();?>auth/requirements/update_header" method="POST" enctype="multipart/form-data">
<div class="row g-5">

    <div class="col-lg-12">
      <h5 class="fw-black">Requirements: header section</h5>
    </div>
    
    <div class="col-md-8">
      <div class="vstack gap-3">
        <div>
          <label class="form-label">Requirements header background image</label>
          <input type="file" class="form-control" name="userfile">
          <input type="hidden" class="form-control" name="current_image" value="<?php echo $header['header_bg'];?>">
          <input type="hidden" class="form-control" name="id" value="<?php echo $header['requirement_header_id'];?>">
        </div>
        <div>
          <label class="form-label">Main Header</label>
          <input type="text" class="form-control" name="main_title" value="<?php echo $header['main_title'];?>" placeholder="Main Header" required>
        </div>
        <div>
          <label class="form-label">Requirements Header</label>
          <input type="text" class="form-control" name="requirements_title" value="<?php echo $header['requirements_title'];?>" placeholder="Requirements Header" required>
        </div>
        <div>
          <label class="form-label">Benefits Header</label>
          <input type="text" class="form-control" name="benefits_title" value="<?php echo $header['benefits_title'];?>" placeholder="Benefits Header" required>
        </div>
        <div>
          <label class="form-label">Offers Header</label>
          <input type="text" class="form-control" name="offers_title" value="<?php echo $header['offers_title'];?>" placeholder="Offers Header" required>
        </div>

      </div>
    </div>
    <div class="col-md-4">
      <div class="vstack gap-3">
        <div>
          <div class="container">
            <label class="form-label">Current background image</label>
            <img src="<?php echo base_url();?>assets/img/requirements/bg/<?php echo $header['header_bg'];?>" width="100%;" alt="">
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




<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-2 g-5 g-sm-4">




    <div class="col">
        <div class="card">
            <div class="card-header p-3">
            <svg class="mb-2" width="4em" height="4em" viewbox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                <line x1="12" y1="22.08" x2="12" y2="12" />
            </svg>
            <h4 class="mb-2"><?php echo $header['requirements_title'];?></h4>
            </div>
            <div class="card-body">

            <ul class="list-unstyled small mb-0">
                <?php foreach($requirements as $rq): ?>
                <li>
                <svg class="me-2 text-success" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <strong><?php echo $rq->requirement; ?></strong> <br> <div class="pull-right"> <small class="badge bg-primary"><a class="text text-white" href="#!" data-bs-toggle="modal" data-bs-target="#editRequirement<?php echo $rq->requirement_id; ?>">Edit</a></small> <small class="badge bg-danger"><a class="text text-white" onclick="return confirm('NOTE: Action will delete this Item from the list, press OK to Delete !');" href="<?php echo base_url();?>auth/requirements/delete_item/requirements/requirement/<?php echo $rq->requirement_id; ?>">Delete</a></small> <hr></div>
                </li>
                <!-- Requirements -->
                <div class="col-md-6">
                    <div class="modal fade" id="editRequirement<?php echo $rq->requirement_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Requirement</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            
                            <form action="<?php echo base_url();?>auth/requirements/update_item" method="POST" enctype="multipart/form-data">
                                <div class="row g-5">
                                    
                                    <div class="col-md-12">
                                    <div class="vstack gap-3">
                                        <div>
                                        <label class="form-label">Requirement</label>
                                        <input type="hidden" name="table" value="tbl_requirements">
                                        <input type="hidden" name="id" value="requirement_id">
                                        <input type="hidden" name="caller" value="<?php echo $rq->requirement_id; ?>">
                                        <input type="hidden" name="column" value="requirement">
                                        <textarea class="form-control" name="item" placeholder="Requirement" required><?php echo $rq->requirement; ?></textarea>
                                        </div>
                                        
                                    </div>
                                    </div>

                                    <div class="col-md-6">
                                    <div class="vstack gap-3">
                                        <div>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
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
                <!-- Requirements -->
                <?php endforeach; ?>
            </ul>
            </div>
            <div class="card-footer text-center p-3">
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#addRequirement">Add Requirement</button>
            </div>
        </div>
    </div>






    <div class="col">
        <div class="card border border-success">
            <div class="card-header p-3">
            <svg class="mb-2 text-success" width="4em" height="4em" viewbox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <line x1="16.5" y1="9.4" x2="7.5" y2="4.21" />
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                <line x1="12" y1="22.08" x2="12" y2="12" />
            </svg>
            <h4 class="text-success mb-2"><?php echo $header['benefits_title'];?></h4>
            </div>
            <div class="card-body">

            <ul class="list-unstyled small mb-0">

                <?php foreach($benefits as $bn): ?>
                <li>
                <svg class="me-2 text-success" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <strong><?php echo $bn->benefit; ?></strong> <br> <div class="pull-right"> <small class="badge bg-primary"><a class="text text-white" href="#!" data-bs-toggle="modal" data-bs-target="#editBenefit<?php echo $bn->benefit_id; ?>">Edit</a></small> <small class="badge bg-danger"><a class="text text-white" onclick="return confirm('NOTE: Action will delete this Item from the list, press OK to Delete !');" href="<?php echo base_url();?>auth/requirements/delete_item/benefits/benefit/<?php echo $bn->benefit_id; ?>">Delete</a></small> <hr></div>
                </li>

                <!-- Benefits -->
                <div class="col-md-6">
                    <div class="modal fade" id="editBenefit<?php echo $bn->benefit_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Benefit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            
                            <form action="<?php echo base_url();?>auth/requirements/update_item" method="POST" enctype="multipart/form-data">
                                <div class="row g-5">
                                    
                                    <div class="col-md-12">
                                    <div class="vstack gap-3">
                                        <div>
                                        <label class="form-label">Benefit</label>
                                        <input type="hidden" name="table" value="tbl_benefits">
                                        <input type="hidden" name="id" value="benefit_id">
                                        <input type="hidden" name="caller" value="<?php echo $bn->benefit_id; ?>">
                                        <input type="hidden" name="column" value="benefit">
                                        <textarea class="form-control" name="item" placeholder="Benefit" required><?php echo $bn->benefit; ?></textarea>
                                        </div>
                                        
                                    </div>
                                    </div>

                                    <div class="col-md-6">
                                    <div class="vstack gap-3">
                                        <div>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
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
                <!-- Benefits -->
                <?php endforeach; ?>

            </ul>
            </div>
            <div class="card-footer text-center p-3">
            <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addBenefit">Add Benefit</button>
            </div>
        </div>
    </div>







    <div class="col">
        <div class="card">
            <div class="card-header p-3">
            <svg class="mb-2 text-primary" width="4em" height="4em" viewbox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 2 7 12 12 22 7 12 2" />
                <polyline points="2 17 12 22 22 17" />
                <polyline points="2 12 12 17 22 12" />
            </svg>
            <h4 class="text-primary mb-2"><?php echo $header['offers_title'];?></h4>
            </div>
            <div class="card-body">

            <ul class="list-unstyled small mb-0">

                <?php foreach($offers as $of): ?>
                <li>
                <svg class="me-2 text-success" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <strong><?php echo $of->offer; ?></strong> <br> <div class="pull-right"> <small class="badge bg-primary"><a class="text text-white" href="#!" data-bs-toggle="modal" data-bs-target="#editOffer<?php echo $of->offer_id; ?>">Edit</a></small> <small class="badge bg-danger"><a class="text text-white" onclick="return confirm('NOTE: Action will delete this Item from the list, press OK to Delete !');" href="<?php echo base_url();?>auth/requirements/delete_item/offers/offer/<?php echo $of->offer_id; ?>">Delete</a></small> <hr></div>
                </li>

                <!-- Offers -->
                <div class="col-md-6">
                    <div class="modal fade" id="editOffer<?php echo $of->offer_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleCenteredModalLabel">Edit Offer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            
                            <form action="<?php echo base_url();?>auth/requirements/update_item" method="POST" enctype="multipart/form-data">
                                <div class="row g-5">
                                    
                                    <div class="col-md-12">
                                    <div class="vstack gap-3">
                                        <div>
                                        <label class="form-label">Offer</label>
                                        <input type="hidden" name="table" value="tbl_offers">
                                        <input type="hidden" name="id" value="offer_id">
                                        <input type="hidden" name="caller" value="<?php echo $of->offer_id; ?>">
                                        <input type="hidden" name="column" value="offer">
                                        <textarea class="form-control" name="item" placeholder="Offer" required><?php echo $of->offer; ?></textarea>
                                        </div>
                                        
                                    </div>
                                    </div>

                                    <div class="col-md-6">
                                    <div class="vstack gap-3">
                                        <div>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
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
                <!-- Offers -->
                <?php endforeach; ?>

            </ul>
            </div>
            <div class="card-footer text-center p-3">
            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addOffer">Add Offer</button>
            </div>
        </div>
    </div>
</div>










<!-- Requirements -->
<div class="col-md-6">
    <div class="modal fade" id="addRequirement" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Requirement</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/requirements/add_item" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Requirement</label>
                        <input type="hidden" name="table" value="tbl_requirements">
                        <input type="hidden" name="column" value="requirement">
                        <textarea class="form-control" name="item" placeholder="Requirement" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Requirement</button>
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
<!-- Requirements -->



<!-- Benefits -->
<div class="col-md-6">
    <div class="modal fade" id="addBenefit" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Benefit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/requirements/add_item" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Benefit</label>
                        <input type="hidden" name="table" value="tbl_benefits">
                        <input type="hidden" name="column" value="benefit">
                        <textarea class="form-control" name="item" placeholder="Benefit" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Benefit</button>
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
<!-- Benefits -->

<!-- Offers -->
<div class="col-md-6">
    <div class="modal fade" id="addOffer" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleCenteredModalLabel">Add Offer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            <form action="<?php echo base_url();?>auth/requirements/add_item" method="POST" enctype="multipart/form-data">
                <div class="row g-5">
                    
                    <div class="col-md-12">
                    <div class="vstack gap-3">
                        <div>
                        <label class="form-label">Offer</label>
                        <input type="hidden" name="table" value="tbl_offers">
                        <input type="hidden" name="column" value="offer">
                        <textarea class="form-control" name="item" placeholder="Offer" required></textarea>
                        </div>
                        
                    </div>
                    </div>

                    <div class="col-md-6">
                    <div class="vstack gap-3">
                        <div>
                        <button type="submit" class="btn btn-primary">Add Offer</button>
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
<!-- Offers -->