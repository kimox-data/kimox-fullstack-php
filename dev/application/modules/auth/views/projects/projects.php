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
                                            <th>Project Name</th>
                                            <th>Project URL/Link</th>
                                            <th>Date Created</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $data = array_reverse($projects); ?>
                                        <?php foreach($data as $project): ?>
                                        <tr>
                                            <td><?php echo $project->project_name; ?></td>
                                            <?php if($project->has_url == 0): ?>
                                                <td><span class="badge badge-danger">NO URL</span></td>
                                            <?php else: ?>
                                                <td><span class="badge badge-success"><a href="<?php echo $project->project_url; ?>" target="_blank" class="text text-danger"><?php echo $project->project_url; ?></a></span></td>
                                            <?php endif;?>
                                            <td><?php echo $project->date_created; ?></td>
                                            <td>
                                                <p>
                                                    <span><a href="<?php echo base_url();?>auth/projects/project_view/<?php echo $project->project_id; ?>" class="btn btn-success btn-xs">View</a></span>
                                                    <span><a href="<?php echo base_url();?>auth/projects/project_delete/<?php echo $project->project_id;?>/<?php echo $project->project_image; ?>" class="btn btn-danger btn-xs">Delete</a></span>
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