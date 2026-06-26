

<div class="row m-t-sm">

<div class="col-md-12">
    <div class="panel panel-filled">

        <div class="panel-body">

            <div class="row">

                <!-- <div class="col-md-3">
                    <table class="table small m-t-sm">
                        <tbody>
                        <tr>
                            <td> <strong class="c-white">Email</strong> </td>
                            <td> : <?php //echo $company['company_email'];?> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Phone</strong> </td>
                            <td> : <?php //echo $company['company_phone'];?> </td>
                        </tr>
                        </tbody>
                    </table>
                </div> -->
                <div class="col-md-9">
                    <div>
                        <div class="row">

                            <div class="col-lg-4 rounded">
                                <center>
                                    <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                    <a href="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $company['company_logo'];?>" target="_blank">
                                        <img style="border-radius: 10%; border: 1px;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/company_logos/<?php echo $company['company_logo'];?>" width="200px">
                                    </a>
                                </center>
                            </div>
                            <div class="col-lg-8">
                                <h2 class="m-t-xs m-b-none"> <?php echo $company['company_name'];?> </h2>
                                <small> <?php echo $company['company_description'];?> </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 m-t-sm">
                <span class="c-white">
                    Quick Contact
                </span>
                    <br>
                    <div class="btn-group m-t-sm">
                        <a href="mailto:<?php echo $company['company_email'];?>" class="btn btn-default btn-sm"><i class="fa fa-envelope"></i> Email </a>
                        <a href="tel:<?php echo $company['company_phone'];?>" class="btn btn-default btn-sm"><i class="fa fa-phone"></i> Call </a>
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
                <h4> Company Info</h4>

                <div class="v-timeline vertical-container">
                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Contact Info</h2>
                                <p><a class="system_color_text" href="tel:<?php echo $company['company_phone'];?>"><i class="fa fa-phone system_color_text"></i> <?php echo $company['company_phone'];?> </a></p>
                                <p><a class="system_color_text" href="mailto:<?php echo $company['company_email'];?>"><i class="fa fa-envelope system_color_text"></i> <?php echo $company['company_email'];?> </a></p>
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
                                <p> <strong>Country: </strong> <?php echo $company['our_country_name'];?></p>
                                <p> <strong>Location: </strong> <?php echo $company['company_address'];?></p>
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
                            <i class="pe-7s-ticket"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Company Status</h2>
                                <?php if($company['company_status'] == 1){ ?>
                                    <p class="label label-success"> We have an agreement </p>
                                <?php }elseif($company['company_status'] == 0){?>
                                    <p class="label label-warning"> No agreement yet </p>
                                <?php }elseif($company['status'] == 0){?>
                                    <p class="label label-warning"> No agreement yet </p>
                                <?php }elseif($company['status'] == 2){?>
                                    <p class="label label-danger"> Agreement Closed </p>
                                <?php }else{?>
                                    <p class="label label-default"> Undefined company </p>
                                <?php }?>
                            </div>
                        </div>
                    </div>

                    <div class="vertical-timeline-block">
                        <div class="vertical-timeline-icon">
                            <i class="pe-7s-ticket"></i>
                        </div>
                        <div class="vertical-timeline-content">
                            <div class="p-sm">
                                <h2>Company Category</h2>
                                <?php if($company['category_access'] == 2){ ?>
                                    <p class="label label-success"> Employer </p>
                                <?php }elseif($company['category_access'] == 1){?>
                                    <p class="label label-primary"> Colleague </p>
                                <?php }else{?>
                                    <p class="label label-default"> Undefined company </p>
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
                                <h2>Registered Date & Time</h2>
                                <p>Registered at: <span class="text system_color_text"><?php echo $company['date_created']; ?></span> </p>
                            </div>
                            <div class="p-sm">
                                <h2>Agreement Date</h2>
                                <p>Agreed at: <span class="text system_color_text"><?php echo $company['date_of_agreement']; ?></span> </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>