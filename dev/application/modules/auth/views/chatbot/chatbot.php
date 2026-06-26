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
                            <th>#</th>
                            <th>Message 1</th>
                            <th>Message 2</th>
                            <th>Message 3</th>
                            <th>Reply</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $count = 1;?>
                        <?php $data = array_reverse($chatbot); ?>
                        <?php foreach($data as $chatbot): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo $chatbot->message; ?></td>
                            <td><?php echo $chatbot->message2; ?></td>
                            <td><?php echo $chatbot->message3; ?></td>
                            <td><?php echo $chatbot->reply; ?></td>
                            <td>
                                <p>
                                    <span><a href="<?php echo base_url();?>auth/chatbot/chatbot_view/<?php echo $chatbot->chat_id; ?>" class="btn btn-success btn-xs">View</a></span>
                                    <span><a href="<?php echo base_url();?>auth/chatbot/chatbot_delete/<?php echo $chatbot->chat_id;?>" class="btn btn-danger btn-xs">Delete</a></span>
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