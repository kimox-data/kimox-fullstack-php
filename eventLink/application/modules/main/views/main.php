<div class="ms-hero ms-hero-material">
    <!-- <span class="ms-hero-bg bg-success"></span> -->
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-7">
                <div id="carousel-hero" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">
                        <div data-bs-interval="5000" class="carousel-item active">
                            <div class="carousel-caption">
                                <div class="ms-hero-material-text-container">
                                    <header class="ms-hero-material-title animated slideInLeft animation-delay-5">
                                        <h1 class="animated fadeInLeft animation-delay-15 font-smoothing"> For Event <strong> Attendees </strong></h1>
                                        <h2 class="animated fadeInLeft animation-delay-18">Explore Events. Enjoy <span class="color-warning"> Experiences.</span> </h2>
                                    </header>

                                    <ul class="ms-hero-material-list">
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-18">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-warning shadow-3dp"><i class="zmdi zmdi-pin-drop"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-19">
                                                Discover Exciting Events Near You — Anytime,
                                                Anywhere.Browse events by category, date, or location and never miss out.
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-20">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-success shadow-3dp"><i class="zmdi zmdi-movie-alt"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-21">
                                                Attend Events That Inspire, Entertain, and Educate. 
                                                From learning to leisure — your next adventure awaits.
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-22">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-danger shadow-3dp"><i class="zmdi zmdi-ticket-star"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-23">
                                                Your Digital Pass to Memorable Moments and Experiences. Easy bookings. 
                                                Instant confirmations. Unforgettable moments.
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="ms-hero-material-buttons text-right">
                                        <div class="ms-hero-material-buttons text-right">
                                            <!-- <a href="javascript:void(0);" class="btn btn-warning btn-raised animated fadeInLeft animation-delay-24 mr-2"><i class="zmdi zmdi-search"></i> Browse Events</a> -->
                                            <?php if(!$this->session->userdata('loggen_in')): ?>
                                                <!-- <a href="javascript:void(0);" class="btn btn-success btn-raised animated fadeInRight animation-delay-24" data-bs-toggle="modal" data-bs-target="#ms-account-modal"><i class="zmdi zmdi-account-add"></i> Create Account </a> -->
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div> <!-- ms-hero-material-text-container -->
                            </div>
                        </div>
                        <div data-bs-interval="5000" class="carousel-item">
                            <div class="carousel-caption">
                                <div class="ms-hero-material-text-container">
                                    <header class="ms-hero-material-title animated slideInLeft animation-delay-5">
                                        <h1 class="animated fadeInLeft animation-delay-15">For Event <strong>Organizers</strong> </h1>
                                        <h2 class="animated fadeInLeft animation-delay-18">Create, Promote, and <span class="color-warning">Sell </span> Effortlessly.</h2>
                                    </header>

                                    <ul class="ms-hero-material-list">
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-18">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-info shadow-3dp"><i class="zmdi zmdi-settings"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-19">
                                                Organize Seamlessly. Sell Tickets. Manage Attendees Like a Pro. 
                                                All-in-one dashboard to handle your events with ease
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-20">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-royal shadow-3dp"><i class="zmdi zmdi-time-restore"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-21">
                                                Create Events in Minutes. Track Every Booking Instantly.
                                                Launch quickly. Monitor sales. Control every detail.
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-22">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-warning shadow-3dp"><i class="zmdi zmdi-share"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-23">
                                                Let the World Know — Publish Your Event with a Single Click.
                                                Amplify your event’s reach with our powerful publishing tools.
                                            </div>
                                        </li>
                                    </ul>
                                    <!-- <div class="ms-hero-material-buttons text-right">
                                        <div class="ms-hero-material-buttons text-right">
                                            <a href="javascript:void(0);" class="btn btn-warning btn-raised animated fadeInLeft animation-delay-24 mr-2"><i class="zmdi zmdi-plus-circle"></i> Start Organizing</a>
                                            <a href="javascript:void(0);" class="btn btn-success btn-raised animated fadeInRight animation-delay-24"><i class="zmdi zmdi-lock-open"></i> Login to Dashboard</a>
                                        </div>
                                    </div> -->
                                </div> <!-- ms-hero-material-text-container -->
                            </div>
                        </div>
                        <div data-bs-interval="5000" class="carousel-item">
                            <div class="carousel-caption">
                                <div class="ms-hero-material-text-container">
                                    <header class="ms-hero-material-title animated slideInLeft animation-delay-5">
                                        <h1 class="animated fadeInLeft animation-delay-15">Flexible Ticketing & Event <strong>Solutions</strong>.</h1>
                                        <h2 class="animated fadeInLeft animation-delay-18"><span class="color-warning">Modern Tools</span> for Every Event Type..</h2>
                                    </header>

                                    <ul class="ms-hero-material-list">
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-18">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-danger shadow-3dp"><i class="zmdi zmdi-city-alt"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-19">
                                                From Local to Large-Scale — We Power All Event Types.
                                                Weddings, expos, concerts — we’ve got the tech to support it all.
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-20">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-info shadow-3dp"><i class="zmdi zmdi-star-circle"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-21">
                                                VIP or VVIP? Choose the Experience You Deserve.
                                                Offer exclusive perks to premium guests with tiered ticketing.
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="ms-list-icon animated zoomInUp animation-delay-22">
                                                <span class="ms-icon ms-icon-circle ms-icon-xlg color-success shadow-3dp"><i class="zmdi zmdi-lock-outline"></i></span>
                                            </div>

                                            <div class="ms-list-text animated fadeInRight animation-delay-23">
                                                Smart, Secure, and Simple Ticketing for Everyone.
                                                Safe payments. Fast access. Zero stress.
                                            </div>
                                        </li>
                                    </ul>
                                    <!-- <div class="ms-hero-material-buttons text-right">
                                        <a href="javascript:void(0);" class="btn btn-warning btn-raised animated fadeInLeft animation-delay-24 mr-2"><i class="zmdi zmdi-sign-in"></i> Join Now</a>
                                        <a href="javascript:void(0);" class="btn btn-success btn-raised animated fadeInRight animation-delay-24"><i class="zmdi zmdi-info-outline"></i> Learn More</a>
                                    </div> -->
                                </div> <!-- ms-hero-material-text-container -->
                            </div>
                        </div>

                        

                        <div class="carousel-controls">
                            <!-- Controls -->
                            <a class="left carousel-control animated zoomIn animation-delay-30" role="button" data-bs-target="#carousel-hero" data-bs-slide="prev">
                                <i class="zmdi zmdi-chevron-left"></i>
                                <span class="visually-hidden">Previous</span>
                            </a>

                            <a class="right carousel-control animated zoomIn animation-delay-30" role="button" data-bs-target="#carousel-hero" data-bs-slide="next">
                                <i class="zmdi zmdi-chevron-right"></i>
                                <span class="visually-hidden">Next</span>
                            </a>

                            <!-- Indicators -->
                            <ol class="carousel-indicators">
                                <li data-bs-target="#carousel-hero" data-bs-slide-to="0" class="animated fadeInUpBig animation-delay-27 active"></li>
                                <li data-bs-target="#carousel-hero" data-bs-slide-to="1" class="animated fadeInUpBig animation-delay-28"></li>
                                <li data-bs-target="#carousel-hero" data-bs-slide-to="2" class="animated fadeInUpBig animation-delay-29"></li>
                            </ol>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-xl-6 col-lg-5">
                <div class="ms-hero-img animated zoomInUp animation-delay-30">
                    <img src="assets/img/main/main0.png" alt="" class="img-fluid">

                    <div id="carousel-hero-img" class="carousel carousel-fade slide" data-bs-ride="carousel" data-bs-interval="3000">

                        <!-- Indicators -->
                        <!-- <ol class="carousel-indicators carousel-indicators-hero-img">
                            <li data-bs-target="#carousel-hero-img" data-bs-slide-to="0" class="active"></li>
                            <li data-bs-target="#carousel-hero-img" data-bs-slide-to="1"></li>
                            <li data-bs-target="#carousel-hero-img" data-bs-slide-to="2"></li>
                        </ol> -->


                        <!-- Wrapper for slides -->
                        <!-- <div class="carousel-inner" role="listbox">
                            <div data-bs-interval="3000" class="ms-hero-img-slider carousel-item active">
                                <img src="assets/img/main/0.jpg" alt="" class="img-fluid">
                            </div>
                            <div data-bs-interval="3000" class="ms-hero-img-slider carousel-item">
                                <img src="assets/img/demo/hero3.png" alt="" class="img-fluid">
                            </div>
                            <div data-bs-interval="3000" class="ms-hero-img-slider carousel-item">
                                <img src="assets/img/demo/hero2.png" alt="" class="img-fluid">
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- container -->
</div> <!-- ms-hero ms-hero-black -->









    <section class="mt-6">
        <div class="container">
            <h2 class="color-success right-line"><?= $title; ?></h2>
            <div class="row masonry-container">




                <?php foreach($recent_events as $event): ?>
                    <div class="col-lg-4 col-md-6 mb-4 masonry-item">
                        <div class="card wow fadeInUp">
                            <figure class="ms-thumbnail ms-thumbnail-diagonal ms-thumbnail-dark">
                                <img src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" alt="" class="img-fluid">
                                <figcaption class="ms-thumbnail-caption text-center">
                                    <div class="ms-thumbnail-caption-content">
                                        <h3 class="ms-thumbnail-caption-title <?php echo 'color-'.$event->event_color; ?>"><?php echo $event->event_title; ?></h3>
                                        <p><?php // echo word_limiter($event->event_description, 10); ?></p>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#viewEvent<?php echo $event->event_id; ?>" class="btn btn-<?php echo $event->event_color; ?> btn-raised"><i class="zmdi zmdi-eye"></i> Learn more</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
                    </div>


















                <!-- Modal -->
                    <div class="modal" id="viewEvent<?php echo $event->event_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelxl">
                        <div class="modal-dialog modal-xl animated zoomIn animated-3x" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title <?php echo 'color-'.$event->event_color; ?>" id="myModalLabelxl">EVENT</h3>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                                </div>
                                <div class="modal-body">




                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="carousel-product" class="ms-carousel ms-carousel-thumb carousel slide animated zoomInUp animation-delay-5" data-bs-ride="carousel" data-bs-interval="0">
                                            <div class="card card-body">
                                                <div class="carousel-inner" role="listbox">
                                                    <div class="carousel-item active">
                                                        <img 
                                                            src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" 
                                                            class="img-fluid w-100" 
                                                            alt="Event Image"
                                                            style="object-fit: cover; max-height: 400px;"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Indicators -->
                                            <!-- <ol class="carousel-indicators carousel-indicators-tumbs carousel-indicators-tumbs-outside">
                                                <li data-bs-target="#carousel-product" data-bs-slide-to="0" class="active">
                                                    <img src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" width="100px" alt="">
                                                </li>
                                            </ol> -->
                                        </div>
                                    </div>


                                    <div class="col-md-12 col-sm-12 mb-4">
                                        <div class="card animated zoomInDown animation-delay-5 h-100">
                                            <div class="card-body">
                                                <h2 class="h4 text-wrap"><?php echo $event->event_title; ?><span><strong><a href="https://api.whatsapp.com/send?text=<?php echo base_url().'events/filter_e/'.$event->event_id; ?>" target="_blank" class="pull-right <?php echo 'color-'.$event->event_color; ?>">Share <i class="zmdi zmdi-share"></i></a></strong></span></h2>

                                                <div class="mb-3 mt-4">
                                                    <div class="row align-items-center">
                                                        <div class="col-sm-6">
                                                            <span class="d-flex gap-1">
                                                                <?php for ($i = 0; $i < 5; $i++): ?>
                                                                    <i class="zmdi zmdi-hc-lg zmdi-star <?php echo 'color-'.$event->event_color; ?>"></i>
                                                                <?php endfor; ?>
                                                            </span>
                                                        </div>
                                                        <div class="col-sm-6 text-sm-end text-start mt-2 mt-sm-0">
                                                            <h2 class="<?php echo 'color-'.$event->event_color; ?> no-m text-normal">
                                                                <span class="badge badge-<?php echo $event->event_color; ?>">
                                                                    <?php echo $event->event_status; ?>
                                                                </span>
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>

                                                <p class="lead text-wrap"><?php echo $event->event_description; ?></p>
                                                <hr class="<?php echo 'color-'.$event->event_color; ?>">

                                                <ul class="list-unstyled small">
                                                    <li><strong>LOCATION: </strong><?php echo $event->event_location; ?></li>
                                                    <li class="mb-2">
                                                        <strong>START DATE:</strong> <?php echo $event->event_start_date; ?> |
                                                        <strong>START TIME:</strong> <?php echo $event->event_start_time; ?>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong>END DATE:</strong> <?php echo $event->event_end_date; ?> |
                                                        <strong>END TIME:</strong> <?php echo $event->event_end_time; ?>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">STANDARD</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo $event->standard_tickets_quantity; ?></strong></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">VIP</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo $event->vip_tickets_quantity; ?></strong></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">VVIP</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo $event->vvip_tickets_quantity; ?></strong></span>
                                                    </li>
                                                </ul>

                                                <hr class="<?php echo 'color-'.$event->event_color; ?>">

                                                <ul class="list-unstyled small">
                                                    <li class="mb-2">
                                                        <strong>PUBLIC ACCOUNT NUMBER:</strong>
                                                        <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->account_number; ?></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong>PUBLIC ACCOUNT NAMES:</strong>
                                                        <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo strtoupper($event->account_names); ?></span>
                                                    </li>
                                                </ul>

                                                <hr class="<?php echo 'color-'.$event->event_color; ?>">

                                                <?php if(
                                                    $event->event_status == 'Active' || 
                                                    $event->event_status == 'Coming' && 
                                                    ($event->standard_tickets_quantity + $event->vip_tickets_quantity + $event->vvip_tickets_quantity > 0)
                                                ): ?>
                                                    <?php if(!$this->session->userdata('logged_in')): ?>
                                                        <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> btn-block btn-raised mt-2" data-bs-toggle="modal" data-bs-target="#ms-account-modal">
                                                            Book a Ticket
                                                        </a>
                                                    <?php else: ?>
                                                        <?php if($this->session->userdata('role') == 'Organizer' && $this->session->userdata('user_id') == $event->organizer_id): ?>
                                                            <a href="<?php echo base_url(); ?>events/my_events" class="btn btn-<?php echo $event->event_color; ?> btn-block btn-raised mt-2">
                                                                My Event
                                                            </a>
                                                        <?php elseif($this->session->userdata('role') == 'Organizer'): ?>
                                                            <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> btn-block btn-raised mt-2">
                                                                Organiser account cannot book tickets here
                                                            </a>
                                                        <?php else: ?>
                                                            <?php if ($this->session->userdata('logged_in') and $this->session->userdata('role') !== 'On_door'): ?>
                                                            <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> btn-block btn-raised mt-2" data-bs-toggle="modal" data-bs-target="#bookTicket<?php echo $event->event_id; ?>">
                                                                Book a Ticket
                                                            </a>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> btn-block btn-raised mt-2 disabled">
                                                        Out Of Tickets
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                    </div>

                                        <!-- <div class="card card-<?php // echo $event->event_color; ?> animated fadeInUp animation-delay-10">
                                            <div class="card-body overflow-hidden text-center">
                                                <i class="fa fa-5x mr-2 fa-cc-paypal" aria-hidden="true"></i>
                                                <i class="fa fa-5x mr-2 fa-cc-visa" aria-hidden="true"></i>
                                                <i class="fa fa-5x mr-2 fa-cc-mastercard" aria-hidden="true"></i>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>





                                
                                </div>
                            </div>
                        </div>




                    <!-- Modal -->
                    <div class="modal modal-<?php echo $event->event_color; ?>" id="bookTicket<?php echo $event->event_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel7">
                        <div class="modal-dialog animated zoomIn animated-3x" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title" id="myModalLabel7">Book Ticket</h3>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                                </div>

                                
                                <div class="modal-body">
                                <table class="table text-center">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Ticket Type</th>
                                            <th>Tickets Left</th>
                                            <th>Price (Each)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="badge badge-secondary">Standard</span></td>
                                            <td><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->standard_tickets_quantity; ?> - Left</span></td>
                                            <td><span class="badge badge-success"><?php echo $event->standard_ticket_price; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge badge-warning">VIP</span></td>
                                            <td><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vip_tickets_quantity; ?> - Left</span></td>
                                            <td><span class="badge badge-success"><?php echo $event->vip_ticket_price; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge badge-danger">VVIP</span></td>
                                            <td><span class="badge badge-<?php echo $event->event_color; ?>"><?php echo $event->vvip_tickets_quantity; ?> - Left</span></td>
                                            <td><span class="badge badge-success"><?php echo $event->vvip_ticket_price; ?></span></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div role="tabpanel" class="tab-pane fade active show" id="ms-login-tab">
                                    <form autocomplete="off" action="<?php echo base_url();?>tickets/book_ticket" method="POST" enctype="multipart/form-data">
                                        <fieldset>
                                            <div class="form-group label-floating">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="icon ion-md-card"></i></span>
                                                    <label class="control-label" for="ms-form-email-r">Select Ticket Type</label>
                                                    <select name="ticket_type" class="form-control" required>
                                                        <option value="Standard"> Standard</option>
                                                        <option value="VIP"> VIP</option>
                                                        <option value="VVIP"> VVIP</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group label-floating">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="zmdi zmdi-account"></i></span>
                                                    <label class="control-label" for="ms-form-user">Ticket Quantity</label>
                                                    <input type="number" name="ticket_quantity" min="1" max="<?php echo $event->standard_tickets_quantity+$event->vip_tickets_quantity+$event->vvip_tickets_quantity; ?>" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="form-group label-floating">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="icon ion-ios-pricetags"></i></span>
                                                    <label class="control-label" for="ms-form-pass">Transaction ID/ Refrence</label>
                                                    <input type="text" name="transaction_id" id="ms-form-pass" class="form-control" required>
                                                    <input type="hidden" name="event_id" value="<?php echo $event->event_id; ?>" id="ms-form-pass" class="form-control">
                                                    <input type="hidden" name="standard_tickets_quantity" value="<?php echo $event->standard_tickets_quantity; ?>" id="ms-form-pass" class="form-control">
                                                    <input type="hidden" name="vip_tickets_quantity" value="<?php echo $event->vip_tickets_quantity; ?>" id="ms-form-pass" class="form-control">
                                                    <input type="hidden" name="vvip_tickets_quantity" value="<?php echo $event->vvip_tickets_quantity; ?>" id="ms-form-pass" class="form-control">
                                                    <input type="hidden" name="organizer_id" value="<?php echo $event->organizer_id; ?>" id="ms-form-pass" class="form-control">
                                                    <input type="hidden" name="expiry_date" value="<?php echo $event->event_end_date; ?>" id="ms-form-pass" class="form-control">
                                                    <!-- <input type="text" name="standard_price" value="<?php //echo $event->standard_ticket_price; ?>" id="ms-form-pass" class="form-control"> -->
                                                    <!-- <input type="text" name="vip_price" value="<?php //echo $event->vip_ticket_price; ?>" id="ms-form-pass" class="form-control"> -->
                                                    <!-- <input type="text" name="vvip_price" value="<?php //echo $event->vvip_ticket_price; ?>" id="ms-form-pass" class="form-control"> -->

                                                </div>
                                            </div>

                                            <div class="form-group label-floating">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="icon ion-md-images"></i></span>
                                                    <label class="control-label" for="ms-form-pass">Screenshot of Transaction</label>
                                                    <input type="file" name="userfile" id="ms-form-pass" class="form-control" required onchange="previewImage(event)">
                                                </div>
                                            </div>

                                            <!-- Image preview below input -->
                                            <div style="margin-top: 10px;">
                                                <img id="imagePreviewbook" src="#" alt="Image Preview" style="display:none; max-width: 100%; max-height: 200px; border: 1px solid #ccc; border-radius: 5px;" />
                                            </div>

                                            <div class="row mt-2">
                                                <!-- <div class="col-md-6">
                                                    <div class="form-group no-mt">
                                                        <div class="checkbox">
                                                            <label>
                                                                <input type="checkbox" id="show-password"> Show Password
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <div class="col-md-12">
                                                    <button class="btn btn-raised btn-<?php echo $event->event_color; ?> pull-right">Book Ticket</button>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </form>

                                    <!-- <div class="text-center">
                                        <h3>Login with</h3>
                                        <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-facebook"><i class="zmdi zmdi-facebook"></i> Facebook</a>
                                        <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-twitter"><i class="zmdi zmdi-twitter"></i> Twitter</a>
                                        <a href="javascript:void(0)" class="wave-effect-light btn btn-raised btn-google"><i class="zmdi zmdi-google"></i> Google</a>
                                    </div> -->
                                </div>



                                
                                
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <!-- <button type="button" class="btn  btn-danger">Save changes</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>

                <?php endforeach; ?>




        </div>
    </div>
</section>


<!-- JavaScript for preview -->
<script>
    function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('imagePreviewbook');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>


<!-- Include EventLink Ad -->
<?php 
    // $ad = 'includes/ad.php';
    // Include($ad);
?>