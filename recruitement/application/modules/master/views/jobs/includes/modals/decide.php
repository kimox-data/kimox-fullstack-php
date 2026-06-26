


    <div class="modal fade" id="decideModalJob<?php echo $job->job_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-center">
                <h5>
                    <?php echo $job->job_title; ?>
                </h5>
                </div>
                <div class="modal-body">
                    <center>
                        <p>
                            <small class="text system_color_text">
                                Action will Decide if you want to Delete or Update the Job, Choose!
                            </small>
                        </p>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModalJob<?php echo $job->job_id; ?>" data-dismiss="modal">Update</button>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#deleteModalJob<?php echo $job->job_id; ?>" data-dismiss="modal">Delete</button>
                    </center>

                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                    </div>
            </div>
        </div>
    </div>