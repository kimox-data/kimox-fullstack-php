
<div class="container">
    <div class="row">


        <div class="col-lg-12">
            
            <?php //if($this->session->userdata('role') == 'Attendee' and !empty($tickets)): ?>
                <h2 class="color-primary text-center mt-4 mb-2">YOUR TICKETS</h2>
            <?php // else: ?>
                <!-- <h2 class="color-primary text-center mt-4 mb-2">YOUR TICKETS WILL APPEAR HERE</h2> -->
            <?php // endif; ?>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="ms-timeline">

                        <?php foreach($tickets as $ticket):?>
                            <?php //if($this->session->userdata('role') == 'Attendee'): ?>
                                <li class="ms-timeline-item wow materialUp">
                                    <div class="ms-timeline-date">
                                        <time class="timeline-time" datetime=""><span><i class="icon ion-md-paper color-<?php echo $ticket->event_color; ?>"></i></span></time>
                                        <i class="ms-timeline-point bg-<?php echo $ticket->event_color; ?>"></i>
                                        <!-- <img src="assets/img/demo/avatar6.jpg" class="ms-timeline-point-img"> -->
                                    </div>

                                    <div class="card mb-4 border-<?php echo $ticket->event_color; ?>">
                                        <div class="card-header bg-<?php echo $ticket->event_color; ?> text-white">
                                            <h4 class="mb-0 text-uppercase"><?php echo $ticket->event_title; ?></h4>
                                        </div>

                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Event Image & Status -->
                                                <div class="col-md-4 text-center mb-3">
                                                    <img src="<?php echo base_url(); ?>assets/img/events/<?php echo $ticket->event_image; ?>" alt="Event Image" class="img-fluid rounded" style="max-height: 180px;">
                                                    <hr class="my-2">

                                                    <?php if($ticket->status == 'Booked'): ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/success.png" alt="Success" width="50">
                                                        <p class="mt-2"><strong>TICKET STATUS: <span class="badge badge-success"><?php echo strtoupper($ticket->status); ?></span></strong></p>
                                                    <?php else: ?>
                                                        <img src="<?php echo base_url(); ?>assets/img/tickets/logos/warning.png" alt="Warning" width="50">
                                                        <p class="mt-2"><strong>TICKET STATUS: <span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->status); ?></span></strong></p>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Event Details -->
                                                <div class="col-md-8">
                                                    <p><?php echo $ticket->event_description; ?></p>

                                                    <hr class="my-2 border-<?php echo $ticket->event_color; ?>">

                                                    <div class="table-responsive">
                                                        <table class="table table-borderless">
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>TICKET TYPE:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo strtoupper($ticket->ticket_type); ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>EVENT STATUS:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_status; ?></span></td>
                                                                </tr>

                                                                <?php if($ticket->status == 'Booked'): ?>
                                                                    <tr>
                                                                        <td><strong>TRANSACTION ID:</strong></td>
                                                                        <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->transaction_id; ?></span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>TICKET CODE:</strong></td>
                                                                        <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->ticket_code; ?></span></td>
                                                                    </tr>
                                                                <?php endif; ?>

                                                                <tr>
                                                                    <td><strong>BOOKING DATE:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->booked_at; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>BOOKING TIME:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->time_booked; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>START DATE:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_start_date . ' - ' . $ticket->event_start_time; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>END DATE:</strong></td>
                                                                    <td><span class="badge badge-<?php echo $ticket->event_color; ?>"><?php echo $ticket->event_end_date . ' - ' . $ticket->event_end_time; ?></span></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Action Buttons -->
                                                    <div class="d-flex justify-content-between flex-wrap mt-3">
                                                        <a href="#!" class="btn btn-danger mb-2">Cancel Ticket</a>

                                                        <?php if($this->session->userdata('logged_in') && $ticket->status == 'Booked'): ?>
                                                            <a href="<?php echo base_url(); ?>profile/print_my_ticket/<?php echo $ticket->ticket_id.'/'.$ticket->event_id; ?>" class="btn btn-success mb-2">Download Ticket</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php // endif; ?>
                        <?php endforeach; ?>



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