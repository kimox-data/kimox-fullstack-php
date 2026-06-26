    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">
            <!-- <a href="mailbox.html" class="btn btn-primary btn-block mb-3">Back to Inbox</a> -->

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Other Comments</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <ul class="nav nav-pills flex-column">
                  <?php foreach($comments as $data): ?>
                    <?php if($data->is_approved == 0): ?>
                      <li class="nav-item active">
                        <a href="<?php echo base_url();?>admin/comments/read_comment/<?php echo $data->comment_id; ?>" class="nav-link <?php if($data->comment_id == $comment['comment_id']){echo 'text-warning';}?>">
                          <i class="fas fa-comment"></i> <?php $name = explode(' ', $data->client_name); echo $name[0]; ?>
                          <span class="float-right badge badge-danger"> Not Approved</span>
                        </a>
                      </li>
                    <?php else: ?>
                      <li class="nav-item active">
                        <a href="<?php echo base_url();?>admin/comments/read_comment/<?php echo $data->comment_id; ?>" class="nav-link <?php if($data->comment_id == $comment['comment_id']){echo 'text-warning';}?>">
                          <i class="fas fa-comment"></i> <?php $name = explode(' ', $data->client_name); echo $name[0]; ?>
                          <span class="float-right badge badge-success">Approved</span>
                        </a>
                      </li>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>


          </div>
          <!-- /.col -->
        <div class="col-md-9">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title">Read Comment</h3>

              <div class="card-tools">
                <a href="<?php echo base_url();?>admin/comments" class="btn btn-tool btn-outline-info btn-xs" >View all</a>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
              <div class="mailbox-read-info"> 
                <h5><b>Email :</b> <small class="text text-warning"><?php echo $comment['client_email']; ?></small><span class="mailbox-read-time float-right"><?php echo $comment['comment_date']; ?></span></h5>
              </div>
              </div>
              <!-- /.mailbox-controls -->
              <div class="mailbox-read-message">
                <p><b>Sender : <span class="text text-warning"><?php echo $comment['client_name']; ?></span></b></p>
                <p><b>Item Commented on : BLOG POST : <span class="text text-warning"><?php echo $blog['blog_title']; ?></span></b></p>
                <p><?php echo $comment['comment']; ?></p>
              <!-- /.mailbox-read-message -->
            </div>
            <!-- /.card-footer -->
            <div class="card-footer">
                <a href="<?php echo base_url();?>admin/comments/delete_selected_comment/<?php echo $comment['comment_id']; ?>" onclick="return confirm('NOTE: You\'re about to delete this comment from your archive, Note that daleting this comment it will be deleted from testimonials as well if it was approved,  press ok to delete !!!');" class="btn btn-default btn-sm">
                    <i class="far fa-trash-alt text text-danger"></i>
                    <span> Delete this comment </span>
                </a>

                <?php if($comment['is_approved'] == 0): ?>
                  <a href="<?php echo base_url();?>admin/comments/mark_comment_as_approved/<?php echo $comment['comment_id']; ?>/<?php echo 1; ?>" onclick="return confirm('NOTE: You\'re about to approve this comment, once the comment is approved, it will be vissible to outside users as testimonial,  press ok to approve !!!');" class="btn btn-default btn-sm">
                      <i class="far fa-comment text text-success"></i>
                      <span> Approve comment </span>
                  </a>
                <?php endif; ?>
                <?php if($comment['is_approved'] == 1): ?>
                  <a href="<?php echo base_url();?>admin/comments/mark_comment_as_approved/<?php echo $comment['comment_id']; ?>/<?php echo 0; ?>" onclick="return confirm('NOTE: You\'re about to disapprove this comment, once the comment is disapproved, it will be invissible to outside users,  press ok to disapprove !!!');" class="btn btn-default btn-sm">
                      <i class="far fa-comment text text-warning"></i>
                      <span> Disapprove comment </span>
                  </a>
                <?php endif; ?>
            </div>

            <!-- /.card-footer -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->