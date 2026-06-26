<style>
    .blue-shadow {
        box-shadow: 0 4px 20px #1c05b3 !important;
    }
    .yellow-shadow {
        box-shadow: 0 4px 20px #ffc107 !important;
    }
    .green-shadow {
        box-shadow: 0 4px 20px #00d8c8 !important;
    }
</style>





<!-- PRICING START -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-muted text-center mb-4 f-17">Welcome to a platform built to unite freelancers and employers in one professional community. Whether you are a freelancer searching for projects or an employer looking for skilled professionals, this is the perfect place to connect, collaborate, and create successful opportunities together.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                <div class="pricing-box list-grid-item p-4 mt-4 blue-shadow">
                    <h5 class="text-muted text-center text-uppercase">CHECK THE NUMBER</h5>
                    <!-- <p class="text-muted text-center mb-0 price p-1"><span class="text-custom font-weight-normal"><sup>$</sup>17/</span>Year</p> -->
                    <div class="pricing-plan-item">
                        <div class="text-center mt-3">
                            <a href="javascript:void(0);" class="btn btn-block pricing-btn btn-outline-primary" data-toggle="modal" data-target="#account_number">Subscription Account</a>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="row">



                <div class="col-lg-6">
                    <div class="pricing-box list-grid-item p-4 mt-4 yellow-shadow">
                        <h5 class="text-muted text-center text-uppercase">FREELANCER</h5>
                        <p class="text-muted text-center mb-0 price p-1"><span class="text-custom font-weight-normal"><sup class="text text-primary"><?php echo $amounts['freelancer_amount_ugx']; ?> - </sup><sup>$</sup><?php echo $amounts['freelancer_amount_usd']; ?>/</span>Year</p>
                        <div class="pricing-plan-item">
                            <ul class="list-unstyled mb-4">
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Profile Visibility</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Skill Badges / Certification Upload</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Job Alerts</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Direct Emails with Companies</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Contacts Visibility</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Update Login Security</li>
                                <li class="text-muted"><i class="fa fa-check mr-3"></i>Update Education & Experience Data</li>
                            </ul>
                            <div class="text-center mt-3">
                                <a href="javascript:void(0);" class="btn btn-block pricing-btn btn-outline" data-toggle="modal" data-target="#freelancerSub">Subscribe</a>
                            </div>
                        </div>
                    </div>
                </div>




                <div class="col-lg-6">
                    <div class="pricing-box list-grid-item p-4 mt-4 green-shadow">
                        <h5 class="text-muted text-center text-uppercase">EMPLOYER</h5>
                        <p class="text-muted text-center mb-0 price p-1"><span class="text-custom font-weight-normal"><sup class="text text-primary"><?php echo $amounts['employer_amount_ugx']; ?> - </sup><sup>$</sup><?php echo $amounts['employer_amount_usd']; ?>/</span>Year</p>
                        <div class="pricing-plan-item">
                            <ul class="list-unstyled mb-4">
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Unlimited Job Postings</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Duration of Job Listings</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Direct Emails with Frelancers</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Company Profile Visibility</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Email Alerts for Matching Frelancers</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Contacts Visibility</li>
                              <li class="text-muted"><i class="fa fa-check mr-3"></i>Update Login Security</li>
                            </ul>
                            <div class="text-center mt-3">
                                <a href="javascript:void(0);" class="btn btn-block pricing-btn btn-outline" data-toggle="modal" data-target="#companySub">Subscribe</a>
                            </div>
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </section>
    <!-- PRICING END -->

    <!-- CTA START -->
    <section class="section cta-bg">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6 col-md-9">
                    <div class="cta">
                        <h3 class="text-white font-weight-light mb-4">Connecting Freelancers and Employers for Endless Career Opportunities</h3>
                        <p class="text-white-50">"Subscribe to unlock a direct bridge to job opportunities, freelance projects, and professional networking. Our platform eliminates the middleman, connecting skilled freelancers and employers directly for transparent, one-on-one collaboration. By cutting out the interference, we ensure that careers and businesses grow faster, together."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA END -->

    
<?php include('modals/account_number.php'); ?>

<?php include('modals/freelancer.php'); ?>
<?php include('modals/company.php'); ?>