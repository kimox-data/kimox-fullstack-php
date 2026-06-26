
<?php if($this->session->userdata('company_logged_in')):?>
    <section class="form-bg">
    <div class="modal fade confirmDelete" id="confirmDelete" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title"><small>Are you sure you want to delete this Job ?</small></h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <a href="<?php echo base_url(); ?>jobs/delete_job/<?php echo $detail['job_id']; ?>" class="btn btn-success btn-block">Confirm Delete</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>