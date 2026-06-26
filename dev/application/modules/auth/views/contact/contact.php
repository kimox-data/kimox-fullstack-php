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
                                            <th>Email</th>
                                            <th>Time</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $data = array_reverse($messages); ?>
                                        <?php foreach($data as $message): ?>
                                        <tr>
                                            <td><?php echo $message->email; ?></td>
                                            <td><?php echo $message->date_created." - ".$message->time_created; ?></td>
                                            <td><?php echo word_limiter($message->message, 4); ?></td>
                                            <?php if($message->status == 0): ?>
                                                <td><span class="badge badge-success">Not Opened</span></td>
                                            <?php else: ?>
                                                <td><span class="badge badge-dark">Opened</span></td>
                                            <?php endif;?>
                                            <td>
                                                <p>
                                                    <span><a href="<?php echo base_url();?>auth/contact/contact_message_view/<?php echo $message->message_id;?>" class="btn btn-success btn-xs">View</a></span>
                                                    <span><a href="<?php echo base_url();?>auth/contact/contact_message_delete/<?php echo $message->message_id;?>" class="btn btn-danger btn-xs">Delete</a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>