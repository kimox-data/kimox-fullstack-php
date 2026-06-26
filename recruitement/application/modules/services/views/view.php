<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/services/<?php echo $service['service_image']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $service['service_title']; ?></h1>
                <ul>
                    <li><a href="index-2.html">Home</a></li>
                    <li><?php echo $service['service_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- SERVICE DETAILS
================================================== -->
<section>
    <div class="container">
        <div class="row g-lg-5">
            <div class="col-lg-4 order-2 order-lg-1">
                <div class="sidebar">
                    <div class="widget-categories bg-grey px-1-9 py-2-9 mb-1-9">
                        <div class="mb-1-6">
                            <h2 class="mb-0 display-24 font-weight-800">Other Services</h2>
                        </div>
                        <ul>
                            <?php foreach($services as $data): ?>
                                <li class="cat-item <?php if($data->service_id == $service['service_id']){ echo 'active';}?>"><a href="<?php echo base_url();?>services/view/<?php echo $data->service_id; ?>"><span class="cat-name"><?php echo $data->service_title; ?></span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="bg-grey px-1-9 py-2-9 mb-1-9">
                        <div class="mb-1-6">
                            <h2 class="mb-0 display-24 font-weight-800">Contact Us</h2>
                        </div>
                        <div class="d-flex mb-4 recent-post align-items-start align-items-sm-center align-items-lg-start">
                            <div class="flex-shrink-0 me-3 me-xl-4">
                                <div class="contact-icon"><i class="far fa-envelope"></i></div>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="h6 mb-1"><a href="#!">Email Address</a></h4>
                                <span class="display-29 d-block font-weight-500"><a href="mailto:<?php echo $global_data['email_1']; ?>"><?php echo $global_data['email_1']; ?></a></span>
                            </div>
                        </div>
                        <div class="d-flex mb-4 recent-post align-items-start align-items-sm-center align-items-lg-start">
                            <div class="flex-shrink-0 me-3 me-xl-4">
                                <div class="contact-icon"><i class="fas fa-mobile-alt"></i></div>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="h6 mb-1"><a href="#!">Phone Number</a></h4>
                                <span class="display-29 d-block font-weight-500"><a href="tel:<?php echo $global_data['phone_1']; ?>"><?php echo $global_data['phone_1']; ?></a></span>
                            </div>
                        </div>
                        <div class="d-flex recent-post align-items-start align-items-sm-center align-items-lg-start">
                            <div class="flex-shrink-0 me-3 me-xl-4">
                                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="h6 mb-1"><a href="#!">Location</a></h4>
                                <span class="display-29 d-block font-weight-500"><?php echo $global_data['address_1']; ?></span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="bg-img cover-background dark-overlay p-1-9 p-xl-5" data-overlay-dark="7" data-background="img/service/service-contact.jpg">
                        <div class="position-relative z-index-9">
                            <h3 class="text-white h2">How Can We Help</h3>
                            <p class="text-white w-lg-80 mb-1-9">we are helping you stand out from the crowd.</p>
                            <div>
                                <a href="contact.html" class="butn-style1 sm">Read More</a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="col-lg-8 order-1 order-lg-2 mb-2-9 mb-lg-0">
                <div>
                    <div class="mb-1-6">
                        <img src="<?php echo base_url();?>assets/img/services/<?php echo $service['service_image']; ?>" alt="...">
                    </div>
                    <h2 class="mb-4"><?php echo $service['service_title']; ?></h2>
                    <div align="justify">
                    <p><?php echo $service['service_description']; ?></p>
                    </div>
                    <!-- <div class="row mb-1-9">
                        <div class="col-lg-6">
                            <ul class="list-style1 mb-2 mb-lg-0">
                                <li>Marketing options and rates</li>
                                <li>The ability to turnaround consulting</li>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <ul class="list-style1 mb-0">
                                <li>Research beyond the business plan</li>
                                <li>Customer engagement matters</li>
                            </ul>
                        </div>
                    </div> -->
                    <!-- <h2 class="mb-4">Our work benefits</h2>
                    <p class="mb-1-9">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                    <div id="accordion" class="accordion-style">
                        <div class="card mb-3">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link " data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How might I buy this template ?</button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                <div class="card-body">
                                    Tempora incidunt ut labore et dolore exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Are guarantees offered on the things?</button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse " aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                <div class="card-body">
                                    Neque porro quisquam est quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Am I permitted to change the thing that I bought?</button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse " aria-labelledby="headingThree" data-bs-parent="#accordion">
                                <div class="card-body">
                                    It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">What does the template license permit me to do?</button>
                                </h5>
                            </div>
                            <div id="collapseFour" class="collapse " aria-labelledby="headingFour" data-bs-parent="#accordion">
                                <div class="card-body">
                                    It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingFive">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">Are you ready to buy this theme?</button>
                                </h5>
                            </div>
                            <div id="collapseFive" class="collapse " aria-labelledby="headingFive" data-bs-parent="#accordion">
                                <div class="card-body">
                                    It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore.
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>