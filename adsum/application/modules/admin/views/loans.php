
        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> Loan Applications List </h3>
                <!-- <a href="<?php echo base_url(); ?>admin/services/add_service" class="btn btn-outline-warning btn-sm float-right"> Add Service </a> -->
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Applicant Name</th>
                      <th>Applicant ID</th>
                      <th>Status</th>
                      <th>Phone Number</th>
                      <th>Requested Amount</th>
                      <th>Date Requested</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(empty($loans_data)):?>
                        <!-- <tr colspan="7" class="text text-center"> No Loan Applications here </tr> -->
                    <?php endif; ?>
                    <?php $application = array_reverse($loans_data);?>
                    <?php $count = 1; foreach($application as $data): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $data->borrower_surname." ".$data->borrower_names; ?></td>
                        <td><?php echo $data->borrower_id_number; ?></td>
                        <?php if($data->applicant_id == $new_applicant['applicant_id']): ?>
                        <td class="text text-center"><p class="badge badge-success">New</p></td>
                        <?php else: ?>
                            <td class="text text-center"><p class="badge badge-danger"> - </p></td>
                        <?php endif; ?>
                        <td><?php echo $data->borrower_phone_number_1; ?></td>
                        <td><?php echo number_format($data->loan_amount, 0); ?></td>
                        <td class="text text-warning"><small><?php echo $data->date_created; ?></small></td>
                        <!-- <td class="text text-center"><a href="<?php echo base_url(); ?>assets/img/loan_applications/<?php //echo $data->applicant_image; ?>"><img src="<?php echo base_url();?>assets/img/loan_applications/<?php //echo $data->applicant_image; ?>" width="70px" alt=""></a></td> -->
                        <td>
                            <a href="<?php echo base_url(); ?>admin/loans/create_application_pdf/<?php echo $data->applicant_id; ?>" class="badge badge-info" onclick="return confirm('Action will Open the following Application in a PDF file, press OK to continue !');" target="_blank">Generate PDF</a>
                            <!-- <a href="<?php echo base_url(); ?>admin/services/delete_service/<?php //echo $service->service_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this service, continue?');">Delete</a> -->
                        </td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="3">
                            <br>
                            <h6 class="text text-warning" style="padding-left: 20px;">Applicant Contacts</h6>
                            <p>
                                <strong class="text text-info">Name: <br></strong><small> <?php echo $data->borrower_surname." ".$data->borrower_names; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">ID Number: <br></strong><small> <?php echo $data->borrower_id_number; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Loan Amount: </strong><small> <?php echo number_format($data->loan_amount, 0)."/="; ?> </small>
                                <br>
                                <br>
                                <small><a class="text text-light" href="tel:<?php echo $data->borrower_phone_number_1; ?>"> <?php echo $data->borrower_phone_number_1; ?> </a></small>
                                <br>
                                <small><a class="text text-light" href="tel:<?php echo $data->borrower_phone_number_2; ?>"> <?php echo $data->borrower_phone_number_2; ?> </a></small>
                                <br>
                                <small><a class="text text-light" href="mailto:<?php echo $data->borrower_email_address; ?>" style="text-transform: lowercase;"> <?php echo $data->borrower_email_address; ?> </a></small>
                                <br>
                                <br>
                                <strong class="text text-info">Applicant Age: </strong><small> <?php echo $data->borrower_age; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Marital Status: <br></strong><small> <?php echo $data->borrower_marital_status; ?> </small>
                            </p>
                        </td>

                        <td colspan="3">
                            <br>
                            <h6 class="text text-warning" style="padding-left: 20px;">Applicant Address Info</h6>
                            <p>
                                <strong class="text text-info">Address: <br></strong><small> <?php echo $data->borrower_address; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">House Number: <br></strong><small> <?php echo $data->borrower_house_number; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Estate: <br></strong><small> <?php echo $data->borrower_estate; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Area: <br></strong><small> <?php echo $data->borrower_area; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Street: <br></strong><small> <?php echo $data->borrower_street; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Town: <br></strong><small> <?php echo $data->borrower_town; ?> </small>
                            </p>
                        </td>
                        <td colspan="2">
                            <br>
                            <h6 class="text text-warning" style="padding-left: 20px;">Postal Address</h6>
                            <p>
                                <strong class="text text-info">P.O Box: <br></strong><small> <?php echo $data->borrower_pobox; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Postal Code: <br></strong><small> <?php echo $data->borrower_postal_code; ?> </small>
                                <br>
                                <br>
                                <strong class="text text-info">Postal Town: <br></strong><small> <?php echo $data->borrower_postal_town; ?> </small>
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