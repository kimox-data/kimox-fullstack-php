    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- <div class="col-md-3">
          <a href="compose.html" class="btn btn-primary btn-block mb-3">Compose</a>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Folders</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                <li class="nav-item active">
                  <a href="#" class="nav-link">
                    <i class="fas fa-inbox"></i> Inbox
                    <span class="badge bg-primary float-right">12</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-envelope"></i> Sent
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-file-alt"></i> Drafts
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="fas fa-filter"></i> Junk
                    <span class="badge bg-warning float-right">65</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-trash-alt"></i> Trash
                  </a>
                </li>
              </ul>
            </div>

          </div>

        </div> -->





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
                <?php if(!empty($contact_messages)):?>
                <div class="btn-group">
                    <a href="<?php echo base_url();?>admin/contact/delete_all_contact_messages" onclick="return confirm('NOTE: You\'re about to delete the entire inbox, press ok to continue !!!');" class="btn btn-default btn-sm">
                        <i class="far fa-trash-alt text text-danger"></i>
                        <span> Delete all messages </span>
                    </a>
                </div>
                <?php endif; ?>
                <!-- /.btn-group -->
              </div>
              <div class="table-responsive mailbox-messages">
                <table class="table table-hover table-striped">
                  <tbody>


                <?php foreach($contact_messages as $message): ?>
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <a href="<?php echo base_url();?>admin/contact/delete_selected_contact_message/<?php echo $message->contact_message_id; ?>" onclick="return confirm('NOTE: You\'re about to delete this messages from your inbox, press ok to continue !!!');">
                            <i class="far fa-trash-alt text text-danger"></i>
                        </a>
                      </div>
                    </td>
                    <td>
                      <div class="icheck-primary">
                        <a href="<?php echo base_url();?>admin/contact/read_contact_message/<?php echo $message->contact_message_id; ?>">
                            <i class="far fa-eye text text-success"></i>
                        </a>
                      </div>
                    </td>
                    <td>
                      <div class="icheck-primary">
                        <?php if($message->status == 0): ?>
                            <i class="fas fa-star text-warning"></i>
                        <?php elseif($message->status == 1): ?>
                            <i class="fas fa-star text-muted"></i>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td class="mailbox-name"><a href="<?php echo base_url();?>admin/contact/read_contact_message/<?php echo $message->contact_message_id; ?>"><small><?php echo $message->name; ?></small></a></td>
                    <td class="mailbox-subject"><small><b><?php echo $message->subject; ?></b> - <?php echo word_limiter($message->message, 5); ?></small>
                    </td>
                    <td class="mailbox-date"><small><?php echo $message->message_date; ?></small></td>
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