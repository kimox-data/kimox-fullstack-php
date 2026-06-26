  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo base_url();?>" class="brand-link text-center">
      <img src="<?php echo base_url();?>assets/img/logos/adsum-logo-0.png" class="brand-image elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light text-center">Website</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="<?php echo base_url();?>users/logout" class="d-block"><span class="badge badge-primary" style="font-size: 20px;">← Logout</span></a>
        </div>
      </div>
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="<?php echo base_url();?>admin/loans" class="d-block"> <span class="btn btn-link text-light" style="font-size: 20px;">Loans Management</span></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <!-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p> Dashboard </p></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/home" class="nav-link">
              <i class="nav-icon fas fa-home text-success"></i>
              <p> Home </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/services" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> Services </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/blogs" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> Blogs </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/blogs/blog_categories" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> Blogs Categories</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/vission" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> Vission and Mission</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/contact" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> Contact </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/about" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> About </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url();?>admin/faqs" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p> FAQs </p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>