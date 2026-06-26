    <!-- Main content -->
    <section class="content">
      <div class="row">


        <!-- /.col -->
        <div class="col-md-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
              <div class="mailbox-controls">
                <!-- Check all button -->
                <?php if(!empty($comments)):?>
                <div class="btn-group">
                    <a href="<?php echo base_url();?>admin/comments/delete_all_comments" onclick="return confirm('NOTE: You\'re about to delete the entire comments data, please note that deleting all comments you might lose all testimonials as well, press ok to delete !!!');" class="btn btn-default btn-sm">
                        <i class="far fa-trash-alt text text-danger"></i>
                        <span> Delete all comments </span>
                    </a>
                </div>
                <?php endif; ?>
                <!-- /.btn-group -->
              </div>
              <div class="table-responsive mailbox-messages">
                <table class="table table-hover table-striped">
                  <tbody>


                <?php foreach($comments as $comment): ?>
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <a href="<?php echo base_url();?>admin/comments/delete_selected_comment/<?php echo $comment->comment_id; ?>" onclick="return confirm('NOTE: You\'re about to delete this comment from your archive, Note that daleting this comment it will be deleted from testimonials as well if it was approved,  press ok to delete !!!');">
                            <i class="far fa-trash-alt text text-danger"></i>
                        </a>
                      </div>
                    </td>
                    <td>
                      <div class="icheck-primary">
                        <a href="<?php echo base_url();?>admin/comments/read_comment/<?php echo $comment->comment_id; ?>">
                            <i class="far fa-eye text text-success"></i>
                        </a>
                      </div>
                    </td>
                    <td>
                      <div class="icheck-primary">
                        <?php if($comment->is_approved == 1): ?>
                            <p class="badge badge-success">Approved</p>
                        <?php elseif($comment->is_approved == 0): ?>
                            <p class="badge badge-danger">Not Approved</p>
                        <?php else: ?>
                            <p class="badge badge-muted">Undefined</p>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td class="mailbox-name"><a href="<?php echo base_url();?>admin/comments/read_comment/<?php echo $comment->comment_id; ?>"><small><?php echo $comment->client_name; ?></small></a></td>
                    <td class="mailbox-subject"><small><?php echo word_limiter($comment->comment, 10); ?></small>
                    </td>
                    <td class="mailbox-date"><small><?php echo $comment->comment_date; ?></small></td>
                  </tr>
                <?php endforeach; ?>

                  </tbody>
                </table>
                <!-- /.table -->
              </div>
              <!-- /.mail-box-messages -->
            </div>




          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>