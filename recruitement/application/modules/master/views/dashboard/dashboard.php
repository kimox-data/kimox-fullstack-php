


<!-- Main Page Body -->
<div class="row">

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-users fa-rotate-0 system_color_text_text dashboard-card-main-icon system_color_text"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php if(!empty($count_pending_recruites)){ echo $count_pending_recruites;}else{ echo 0;} ?> </h2>

                <div class="small">Pending Recruites</div>
                <?php //if(!empty($last_recruite['date_created'])){ ?>
                <!-- <div class="slight m-t-sm"><i class="fa fa-clock-o"> </i> Last Register: <span class="c-white"><?php //echo $last_recruite['date_created']; ?></span></div> -->
                <?php //} ?>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-users fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php if(!empty($count_transfered_recruites)){ echo $count_transfered_recruites;}else{ echo 0;} ?> </h2>

                <div class="small">Transfered Recruites</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-light fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_jobs; ?> </h2>
                    

                <div class="small">Jobs</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-user fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_staff_members; ?> </h2>
                    

                <div class="small">Staff Members</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-global fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_countries; ?> </h2>

                <div class="small">Countries</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-culture fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_employers; ?> </h2>

                <div class="small">Employers</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-like2 fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_partners; ?> </h2>

                <div class="small">Partners</div>
            </div>
        </div>
    </div>


    <!-- The second set of columns -->
    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-file fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_certificates; ?> </h2>

                <div class="small">Certificates / CV's</div>
            </div>
        </div>
    </div>

    <!-- <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-graph1 fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php echo $count_fransfers; ?> </h2>
                    

                <div class="small">Daily Transfers</div>
                <div class="slight m-t-sm"><i class="fa fa-clock-o"> </i> Last Transfer: <span class="c-white"><?php echo $last_transfer['transfer_date']; ?></span></div>
            </div>
        </div>
    </div> -->

    <!-- <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-cash fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>

                    <h2 class="m-b-none"> <?php //echo $count_pending_recruites; ?> 0 </h2>

                <div class="small">Daily Payments</div>
                <div class="slight m-t-sm"><i class="fa fa-clock-o"> </i> Updated: <span class="c-white">04:00am</span></div>
            </div>
        </div>
    </div> -->
    <?php if($this->session->userdata('master_logged_in')): ?>
        <?php if($this->session->userdata('user_access') == 1): ?>
            <div class="col-lg-3 col-xs-6">
                <div class="panel panel-filled">
                    <div class="panel-body">
                            <div class="pull-right text-right" style="line-height: 14px">
                                <small><span class="c-white"><i class="pe-7s-cash fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                            </div>
                            
                            <h3 class="m-b-none"> <?php if(!empty($calculate_amount['input'])){ echo number_format($calculate_amount['input']);}else{ echo 0; } ?> </h3>

                        <div class="small">Total Amount</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <div class="panel panel-filled">
                    <div class="panel-body">
                            <div class="pull-right text-right" style="line-height: 14px">
                                <small><span class="c-white"><i class="fa fa-money fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                            </div>
                            
                            <h3 class="m-b-none"> <?php if(!empty($calculate_pay['paid_amount'])){ echo number_format($calculate_pay['paid_amount']); }else{echo number_format(0);} ?> </h3>

                        <div class="small">Today's Payments</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if($this->session->userdata('user_access') == 2): ?>
            <div class="col-lg-3 col-xs-6">
                <div class="panel panel-filled">
                    <div class="panel-body">
                            <div class="pull-right text-right" style="line-height: 14px">
                                <small><span class="c-white"><i class="pe-7s-cash fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                            </div>
                            
                            <h3 class="m-b-none"> <?php if(!empty($calculate_amount['input'])){ echo number_format($calculate_amount['input']);}else{ echo 0; } ?> </h3>

                        <div class="small">Total Amount</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-xs-6">
                <div class="panel panel-filled">
                    <div class="panel-body">
                            <div class="pull-right text-right" style="line-height: 14px">
                                <small><span class="c-white"><i class="fa fa-money fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                            </div>
                            
                            <h3 class="m-b-none"> <?php if(!empty($calculate_pay['paid_amount'])){ echo number_format($calculate_pay['paid_amount']);}else{echo number_format(0);} ?> </h3>

                        <div class="small">Today's Payments</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="col-lg-3 col-xs-6">
        <div class="panel panel-filled">
            <div class="panel-body">
                    <div class="pull-right text-right" style="line-height: 14px">
                        <small><span class="c-white"><i class="pe-7s-less fa-spin fa-rotate-0 system_color_text dashboard-card-main-icon"> </i></span></small>
                    </div>
                    
                    <h3 class="m-b-none"> <?php echo $count_daily_transfers; ?></h3>

                <div class="small">Today's Transfers</div>
            </div>
        </div>
    </div>

