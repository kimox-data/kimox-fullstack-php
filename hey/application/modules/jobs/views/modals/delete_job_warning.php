<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-sm">Small modal</button> -->
<div class="modal fade deleteJobWarning<?php echo $job->job_id;?>" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <form action="<?php echo base_url(); ?>jobs/delete_job/<?php echo $job->job_id;?>" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
            <input type="hidden" name="image" value="<?php echo $job->job_image; ?>">
            <small class="text text-danger text-center">Note: Once you click 'Confirm Delete' you will lose all data belongs to this Job post ! </small>
            <button type="submit" class="btn btn-outline-success btn-sm btn-block"> Confirm Delete </button>
            </div>
        </form>
    </div>
</div>