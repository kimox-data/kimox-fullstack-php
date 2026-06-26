
        <!-- PAGE TITLE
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

        <!-- TEAM
        ================================================== -->
        <section>
            <div class="container">
                <div class="row gx-xxl-5 mt-n1-9">

                <?php foreach($team as $data): ?>
                    <div class="col-sm-6 col-lg-3 mt-1-9">
                        <div class="team-style01">
                            <div class="team-img position-relative mb-4">
                                <img src="<?php echo base_url();?>assets/img/team/<?php echo $data->image; ?>" style="width: 100%; border-radius: 0 0 0 30%; border-bottom: solid #F6AD1A 10px;" alt="...">
                                <?php if($data->show_contacts == 1): ?>
                                <div class="social">
                                    <ul class="p-0 mb-0">
                                        <li>
                                            <a href="tel:<?php echo $data->contact_number; ?>"><i class="fas fa-phone"></i></a>
                                        </li>
                                        <li>
                                            <a href="mailto:<?php echo $data->contact_email; ?>"><i class="fas fa-envelope"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="h5"><a href="<?php echo base_url();?>team/details/<?php echo $data->team_id;?>"><?php echo $data->name; ?></a></h4>
                                <span><?php echo $data->rol; ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>


                </div>
            </div>
        </section>