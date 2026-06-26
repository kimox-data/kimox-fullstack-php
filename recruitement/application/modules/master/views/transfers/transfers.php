    <div class="row">
        <div class="col-md-12">

            <div class="panel">
                <div class="panel-body">
                    <table id="tableExample3" class="table table-vertical-align-middle table-responsive-sm">
                        <thead>
                        <tr>
                            <th> Persport No. </th>
                            <th> Company Name </th>
                            <th> Country </th>
                            <th> Status </th>
                            <th class="text-right"> Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach($transfers->result() as $transfer): ?>
                        <tr>
                            <td> 
                                <a class="system_color_text" href="<?php echo base_url(); ?>master/recruites/view/<?php echo $transfer->rec_id; ?>"><?php echo $transfer->passport_number; ?></a><br>
                            </td>
                            <td>
                                <a class="system_color_text" href="<?php echo base_url(); ?>master/companies/view/<?php echo $transfer->company_id; ?>"><?php echo $transfer->company_name; ?></a>
                            </td>
                            <td> <?php echo $transfer->country_name; ?> </td>
                            <td>
                                <span class="label label-success"><?php echo "Completed"; ?></span>
                            </td>
                            <td>
                                <div class="btn-group pull-right">
                                    <button class="btn btn-default btn-xs" data-toggle="modal" data-target="#transferR<?php echo $transfer->transfer_id; ?>"><i class="fa fa-folder"></i> See Reason </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="transferR<?php echo $transfer->transfer_id; ?>" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header text-center">
                                    <form method="post" action="<?php echo base_url();?>transfers/transfer_recruite_update/<?php echo $transfer->transfer_id; ?>" enctype="multipart/form-data">
                                    </div>
                                    <div class="modal-body">
                                    
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <p class="text system_color_text text-center"><?php echo $transfer->transfer_reason; ?></p>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group"><label> Update Reason Bellow<span class="text system_color_text">*</span></label> <textarea type="text" name="transfer_reason" class="form-control form-control-sm" placeholder="Transfer Reason" required ></textarea></div>
                                            </div>
                                        </div>


                                        
                                    </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Update Reason</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="pull-right">
        <ul class="pagination pagination-sm">
            <li class="disabled page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="active page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
        </ul>
    </div> -->