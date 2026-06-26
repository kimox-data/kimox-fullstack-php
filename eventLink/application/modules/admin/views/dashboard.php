<div class="container mt-4">
    <h1 class="color-primary text-center mb-4"><?= $title; ?></h1>
    <?php if($this->session->userdata('role') == 'Admin'): ?>
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?= $count_events; ?></h2>
                <i class="fa fa-4x fa-calendar primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Events</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-5">
                <h2 class="counter"><?= $count_users; ?></h2>
                <i class="fa fa-4x fa-users primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Users</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-4">
                <h2 class="counter"><?= $count_event_categories; ?></h2>
                <i class="fa fa-4x fa-th-large primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Event Categories</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-3">
                <h2 class="counter"><?= $count_public_subscriptions; ?></h2>
                <i class="fa fa-4x fa-bell primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Subscriptions</p>
            </div>
        </div>
    </div>






    <section class="ms-component-section">
        <h4 class="section-title no-margin-top"><?php echo strtoupper($this->session->userdata('role'));?></h4>

        <div class="card">
            <ul class="nav nav-tabs nav-tabs-full nav-tabs-4 shadow-2dp" role="tablist">
                <li class="nav-item"><a class="nav-link withoutripple active" href="component-horizontal-tabs.html#home2" aria-controls="home2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-settings"></i> <span class="d-none d-sm-inline">All Events</span></a></li>
                <li class="nav-item"><a class="nav-link withoutripple" href="component-horizontal-tabs.html#profile2" aria-controls="profile2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-account"></i> <span class="d-none d-sm-inline">All Users</span></a></li>
                <li class="nav-item"><a class="nav-link withoutripple" href="component-horizontal-tabs.html#messages2" aria-controls="messages2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-settings"></i> <span class="d-none d-sm-inline">All Categories</span></a></li>
                <li class="nav-item"><a class="nav-link withoutripple" href="component-horizontal-tabs.html#settings2" aria-controls="settings2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-settings"></i> <span class="d-none d-sm-inline">All Public Subscriptions</span></a></li>
            </ul>

            <div class="card-body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade active show" id="home2">

                    <div class="card">
                        <div class="table-responsive" style="overflow-x: auto;">
                            <table class="table table-no-border table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Event Title</th>
                                        <th>Event Status</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($all_events as $event): ?>
                                    <tr>
                                        <td><?php echo $event->event_title; ?></td>
                                        <td><?php echo $event->event_status; ?></td>
                                        <td><?php echo $event->event_start_date . ' — ' . $event->event_start_time; ?></td>
                                        <td><?php echo $event->event_end_date . ' — ' . $event->event_end_time; ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-raised dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="zmdi zmdi-chevron-down right only"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                    <li class="dropdown-header"><a href="<?php echo base_url();?>admin/delete_event/<?php echo $event->event_id; ?>/<?php echo $event->event_image; ?>" class="btn btn-danger">Delete Event</a></li>
                                                    <li class="dropdown-header"><a href="<?php echo base_url();?>admin/activate_event/<?php echo $event->event_id; ?>" class="btn btn-success">Activate Event</a></li>
                                                    <li role="separator" class="dropdown-divider"></li>
                                                </ul>
                                                <button type="button" class="btn btn-primary btn-raised">Actions</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="profile2">
                        <div class="card">
                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-no-border table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Email Address</th>
                                            <th>User Role</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($all_users as $user): ?>
                                        <tr>
                                            <td><?php echo $user->full_name; ?></td>
                                            <td><?php echo $user->username; ?></td>
                                            <td><?php echo $user->user_email; ?></td>
                                            <td><?php echo $user->role; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary btn-raised dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="zmdi zmdi-chevron-down right only"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/delete_user/<?php echo $user->user_id; ?>" class="btn btn-danger">Delete User</a></li>
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/change_role/Admin/<?php echo $user->user_id; ?>" class="btn btn-warning">Make User Admin</a></li>
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/change_role/Attendee/<?php echo $user->user_id; ?>" class="btn btn-primary">Make User Attendee</a></li>
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/change_role/Organizer/<?php echo $user->user_id; ?>" class="btn btn-success">Make User Organizer</a></li>
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/change_role/On_door/<?php echo $user->user_id; ?>" class="btn btn-info">User to Entrence</a></li>
                                                        <li role="separator" class="dropdown-divider"></li>
                                                    </ul>
                                                    <button type="button" class="btn btn-primary btn-raised">Actions</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="messages2">
                        <div class="card">
                            <div class="table-responsive" style="overflow-x: auto;">
                            <form autocomplete="off" action="<?php echo base_url();?>admin/add_category" method="POST">
                            <fieldset>
                                <div class="form-group label-floating">
                                    <div class="input-group">
                                        <input type="text" name="category_name" id="ms-form-user" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <button class="btn btn-raised btn-primary pull-left">Add Category</button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                                <table class="table table-no-border table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Category Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($all_categories as $category): ?>
                                        <tr>
                                            <td><?php echo strtoupper($category->category_name); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary btn-raised dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="zmdi zmdi-chevron-down right only"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/delete_category/<?php echo $category->category_id; ?>" class="btn btn-danger">Delete Event</a></li>
                                                        <li role="separator" class="dropdown-divider"></li>
                                                    </ul>
                                                    <button type="button" class="btn btn-primary btn-raised">Actions</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="settings2">
                        <div class="card">
                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-no-border table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Status</th>
                                            <th>Subscription Email</th>
                                            <th>Subscription Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($public_subscriptions as $public_sub): ?>
                                        <tr>
                                            <td><?php echo strtoupper($public_sub->sub_status); ?></td>
                                            <td><?php echo $public_sub->email; ?></td>
                                            <td><?php echo $public_sub->date_subscribed; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary btn-raised dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="zmdi zmdi-chevron-down right only"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                        <li class="dropdown-header"><a href="<?php echo base_url();?>admin/delete_subscription/<?php echo $public_sub->public_sub_id; ?>" class="btn btn-danger">Delete Subscription</a></li>
                                                        <li role="separator" class="dropdown-divider"></li>
                                                    </ul>
                                                    <button type="button" class="btn btn-primary btn-raised">Actions</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- card -->

    </section>



    <?php endif; ?>

    <?php if($this->session->userdata('role') == 'Organizer'): ?>
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?= $count_organizer_events; ?></h2>
                <i class="fa fa-4x fa-calendar primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Events</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-info card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?php echo number_format($amounts->total_standard_tickets); ?></h2>
                <i class="fa fa-4x fa-ticket primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Standard Tickets</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-success card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?php echo number_format($amounts->total_vip_tickets); ?></h2>
                <i class="fa fa-4x fa-ticket primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total VIP Tickets</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-warning card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?php echo number_format($amounts->total_vvip_tickets); ?></h2>
                <i class="fa fa-4x fa-ticket primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total VVIP Tickets</p>
            </div>
        </div>
        <!-- <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-primary card-body overflow-hidden text-center wow zoomInUp animation-delay-2">
                <h2 class="counter"><?php // echo number_format($amounts->total_standard_tickets+$amounts->total_vip_tickets+$amounts->total_vvip_tickets); ?></h2>
                <i class="fa fa-4x fa-ticket primary-color"></i>
                <p class="mt-2 no-mb lead small-caps">Total Tickets</p>
            </div>
        </div> -->
    </div>







    <section class="ms-component-section">
        <h4 class="section-title no-margin-top"><?php echo strtoupper($this->session->userdata('role'));?></h4>

        <div class="card">
            <ul class="nav nav-tabs nav-tabs-full nav-tabs-4 shadow-2dp" role="tablist">
                <li class="nav-item"><a class="nav-link withoutripple active" href="component-horizontal-tabs.html#home2" aria-controls="home2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-settings"></i> <span class="d-none d-sm-inline">My Events</span></a></li>
                <li class="nav-item"><a class="nav-link withoutripple" href="component-horizontal-tabs.html#profile2" aria-controls="profile2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-account"></i> <span class="d-none d-sm-inline">Users</span></a></li>
                <li class="nav-item"><a class="nav-link withoutripple" href="component-horizontal-tabs.html#messages2" aria-controls="messages2" role="tab" data-bs-toggle="tab"> <i class="zmdi zmdi-settings"></i> <span class="d-none d-sm-inline">All Categories</span></a></li>
            </ul>

            <div class="card-body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade active show" id="home2">

                    <div class="card">
                        <div class="table-responsive" style="overflow-x: auto;">
                            <table class="table table-no-border table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Event Title</th>
                                        <th>Event Status</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($all_events as $event): ?>
                                        <?php if($event->organizer_id == $this->session->userdata('user_id')): ?>
                                            <tr>
                                                <td><?php echo $event->event_title; ?> <i class="mr-1 zmdi zmdi-eye zmdi-hc-fw pull pull-right" data-bs-toggle="collapse" data-bs-target="#event_<?php echo $event->event_id; ?>" aria-expanded="false" aria-controls="event_<?php echo $event->event_id; ?>"></i></td>
                                                <td><?php echo $event->event_status; ?></td>
                                                <td><?php echo $event->event_start_date . ' — ' . $event->event_start_time; ?></td>
                                                <td><?php echo $event->event_end_date . ' — ' . $event->event_end_time; ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-primary btn-raised dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="zmdi zmdi-chevron-down right only"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                            <li class="dropdown-header">
                                                                <a class="btn btn-danger" data-bs-toggle="collapse" data-bs-target="#event_<?php echo $event->event_id; ?>" aria-expanded="false" aria-controls="event_<?php echo $event->event_id; ?>" >Delete Event</a>
                                                            </li>
                                                            <li class="dropdown-header">
                                                                <a href="<?php echo base_url();?>admin/activate_event/<?php echo $event->event_id; ?>" class="btn btn-success">Activate Event</a>
                                                            </li>
                                                            <li role="separator" class="dropdown-divider"></li>
                                                        </ul>
                                                        <button type="button" class="btn btn-primary btn-raised">Actions</button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Expandable Row -->
                                            <tr class="collapse" id="event_<?php echo $event->event_id; ?>">
                                                <td colspan="5">
                                                    <strong class="color-<?php echo $event->event_color; ?>">Description:</strong><br> <?php echo $event->event_description; ?><br>
                                                    <strong class="color-<?php echo $event->event_color; ?>">Location:</strong><br> <?php echo $event->event_location; ?><br>
                                                    <strong class="color-<?php echo $event->event_color; ?>">Tickets: </strong><br>
                                                    Standard: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->standard_tickets_quantity; ?> </span> 
                                                    VIP: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vip_tickets_quantity; ?></span> 
                                                    VVIP: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vvip_tickets_quantity; ?></span><br>
                                                    <strong class="color-<?php echo $event->event_color; ?>">Prices: </strong><br>
                                                    Standard: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->standard_ticket_price; ?></span> 
                                                    VIP: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vip_ticket_price; ?></span> 
                                                    VVIP: <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vvip_ticket_price; ?></span>
                                                    <hr class="color-dark">
                                                    <h4><strong class="color-<?php echo $event->event_color; ?>">Standard Amount Expected: </strong><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo number_format($event->standard_ticket_price*$event->standard_tickets_quantity, 2); ?> </span></h4>
                                                    <h4><strong class="color-<?php echo $event->event_color; ?>">VIP Amount Expected: </strong><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo number_format($event->vip_ticket_price*$event->vip_tickets_quantity, 2); ?> </span></h4>
                                                    <h4><strong class="color-<?php echo $event->event_color; ?>">VVIP Amount Expected: </strong><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo number_format($event->vvip_ticket_price*$event->vvip_tickets_quantity, 2); ?> </span></h4>
                                                    <hr class="color-dark">
                                                    <?php
                                                        $tickets = $event->standard_tickets_quantity + $event->vip_tickets_quantity + $event->vvip_tickets_quantity;
                                                        $prices = $event->standard_ticket_price + $event->vip_ticket_price + $event->vvip_ticket_price;
                                                        $total = $tickets * $prices;
                                                    ?>
                                                    <h3><strong class="color-<?php echo $event->event_color; ?>">Total Amount Expected: </strong><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo number_format($total, 2); ?> </span> <span class='pull pull-right'><a href="<?php echo base_url();?>admin/delete_event/<?php echo $event->event_id; ?>/<?php echo $event->event_image; ?>" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#myModalLabel7">Delete Event</a></span></h3>

                                                </td>
                                            </tr>


                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="profile2">
                        <div class="card">
                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-no-border table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($all_users as $user): ?>
                                            <?php if($user->role != 'Admin'): ?>
                                                <tr>
                                                    <td><?php echo $user->full_name; ?></td>
                                                    <?php if($user->user_id == $this->session->userdata('user_id')): ?>
                                                        <td><strong class="color-danger"><?php echo 'THIS IS YOU'; ?></strong></td>
                                                    <?php else: ?>
                                                        <?php if($user->ref_id == $this->session->userdata('user_id')): ?>
                                                        <td>
                                                            <div class="btn-group">
                                                                <ul class="dropdown-menu dropdown-menu-left dropdown-menu-default">
                                                                    <li class="dropdown-header"><a href="<?php echo base_url();?>admin/delete_event/<?php echo $event->event_id; ?>/<?php echo $event->event_image; ?>" class="btn btn-danger">Delete Event</a></li>
                                                                    <li class="dropdown-header"><a href="<?php echo base_url();?>admin/activate_event/<?php echo $event->event_id; ?>" class="btn btn-success">Activate Event</a></li>
                                                                    <li role="separator" class="dropdown-divider"></li>
                                                                </ul>
                                                                <button type="button" data-bs-toggle="modal" data-bs-target="#addEntrenceStaff<?php echo $user->user_id; ?>" class="btn btn-primary btn-sm">Add Entrence Staff</button>
                                                            </div>




                                                            <div class="modal modal-warning" id="addEntrenceStaff<?php echo $user->user_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                                                <div class="modal-dialog animated zoomIn animated-3x" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header d-block shadow-2dp no-pb">
                                                                            <button type="button" class="close d-inline pull-right mt-2" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                                                                            <div class="modal-title text-center">
                                                                                <span class="ms-logo ms-logo-white ms-logo-sm mr-1">E</span>
                                                                                <h3 class="no-m ms-site-title">Event<span>Link</span></h3>
                                                                            </div>
                                                                            <div class="modal-header-tabs">
                                                                                <ul class="nav nav-tabs nav-tabs-full nav-tabs-1 nav-tabs-warning" role="tablist">
                                                                                    <li class="nav-item" role="presentation"><a href="index.html#ms-login-tab" aria-controls="ms-login-tab" role="tab" data-bs-toggle="tab" class="nav-link active withoutripple"><i class="zmdi zmdi-account-add"></i> Add Entrance Staff </a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="tab-content">




                                                                                <div role="tabpanel" class="tab-pane fade active show" id="ms-login-tab">
                                                                                <form autocomplete="off" action="<?php echo base_url();?>admin/add_entrence_staff" method="POST">
                                                                                        <fieldset>

                                                                                            <div class="form-group label-floating">
                                                                                                <div class="input-group">
                                                                                                    <span class="input-group-addon"></span>
                                                                                                    <label class="control-label" for="ms-form-email-r">Select Event</label>
                                                                                                    <select name="event_id" class="form-control" required>
                                                                                                        <option></option>
                                                                                                        <?php foreach($all_events as $ev): ?>
                                                                                                            <?php if($ev->organizer_id == $this->session->userdata('user_id')): ?>
                                                                                                            <option value="<?php echo $ev->event_id; ?>"> <?php echo $ev->event_title; ?> </option>
                                                                                                            <input type="hidden" name="expiry_date" value="<?php echo $ev->event_end_date; ?>">
                                                                                                            <?php endif; ?>
                                                                                                        <?php endforeach; ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group label-floating">
                                                                                                <div class="input-group">
                                                                                                    <span class="input-group-addon"></span>
                                                                                                    <label class="control-label" for="ms-form-email-r">Select Staff</label>
                                                                                                    <select name="user_id" class="form-control" required>
                                                                                                        <option></option>
                                                                                                        <option value="<?php echo $user->user_id; ?>"> <?php echo $user->full_name; ?> </option>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="row mt-2">
                                                                                                <div class="col-md-6">
                                                                                                    <button class="btn btn-raised btn-warning pull-left">Add Staff</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </fieldset>
                                                                                    </form>

                                                                                </div>



                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>



                                                        </td>
                                                        <?php else: ?>
                                                        <td><?php echo 'USER'; ?></td>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <div role="tabpanel" class="tab-pane fade" id="messages2">
                        <div class="card">
                            <div class="table-responsive" style="overflow-x: auto;">
                                <table class="table table-no-border table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Category Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($all_categories as $category): ?>
                                        <tr>
                                            <td><?php echo strtoupper($category->category_name); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div> <!-- card -->

    </section>
    <?php endif; ?>
</div>






