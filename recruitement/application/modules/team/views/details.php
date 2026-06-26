<!-- Team Details
================================================== -->
<section class="page-title-section bg-img cover-background left-overlay-dark top-position1" data-overlay-dark="6" data-background="<?php echo base_url();?>assets/img/team/bg/<?php echo $team_header['team_bg']; ?>">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo $team_header['team_title']; ?></h1>
                <ul>
                    <li><a href="<?php echo base_url();?>">Home</a></li>
                    <li><?php echo $team_header['team_title']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- ABOUT US
================================================== -->
<section class="about-style02">
    <div class="container-fluid p-lg-0">
        <div class="row align-items-center mt-n2-9">
            <div class="col-lg-6 mt-2-9">
                <div>
                    <img src="<?php echo base_url();?>assets/img/team/<?php echo $details['image']; ?>" style="width: 100%; border-radius: 0 30% 30% 0; border-top: solid #F6AD1A 20px;" alt="...">
                </div>
            </div>
            <div class="col-lg-6 mt-2-9">
                <div class="about-us-heading">
                    <div class="tittle-style mb-4 mb-lg-3 mb-xl-4">
                        <span class="text-secondary text-uppercase small letter-spacing-4 d-block mb-xl-2 font-weight-700"><?php echo $details['rol']; ?></span>
                        <h2 class="mb-0 display-5 font-weight-800"><?php echo $details['name']; ?></h2>
                    </div>
                    <!-- <?php
                        $detail = $details['description'];
                        $first_char = $detail[0];
                        $remaining_text = substr($detail, 1);
                        $dropcap = "<span class='display-5 text-dark font-weight-600 pe-2'>{$first_char}</span>{$remaining_text}";
                    ?>
                    <div align="justify">
                        <p><?php echo $dropcap; ?></p>
                    </div> -->
                    <p><?php echo $details['description']; ?></p>
                </div>
            </div>
            <div class="col-lg-12 mt-2-9">
                <div class="about-us-heading">
                    <p class="text text-center"><?php echo $details['sub_description']; ?></p>
                </div>
            </div>
            <?php if($details['show_contacts'] == 1): ?>
            <div class="col-lg-5 mt-2-9">
                <div class="about-us-heading">
                    <p> <i class="fas fa-phone"></i> <strong>Phone: </strong><a href="tel:<?php echo $details['contact_number']; ?>"><?php echo $details['contact_number']; ?></a></p>
                </div>
                <div class="about-us-heading">
                    <p> <i class="fas fa-envelope"></i> <strong>Email: </strong><a href="mailto:<?php echo $details['contact_email']; ?>"><?php echo $details['contact_email']; ?></a></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>