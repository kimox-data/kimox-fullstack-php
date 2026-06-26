
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-filled">
                    <div class="panel-body">
                        <center>
                        <form method="post" action="<?php // echo base_url();?>jbs/enroll" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="input-group">
                                    <?php if($this->session->userdata('master_logged_in')): ?>
                                        <?php if($this->session->userdata('user_access') == 1): ?>
                                            <select id="country_select" class="select2_demo_1 form-control form-control" name="country_id" style="width: 100%" required />
                                                <option selected disabled >Our Countries</option>
                                                <?php foreach($our_countries->result() as $country): ?>
                                                <option value="<?php echo $country->our_country_id; ?>" data-toggle="modal" data-target="#decideModalCountry<?php echo $country->our_country_id; ?>"><?php echo $country->our_country_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php endif; ?>
                                        <?php if($this->session->userdata('user_access') == 2): ?>
                                            <select id="country_select" class="select2_demo_1 form-control form-control" name="country_id" style="width: 100%" required />
                                                <option selected disabled >Our Countries</option>
                                                <?php foreach($our_countries->result() as $country): ?>
                                                <option value="<?php echo $country->our_country_id; ?>" data-toggle="modal" data-target="#decideModalCountry<?php echo $country->our_country_id; ?>"><?php echo $country->our_country_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="input-group">
                                        <!-- <input id="update_active_id" type="text" value="<?php //// echo $latest_job['job_id']; ?>" class="form-control" placeholder="Update job ID" disabled/> -->
                                        <div class="input-group-append">
                                            <?php if($this->session->userdata('master_logged_in')): ?>
                                                <?php if($this->session->userdata('user_access') == 1): ?>
                                                    <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalJob"  style="border-bottom-left-radius: 4px; border-top-left-radius: 4px;">Add Job</button>
                                                    <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalCountry">Add Country</button>
                                                    <!-- <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalJobCategory">Add Job Category</button> -->
                                                <?php endif; ?>
                                                <?php if($this->session->userdata('user_access') == 2): ?>
                                                    <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalJob"  style="border-bottom-left-radius: 4px; border-top-left-radius: 4px;">Add Job</button>
                                                    <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalCountry">Add Country</button>
                                                    <!-- <button class="btn btn-outline-secondary" type="button" id="button-addon2" data-toggle="modal" data-target="#addModalJobCategory">Add Job Category</button> -->
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        </center>
                    </div>
                </div>
            </div>

        </div>





<div class="row">
    <div class="col-md-4">
        <div class="panel-group">
            <ul class="list-unstyled nav nav-tabs">
                <?php foreach($jobs->result() as $job): ?>
                    <li class="panel panel-filled support-question">
                        <a href="#jobType<?php echo $job->job_id; ?>" data-toggle="tab" class="nav-link">
                            <div class="panel-body">
                                <p class="font-bold c-white"><?php echo $job->job_title; ?> 
                                <?php if($this->session->userdata('master_logged_in')): ?>
                                    <?php if($this->session->userdata('user_access') == 1): ?>
                                        <i class="fa fa-cog fa-spin" style="float: right;" data-toggle="modal" data-target="#decideModalJob<?php echo $job->job_id; ?>"></i>
                                    <?php endif; ?>
                                    <?php if($this->session->userdata('user_access') == 2): ?>
                                        <i class="fa fa-cog fa-spin" style="float: right;" data-toggle="modal" data-target="#decideModalJob<?php echo $job->job_id; ?>"></i>
                                    <?php endif; ?>
                                <?php endif; ?>
                                </p>
                                <p>
                                    Country : <span class="text system_color_text"> <?php echo $job->our_country_name; ?></span>
                                </p>
                                <p>
                                   Company : <span class="text system_color_text"> <?php echo $job->company_name; ?></span>
                                </p>
                            </div>
                        </a>
                    </li>
                    <?php
                        include('includes/modals/decide.php');
                        include('includes/modals/edit.php');
                        include('includes/modals/delete.php');
                    ?>
                <?php endforeach; ?>
                <?php foreach($our_countries->result() as $country): ?>
                    <?php
                        include('includes/modals/decide_country.php');
                        include('includes/modals/edit_country.php');
                        //include('includes/modals/delete_country.php');
                    ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

<div class="col-md-8">

<div class="panel">
        <div class="panel-body">
            <div class="tab-content">
            <?php foreach($jobs->result() as $job): ?>

                <div id="jobType<?php echo $job->job_id; ?>" class="tab-pane">
                    <h3>
                        <?php echo $job->job_title; ?> <span class="text system_color_text"> / <?php echo $job->company_name; ?> / <?php echo $job->our_country_name; ?></span>
                    </h3>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <p>
                                    <img src="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $job->job_image; ?>" width="100%" alt="">
                                </p>
                            </div>
                            <div class="col-lg-12">
                                <div class="containter" style="width: 100%; overflow: hidden;">
                                    <?php echo $job->job_description; ?>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <!-- <h4 class="text text-center"><u>Requirements</u></h4> -->
                                <!-- <ul class="list">
                                    <?php //if(!$job->requirement_1 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_1; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_2 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_2; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_3 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_3; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_4 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_4; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_5 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_5; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_6 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_6; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_7 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_7; ?></h5></li><?php //}?>
                                    <?php //if(!$job->requirement_8 == ''){ ?><li class="list-style"><h5><?php //echo $job->requirement_8; ?></h5></li><?php //}?>
                                </ul> -->
                            </div>
                        </div>
   
                    </div>
                </div>
                <?php endforeach; ?>
            </div>




        </div>

    </div>

</div>

</div>
