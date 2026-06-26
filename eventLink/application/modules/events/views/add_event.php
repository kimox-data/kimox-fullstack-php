
<div class="container container-full">
    <div class="ms-paper">
        <div class="row">           











            <div class="col-lg-12 ms-paper-content-container">
                <div class="ms-paper-content">







                    <section class="ms-component-section">
                        <h2 class="section-title"><?= $title; ?></h2>
                        <form class="form-horizontal" autocomplete="off" action="<?php echo base_url();?>events/upload_event_data" method="POST" enctype="multipart/form-data">
                            <fieldset>
                                <!-- <legend>Legend</legend> -->
                                <div class="form-group row">
                                    <label for="inputEmail" autocomplete="false" class="col-lg-2 control-label">Event Title</label>
                                    <div class="col-lg-10">
                                        <input type="text" class="form-control" name="event_title" id="inputEmail" placeholder="Event Title" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputPassword" autocomplete="new-password" class="col-lg-2 control-label">Event Category</label>
                                    <div class="col-lg-10">
                                        <select id="select112" name="category_id" class="form-control selectpicker" data-live-search="true" data-dropup-auto="false" required>
                                            <option>-- Select --</option>
                                            <?php foreach($categories as $cat): ?>
                                            <option value="<?php echo $cat->category_id; ?>"><?php echo $cat->category_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="textArea" class="col-lg-2 control-label">Event Location / Venue</label>
                                    <div class="col-lg-10">
                                        <textarea class="form-control" name="event_location" rows="2" id="textArea" required></textarea>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="textArea" class="col-lg-2 control-label">Event Description</label>
                                    <div class="col-lg-10">
                                        <textarea class="form-control summernote" name="event_description" rows="2" id="textArea" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Start Date</label>
                                    <div class="col-lg-10">
                                        <input name="event_start_date" type="date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Start Time</label>
                                    <div class="col-lg-10">
                                        <input name="event_start_time" type="time" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">End Date</label>
                                    <div class="col-lg-10">
                                        <input name="event_end_date" type="date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">End Time</label>
                                    <div class="col-lg-10">
                                        <input name="event_end_time" type="time" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Standard Tickets Quantity</label>
                                    <div class="col-lg-10">
                                        <input name="standard_tickets_quantity" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">VIP Tickets Quantity</label>
                                    <div class="col-lg-10">
                                        <input name="vip_tickets_quantity" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">VVIP Tickets Quantity</label>
                                    <div class="col-lg-10">
                                        <input name="vvip_tickets_quantity" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Standard Ticket Price</label>
                                    <div class="col-lg-10">
                                        <input name="standard_ticket_price" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">VIP Ticket Price</label>
                                    <div class="col-lg-10">
                                        <input name="vip_ticket_price" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">VVIP Ticket Price</label>
                                    <div class="col-lg-10">
                                        <input name="vvip_ticket_price" type="number" min="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Public Account Number</label>
                                    <div class="col-lg-10">
                                        <input name="account_number" type="text" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-end">
                                    <label for="datePicker" class="col-lg-2 control-label">Public Account Names</label>
                                    <div class="col-lg-10">
                                        <input name="account_names" type="text" class="form-control" required>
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
                                        <input type="file" name="userfile" id="ms-form-pass" class="form-control" required onchange="previewImage(event)">
                                        <button type="button" class="btn btn-primary"><i class="icon ion-md-images"></i> Upload Event Poster </button>
                                    </div>
                                </div>

                                <!-- Image preview below input -->
                                <div style="margin-top: 10px;">
                                    <img id="imagePreview" src="#" alt="Image Preview" style="display:none; max-width: 100%; max-height: 200px; border: 1px solid #ccc; border-radius: 5px;" />
                                </div>

                                <div class="form-group row justify-content-end">
                                    <div class="col-lg-10">
                                        <button type="submit" class="btn btn-raised btn-primary">Save Event Data</button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </section>

                </div> <!-- ms-paper-content -->
            </div> <!-- col-lg-9 -->
        </div> <!-- row -->
    </div> <!-- ms-paper -->
</div> <!-- container -->


<!-- JavaScript for preview -->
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