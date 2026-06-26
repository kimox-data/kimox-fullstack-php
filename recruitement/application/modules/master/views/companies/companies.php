

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <a style="padding: 20px;"></a>
                <div class="panel-tools">
                    <?php if($this->session->userdata('master_logged_in')): ?>
                        <?php if($this->session->userdata('user_access') == 1): ?>
                            <a class="" data-toggle="modal" data-target="#addModalNewCompany" style="padding: 20px;"><small>Register One</small></a>
                        <?php endif; ?>
                        <?php if($this->session->userdata('user_access') == 2): ?>
                            <a class="" data-toggle="modal" data-target="#addModalNewCompany" style="padding: 20px;"><small>Register One</small></a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <a class="panel-toggle"><i class="fa fa-chevron-up"></i></a>
                    <!-- <a class="panel-close"><i class="fa fa-times"></i></a> -->
                    <!-- <a class="panel-close"><i class="fa fa-plus"></i>Add one</a> -->
                </div>
            </div>
            <div class="panel-body">
                <table id="tableExample3" class="table table-striped table-hover table-responsive-sm">
                    <thead>
                    <tr>
                        <th class="hide-column">#</th>
                        <th>Company Name</th>
                        <th>Company Phone</th>
                        <th>Date Registered</th>
                        <th>Company Logo</th>
                        <th>Category</th>
                        <th class="hide-column">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1 ?>
                    <?php foreach($companies->result() as $company): ?>
                    
                    <tr>
                        <td class="hide-column"><?php echo $count++; ?></td>
                        <td><?php echo $company->company_name; ?></td>
                        <td><?php echo $company->company_phone; ?></td>
                        <td><?php echo $company->date_created; ?></td>
                        <td class="text text-center hide-column"><img  style="border-radius: 50%;" src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $company->company_logo; ?>" width="34px" alt="No Photo"></td>
                        <td><?php if($company->category_access == 2){ echo "<p class='label label-success'> Employer </p>"; }elseif($company->category_access == 1){ echo "<p class='label label-primary'> Colleague </p>"; }else{echo "<p class='label label-danger'> Undefined company </p>";}?></td>
                        <td class="text text-center hide-column">
                        <div class="btn-group">
                            <a href="<?php echo base_url();?>master/companies/view/<?php echo $company->company_id; ?>" class="btn btn-outline-info btn-xs" type="button">Info</a>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#editModalCompany<?php echo $company->company_id; ?>" type="button">Edit</button>
                                <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalCompany<?php echo $company->company_id; ?>"type="button">Del</button>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#editModalCompany<?php echo $company->company_id; ?>" type="button">Edit</button>
                                <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalCompany<?php echo $company->company_id; ?>"type="button">Del</button>
                            <?php endif; ?>
                        <?php endif; ?>
                        </div>
                        </td>
                        <?php
                            include('includes/modals/edit_company.php');
                            include('includes/modals/delete_company.php');
                        ?>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

            <?php
                // include('includes/modals/enroll.php');
            ?>