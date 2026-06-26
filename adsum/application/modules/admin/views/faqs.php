<div class="row">
    <div class="col-lg-12">
        <h4 class="page-header text-center text-muted"> faqs Header Section </h4><hr>
    </div>
</div>
<form action="<?php echo base_url();?>admin/faqs/update_faqs_header/<?php echo $faqs_header['faqs_header_background_image']; ?>" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-9">
        <div class="row">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Faqs Background <span class="text text-warning">*</span></label>
                    <input type="file" name="userfile" class="form-control" style="border-radius: 0px;">
                    <input type="hidden" name="faqs_header_id" value="<?php echo $faqs_header['faqs_header_id']; ?>">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for=""> Faqs Title <span class="text text-warning">*</span></label>
                    <input type="text" name="faqs_header_title" value="<?php echo $faqs_header['faqs_header_title']; ?>" class="form-control" placeholder="Faqs Title" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Faqs Header <span class="text text-warning">*</span></label>
                    <input type="text" name="faqs_header" value="<?php echo $faqs_header['faqs_header']; ?>" class="form-control" placeholder="Haqs Header" style="border-radius: 0px;">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label for=""> Faqs Description <span class="text text-warning">*</span></label>
                    <textarea type="text" name="faqs_description" class="form-control" placeholder="Faqs Description" style="border-radius: 0px;"><?php echo $faqs_header['faqs_description']; ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="row">
            <div class="col-lg-12 text text-center">
                <label for="">Current faq background</label>
                <img src="<?php echo base_url();?>assets/img/faqs/bg/<?php echo $faqs_header['faqs_header_background_image']; ?>" width="200px" alt="">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-lg-12 text text-center">
                <button type="submit" class="btn btn-outline-warning">Update Content</button>
            </div>
        </div>
    </div>
    
</div>
</form>

<div class="row">
    <div class="col-lg-12">
        <hr>
            <h4 class="page-header text-center text-muted">faqs list</h4>
        <hr>
    </div>
</div>



        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> faqs List </h3>
                <a href="<?php echo base_url(); ?>admin/faqs/add_faq" class="btn btn-outline-warning btn-sm float-right"> Add faq </a>
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Faq (Question)</th>
                      <th>Faq (Status)</th>
                      <th>Date Created</th>
                      <th>Options</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($faqs as $faq): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo word_limiter($faq->faq_question, 5); ?></td>
                        <td><?php if($faq->faq_status === 'show' || $faq->faq_status === 'Show'){ echo "<p class='badge badge-success'>showen</p>";}else{echo "<p class='badge badge-danger'>Hidden</p>";} ?></td>
                        <td class="text text-warning"><small><?php echo $faq->date_created; ?></small></td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/faqs/edit_faq/<?php echo $faq->faq_id; ?>" class="badge badge-info" onclick="return confirm('You\'re about to edit this faq, continue?'); ">Edit</a>
                            <a href="<?php echo base_url(); ?>admin/faqs/delete_faq/<?php echo $faq->faq_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this faq, continue?');">Delete</a>
                        </td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="5">
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;"> Question </h5>
                            <p>
                                <?php echo $faq->faq_question?>
                            </p>
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;"> Answer </h5>
                            <p>
                                <?php echo $faq->faq_answer?>
                            </p>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>