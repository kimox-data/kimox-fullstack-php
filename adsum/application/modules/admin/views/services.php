<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> Services Header Section </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/services/update_service_header/<?php echo $services_header['service_header_background_image']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-9">
        <div class="row">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Services Background <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                    <input type="hidden" name="header_id" value="<?php echo $services_header['service_header_id']; ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Page Title <span class="text text-warning">*</span></label>
                    <input type="text" name="service_header_title" value="<?php echo $services_header['service_header_title']; ?>" class="form-control" placeholder="Page Title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Services Header <span class="text text-warning">*</span></label>
                    <input type="text" name="service_header" value="<?php echo $services_header['service_header']; ?>" class="form-control" placeholder="Services Header" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <!-- <label for=""> Eligibility Title <span class="text text-warning">*</span></label> -->
                    <input type="hidden" name="service_header_eligibility_title" value="<?php echo $services_header['service_header_eligibility_title']; ?>" class="form-control" placeholder="Eligibility Title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <!-- <label for=""> Requirements Title <span class="text text-warning">*</span></label> -->
                    <input type="hidden" name="service_header_requirements_title" value="<?php echo $services_header['service_header_requirements_title']; ?>" class="form-control" placeholder="Requirements Title" style="border-radius: 0px;">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12 text text-center">
                <label for="">Current service background</label>
                <img src="<?php echo base_url();?>assets/img/services/bg/<?php echo $services_header['service_header_background_image']; ?>" width="200px" alt="">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-lg-12 text text-center">
                <button type="submit" class="btn btn-outline-warning">Update Content</button>
            </div>
        </div>
    </div>
    
</div>
</form>

<div class="row">
    <div class="col-lg-12">
        <hr>
            <h4 class="page-header text-center text-muted">Services list</h4>
        <hr>
    </div>
</div>



        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> Services List </h3>
                <a href="<?php echo base_url(); ?>admin/services/add_service" class="btn btn-outline-warning btn-sm float-right"> Add Service </a>
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Service Name</th>
                      <th>Interest rate</th>
                      <th>Date Created</th>
                      <th>Image</th>
                      <th>Options</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($services as $service): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $service->service_title; ?></td>
                        <td><?php echo $service->interest_rate; ?></td>
                        <td class="text text-warning"><small><?php echo $service->date_created; ?></small></td>
                        <td class="text text-center"><a href="<?php echo base_url(); ?>assets/img/services/<?php echo $service->service_image; ?>"><img src="<?php echo base_url();?>assets/img/services/<?php echo $service->service_image; ?>" width="70px" alt=""></a></td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/services/edit_service/<?php echo $service->service_id; ?>" class="badge badge-info" onclick="return confirm('You\'re about to edit this service, continue?'); ">Edit</a>
                            <a href="<?php echo base_url(); ?>admin/services/delete_service/<?php echo $service->service_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this service, continue?');">Delete</a>
                        </td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="6">
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Main Description</h5>
                            <p>
                                <?php echo $service->service_description?>
                            </p>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Sub Description</h5>
                            <p>
                                <?php echo $service->service_sub_description?>
                            </p>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Service Features Description</h5>
                            <p>
                                <?php echo $service->service_features_description?>
                            </p>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>