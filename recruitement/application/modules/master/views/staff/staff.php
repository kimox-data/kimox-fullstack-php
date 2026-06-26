

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <a id="updateStaffIdd" style="padding: 20px;"></a>
                <div class="panel-tools">
                    <?php if($this->session->userdata('master_logged_in')): ?>
                        <?php if($this->session->userdata('user_access') == 1): ?>
                        <a class="" data-toggle="modal" data-target="#enrollModalStaff" style="padding: 20px;"><small>Add One</small></a>
                        <?php endif; ?>
                        <?php if($this->session->userdata('user_access') == 2): ?>
                        <a class="" data-toggle="modal" data-target="#enrollModalStaff" style="padding: 20px;"><small>Add One</small></a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <a class="panel-toggle"><i class="fa fa-chevron-up"></i></a>
                </div>
            </div>
            <div class="panel-body">
                <table id="tableExample3" class="table table-striped table-hover table-responsive-sm">
                    <thead>
                    <tr>
                        <th class="hide-column">#</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Phone Number</th>
                        <th class="hide-column">Photo</th>
                        <th class="hide-column">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1 ?>
                    <?php foreach($staff->result() as $staff): ?>
                    
                    <tr>
                        <td class="hide-column"><?php echo $count++; ?></td>
                        <td><?php echo $staff->first_name.' '.$staff->last_name; ?></td>
                        <td><?php echo $staff->gender; ?></td>
                        <td><?php echo $staff->date_of_birth; ?></td>
                        <td><?php echo $staff->phone; ?></td>
                        <td class="text text-center hide-column"><img  style="border-radius: 50%;" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $staff->image; ?>" width="34px" alt="No Photo"></td>
                        <td class="text text-center hide-column">
                        <div class="btn-group">
                            <a href="<?php echo base_url();?>master/staff/view/<?php echo $staff->stf_id; ?>" class="btn btn-outline-info btn-xs" type="button">Info</a>
                            <?php if($this->session->userdata('master_logged_in')): ?>
                                <?php if($this->session->userdata('user_access') == 1): ?>
                                    <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#editModalStaff<?php echo $staff->stf_id; ?>" type="button">Edit</button>
                                    <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalStaff<?php echo $staff->stf_id; ?>"type="button">Del</button>
                                <?php endif; ?>
                                <?php if($this->session->userdata('user_access') == 2): ?>
                                    <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#editModalStaff<?php echo $staff->stf_id; ?>" type="button">Edit</button>
                                    <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalStaff<?php echo $staff->stf_id; ?>"type="button">Del</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        </td>
                        <?php
                            include('includes/modals/edit.php');
                            include('includes/modals/delete.php');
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