</div>



<div class="row">

<div class="col-md-12">
        <div class="panel panel-filled panel-c-success">
            <div class="panel-heading">
                <div class="panel-tools">
                    <a class="panel-toggle"><i class="fa fa-chevron-up"></i></a>
                    <!-- <a class="panel-close"><i class="fa fa-times"></i></a> -->
                </div>
                Todo List (Reminder): <small>Add your next task here</small>
            </div>
            <div class="panel-body">

                <div class="row">
                    <?php foreach($todo_list->result() as $todo): ?>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_id') == $todo->user_id): ?>
                                <div class="col-lg-12">
                                    <!-- <span class="label label-default label-lg"><?php //echo $todo->todo_list_item; ?></span> -->
                                    <a href="<?php echo base_url();?>master/dashboard/deleteTodo/<?php echo $todo->todo_id; ?>" class="btn btn-default btn-xs system_color_button_outline" onclick="return confirm('You are about to delete this item, click OK to continue');"><?php echo $todo->todo_list_item; ?></a><br><br>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
            </div>

            <div class="panel-footer">
                <form method="post" action="<?php echo base_url();?>master/dashboard/addTodo" enctype="multipart/form-data">
                    <div class="input-group">
                        <input type="text" name="todo_list_item" class="form-control form-control-sm" required>
                        <button class="btn btn-sm system_color_button_outline">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <?php if(!empty($base_country)){?>
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="view-header">
                    <div class="header-title">
                        <h3>Key Countries</h3>
                    </div>
                </div>
                <hr>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-filledr">

                    <div class="panel-body">
                        <div class="text-center">
                        <?php if(empty($our_countries->result())){ ?>
                            <span class="m-r-lg"><span class="c-accent system_color_text">No Countries listed yet</span></span>
                        <?php }?>
                        <?php foreach($our_countries->result() as $country): ?>
                            <span class="m-r-lg"><?php echo $country->main_country_name_short; ?><i class="fa fa-long-arrow-right"></i> <span class="c-accent system_color_text"><?php echo $country->country_name_short; ?></span></span>
                        <?php endforeach;?>
                        <hr />
                        </div>
                        <div id="arc_map"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php }else{ ?>
    <?php if($this->session->userdata('master_logged_in')): ?>
    <?php if($this->session->userdata('user_access') == 1): ?>
    <div class="col-md-12">
        <center>
            <div class="panel panel-filled panel-c-success">
                <div class="panel-heading">
                    <small class="text system_color_text">Please add base Country to load a map here !</small>
                </div>
                <div class="panel-heading">
                    <button class="btn btn-sm system_color_button_outline" data-toggle="modal" data-target="#addBaseCoutry">Add base country</button>
                </div>
            </div>
        </center>
    </div>
    <?php endif; ?>
    <?php endif; ?>
    <?php }?>


</div>



    <!-- Vendor scripts -->
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/d3/d3.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/topojson/topojson.min.js"></script>
<script src="<?php echo base_url(); ?>master_assets/assets/vendor/datamaps/datamaps.world.min.js"></script>

<!-- App scripts -->
<script src="scripts/luna.js"></script>

<script>
    $(document).ready(function () {

        var arc_map = new Datamap({
            element: document.getElementById("arc_map"),
            responsive: true,
            fills: {
                defaultFill: "#3B3D46",
                active: "<?php echo $system['system_color']; ?>",
                uga: "<?php echo $system['system_color']; ?>"
            },
            geographyConfig: {
                highlightOnHover: true,
                borderWidth: 0
            },
            data: {
                UGA: {fillKey: "<?php echo strtolower($base_country['base_country_short_name']); ?>"},
                <?php foreach($our_countries->result() as $country): ?>
                    <?php echo $country->country_name_short; ?>: {fillKey: "active"},
                <?php endforeach;?>
            }
        });
        arc_map.arc(
                [
                    <?php foreach($our_countries->result() as $country): ?>
                    { origin: '<?php echo $base_country['base_country_short_name']; ?>', destination: '<?php echo $country->country_name_short; ?>'},
                    <?php endforeach;?>
                ],
                { strokeColor: '<?php echo $system['system_color']; ?>', strokeWidth: 1, arcSharpness: 2}
        );

    });
</script>