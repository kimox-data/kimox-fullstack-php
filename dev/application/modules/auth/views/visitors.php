<div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><?= $title;?> : <span><a href="<?php echo base_url();?>auth/visitors/visitors_empty/" class="btn btn-danger btn-xs">Delete All</a></span></h3>
                                <div class="actions pull-right">
                                    <i class="fa fa-chevron-down"></i>
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                            <div class="panel-body">
                                <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>IP Address</th>
                                            <th>Hostname</th>
                                            <th>Country</th>
                                            <th>City</th>
                                            <th>Region</th>
                                            <th>Longtude</th>
                                            <th>Latitude</th>
                                            <th>Visit Time</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $data = array_reverse($visitors); ?>
                                        <?php foreach($data as $visitor): ?>
                                        <tr>
                                            <td><?php echo $visitor->ip_address; ?></td>
                                            <td><?php echo $visitor->hostname; ?></td>
                                            <td><?php echo $visitor->country; ?></td>
                                            <td><?php echo $visitor->city; ?></td>
                                            <td><?php echo $visitor->region; ?></td>
                                            <td><?php echo $visitor->longitude; ?></td>
                                            <td><?php echo $visitor->latitude; ?></td>
                                            <td><?php echo $visitor->visit_time; ?></td>
                                            <td>
                                                <p>
                                                    <span><a href="<?php echo base_url();?>auth/visitors/visitors_delete/<?php echo $visitor->id;?>" class="btn btn-danger btn-xs">Delete</a></span>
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