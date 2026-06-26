    <!-- Navigation-->
    <aside class="navigation">
        <nav>
            <ul class="nav luna-nav">
                <li>
                    <a href="<?php echo base_url();?>" target="_blank" class="system_color_text"><button class="btn btn-theme btn-block system_top_bar_color">GO TO WEBSITE</button></a>
                </li>
                <li class="nav-category system_color_text">
                    MAIN
                </li>
                <li>
                    <a href="<?php echo base_url();?>master/dashboard">Dashboard</a>
                </li>


                <li>
                    <a href="#uielements" data-toggle="collapse" aria-expanded="false">
                        Recruites<span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="uielements" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/recruites">Recruites List</a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#enrollModal">Enroll / Rectruite</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#enrollModal">Enroll / Rectruite</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li>
                    <a href="#forms" data-toggle="collapse" aria-expanded="false">
                        Staff Members <span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="forms" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/staff"> Staff List </a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#enrollModalStaff"> Enroll Staff </a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#enrollModalStaff"> Enroll Staff </a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li>
                    <a href="#charts" data-toggle="collapse" aria-expanded="false">
                        Companies / Clients<span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="charts" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/companies">Companies List</a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#addModalNewCompany">Register Company</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#addModalNewCompany">Register Company</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li>
                    <a href="#common" data-toggle="collapse" aria-expanded="false">
                        Transfers <span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="common" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/transfers">Transfers</a></li>
                        <!-- <li><a href="<?php //echo base_url();?>transfers/initiate_transfer">Initiate Transfer</a></li> -->
                    </ul>
                </li>

                <li class="nav-category system_color_text">
                    FINANCE
                </li>

                <li>
                    <a href="#finance" data-toggle="collapse" aria-expanded="false">
                        Customize Amounts <span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="finance" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/amounts">View Input Amounts</a></li>
                        <li><a href="<?php echo base_url();?>master/amounts/payments">Recruite Payments</a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#payAmountModal">Make Payment</a></li>
                                <li><a href="" data-toggle="modal" data-target="#customizeAmountModal">Set Input Amounts</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#payAmountModal">Make Payment</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>

                <li class="nav-category system_color_text">
                    OTHER
                </li>

                <li>
                    <a href="#extras" data-toggle="collapse" aria-expanded="false">
                        Jobs and Countries <span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="extras" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/jobs">Jobs List</a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#addModalJob">Add Job to list</a></li>
                                <li><a href="" data-toggle="modal" data-target="#addModalCountry">Add Country to List</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#addModalJob">Create Job</a></li>
                                <li><a href="" data-toggle="modal" data-target="#addModalCountry">Add Country to List</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>

                <li>
                    <a href="#certificates" data-toggle="collapse" aria-expanded="false">
                        Certificates <span class="sub-nav-icon"> <i class="stroke-arrow"></i> </span>
                    </a>
                    <ul id="certificates" class="nav nav-second collapse">
                        <li><a href="<?php echo base_url();?>master/certificates">Certificates List</a></li>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <li><a href="" data-toggle="modal" data-target="#importModalCertificate">Import Certificate</a></li>
                                <li><a href="" data-toggle="modal" data-target="#generateCVModalNew">Generate Certificate</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 2): ?>
                                <li><a href="" data-toggle="modal" data-target="#importModalCertificate">Import Certificate</a></li>
                                <li><a href="" data-toggle="modal" data-target="#generateCVModalNew">Generate Certificate</a></li>
                            <?php endif; ?>
                            <?php if($this->session->userdata('user_access') == 3): ?>
                                <li><a href="" data-toggle="modal" data-target="#importModalCertificate">Import Certificate</a></li>
                                <li><a href="" data-toggle="modal" data-target="#generateCVModalNew">Generate Certificate</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        <li><a href="<?php echo base_url();?>master/certificates/certificate_view">Current Generated CV</a></li>
                    </ul>
                </li>

                <li>
                    <a href="#!" data-toggle="modal" data-target="#accountModal"> <span>Profile </span>  </a>
                </li>
                <li>
                    <a class="badge badge-warning" href="#!" style="border-radius: 0px;" data-toggle="modal" data-target="#aboutSwift"><span class="text system_color_text"> About Swift Management System </span></a>
                </li>
                <!-- <li>
                    <a href="#!">
                        <small> Software Version <span class="text system_color_text">-v 3.9.1 </span> </small> 
                    </a>
                </li> -->
                <!-- <li class="nav-info">
                    <i class="pe pe-7s-shield text-accent"></i>

                    <div class="m-t-xs">
                        <span class="c-white">LUNA</span> admin theme with Dark UI style for monitoring and administration web applications.
                    </div>
                </li> -->
            </ul>
        </nav>
    </aside>
    <!-- End navigation-->

