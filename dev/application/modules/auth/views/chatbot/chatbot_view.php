<div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title">ChatBot: Update</h3>
                                <div class="actions pull-right">
                                    <i class="fa fa-chevron-down"></i>
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                            <div class="panel-body">

                                <form method="POST" action="<?php echo base_url();?>auth/chatbot/chatbot_update/<?php echo $chatbot['chat_id']; ?>" class="form-horizontal form-border" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Message 1</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="message" value="<?php echo $chatbot['message']; ?>" id="message" required placeholder="Message 1">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Message 2</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="message2" value="<?php echo $chatbot['message2']; ?>" id="message2" placeholder="Message 2">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Message 3</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="message3" value="<?php echo $chatbot['message3']; ?>" id="message3" placeholder="Message 3">
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">ChatBot Reply</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" name="reply" id="editor" placeholder="ChatBot Reply"><?php echo $chatbot['reply']; ?></textarea>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <div class="col-sm-offset-8 col-sm-10">
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </form>


                            </div>
                        </div>
                    </div>
                </div>