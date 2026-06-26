
                <!--mail wrapper start-->
                <div class="row">



                    <div class="col-md-4 col-sm-12" id="inbox-wrapper">

                        <section class="panel">
                            <header class="panel-heading wht-bg">
                                <h4 class="gen-case">Inbox
                        <!-- <form action="#" class="pull-right mail-src-position">
                            <div class="input-append">
                                <input type="text" class="form-control " placeholder="Search Mail">
                            </div>
                        </form> -->
                       </h4>
                            </header>
                            <div class="panel-body minimal">
                                
                                 <div class="table-responsive pull-left">
                                    <table class="table table-inbox table-hover">
                                        <tbody>


                                            <?php $data = array_reverse($messages);?>
                                            <?php foreach($data as $message): ?>
                                                <tr class="unread">
                                                    <!-- <td><i class="fa fa-star-o"></i></td> -->
                                                    <td class="message">
                                                        <a href="<?php echo base_url();?>auth/contact/contact_message_view/<?php echo $message->message_id; ?>">
                                                            <span class="title"><?php echo $message->name;?></span>
                                                            <span class="text text-info"><?php echo word_limiter($message->message, 6);?></span>
                                                        </a>
                                                    </td>
                                                    <td class="text-right">(<?php echo $message->date_created;?>)
                                                        <?php if($message->status == 0): ?>
                                                            <span class="label label-success pull-right">Not Opened</span>
                                                        <?php else: ?>
                                                            <span class="label label-danger pull-right">Opened</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>




                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </section>

                    </div>
                    <div class="col-md-8 col-sm-12" id="view-mail-wrapper">
                        <div class="panel">
                            <div class="panel-body">
                                <header>
                                    <h2><?php echo $message_view['subject'];?></h2>
                                    <p class="pull-right"><?php echo $message_view['date_created']." - ".$message_view['time_created'];?> </p>
                                </header>
                                <div class="row view-mail-header">
                                    <div class="col-md-8 ">
                                        <img src="<?php echo base_url();?>assets/dev/img/000.png" alt="" width="50px" class="img-circle">
                                    </div>
                                    <div class="col-md-8 ">
                                        <strong><a href="#"><?php echo $message_view['name'];?></a></strong> to <a href="#">Me</a><br>
                                        <strong><a href="#">Email</a></strong> : <a href="#"><?php echo $message_view['email'];?></a>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="view-mail-reply pull-right">
                                            <!-- <button class="btn btn-sm btn-primary"><i class="fa fa-reply"></i> Reply</button>
                                            <button class="btn  btn-sm btn-default tooltips" data-original-title="Print" type="button" data-toggle="tooltip" data-placement="top" title="Print"><i class="fa fa-print"></i> 
                                            </button> -->
                                            <a href="<?php echo base_url();?>auth/contact/contact_message_delete/<?php echo $message_view['message_id']; ?>" class="btn btn-danger btn-sm tooltips" data-original-title="Trash" data-toggle="tooltip" data-placement="top" title="Trash"><i class="fa fa-trash-o"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="panel view-mail-body">
                                            <div class="panel-body">
                                                <p> <?php echo $message_view['message'];?> </p>
                                            </div>
                                            <!-- <div class="panel-footer">
                                                <h5>Attchments (1 file, 15.3 KB)</h5>
                                                <br>
                                                <span class="label label-default">Photoshop</span>
                                                <a href="#"><span class="attchments">mockups.psd</span></a>
                                                <button class="btn btn-sm btn-primary pull-right">Download</button>
                                                <button class="btn btn-sm btn-default pull-right"><i class="fa fa-share-square-o"></i> Share</button>

                                            </div> -->


                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
