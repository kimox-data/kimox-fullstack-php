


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





    <!-- ABOUT US START -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="title text-center mb-4">
                        <h4><?= $title; ?></h4>
                        <p class="text-muted mb-1"> One on one, with absolute transparency and zero middle men. </p>
                        <div class="title-icon position-relative">
                            <i class="mdi mdi-chevron-down position-relative h3 text-custom bg-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="about-desc">
                        <h5 class="text-dark">Vestibulum ante primis faucibus ?</h5>

                        <p class="text-muted">Aenean eros et nisl sagittis as vestibulum at Nullam nulla eros ultricies site amet nonummy id imperdiet feugiat pede as Sed lectuse Donec mollis hendrerit Phasellus at nec sem in at pellentesque facilisis at Praesent congue erat at massa Sed sit cursus turpis vitae tortor that a Donec posuere as vulputate arcu Phasellus accumsan velit.</p>

                        <p class="text-muted">Maecenas tempus tellus eget as that condimentum rhoncus sem quam semper libero amete adipiscing sem neque sed ipsum Nam quam nunce blandit at luctus pulvinar hendrerit id lorem Maecenas nec et ante tincidunt tempus.</p>

                        <p class="text-muted">Sed consequat leo eget bibendum sodales augue at velit cursus nunc.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="about-desc">
                        <h5 class="text-dark">Class aptent taciti torquent per ?</h5>

                        <p class="text-muted">Etiam sollicitudin ipsum eu pulvinar rutrum a tellus ipsum laoreet sapien quis venenatise ante odio sit amet eros at magna as vel nibh at velit scelerisque consectetuer eget posuere ut mauris so adipiscing ullamcorper ipsum rutrum a nunc nonummy metus suscipit Curabitur turpis Vestibulum suscipit nulla raesent congue erat at massa Sed sit cursus turpis quis orc usce ac felis sit at a amet ligula pharetra condimentum.</p>

                        <p class="text-muted">Eget as that condimentum that rhoncus sem quam semper libero amete adipiscing at sem neque sed ipsum Nam quam nunce blandit at luctus pulvinar hendrerit id lorem Maecenas nec et ante tincidunt maecenas tempus tellus tempu Sed consequat leo eget bibendum sodales nunc.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="about-desc">
                        <h5 class="text-dark">Maecenas ullamcorper eros pede ?</h5>

                        <p class="text-muted">Aenean eros et nisl sagittis as vestibulum at Nullam nulla eros ultricies site amet nonummy id imperdiet feugiat pede as Sed lectuse Donec mollis hendrerit Phasellus at nec sem in at pellentesque facilisis at Praesent congue erat at massa Sed sit cursus turpis vitae tortor that a Donec posuere as vulputate arcu Phasellus accumsan velit.</p>

                        <p class="text-muted">Maecenas tempus tellus eget as that condimentum rhoncus sem quam semper libero amete adipiscing sem neque sed ipsum Nam quam nunce blandit at luctus pulvinar hendrerit id lorem Maecenas nec et ante tincidunt tempus.</p>

                        <p class="text-muted">Sed consequat leo eget bibendum sodales augue at velit cursus nunc.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ABOUT US END -->