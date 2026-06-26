
<!--  Our history data  -->
<div class="row g-5">
  <div class="col-12">
    <!-- <hr> -->
    <h3 class="fw-black">Messages </h3>
    <div class="table-responsive">
      <table class="table table-hover">
        <!-- <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Status</th>
            <th scope="col">Sender</th>
            <th scope="col">Subject</th>
            <th scope="col">Date</th>
            <th scope="col">Action</th>
          </tr>
        </thead> -->
        <tbody>
          
          <?php if (!empty($messages)): ?>
          <form class="content-section" action="<?php echo base_url();?>auth/contact/delete_contact_messages" method="post" enctype="multipart/form-data" id="myContactMessagesForm">
          <?php foreach(array_reverse($messages) as $data): ?>
            <tr>
              <td>
                <input class="form-check-input" type="checkbox" name="msg[]" id="msg<?php echo $data->message_id; ?>" value="<?php echo $data->message_id; ?>">
                <input type="hidden" name="column_name" value="message_id">
              </td>
              <!-- <td data-bs-toggle="modal" data-bs-target="#readMessage<?php echo $data->message_id; ?>">
              <?php if($data->status == 0): ?>
              <span class="badge rounded-pill bg-success d-none d-sm-inline-block align-text-top">Unread</span>
              <?php endif; ?>
              </td> -->
              <td data-bs-toggle="modal" data-bs-target="#readMessage<?php echo $data->message_id; ?>"><small class="fw-bold text-primary text-left"><?php echo $data->name; ?></small></td>
              <td data-bs-toggle="modal" data-bs-target="#readMessage<?php echo $data->message_id; ?>"><small class="text-secondary fw-bold text-left"><?php echo $data->subject; ?></small></td>
              <td data-bs-toggle="modal" data-bs-target="#readMessage<?php echo $data->message_id; ?>"><small class="text-secondary text text-right"><?php echo $data->date_created; ?></small></td>
            </tr>
          <div class="col-md-6">
                <div class="modal fade" id="readMessage<?php echo $data->message_id; ?>" tabindex="-1" aria-labelledby="exampleCenteredModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h6 class="modal-title" id="exampleCenteredModalLabel"><?php echo $data->name; ?></h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">


                        
                      <!-- <div class="card overflow-hidden collapse email-collapse"> -->
                        <div class="card-header d-flex align-items-center gap-3 navbar-light"><button class="btn link-secondary px-0 d-none d-lg-flex shadow-none" type="button" data-toggle="inner-sidebar-collapse">
                            <!-- <a href="javascript:void(0)" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip" title="Archive">
                              <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z" />
                                <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd" />
                              </svg>
                            </a> -->
                            <!-- <a href="javascript:void(0)" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip" title="Report spam">
                              <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                              </svg>
                            </a> -->
                            <!-- <a href="javascript:void(0)" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip" title="Mark as unread">
                              <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                              </svg>
                            </a> -->
                            <a href="<?php echo base_url();?>auth/contact/delete_message/<?php echo $data->message_id; ?>" onclick="return confirm('Action will delete the following message, press OK to continue !');" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip" title="Delete Message">
                              <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                              </svg>
                            </a>
                          </nav>
                        </div>
                        <div class="card-body" data-simplebar>
                          <div class="d-flex align-items-center mb-3 small">
                            <img src="<?php echo base_url();?>auth_data/assets/img/contact/client_avatar/img.png" alt="Image" width="57" height="57" class="rounded-circle" loading="lazy">
                            <div class="text-secondary ms-3">
                              <div class="text-dark fw-bold"><strong class="text text-primary">From: </strong><?php echo $data->name; ?></div>
                              <div class="small"><strong class="text text-primary">To: </strong> Robinson Recruitments (RRS)</div>
                              <div class="small">
                              <strong class="text text-primary">Date: </strong><?php echo $data->date_created; ?>
                              </div>
                            </div>
                            <!-- <div class="ms-auto d-flex">
                              <button type="button" class="btn btn-sm d-flex align-items-center btn-starred shadow-none" data-bs-toggle="button">
                                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                              </button>
                              <button type="button" class="btn link-secondary btn-sm d-flex align-items-center shadow-none" data-bs-toggle="tooltip" title="Reply">
                                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                  <path fill-rule="evenodd" d="M7.707 3.293a1 1 0 010 1.414L5.414 7H11a7 7 0 017 7v2a1 1 0 11-2 0v-2a5 5 0 00-5-5H5.414l2.293 2.293a1 1 0 11-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                              </button>
                            </div> -->
                          </div>
                          <h5><strong class="text text-primary">Subject: </strong><?php echo $data->subject; ?></h5>
                          <hr>
                          <div class="small">
                            <div align="justify">
                              <p><?php echo $data->message; ?></p>
                            </div>
                          </div>
                          <hr>

                          <!-- <p class="text-muted small mb-0">Attachments</p>
                          <ul class="list-inline small">
                            <li class="list-inline-item">
                              <a href="javascript:void(0)" class="link-secondary text-decoration-underline d-inline-flex gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                  <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                                </svg>
                                Screenshot.png
                              </a>
                            </li>
                            <li class="list-inline-item">
                              <a href="javascript:void(0)" class="link-secondary text-decoration-underline d-inline-flex gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                  <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                </svg>
                                Detail.txt
                              </a>
                            </li>
                          </ul>
                          <button type="button" class="btn btn-sm btn-light d-inline-flex gap-2">
                            <svg width="17" height="17" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                              <path fill-rule="evenodd" d="M7.707 3.293a1 1 0 010 1.414L5.414 7H11a7 7 0 017 7v2a1 1 0 11-2 0v-2a5 5 0 00-5-5H5.414l2.293 2.293a1 1 0 11-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Reply
                          </button>
                          <button type="button" class="btn btn-sm btn-light d-inline-flex gap-2">
                            <svg width="17" height="17" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                              <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Forward
                          </button> -->
                        </div>
                      <!-- </div> -->





                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary">Awesome</button> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          <?php endforeach; ?>
          </form>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text text-center"><h4>No Messages Found</h4></td>
            </tr>
          <?php endif; ?>

        </tbody>
        <?php if (!empty($messages)): ?>
        <tfooter>
          <tr>
            <th scope="col" colspan="5" class="text text-right">
                <button class="btn btn-outline-info btn-sm" onclick="messagesCheckboxes();">All</button>
                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                  <button id="btn" class="d-flex btn btn-sm btn-outline-danger float-left" onclick="messageAction();" data-bs-toggle="tooltip" title="Delete"> Delete messages </button>
                </div>
            </th>
          </tr>
        </tfooter>
        <?php endif; ?>
      </table>
    </div>
  </div>

</div>

<script>
        function messagesCheckboxes() {
          // Get all checkboxes within the table
          var checkboxes = document.querySelectorAll('input[type="checkbox"]');
          
          // Check if all checkboxes are already checked
          var allChecked = true;
          checkboxes.forEach(function(checkbox) {
              if (!checkbox.checked) {
                  allChecked = false;
              }
          });

          // Toggle the checked state of all checkboxes
          checkboxes.forEach(function(checkbox) {
              checkbox.checked = !allChecked;
          });
        }
  var form = document.getElementById('myContactMessagesForm');
  var button = document.getElementById('btn');

        function messageAction() {
            var userConfirmed = confirm("Action will delete all selected messages, press ok to continue");
            if (userConfirmed) {
                form.submit();
            } else {
                alert("You chose to cancel.");
            }
        }
</script>