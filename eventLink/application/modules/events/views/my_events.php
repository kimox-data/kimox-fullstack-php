









    <section class="mt-6">
        <div class="container">
            <?php if(empty($recent_events)): ?>
                <h2 class="color-success right-line">Your Events will be shown bellow</h2>
            <?php else: ?>
                <h2 class="color-success right-line">My Events</h2>
            <?php endif; ?>
            <div class="row masonry-container">




            <?php foreach($recent_events as $event): ?>


                    <div class="col-lg-4 col-md-6 mb-4 masonry-item">
                        <div class="card wow fadeInUp">
                            <figure class="ms-thumbnail ms-thumbnail-diagonal ms-thumbnail-dark">
                                <img src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" alt="" class="img-fluid">
                                <figcaption class="ms-thumbnail-caption text-center">
                                    <div class="ms-thumbnail-caption-content">
                                        <h3 class="ms-thumbnail-caption-title <?php echo 'color-'.$event->event_color; ?>"><?php echo $event->event_title; ?></h3>
                                        <?php // echo word_limiter($event->event_description, 10); ?>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#viewEvent<?php echo $event->event_id; ?>" class="btn btn-<?php echo $event->event_color; ?> btn-raised"><i class="zmdi zmdi-eye"></i> Learn more</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
                    </div>











                        <!-- Modal -->
                        <div class="modal fade" id="viewEvent<?php echo $event->event_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelxl" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h3 class="modal-title <?php echo 'color-' . $event->event_color; ?>" id="myModalLabelxl">EVENT</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="container-fluid">
                                            <div class="row gy-4">

                                                <!-- Left Column: Image Carousel -->
                                                <div class="col-md-12">
                                                    <div id="carousel-event-<?php echo $event->event_id; ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                                                        <div class="carousel-inner">
                                                            <div class="carousel-item active">
                                                                <img src="<?php echo base_url(); ?>assets/img/events/<?php echo $event->event_image; ?>" class="img-fluid rounded" alt="Event Image">
                                                            </div>
                                                        </div>
                                                        <div class="carousel-indicators">
                                                            <button type="button" data-bs-target="#carousel-event-<?php echo $event->event_id; ?>" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1">
                                                                <!-- <img src="<?php echo base_url(); ?>assets/img/events/<?php echo $event->event_image; ?>" class="img-thumbnail" width="60" alt=""> -->
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right Column: Event Details -->
                                                <div class="col-md-12">
                                                    <div class="card border-0">
                                                        <div class="card-body">
                                                            <h2 class="h4 text-wrap"><?php echo $event->event_title; ?><span><strong><a href="https://api.whatsapp.com/send?text=<?php echo base_url().'events/filter_e/'.$event->event_id; ?>" target="_blank" class="pull-right <?php echo 'color-'.$event->event_color; ?>">Share <i class="zmdi zmdi-share"></i></a></strong></span></h2>

                                                            <div class="d-flex justify-content-between align-items-center my-3">
                                                                <div>
                                                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                                                        <i class="zmdi zmdi-star <?php echo 'color-' . $event->event_color; ?>"></i>
                                                                    <?php endfor; ?>
                                                                </div>
                                                                <span class="badge bg-<?php echo $event->event_color; ?>"><?php echo $event->event_status; ?></span>
                                                            </div>

                                                            <!-- <p class="lead"><?php // echo $event->event_description; ?></p> -->
                                                            <?php echo $event->event_description; ?>

                                                            <hr class="<?php echo 'color-' . $event->event_color; ?>">

                                                            <ul class="list-unstyled mb-3">
                                                                <li><strong>LOCATION:</strong> <?php echo $event->event_location; ?></li>
                                                                <li><strong>START:</strong> <?php echo $event->event_start_date . ' @ ' . $event->event_start_time; ?></li>
                                                                <li><strong>END:</strong> <?php echo $event->event_end_date . ' @ ' . $event->event_end_time; ?></li>
                                                            </ul>

                                                            <ul class="list-unstyled mb-3">
                                                                <li><span class="badge bg-<?php echo $event->event_color; ?>">STANDARD</span> Tickets: <strong><?php echo $event->standard_tickets_quantity; ?></strong></li>
                                                                <li><span class="badge bg-<?php echo $event->event_color; ?>">VIP</span> Tickets: <strong><?php echo $event->vip_tickets_quantity; ?></strong></li>
                                                                <li><span class="badge bg-<?php echo $event->event_color; ?>">VVIP</span> Tickets: <strong><?php echo $event->vvip_tickets_quantity; ?></strong></li>
                                                            </ul>

                                                            <ul class="list-unstyled">
                                                                <li><strong>ACCOUNT NO:</strong> <span class="badge bg-<?php echo $event->event_color; ?>"><?php echo $event->account_number; ?></span></li>
                                                                <li><strong>ACCOUNT NAME:</strong> <span class="badge bg-<?php echo $event->event_color; ?>"><?php echo strtoupper($event->account_names); ?></span></li>
                                                            </ul>

                                                            <hr class="<?php echo 'color-' . $event->event_color; ?>">

                                                            <?php if ($event->event_status != 'Active' || $event->event_status != 'Coming' || ($event->standard_tickets_quantity + $event->vip_tickets_quantity + $event->vvip_tickets_quantity) == 0): ?>
                                                                <?php if ($this->session->userdata('logged_in') && $this->session->userdata('role') == 'Organizer'): ?>
                                                                    <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> w-100 mt-2" data-bs-toggle="modal" data-bs-target="#updateEvent<?php echo $event->event_id; ?>">Update Event Data</a>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <a href="javascript:void(0)" class="btn btn-<?php echo $event->event_color; ?> w-100 mt-2 disabled">Out Of Tickets</a>
                                                            <?php endif; ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger w-100" data-bs-dismiss="modal">Close</button>
                                    </div>

                                </div>
                            </div>
                        </div>





                    <?php if($this->session->userdata('logged_in') and $this->session->userdata('role') == 'Organizer'): ?>
                    <!-- Modal -->
                    <div class="modal" id="updateEvent<?php echo $event->event_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelxl">
                        <div class="modal-dialog modal-xl animated zoomIn animated-3x" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title <?php echo 'color-'.$event->event_color; ?>" id="myModalLabelxl">Update Event Data</h3>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                                </div>
                                <div class="modal-body">




                                <div class="col-lg-12 ms-paper-content-container">
                                <div class="ms-paper-content">




                                    <section class="ms-component-section">
                                        <form class="form-horizontal" autocomplete="off" action="<?php echo base_url();?>events/update_event_data" method="POST" enctype="multipart/form-data">
                                            <fieldset>
                                                <!-- <legend>Legend</legend> -->
                                                <div class="form-group row">
                                                    <label for="inputEmail" autocomplete="false" class="col-lg-2 control-label">Update Event Data</label>
                                                    <div class="col-lg-10">
                                                        <input type="text" class="form-control" name="event_title" value="<?php echo $event->event_title; ?>" id="inputEmail" placeholder="Event Title" required>
                                                        <input type="hidden" class="form-control" name="event_id" value="<?php echo $event->event_id; ?>" id="inputEmail">
                                                        <input type="hidden" class="form-control" name="event_image" value="<?php echo $event->event_image; ?>" id="inputEmail">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputPassword" autocomplete="new-password" class="col-lg-2 control-label">Event Category</label>
                                                    <div class="col-lg-10">
                                                        <select id="select112" name="category_id" class="form-control selectpicker" data-live-search="true" data-dropup-auto="false" required>
                                                            <?php foreach($categories as $cat): ?>
                                                            <option value="<?php echo $cat->category_id; ?>"><?php echo $cat->category_name; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="textArea" class="col-lg-2 control-label">Event Location / Venue</label>
                                                    <div class="col-lg-10">
                                                        <textarea class="form-control" name="event_location" rows="2" id="textArea" required> <?php echo $event->event_location; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="textArea" class="col-lg-2 control-label">Event Description</label>
                                                    <div class="col-lg-10">
                                                        <textarea class="form-control summernote" name="event_description" rows="2" id="textArea" required><?php echo $event->event_description; ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Start Date</label>
                                                    <div class="col-lg-10">
                                                        <input name="event_start_date" type="date" class="form-control" value="<?php echo $event->event_start_date; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Start Time</label>
                                                    <div class="col-lg-10">
                                                        <input name="event_start_time" type="time" class="form-control" value="<?php echo $event->event_start_time; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">End Date</label>
                                                    <div class="col-lg-10">
                                                        <input name="event_end_date" type="date" class="form-control" value="<?php echo $event->event_end_date; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">End Time</label>
                                                    <div class="col-lg-10">
                                                        <input name="event_end_time" type="time" class="form-control" value="<?php echo $event->event_end_time; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Standard Tickets Quantity</label>
                                                    <div class="col-lg-10">
                                                        <input name="standard_tickets_quantity" type="number" readonly value="<?php echo $event->standard_tickets_quantity; ?>" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">VIP Tickets Quantity</label>
                                                    <div class="col-lg-10">
                                                        <input name="vip_tickets_quantity" readonly value="<?php echo $event->vip_tickets_quantity; ?>" type="number" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">VVIP Tickets Quantity</label>
                                                    <div class="col-lg-10">
                                                        <input name="vvip_tickets_quantity" readonly value="<?php echo $event->vvip_tickets_quantity; ?>" type="number" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Standard Ticket Price</label>
                                                    <div class="col-lg-10">
                                                        <input name="standard_ticket_price" value="<?php echo $event->standard_ticket_price; ?>" type="number" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">VIP Ticket Price</label>
                                                    <div class="col-lg-10">
                                                        <input name="vip_ticket_price" type="number" value="<?php echo $event->vip_ticket_price; ?>" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">VVIP Ticket Price</label>
                                                    <div class="col-lg-10">
                                                        <input name="vvip_ticket_price" type="number" value="<?php echo $event->vvip_ticket_price; ?>" min="1" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Public Account Number</label>
                                                    <div class="col-lg-10">
                                                        <input name="account_number" type="text" value="<?php echo $event->account_number; ?>" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row justify-content-end">
                                                    <label for="datePicker" class="col-lg-2 control-label">Public Account Names</label>
                                                    <div class="col-lg-10">
                                                        <input name="account_names" type="text" value="<?php echo $event->account_names; ?>" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputPassword" autocomplete="new-password" class="col-lg-2 control-label">Event Status</label>
                                                    <div class="col-lg-10">
                                                        <select id="select112" name="event_status" class="form-control selectpicker" data-live-search="true" data-dropup-auto="false" required>
                                                            <option>-- Select --</option>
                                                            <option value="Active">Event is Active</option>
                                                            <option value="Coming">Event is Coming</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputPassword" autocomplete="new-password" class="col-lg-2 control-label">Choose Event/Theme Color</label>
                                                    <div class="col-lg-10">
                                                        <select id="select112" name="event_color" class="form-control selectpicker" data-live-search="true" data-dropup-auto="false" required>
                                                            <option>-- Select --</option>
                                                            <option value="success">Green</option>
                                                            <option value="warning">Yellow</option>
                                                            <option value="primary">Blue</option>
                                                            <option value="danger">Red</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"></span>
                                                        <label class="control-label" for="ms-form-pass">Event Poster</label>
                                                        <input type="file" name="userfile" id="ms-form-pass" class="form-control" onchange="previewImage(event)">
                                                        <button type="button" class="btn btn-primary"><i class="icon ion-md-images"></i> Upload Event Poster </button>
                                                    </div>
                                                </div>

                                                <!-- Image preview below input -->
                                                <div style="margin-top: 10px;">
                                                    <img id="imagePreview" src="#" alt="Image Preview" style="display:none; max-width: 100%; max-height: 200px; border: 1px solid #ccc; border-radius: 5px;" />
                                                </div>

                                                <div class="form-group row justify-content-end">
                                                    <div class="col-lg-10">
                                                        <button type="submit" class="btn btn-raised btn-primary">Save Changes</button>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                    </section>

                                </div> <!-- ms-paper-content -->
                            </div> <!-- col-lg-9 -->


















                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    
                <?php endforeach; ?>




        </div>
    </div>
</section>


<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>