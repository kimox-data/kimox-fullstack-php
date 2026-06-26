    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">
            <!-- <a href="mailbox.html" class="btn btn-primary btn-block mb-3">Back to Inbox</a> -->

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Other Messages</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <ul class="nav nav-pills flex-column">
                  <?php foreach($contact_messages as $data): ?>
                    <?php if($data->status == 0): ?>
                      <li class="nav-item active">
                        <a href="<?php echo base_url();?>admin/contact/read_contact_message/<?php echo $data->contact_message_id; ?>" class="nav-link <?php if($data->contact_message_id == $message['contact_message_id']){echo 'text-warning';}?>">
                          <i class="fas fa-envelope"></i> <?php $name = explode(' ', $data->name); echo $name[0]; ?>
                          <span class="float-right"><i class="fas fa-star text text-warning"></i></span>
                        </a>
                      </li>
                    <?php else: ?>
                      <li class="nav-item active">
                        <a href="<?php echo base_url();?>admin/contact/read_contact_message/<?php echo $data->contact_message_id; ?>" class="nav-link <?php if($data->contact_message_id == $message['contact_message_id']){echo 'text-warning';}?>">
                          <i class="fas fa-envelope"></i> <?php $name = explode(' ', $data->name); echo $name[0]; ?>
                          <span class="float-right"><i class="fas fa-star text text-muted"></i></span>
                        </a>
                      </li>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>





            <!-- <div class="card">
              <div class="card-header">
                <h3 class="card-title">Labels</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <ul class="nav nav-pills flex-column">
                  <li class="nav-item">
                    <a class="nav-link" href="#"><i class="far fa-circle text-danger"></i> Important</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#"><i class="far fa-circle text-warning"></i> Promotions</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#"><i class="far fa-circle text-primary"></i> Social</a>
                  </li>
                </ul>
              </div>
            </div> -->
          </div>
          <!-- /.col -->
        <div class="col-md-9">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title">Read Message</h3>

              <div class="card-tools">
                <a href="<?php echo base_url();?>admin/contact/contact_messages" class="btn btn-tool btn-outline-info btn-xs" >View all</a>
                <!-- <a href="#" class="btn btn-tool" title="Previous"><i class="fas fa-chevron-left"></i></a>
                <a href="#" class="btn btn-tool" title="Next"><i class="fas fa-chevron-right"></i></a> -->
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
              <div class="mailbox-read-info">
                <h5><b>Subject :</b> <small class="text text-warning"><?php echo $message['subject']; ?></small><span class="mailbox-read-time float-right"><?php echo $message['message_date']; ?></span></h5>
                <h5><b>Email :</b> <small class="text text-warning" style="text-transform: lowercase;"><?php echo $message['email']; ?></small></h5>
                <h5><b>Phone :</b> <small class="text text-warning"><?php echo $message['phone']; ?></small></h5>
              </div>
              <!-- /.mailbox-read-info -->
              <!-- <div class="mailbox-controls with-border text-center">
                <div class="btn-group">
                  <button type="button" class="btn btn-default btn-sm" data-container="body" title="Delete">
                    <i class="far fa-trash-alt"></i>
                  </button>
                  <button type="button" class="btn btn-default btn-sm" data-container="body" title="Reply">
                    <i class="fas fa-reply"></i>
                  </button>
                  <button type="button" class="btn btn-default btn-sm" data-container="body" title="Forward">
                    <i class="fas fa-share"></i>
                  </button>
                </div> -->
                <!-- /.btn-group -->
                <!-- <button type="button" class="btn btn-default btn-sm" title="Print">
                  <i class="fas fa-print"></i>
                </button> -->
              </div>
              <!-- /.mailbox-controls -->
              <div class="mailbox-read-message">
                <p><b>Sender : <span class="text text-warning"><?php echo $message['name']; ?></span></b></p>
                <p><?php echo $message['message']; ?></p>
              <!-- /.mailbox-read-message -->
            </div>
            <!-- /.card-footer -->
            <div class="card-footer">
                <a href="<?php echo base_url();?>admin/contact/delete_selected_contact_message/<?php echo $message['contact_message_id']; ?>" onclick="return confirm('NOTE: You\'re about to delete this message from your inbox, press ok to continue !!!');" class="btn btn-default btn-sm">
                    <i class="far fa-trash-alt text text-danger"></i>
                    <span> Delete this messages </span>
                </a>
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