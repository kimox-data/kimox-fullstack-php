

<div class="row m-t-sm">

<div class="col-md-12">
    <div class="panel panel-filled">

        <div class="panel-body">

            <div class="row">
                <div class="col-md-6">
                    <div>
                        <div class="row">

                            <div class="col-lg-4 rounded">
                                <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <a href="<?php echo base_url(); ?>master_assets/assets/files/img/recruites_img/<?php echo $recruite['image'];?>" target="_blank">
                                        <img style="border-radius: 10%; border: 1px;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/recruites_img/<?php echo $recruite['image'];?>" width="200px">
                                    </a>
                                </center>
                            </div>
                            <div class="col-lg-8">
                                <h2 class="m-t-xs m-b-none"> <?php echo $recruite['first_name']." ".$recruite['last_name'];?> </h2>
                                <small> <?php echo $recruite['description'];?> </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <table class="table small m-t-sm">
                        <tbody>
                        <tr>
                            <td> <strong class="c-white">Gender</strong> </td>
                            <td> : <?php echo $recruite['gender'];?> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">DoB</strong> </td>
                            <td> : <?php echo $recruite['date_of_birth'];?></td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">ID / NIN</strong> </td>
                            <td> : <?php echo $recruite['nin'];?> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Passport </strong> </td>
                            <td> : <?php echo $recruite['passport_number'];?> </td>
                        </tr>
                        <tr>
                            <?php if(!empty($transfer_history)){ ?>
                                <?php if(!empty($host)): ?>
                                <td  colspan="2" class="text text-center"> <a href="#transfered" class="btn btn-default btn-sm" data-toggle="modal" data-target="#transfer<?php echo $recruite['rec_id']; ?>"> <?php echo $recruite['first_name']." ".$recruite['last_name'];?> <br><span class="text text-success">was transfered to</span> <i class="pe-7s-check text-success"></i> <br> <?php echo $host['host_name']; ?>  </a> </td>
                                <?php endif; ?>
                            <?php }else{ ?>
                                <?php if($this->session->userdata('master_logged_in')): ?>
                                    <?php if($this->session->userdata('user_access') == 1): ?>
                                        <td  colspan="2" class="text text-center"> <a href="#!" class="btn btn-default btn-sm" data-toggle="modal" data-target="#transferM<?php echo $recruite['rec_id']; ?>"> <span class="text system_color_text">Transfer</span> <?php echo $recruite['first_name']." ".$recruite['last_name'];?> <i class="pe-7s-less fa-spin system_color_text"></i>  </a> </td>
                                    <?php endif; ?>
                                    <?php if($this->session->userdata('user_access') == 2): ?>
                                        <td  colspan="2" class="text text-center"> <a href="#!" class="btn btn-default btn-sm" data-toggle="modal" data-target="#transferM<?php echo $recruite['rec_id']; ?>"> <span class="text system_color_text">Transfer</span> <?php echo $recruite['first_name']." ".$recruite['last_name'];?> <i class="pe-7s-less fa-spin system_color_text"></i>  </a> </td>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php } ?>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-3 m-t-sm">
                <span class="c-white">
                    Quick Contact
                </span>
                    <br>
                    <div class="btn-group m-t-sm">
                        <a href="mailto:<?php echo $recruite['email'];?>" class="btn btn-default btn-sm"><i class="fa fa-envelope"></i> Email </a>
                        <a href="tel:<?php echo $recruite['phone'];?>" class="btn btn-default btn-sm"><i class="fa fa-phone"></i> Call </a>
                        <?php if(!empty($certificates['certificate_title'])){ ?>
                        <a href="<?php echo base_url(); ?>master_assets/assets/files/certificates/recruite_cv/<?php echo $certificates['certificate_title'];?>" class="btn btn-default btn-sm"><i class="fa fa-file"></i> CV </a>
                        <?php }else{ ?>
                        <a href="<?php echo base_url(); ?>master/errors/error_404" class="btn btn-default btn-sm"><i class="fa fa-file"></i> CV </a>
                        <?php } ?>
                    </div>
                </div>


            </div>

        </div>
    </div>
</div>
</div>


