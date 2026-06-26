



        <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"> vission List </h3>
                <a href="<?php echo base_url(); ?>admin/vission/add_vission" class="btn btn-outline-warning btn-sm float-right"> Add vission </a>
              </div>
              <!-- ./card-header -->
              <!-- table table-head-fixed text-nowrap -->
              <div class="card-body">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Item Title</th>
                      <th>Image</th>
                      <th>Date Created</th>
                      <th>Options</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php $count = 1; foreach($vission as $data): ?>
                        <tr data-widget="expandable-table" aria-expanded="false">
                        <td><?=$count++;?></td>
                        <td><?php echo $data->vission_title; ?></td>
                        <td class="text text-warning"><small><?php echo $data->date_created; ?></small></td>
                        <td class="text text-center"><a href="<?php echo base_url(); ?>assets/img/about/vission/<?php echo $data->vission_image; ?>"><img src="<?php echo base_url();?>assets/img/about/vission/<?php echo $data->vission_image; ?>" width="70px" alt=""></a></td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/vission/edit_vission/<?php echo $data->vission_id; ?>" class="badge badge-info" onclick="return confirm('You\'re about to edit this vission, continue?'); ">Edit</a>
                            <a href="<?php echo base_url(); ?>admin/vission/delete_vission/<?php echo $data->vission_id; ?>" class="badge badge-danger" onclick="return confirm('You\'re about to delete this vission, continue?');">Delete</a>
                        </td>
                        </tr>
                        <tr class="expandable-body">
                        <td colspan="6">
                            <hr>
                            <h5 class="text text-warning" style="padding-left: 20px;">Description</h5>
                            <p>
                                <?php echo $data->vission_description; ?>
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