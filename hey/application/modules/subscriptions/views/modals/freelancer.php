
<?php if(!$this->session->userdata('company_logged_in')):?>
    <section class="form-bg">
    <div class="modal fade freelancerSub" id="freelancerSub" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text text-center"><small>Freelancer Offers</small></h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    





                <form action="<?php echo base_url(); ?>subscriptions/subscribe_user" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0">
                    <h5 class="modal-title" id="candidateSubscriptionLabel">Freelancer Subscription</h5>
                    <!-- <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button> -->
                    </div>
                    <div class="modal-body px-4">
                        <!-- Plan Selection -->
                        <div class="form-group">
                            <label for="plan_id">Choose Plan <span class="text-danger">*</span></label>
                            <select name="subscribed_for" class="form-control border-dark">
                            <option disabled selected>-- Select Plan --</option>
                            <option value="1 Year"> For ( 1 Year ) </option>
                            </select>
                        </div>

                        <!-- Network / Platform -->
                        <div class="form-group">
                            <label for="start_date"> Network / Platform <span class="text-danger">*</span></label>
                            <select name="network" class="form-control border-dark">
                                <option disabled selected>-- Select Network --</option>
                                <option value="MTN"> MTN </option>
                                <option value="AIRTEL"> AIRTEL </option>
                                <option value="BANK"> BANK </option>
                            </select>
                        </div>

                        <!-- Amount -->
                        <div class="form-group">
                            <label for="start_date">Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" min="<?php echo $amounts['freelancer_amount_ugx']; ?>" value="<?php echo $amounts['freelancer_amount_ugx']; ?>" placeholder="Amount" class="form-control border-dark" required>
                            <input type="hidden" name="user_id" placeholder="<?php echo $this->session->userdata('user_id');?>">
                        </div>

                        <!-- Reference Number -->
                        <div class="form-group">
                            <label for="start_date">Reference Number / Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" name="reference_number" placeholder="Reference Number / Transaction ID" class="form-control border-dark" required>
                        </div>

                        <!-- Start Date -->
                        <div class="form-group">
                            <label for="start_date"><small>Subscription will be active starting [Selected Date]</small> <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control border-dark" required>
                        </div>

                        <!-- End Date -->
                        <!-- <div class="form-group">
                            <label for="end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control border-dark" required>
                        </div> -->

                        <!-- Payment Status -->
                        <!-- <div class="form-group">
                            <label for="payment_status">Payment Status <span class="text-danger">*</span></label>
                            <select name="payment_status" class="form-control border-dark" required>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                            <option value="Failed">Failed</option>
                            </select>
                        </div> -->

                        <!-- Transaction ID (Optional) -->
                        <!-- <div class="form-group">
                            <label for="transaction_id">Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" class="form-control border-dark" placeholder="Transaction ID" required>
                        </div> -->

                        <!-- Transaction ID (Optional) -->
                        <div class="form-group">
                            <label for="transaction_id"> Screensot of payment <span class="text-danger">*</span></label>
                            <input type="file" name="userfile" class="form-control border-dark" required>
                        </div>

                        <!-- Notes (Optional) -->
                        <!-- <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" class="form-control border-dark" rows="3" placeholder="Optional notes..."></textarea>
                        </div> -->
                    </div>

                    <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success btn-block">Subscribe</button>
                    </div>
                </form>








                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>