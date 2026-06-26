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
                                            <th>Blog Title</th>
                                            <th>Blog Author</th>
                                            <th>Status</th>
                                            <th>Views</th>
                                            <th>Category</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $data = array_reverse($blogs); ?>
                                        <?php foreach($data as $blog): ?>
                                        <tr>
                                            <td><?php echo $blog->blog_title; ?></td>
                                            <td><?php echo $blog->blog_author; ?></td>
                                            <?php if($blog->blog_status == 0): ?>
                                                <td><span class="badge badge-danger">Not Approved</span></td>
                                            <?php else: ?>
                                                <td><span class="badge badge-success">Approved</span></td>
                                            <?php endif;?>
                                            <td><?php echo $blog->views_count; ?></td>
                                            <td><?php echo $blog->category_name; ?></td>
                                            <td>
                                                <p>
                                                    <span><a href="<?php echo base_url();?>auth/blogs/blog_view/<?php echo $blog->blog_id; ?>" class="btn btn-success btn-xs">View</a></span>
                                                    <span><a href="<?php echo base_url();?>auth/blogs/blog_delete/<?php echo $blog->blog_id;?>/<?php echo $blog->blog_image;?>" class="btn btn-danger btn-xs">Delete</a></span>
                                                </p>
                                            </td>

                                            <!-- Scrolling Modal -->
                                            <div class="modal fade" id="viewBlog<?php echo $blog->blog_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <!-- <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                            <h4 class="modal-title" id="myModalLabel">Blog Post</h4>
                                                        </div> -->
                                                        <div class="modal-body modal-scroll">
                                                            

                                                        <div class="row">
                                                        <div class="col-md-12 col-sm-12" id="view-mail-wrapper">
                                                            <div class="panel">
                                                                <div class="panel-body">
                                                                    
                                                                    <header>
                                                                        <h2><?= $title; ?></h2>
                                                                        <p class="pull-right"><strong>Date: </strong> <?php echo $blog->date_created; ?></p>
                                                                    </header>
                                                                    <div class="row view-mail-header">
                                                                        <div class="col-md-12 ">
                                                                            <!-- <img src="assets/img/avatar4.gif" alt="" class="img-circle"> -->
                                                                            <strong><a href="#!">Blog Title: </a></strong> <?php echo $blog->blog_title; ?>
                                                                        </div>
                                                                        <div class="col-md-4 ">
                                                                            <br>
                                                                            <p><strong><a href="#!">Author: </a></strong> <?php echo $blog->blog_author; ?></p>
                                                                        </div>
                                                                        <div class="col-md-4 ">
                                                                            <br>
                                                                            <p><strong><a href="#!">Blog Icon: </a></strong> <?php echo $blog->blog_icon; ?></p>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <br>
                                                                            <p><strong><a href="#!">Views: </a></strong> <span class="badge badge-danger"><?php echo $blog->views_count; ?> </span></p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <p>
                                                                                <strong><a href="#!">Blog Status: </a></strong>
                                                                                <?php if($blog->blog_status == 0): ?>
                                                                                    <span class="badge badge-danger">Not Approved</span>
                                                                                <?php else: ?>
                                                                                    <span class="badge badge-success">Approved</span>
                                                                                <?php endif;?>

                                                                            </p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <p><strong><a href="#!">Blog Category: </a></strong> <span class="badge badge-danger"><?php echo $blog->category_name; ?></span></p>
                                                                        </div>
                                                                        <div class="col-md-8">
                                                                            <br>
                                                                            <p><strong><a href="#!">Comments Count: </a></strong> <span class="badge badge-danger"><?php echo $blog->comments_count; ?> </span></p>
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
                                                                                    <h4><strong><a href="#!">Blog Image:</a></strong></h4>
                                                                                    <p><img src="<?php echo base_url();?>assets/blogs/images/news/<?php echo $blog->blog_image; ?>" width="200px" alt=""></p>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <h4><strong><a href="#!">Blog Description:</a></strong></h4>
                                                                                    <p><?php echo $blog->blog_description; ?></p>
                                                                                </div>
                                                                                <div class="panel-footer">
                                                                                    <br>
                                                                                    <p><a href="#!"><span class="attchments"><strong>BLOG AUTHOR: </strong></span></a>
                                                                                    <span class="label label-default"><?php echo $blog->blog_author; ?></span></p>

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