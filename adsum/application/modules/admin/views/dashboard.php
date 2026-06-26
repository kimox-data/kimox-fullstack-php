        <!-- Small boxes (Stat box) -->
        <div class="row">


          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php if($count_services != 0){ echo $count_services; }else{echo 0; } ?></h3>
                <p>Services</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/services"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php if($count_blogs != 0){ echo $count_blogs; }else{echo 0; } ?></h3>
                <p>Blogs</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/blogs"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php if($count_blog_categories != 0){ echo $count_blog_categories; }else{echo 0; } ?></h3>
                <p>Blog Categories</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/blogs/blog_categories"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php if($count_blog_comments != 0){ echo $count_blog_comments; }else{echo 0; } ?></h3>
                <p>Blog Comments</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/comments"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php if($count_faqs != 0){ echo $count_faqs; }else{echo 0; } ?></h3>
                <p>Faqs</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/faqs"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- <div class="col-lg-3 col-6">
            <div class="small-box bg-orange">
              <div class="inner">
                <h3><?php //if($count_requirements != 0){ echo $count_requirements; }else{echo 0; } ?></h3>
                <p>Requirments</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/eligibility"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-purple">
              <div class="inner">
                <h3><?php //if($count_eligibility != 0){ echo $count_eligibility; }else{echo 0; } ?></h3>
                <p>Eligibility</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a class="small-box-footer" href="<?php echo base_url(); ?>admin/faqs"> Read More <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div> -->


        </div>
        <!-- /.row -->