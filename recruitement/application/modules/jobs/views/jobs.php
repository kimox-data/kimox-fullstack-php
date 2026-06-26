<style>
    .card-background {
        background-size: cover;
        background-position: center;
        height: 200px; /* Set the height of the card */
        border-radius: 10px; /* Optional: Add border-radius for rounded corners */
    }

    .card-body {
        background-color: rgba(0, 0, 0, 0.5); /* Optional: Add a semi-transparent background color for better contrast with the text */
        border-radius: 4px; /* Optional: Add border-radius for rounded corners */
    }

    .title {
        color: #fff; /* Optional: Set the color of the title text */
    }

    .jobs-class {
    transition: border-color 0.3s ease, box-shadow 0.3s ease; /* Smooth transition for border color and box shadow */
    }

    .jobs-class:hover {
        border: 2px solid #000; /* Change #000 to the desired border color */
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3); /* Add shadow effect on hover */
    }

</style>
<!-- PAGE TITLE
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/bg/<?php echo $jobs_header['header_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $jobs_header['header_title']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $jobs_header['header_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- JOBS
================================================== -->
<section class="service-04 position-relative overflow-x overflow-y">
    <div class="container">
        <div class="mb-2-3 mb-lg-2-6 text-center">
            <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-2 font-weight-700"><?php echo $jobs_header['jobs_top_title']; ?></span>
            <h2 class="mb-0 display-5 font-weight-800"><?php echo $jobs_header['jobs_main_title']; ?></h2>
        </div>
        <div class="row g-xl-5 mt-n1-6">
            <?php $jb = array_reverse($jobs);?>
            <?php foreach ($jb as $job): ?>
                <?php //if($data->is_employer == 1){ ?>
                    <div class="col-md-6 col-xl-4 mt-1-6">
                        <div class="card-style01 bg-img cover-background overflow-visible bg-light" data-background="<?php echo base_url();?>master_assets/assets/files/img/jobs_img/<?php echo $job->job_image; ?>">
                            <i class="icon icon-strategy"></i>
                            <div class="overflow-hidden position-relative z-index-9">
                                <h3 class="h2 mb-3"><a href="<?php echo base_url();?>jobs/view/<?php echo $job->job_id; ?>"> <?php echo $job->job_title; ?> </a></h3>
                                <div class="card-content">
                                    <p><?php echo word_limiter($job->job_description, 10); ?></p>
                                    <a class="text-secondary text-primary-hover text-uppercase small letter-spacing-4 ms-1 font-weight-700" href="<?php echo base_url();?>jobs/view/<?php echo $job->job_id; ?>">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php //} ?>
            <?php endforeach; ?>

        </div>
        <!-- <div class="mt-2-6 text-center">
            <a href="contact.html" class="butn-style1 fill secondary text-white"><span>More Information</span></a>
        </div> -->
    </div>
</section>