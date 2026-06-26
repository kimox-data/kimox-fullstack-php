
<div class="container">
    <div class="row">



        <div class="col-lg-12">
            
            <?php if(empty($tickets)): ?>
                <h2 class="color-primary text-center mt-4 mb-2">TICKETS WILL APPEAR HERE</h2>
            <?php else: ?>
                <h2 class="color-primary text-center mt-4 mb-2">AVAILABLE TICKETS</h2>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="ms-timeline">

                        <?php if($this->session->userdata('role') == 'Admin'): ?>
                            <?php foreach($tickets as $ticket):?>
                                <li class="ms-timeline-item wow materialUp">
                                    <div class="ms-timeline-date">
                                        <time class="timeline-time" datetime=""><span><i class="icon ion-md-paper color-<?php echo $ticket->event_color; ?>"></i></span></time>
                                        <i class="ms-timeline-point bg-<?php echo $ticket->event_color; ?>"></i>
                                        <!-- <img src="assets/img/demo/avatar6.jpg" class="ms-timeline-point-img"> -->
                                    </div>

                                    <div class="card card-<?php echo $ticket->event_color; ?> mb-4">
                                        <div class="card-header text-center text-md-left">
                                            <h5 class="card-title mb-0">
                                                <?php echo strtoupper('EVENT TITLE: ' . $ticket->event_title . ' -- TICKET CODE: ( ' . $ticket->ticket_code . ' )'); ?>
                                            </h5>
                                        </div>

                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Image & Ticket Status -->
                                                <div class="col-12 col-md-3 text-center mb-3 mb-md-0">
                                                    <img src="<?php echo base_url(); ?>assets/img/events/<?php echo $ticket->event_image; ?>" alt="Event Image" class="img-fluid mb-3">
                                                    
                                                    <?php if ($ticket->status == 'Booked'): ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/success.png" alt="Success" width="60" class="img-fluid mb-2">
                                                        <p><strong>TICKET STATUS:</strong> <span class="badge badge-success"><?php echo strtoupper($ticket->status); ?></span></p>
                                                    <?php else: ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/warning.png" alt="Warning" width="60" class="img-fluid mb-2">
                                                        <p><strong>TICKET STATUS:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->status); ?></span></p>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Ticket Info -->
                                                <div class="col-12 col-md-9">
                                                    <div class="card">
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td><strong>TICKET TYPE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->ticket_type); ?></span></td>
                                                                        <td><strong>EVENT STATUS:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_status; ?></span></td>
                                                                    </tr>

                                                                    <?php if ($ticket->status == 'Booked'): ?>
                                                                    <tr>
                                                                        <td><strong>TRANSACTION ID:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->transaction_id; ?></span></td>
                                                                        <td><strong>TICKET CODE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->ticket_code; ?></span></td>
                                                                    </tr>
                                                                    <?php endif; ?>

                                                                    <tr>
                                                                        <td><strong>BOOKING DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->booked_at; ?></span></td>
                                                                        <td><strong>BOOKING TIME:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->time_booked; ?></span></td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td><strong>START DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_start_date . ' - ' . $ticket->event_start_time; ?></span></td>
                                                                        <td><strong>END DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_end_date . ' - ' . $ticket->event_end_time; ?></span></td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td colspan="2" class="text-center">
                                                                            <?php if ($ticket->ticket_quantity < 1): ?>
                                                                                <a href="<?php echo base_url(); ?>admin/delete_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-danger mb-1">Delete Ticket (NO Tickets)</a>
                                                                            <?php else: ?>
                                                                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                                                                    <a href="<?php echo base_url(); ?>admin/delete_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-danger">Delete (<?php echo $ticket->ticket_quantity; ?>)</a>
                                                                                    <a href="<?php echo base_url(); ?>admin/grant_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-success">Grant (<?php echo $ticket->ticket_quantity; ?>)</a>
                                                                                    <a href="<?php echo base_url(); ?>admin/cancel_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-warning">Cancel (<?php echo $ticket->ticket_quantity; ?>)</a>
                                                                                    <a href="<?php echo base_url(); ?>admin/used_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-warning">Mark As Used</a>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <hr class="<?php echo 'color-' . $ticket->event_color; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>


                        <?php if($this->session->userdata('role') == 'Organizer'): ?>
                            <?php foreach($tickets as $ticket):?>
                                <?php if($ticket->organizer_id == $this->session->userdata('user_id')): ?>
                                <li class="ms-timeline-item wow materialUp">
                                    <div class="ms-timeline-date">
                                        <time class="timeline-time" datetime=""><span><i class="icon ion-md-paper color-<?php echo $ticket->event_color; ?>"></i></span></time>
                                        <i class="ms-timeline-point bg-<?php echo $ticket->event_color; ?>"></i>
                                        <!-- <img src="assets/img/demo/avatar6.jpg" class="ms-timeline-point-img"> -->
                                    </div>

                                    <div class="card card-<?php echo $ticket->event_color; ?> mb-4">
                                        <div class="card-header text-center text-md-left">
                                            <h5 class="card-title mb-0">
                                                <?php echo strtoupper('EVENT TITLE: ' . $ticket->event_title . ' -- TICKET CODE: ( ' . $ticket->ticket_code . ' )'); ?>
                                            </h5>
                                        </div>

                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Image & Ticket Status -->
                                                <div class="col-12 col-md-3 text-center mb-3 mb-md-0">
                                                    <img src="<?php echo base_url(); ?>assets/img/events/<?php echo $ticket->event_image; ?>" alt="Event Image" class="img-fluid mb-3">
                                                    
                                                    <?php if ($ticket->status == 'Booked'): ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/success.png" alt="Success" width="60" class="img-fluid mb-2">
                                                        <p><strong>TICKET STATUS:</strong> <span class="badge badge-success"><?php echo strtoupper($ticket->status); ?></span></p>
                                                    <?php else: ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/warning.png" alt="Warning" width="60" class="img-fluid mb-2">
                                                        <p><strong>TICKET STATUS:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->status); ?></span></p>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Ticket Info -->
                                                <div class="col-12 col-md-9">
                                                    <div class="card">
                                                        <div class="table-responsive">
                                                            <table class="table table-borderless mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td><strong>TICKET TYPE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->ticket_type); ?></span></td>
                                                                        <td><strong>EVENT STATUS:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_status; ?></span></td>
                                                                    </tr>

                                                                    <?php if ($ticket->status == 'Booked'): ?>
                                                                    <tr>
                                                                        <td><strong>TRANSACTION ID:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->transaction_id; ?></span></td>
                                                                        <td><strong>TICKET CODE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->ticket_code; ?></span></td>
                                                                    </tr>
                                                                    <?php endif; ?>

                                                                    <tr>
                                                                        <td><strong>BOOKING DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->booked_at; ?></span></td>
                                                                        <td><strong>BOOKING TIME:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->time_booked; ?></span></td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td><strong>START DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_start_date . ' - ' . $ticket->event_start_time; ?></span></td>
                                                                        <td><strong>END DATE:</strong> <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_end_date . ' - ' . $ticket->event_end_time; ?></span></td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td colspan="2" class="text-center">
                                                                            <?php if ($ticket->ticket_quantity < 1): ?>
                                                                                <a href="<?php echo base_url(); ?>admin/delete_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-danger mb-1">Delete Ticket (NO Tickets)</a>
                                                                            <?php else: ?>
                                                                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                                                                    <a href="<?php echo base_url(); ?>admin/delete_ticket_record/<?php echo $ticket->ticket_id; ?>" class="btn btn-danger">Delete (<?php echo $ticket->ticket_quantity; ?>) Tickets</a>
                                                                                    <form action="<?php echo base_url();?>admin/grant_ticket_record" method="POST">
                                                                                        <input type="hidden" name="ticket_id" value="<?php echo $ticket->ticket_id; ?>">
                                                                                        <input type="hidden" name="user_id" value="<?php echo $ticket->user_id; ?>">
                                                                                        <button  class="btn btn-success">Grant (<?php echo $ticket->ticket_quantity; ?>) Tickets</button>
                                                                                    </form>
                                                                                    <!-- <a href="<?php // echo base_url(); ?>admin/cancel_ticket_record/<?php // echo $ticket->ticket_id; ?>" class="btn btn-warning">Cancel (<?php // echo $ticket->ticket_quantity; ?>)</a> -->
                                                                                    <!-- <a href="<?php // echo base_url(); ?>admin/used_ticket_record/<?php // echo $ticket->ticket_id; ?>" class="btn btn-warning">Mark As Used</a> -->
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <hr class="<?php echo 'color-' . $ticket->event_color; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>




                        <!-- <li class="ms-timeline-item wow materialUp">
                            <div class="ms-timeline-date">
                                <time class="timeline-time" datetime="">2015 <span>October</span></time>
                                <i class="ms-timeline-point bg-info"></i>
                            </div>
                            <div class="card card-info">
                                <div class="card-header">
                                    <h3 class="card-title">Card Title</h3>
                                </div>
                                <div class="list-group">
                                    <a href="javascript:void(0)" class="list-group-item withripple"><i class="zmdi zmdi-favorite"></i>Cras justo odio <span class="badge badge-default pull-right">Active</span></a>
                                    <a href="javascript:void(0)" class="list-group-item withripple"><i class="zmdi zmdi-cocktail"></i> Dapibus ac facilisis in <span class="badge badge-primary pull-right">Other</span></a>
                                    <a href="javascript:void(0)" class="list-group-item withripple active"><i class="zmdi zmdi-cast"></i>Morbi leo risus <span class="badge badge-default pull-right">New</span></a>
                                    <a href="javascript:void(0)" class="list-group-item withripple"><i class="zmdi zmdi-city"></i>Porta ac consectetur ac <span class="badge badge-warning pull-right">Two words</span></a>
                                    <a href="javascript:void(0)" class="list-group-item withripple"><i class="zmdi zmdi-chart"></i>Vestibulum at eros <span class="badge badge-success pull-right">Success</span></a>
                                </div>
                            </div>
                        </li> -->



                        
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>