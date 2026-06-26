<div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><?= $title;?></h3>
                                <div class="actions pull-right">
                                    <i class="fa fa-chevron-down"></i>
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                            <div class="panel-body">
                                <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Service Title</th>
                                            <th>Service Icon</th>
                                            <th>Date Created</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $data = array_reverse($services); ?>
                                        <?php foreach($data as $service): ?>
                                        <tr>
                                            <td><?php echo $service->service_title; ?></td>
                                            <td><?php echo $service->service_icon; ?></td>
                                            <td><?php echo $service->date_created; ?></td>
                                            <td>
                                                <p>
                                                    <span><a href="<?php echo base_url();?>auth/services/service_view/<?php echo $service->service_id; ?>" class="btn btn-success btn-xs">View</a></span>
                                                    <span><a href="<?php echo base_url();?>auth/services/service_delete/<?php echo $service->service_id;?>/<?php echo $service->service_image;?>" class="btn btn-danger btn-xs">Delete</a></span>
                                                </p>
                                            </td>

                                            <!-- Scrolling Modal -->
                                            <div class="modal fade" id="viewservice<?php echo $service->service_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <!-- <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                            <h4 class="modal-title" id="myModalLabel">service Post</h4>
                                                        </div> -->
                                                        <div class="modal-body modal-scroll">
                                                            

                                                        <div class="row">
                                                        <div class="col-md-12 col-sm-12" id="view-mail-wrapper">
                                                            <div class="panel">
                                                                <div class="panel-body">
                                                                    
                                                                    <header>
                                                                        <h2><?= $title; ?></h2>
                                                                        <p class="pull-right"><strong>Date: </strong> <?php echo $service->date_created; ?></p>
                                                                    </header>
                                                                    <div class="row view-mail-header">
                                                                        <div class="col-md-12 ">
                                                                            <!-- <img src="assets/img/avatar4.gif" alt="" class="img-circle"> -->
                                                                            <strong><a href="#!">service Title: </a></strong> <?php echo $service->service_title; ?>
                                                                        </div>
                                                                        <div class="col-md-4 ">
                                                                            <br>
                                                                            <p><strong><a href="#!">Author: </a></strong> <?php echo $service->service_author; ?></p>
                                                                        </div>
                                                                        <div class="col-md-4 ">
                                                                            <br>
                                                                            <p><strong><a href="#!">service Icon: </a></strong> <?php echo $service->service_icon; ?></p>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <br>
                                                                            <p><strong><a href="#!">Views: </a></strong> <span class="badge badge-danger"><?php echo $service->views_count; ?> </span></p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <p>
                                                                                <strong><a href="#!">service Status: </a></strong>
                                                                                <?php if($service->service_status == 0): ?>
                                                                                    <span class="badge badge-danger">Not Approved</span>
                                                                                <?php else: ?>
                                                                                    <span class="badge badge-success">Approved</span>
                                                                                <?php endif;?>

                                                                            </p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <p><strong><a href="#!">service Category: </a></strong> <span class="badge badge-danger"><?php echo $service->category_name; ?></span></p>
                                                                        </div>
                                                                        <div class="col-md-8">
                                                                            <br>
                                                                            <p><strong><a href="#!">Comments Count: </a></strong> <span class="badge badge-danger"><?php echo $service->comments_count; ?> </span></p>
                                                                        </div>
                                                                        <!-- <div class="col-md-4">
                                                                            <div class="view-mail-reply pull-right">
                                                                                <button class="btn btn-sm btn-primary"><i class="fa fa-reply"></i> Reply</button>
                                                                                <button class="btn  btn-sm btn-default tooltips" data-original-title="Print" type="button" data-toggle="tooltip" data-placement="top" title="Print"><i class="fa fa-print"></i> 
                                                                                </button>
                                                                                <button class="btn btn-default btn-sm tooltips" data-original-title="Trash" data-toggle="tooltip" data-placement="top" title="Trash"><i class="fa fa-trash-o"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div> -->
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-md-12">

                                                                            <div class="panel view-mail-body">
                                                                                <div class="panel-body">
                                                                                    <h4><strong><a href="#!">service Image:</a></strong></h4>
                                                                                    <p><img src="<?php echo base_url();?>assets/services/images/news/<?php echo $service->service_image; ?>" width="200px" alt=""></p>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <h4><strong><a href="#!">service Description:</a></strong></h4>
                                                                                    <p><?php echo $service->service_description; ?></p>
                                                                                </div>
                                                                                <div class="panel-footer">
                                                                                    <br>
                                                                                    <p><a href="#!"><span class="attchments"><strong>service AUTHOR: </strong></span></a>
                                                                                    <span class="label label-default"><?php echo $service->service_author; ?></span></p>

                                                                                </div>


                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                        </div>




                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Scrolling Modal -->
                                        </tr>

                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>