<div class="row">

    <div class="col-md-6">
        <div class="panel">
            <div class="panel-body">
                <h4> Other Info</h4>

                <div class="v-timeline vertical-container">
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Contact Info</h2>
                                <p><a class="system_color_text" href="tel:<?php echo $recruite['phone'];?>"><i class="fa fa-phone system_color_text"></i> <?php echo $recruite['phone'];?> </a></p>
                                <p><a class="system_color_text" href="mailto:<?php echo $recruite['email'];?>"><i class="fa fa-envelope system_color_text"></i> <?php echo $recruite['email'];?> </a></p>
                            </div>
                        </div>
                    </div>
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="pe-7s-map-marker"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Address Info</h2>
                                <p> <strong>Country: </strong> <?php echo $recruite['country_name'];?></p>
                                <p> <strong>Location: </strong> <?php echo $recruite['address'];?></p>
                            </div>
                        </div>
                    </div>
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-money"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Requested Job</h2>
                                <p> <strong>Country: </strong> <span class="text system_color_text"> <?php echo $recruite['our_country_name'];?></span></p>
                                <p> <strong>Job Title: </strong> <span class="text system_color_text"> <?php echo $recruite['job_title'];?></span></p>
                                <p> <strong>Company: </strong> <span class="text system_color_text"><a class="text system_color_text" href="<?php echo base_url();?>master/companies/view/<?php echo $recruite['company_id'];?>"><?php echo $recruite['company_name'];?></a></span></p>
                                <?php //if(!empty($pay['paid_amount'])){ ?>
                                <p> <strong>Total Input: </strong> <span class="text system_color_text"> <?php echo number_format($recruite['input'], 2);?></span></p>
                                <p> <strong>Paid Amount: </strong> <span class="text system_color_text"> <?php if($paid_amount['paid_amount'] != null){ echo number_format($paid_amount['paid_amount'], 2); }else{ echo number_format(0, 2);}?></span></p>
                                <p> <strong>Balance: </strong> <span class="text system_color_text"> <?php echo number_format($recruite['input']-$paid_amount['paid_amount'], 2);?></span></p>
                                <?php //}else{ ?>
                                <!-- <p><span class="label label-primary"> you have to make atleast a single payment...</span></p> -->
                                <?php //} ?>
                            </div>
                        </div>
                    </div>

                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-money"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Payment History</h2>
                                <?php foreach($payment_history->result() as $payment): ?>
                                    <?php if($payment->rec_id == $recruite['rec_id']){ ?>
                                        <p> <strong>Date: </strong> <span class="text system_color_text"> <?php echo $payment->date_paid;?> </span></p>
                                        <p> <strong>Amount Paid: </strong> <span class="text system_color_text"> <?php echo number_format($payment->paid_amount, 2);?></span></p>
                                        <p> <strong>Balance: </strong> <span class="text system_color_text"> <?php echo number_format($payment->balance, 2);?></span></p>
                                        <p class="text text-center">---</p>
                                    <?php } ?>
                                <?php endforeach; ?>
                                <center>
                                    <?php //if(!empty($payments)){ ?>
                                    <a href="<?php echo base_url();?>master/recruites/payment_history/<?php echo $recruite['rec_id'];?>" class="link link-center system_color_text">View Payment History</a>
                                    <?php //} ?>
                                </center>
                            </div>
                        </div>
                    </div>


                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-money"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <center>
                                    <?php //if(!empty($payments)){ ?>
                                        <a href="<?php echo base_url();?>master/recruites/view/<?php echo $recruite['rec_id']-1;?>" class="link link-center system_color_text">PREV</a> | 
                                        <a href="<?php echo base_url();?>master/recruites/view/<?php echo $recruite['rec_id']+1;?>" class="link link-center system_color_text">NEXT</a>
                                    <?php //} ?>
                                </center>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>




    <div class="col-md-6">
        <div class="panel">
            <div class="panel-body">
                <h4> Other Info</h4>

                <div class="v-timeline vertical-container">
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="pe-7s-study"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Education Info</h2>
                                <p>
                                    <strong>Education Level: </strong> <?php echo $recruite['education_level'];?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="pe-7s-ticket"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Recruite Status</h2>
                                <?php if($recruite['status'] == 1){ ?>
                                    <p class="label label-success"> Recruite Transfered </p>
                                <?php }elseif($recruite['status'] == 0){?>
                                    <p class="label label-warning"> Recruite On Pending </p>
                                <?php }elseif($recruite['status'] == 2){?>
                                    <p class="label label-primary"> Request Aborted </p>
                                <?php }else{?>
                                    <p class="label label-default"> Undefined Status </p>
                                <?php }?>
                            </div>
                        </div>
                    </div>

                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Registered Date</h2>
                                <p>Registered at: <span class="text system_color_text"><?php echo $recruite['date_created']; ?></span> </p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if(!empty($host)): ?>
                    <div class="vertical-timeline-block" id="transfered">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-users text-success"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Employer / Host Details</h2>
                                <p>Employer Name: <span class="text system_color_text"><?php echo $host['host_name']; ?></span> </p>
                                <p>Country: <span class="text system_color_text"><?php echo $recruite['our_country_name']; ?></span> </p>
                                <p>Physical Address: <br><span class="text system_color_text"><?php echo $host['host_physical_address']; ?></span> </p>
                                <p>Phone Number: <a href="tel:<?php echo $host['host_phone_number']; ?>"><span class="text system_color_text"><?php echo $host['host_phone_number']; ?></span></a> </p>
                                <p>Other Number: <a href="tel:<?php echo $host['host_phone_number_2']; ?>"><span class="text system_color_text"><?php echo $host['host_phone_number_2']; ?></span></a> </p>
                                <p>Email Address: <a href="mailto:<?php echo $host['host_email']; ?>"><span class="text system_color_text"><?php echo $host['host_email']; ?></span></a> </p>
                                <p>Employer Description: <br><small class="text system_color_text"><?php echo $host['host_description']; ?></small> </p>
                                <!-- <center>
                                    <div class="row">
                                        <div class="col-lg-12">
                                        <p class="text text-center">---</p>
                                        <a href="<?php //echo base_url();?>recruites/host_details/<?php //echo $host['host_id'];?>" class="link link-center">View Employer Details</a>
                                        </div>
                                    </div>
                                </center> -->
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
    $transfer = "includes/modals/transfer.php";
    include($transfer);
?>