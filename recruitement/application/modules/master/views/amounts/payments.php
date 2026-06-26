

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-filled">
            <div class="panel-heading">
                <a style="padding: 20px;"></a>
                <div class="panel-tools">
                    <?php if($this->session->userdata('master_logged_in')): ?>
                        <?php if($this->session->userdata('user_access') == 1): ?>
                        <a class="" data-toggle="modal" data-target="#payAmountModal" style="padding: 20px;"><small>Make Payment</small></a>
                        <?php endif; ?>
                        <?php if($this->session->userdata('user_access') == 2): ?>
                        <a class="" data-toggle="modal" data-target="#payAmountModal" style="padding: 20px;"><small>Make Payment</small></a>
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
                        <!-- <th class="hide-column">#</th> -->
                        <th>Image</th>
                        <th>Recruite Name</th>
                        <th>Requested Job</th>
                        <th>Requested Country</th>
                        <th>Total Input</th>
                        <th>Paid Amount</th>
                        <th>Balance</th>
                        <th class="hide-column">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1 ?>
                    <?php foreach($payments->result() as $payment): ?>
                    
                    <tr>
                        <!-- <td class="hide-column"><?php //echo $count++; ?></td> -->
                        <td><img  style="border-radius: 50%;" src="<?php echo base_url();?>master_assets/assets/files/img/recruites_img/<?php echo $payment->image; ?>" width="34px" alt="No Photo"></td>
                        <td><a class="system_color_text" href="<?php echo base_url(); ?>master/recruites/view/<?php echo $payment->rec_id; ?>"><?php echo $payment->first_name." ".$payment->last_name; ?></a></td>
                        <td><?php echo $payment->job_title; ?></td>
                        <td><?php echo $payment->our_country_name; ?></td>
                        <td><?php echo number_format($payment->input, 2); ?></td>
                        <td><?php echo number_format($payment->paid_amount, 2); ?></td>
                        <td><?php echo number_format($payment->balance, 2); ?></td>
                       <td class="text text-center hide-column">
                        <div class="btn-group">
                            <!-- <a href="<?php //echo base_url();?>payments/view/<?php //echo $payment->payment_id; ?>" class="btn btn-outline-info btn-xs" type="button">Info</a> -->
                            <!-- <button class="btn btn-outline-warning btn-xs" data-toggle="modal" data-target="#updatepaymentModal<?php //echo $payment->payment_id; ?>" type="button">Edit</button> -->
                            <?php if($this->session->userdata('master_logged_in')): ?>
                                <?php if($this->session->userdata('user_access') == 1): ?>
                                    <button class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#deleteModalPay<?php echo $payment->pay_id; ?>"type="button">Del</button>
                                <?php else: ?>
                                    <button class="btn btn-outline-danger btn-xs" type="button">No action</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        </td>
                        <?php
                            //include('includes/modals/update_payments.php');
                            include('includes/modals/delete_pay.php');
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