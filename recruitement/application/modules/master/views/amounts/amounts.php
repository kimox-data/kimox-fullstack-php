

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <a style="padding: 20px;"></a>
                <div class="panel-tools">
                <?php if($this->session->userdata('master_logged_in')): ?>
                    <?php if($this->session->userdata('user_access') == 1): ?>
                    <a class="" data-toggle="modal" data-target="#customizeAmountModal" style="padding: 20px;"><small>Add One</small></a>
                    <?php endif; ?>
                    <?php if($this->session->userdata('user_access') == 2): ?>
                    <a class="" data-toggle="modal" data-target="#customizeAmountModal" style="padding: 20px;"><small>Add One</small></a>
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
                        <th>Input Amount</th>
                        <th>Salary Range</th>
                        <th>Jop Type</th>
                        <th>Country</th>
                        <th class="hide-column">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1 ?>
                    <?php foreach($amounts->result() as $amount): ?>
                    
                    <tr>
                        <td class="hide-column"><?php echo $count++; ?></td>
                        <td><?php echo number_format($amount->input, 2); ?></td>
                        <td><?php echo number_format($amount->salary_range, 2); ?></td>
                        <td><?php echo $amount->job_title; ?></td>
                        <td><?php echo $amount->our_country_name; ?></td>
                        <td class="text text-center hide-column">
                        <div class="btn-group">
                            <!-- <a href="<?php //echo base_url();?>amounts/view/<?php //echo $amount->payment_id; ?>" class="btn btn-outline-info btn-xs" type="button">Info</a> -->
                            <?php if($this->session->userdata('master_logged_in')): ?>
                                <?php if($this->session->userdata('user_access') == 1): ?>
                                    <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#updateAmountModal<?php echo $amount->payment_id; ?>" type="button">Edit</button>
                                    <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalAmounts<?php echo $amount->payment_id; ?>"type="button">Del</button>
                                <?php else: ?>
                                    <button class="btn btn-outline-danger btn-xs" type="button">No action</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        </td>
                        <?php
                            include('includes/modals/update_amounts.php');
                            include('includes/modals/delete_amounts.php');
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