


<!-- Header Part -->
<section class="job-list-grid">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="page-header-title text-center text-white">
                        <h4 class="text-uppercase"><?= $title; ?></h4>
                        <div>
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Home</a></li>
                                <li class="breadcrumb-item active"><?= $title; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Header Part -->





    <!-- SEARCH-FORM START -->
    <div class="container">
        <div class="home-form-position">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="home-registration-form bg-white job-list-grid-reg-form mt-5 p-4 mb-3">
                        <form action="<?php echo base_url(); ?>jobs/search" method="POST" class="registration-form">
                            <div class="row">
                                <!-- <div class="col-lg-3 col-md-6">
                                    <div class="registration-form-box">
                                        <i class="fa fa-briefcase"></i>
                                        <input type="text" id="findJob" name="job" class="form-control registration-input-box" placeholder="Job keybords...">
                                    </div>
                                </div> -->
                                <div class="col-lg-3 col-md-6">
                                    <div class="registration-form-box">
                                        <i class="fa fa-briefcase"></i>
                                        <select id="select-country" name="job" class="demo-default" placeholder="Search Job...">
                                            <option value="">Job</option>
                                            <?php foreach($jobs_data as $job): ?>
                                            <option value="<?php echo $job->job_title; ?>"><?php echo $job->job_title; ?></option>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="registration-form-box">
                                        <i class="fa fa-location-arrow"></i>
                                        <select id="select-country" name="job_location" class="demo-default" placeholder="Search Location...">
                                            <option value="">Location</option>
                                            <?php foreach($countries as $country): ?>
                                            <option value="<?php echo $country->country_name; ?>"><?php echo $country->country_name; ?></option>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="registration-form-box">
                                        <i class="fa fa-list-alt"></i>
                                        <select id="select-category" name="job_category" class="demo-default" placeholder="Categories...">
                                            <option value="">Categories...</option>
                                            <?php foreach($job_categories as $category): ?>
                                            <option value="<?php echo $category->job_category_id; ?>"><?php echo $category->job_category_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="registration-form-box">
                                        <input type="submit" id="submit" name="send" class="submitBnt btn btn-custom btn-block" value="Find Job">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SEARCH-FORM END -->





        <!-- popular category start -->
        <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="title text-center mb-4">
                        <h4>Explore Posibilities</h4>
                        <p class="text-muted mb-1">Be in touch with Companies and Freelancers from everywhere in the world </p>
                        <div class="title-icon position-relative">
                            <i class="mdi mdi-chevron-down position-relative h3 text-custom bg-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- popular category end -->





            <!-- counter start -->
            <section class="section bg-counter">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row" id="counter">
                <div class="col-lg-3 col-md-6">
                    <div class="home-counter pt-3">
                        <div class="float-left counter-icon mr-3">
                            <i class="fa fa-users h1 text-white"></i>
                        </div>
                        <div class="counter-content">
                            <h1 class="counter-value text-custom mb-1" data-count="<?php if($count_users < 1500): echo (1631); else: echo ($count_users); endif; ?>">0</h1>
                            <p class="counter-name text-white f-14 text-uppercase">Freelancers</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="home-counter pt-3">
                        <div class="float-left counter-icon mr-3">
                            <i class="fa fa-briefcase h1 text-white"></i>
                        </div>
                        <div class="counter-content">
                            <h1 class="counter-value text-custom mb-1" data-count="<?php if($count_jobs < 2200): echo (2627); else: echo ($count_jobs); endif; ?>">0</h1>
                            <p class="counter-name text-white f-14 text-uppercase">Jobs & Vacancies</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="home-counter pt-3">
                        <div class="float-left counter-icon mr-3">
                            <i class="mdi mdi-bank h1 text-white"></i>
                        </div>
                        <div class="counter-content">
                            <h1 class="counter-value text-custom mb-1" data-count="<?php if($count_companies < 900): echo (861); else: echo ($count_companies); endif; ?>">0</h1>
                            <p class="counter-name text-white f-14 text-uppercase">Companies</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="home-counter pt-3">
                        <div class="float-left counter-icon mr-3">
                            <i class="fa fa-location-arrow h1 text-white"></i>
                        </div>
                        <div class="counter-content">
                            <h1 class="counter-value text-custom mb-1" data-count="<?php echo $count_countries; ?>">0</h1>
                            <p class="counter-name text-white f-14 text-uppercase">Countries</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- counter end -->






    <section class="">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="show-results mt-4">
                        <div class="float-left">
                            <h5 class="text-dark mb-0 pt-2">Showing ( <?php echo $count_jobs; ?> Jobs & Vacancies )</h5>
                        </div>
                        <!-- <div class="sort-button float-right">
                            <select class="nice-select">
                                <option data-display="Select">Nothing</option>
                                <option value="1">Web Developer</option>
                                <option value="2">PHP Developer</option>
                                <option value="3">Web Designer</option>
                            </select>
                        </div> -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3">
                    <div class="left-sidebar">
                        <div class="accordion" id="accordionExample">

                            <!-- <div class="card mt-4">
                                <a data-toggle="collapse" href="#collapsesix" class="job-list collapsed" aria-expanded="false" aria-controls="collapsesix">
                                    <div class="card-header" id="headingsix">
                                        <h6 class="mb-0 text-dark f-18">Job Type</h6>
                                    </div>
                                </a>
                                <div id="collapsesix" class="collapse" aria-labelledby="headingsix">
                                    <div class="card-body p-0">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio25" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio25">Part Time</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio26" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio26">Internship</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio27" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio27">Full Time</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio28" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio28">Freelance</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio29" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio29">Temporary</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="customRadio30" name="customRadio5" class="custom-control-input">
                                            <label class="custom-control-label ml-1 text-muted f-15" for="customRadio30">Volunteer</label>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- collapse one end -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="row">




                    <?php $jobs = array_slice($jobs_data, 0, 20); ?>
                        <?php foreach($jobs as $job):?>
                        <div class="col-lg-3 col-md-6">
                            <div class="list-grid-item mt-4">
                                <div class="grid-item-content p-2">
                                    <ul class="list-inline mb-0">
                                        <li class="list-inline-item f-15"><span class="badge badge-success"><?php echo $job->job_type; ?></span></li>
                                        <li class="list-inline-item float-right">
                                            <div class="grid-fev-icon">
                                                <a href="#" class="text-custom"><i class="mdi mdi-heart"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="grid-list-img mt-3">
                                        <img src="<?php echo base_url();?>assets/public/images/featured-job/img-1.png" alt="" class="img-fluid mx-auto d-block">
                                    </div>
                                    <div class="grid-list-desc text-center mt-3">
                                        <h5 class="mb-1"><a href="<?php echo base_url();?>jobs/details/<?php echo $job->job_id; ?>" class="text-dark"><?php echo $job->job_title; ?></a></h5>
                                        <p class="text-muted f-14 mb-1"><i class="fa fa-map h6 text-custom"></i> <?php echo $job->job_location; ?></p>
                                        <p class="text-muted mb-1"><span class="text-custom">$</span><?php echo number_format($job->minimum_salary, 1).' - '.number_format($job->maximum_salary, 1); ?></p>
                                    </div>
                                </div>
                                <hr class="mt-0 mb-0">
                                <?php if($this->session->userdata('logged_in')): ?>
                                    <?php if($this->session->userdata('user_logged_in')): ?>
                                    <div class="apply-button text-center mt-2 mb-2">
                                          <a href="<?php echo base_url(); ?>jobs/apply/<?php echo $job->job_id; ?>" class="btn btn-custom btn-sm">Apply Now</a>
                                    </div>
                                    <?php elseif($this->session->userdata('company_logged_in') && $job->company_id == $this->session->userdata('company_id')): ?>
                                    <div class="apply-button text-center mt-2 mb-2">
                                          <a href="<?php echo base_url(); ?>jobs/update_job_details/<?php echo $job->job_id; ?>" class="btn btn-custom btn-sm">Update Job</a>
                                    </div>
                                    <?php else: ?>
                                    <div class="apply-button text-center mt-2 mb-2">
                                          <a href="javascript:void(0);" class="btn btn-custom btn-sm">Not My Job</a>
                                    </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="apply-button text-center mt-2 mb-2">
                                          <a href="#!" class="btn btn-custom btn-sm" data-toggle="modal" data-target="#loginModal">Apply Now</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>



                    </div>
                </div>
            </div>

            <!-- <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination job-pagination justify-content-center mt-5 mb-5">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                    <i class="mdi mdi-chevron-double-left f-15"></i>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">
                                    <i class="mdi mdi-chevron-double-right f-15"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div> -->
        </div>
    </section>
