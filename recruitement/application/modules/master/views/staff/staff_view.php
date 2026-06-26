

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
                                    <a href="<?php echo base_url();?>assets/files/img/staff_img/<?php echo $staff['image'];?>" target="_blank">
                                        <img style="border-radius: 10%; border: 1px;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $staff['image'];?>" width="200px">
                                    </a>
                                </center>
                            </div>
                            <div class="col-lg-8">
                                <h2 class="m-t-xs m-b-none"> <?php echo $staff['first_name']." ".$staff['last_name'];?> </h2>
                                <small> <?php echo $staff['description'];?> </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <table class="table small m-t-sm">
                        <tbody>
                        <tr>
                            <td> <strong class="c-white">Gender</strong> </td>
                            <td> : <?php echo $staff['gender'];?> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Date of Birth</strong> </td>
                            <td> : <?php echo $staff['date_of_birth'];?></td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">National ID</strong> </td>
                            <td> : <?php echo $staff['nin'];?> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Staff ID</strong> </td>
                            <td> : <?php echo $staff['staff_id'];?> </td>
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
                        <a href="mailto:<?php echo $staff['email'];?>" class="btn btn-default btn-sm"><i class="fa fa-envelope"></i> Email </a>
                        <a href="tel:<?php echo $staff['phone'];?>" class="btn btn-default btn-sm"><i class="fa fa-phone"></i> Call </a>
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
                                <p><a class="system_color_text" href="tel:<?php echo $staff['phone'];?>"><i class="fa fa-phone system_color_text"></i> <?php echo $staff['phone'];?> </a></p>
                                <p><a class="system_color_text" href="mailto:<?php echo $staff['email'];?>"><i class="fa fa-envelope system_color_text"></i> <?php echo $staff['email'];?> </a></p>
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
                                <p> <strong>Country: </strong> <?php echo $staff['country_name'];?></p>
                                <p> <strong>Location: </strong> <?php echo $staff['address'];?></p>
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
                                <h2>Staff Status</h2>
                                <?php if($staff['status'] == 1){ ?>
                                    <p class="label label-success"> Working with Us </p>
                                <?php }elseif($staff['status'] == 0){?>
                                    <p class="label label-warning"> No longer Working with Us </p>
                                <?php }else{?>
                                    <p class="label label-default"> Undefined Staff </p>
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
                                <p>Registered at: <span class="text system_color_text"><?php echo $staff['date_created']; ?></span> </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>