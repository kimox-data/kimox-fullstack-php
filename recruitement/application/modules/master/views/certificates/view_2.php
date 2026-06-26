<style>
    @media print{
        .hidden{
          display: none;
        }
        @page{
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            /* html, body{
                height: 100%; 
                width: 100%;
            } */
        }
        /* body{
            padding-top: 72px;
            padding-bottom: 72px;
        } */
    }
</style>
<?php if(!empty($cv_personal_info)){ ?>
<a href="<?php echo base_url(); ?>certificates/delete_generated_cv" onclick="" id="delete_button_2"></a>
<div class="page-content">
      <div class="container">


    <div class="shadow-1-strong bg-white my-5 p-5 hidden" id="skills">
    <div class="skills-section">
      <h2 class="h2 fw-light mb-4">Change Colors</h2>

      <div class="row">
          <div class="col-lg-12">
            <center>
              <!-- <div class="col-lg-12"><h5 class="text text-center">Change Colors</h5></div> -->
              <form method="post" action="<?php echo base_url();?>master/certificates/change_certificate_colors" enctype="multipart/form-data">
              <div class="row">
                <input type="hidden" value="<?php echo $cv_colors['color_id'];?>" name="caller_value">
                <input type="hidden" value="color_id" name="column_name">
                <input type="hidden" value="view_2" name="current_page">
                  <div class="col-lg-3">
                      <select class="form-control" name="header_color">
                        <option selected value="<?php echo $cv_colors['header_color'];?>">Header Colors</option>
                        <option value="success" class="text text-success">Green</option>
                        <option value="primary" class="text text-primary">Dark Blue</option>
                        <option value="info" class="text text-info">Light Blue</option>
                        <option value="warning" class="text text-warning">Yellow</option>
                        <option value="danger" class="text text-danger">Red</option>
                        <option value="dark" class="text text-dark bg-light">Black</option>
                        <option value="light" class="text text-light">White</option>
                      </select>
                  </div>
                  <div class="col-lg-3">
                      <select class="form-control" name="sub_header_color">
                        <option selected value="<?php echo $cv_colors['sub_header_color'];?>">Sub Header Colors</option>
                        <option value="success" class="text text-success">Green</option>
                        <option value="primary" class="text text-primary">Dark Blue</option>
                        <option value="info" class="text text-info">Light Blue</option>
                        <option value="warning" class="text text-warning">Yellow</option>
                        <option value="danger" class="text text-danger">Red</option>
                        <option value="dark" class="text text-dark bg-light">Black</option>
                        <option value="light" class="text text-light">White</option>
                      </select>
                  </div>
                  <div class="col-lg-2">
                      <select class="form-control" name="text_color">
                        <option selected value="<?php echo $cv_colors['text_color'];?>">Text Colors</option>
                        <option value="success" class="text text-success">Green</option>
                        <option value="primary" class="text text-primary">Dark Blue</option>
                        <option value="info" class="text text-info">Light Blue</option>
                        <option value="warning" class="text text-warning">Yellow</option>
                        <option value="danger" class="text text-danger">Red</option>
                        <option value="dark" class="text text-dark bg-light">Black</option>
                        <option value="light" class="text text-light">White</option>
                      </select>
                  </div>
                  <div class="col-lg-2">
                      <select class="form-control" name="link_color">
                        <option selected value="<?php echo $cv_colors['link_color'];?>">Other Colors</option>
                        <option value="success" class="text text-success">Green</option>
                        <option value="primary" class="text text-primary">Dark Blue</option>
                        <option value="info" class="text text-info">Light Blue</option>
                        <option value="warning" class="text text-warning">Yellow</option>
                        <option value="danger" class="text text-danger">Red</option>
                        <option value="dark" class="text text-dark bg-light">Black</option>
                        <option value="light" class="text text-light">White</option>
                      </select>
                  </div>
                  <div class="col-lg-2">
                      <button class="btn btn-outline-<?php echo $cv_colors['header_color'];?>">Change Color</button>
                  </div>
              </div>
              </form>
            </center>
          </div>
        </div>

    </div>
  </div>


<div class="resume-container">
  <div class="shadow-1-strong bg-white my-5" id="intro">
    <div class="bg-info text-white">
      <div class="cover bg-image"><img src="<?php echo base_url(); ?>master_assets/assets/certificate_view_2/images/canvas1.png"/>
        <div class="mask" style="background-color: rgba(0, 0, 0, 0.7);backdrop-filter: blur(2px);">
          <div class="text-center p-5">
            <div class="avatar p-1">
                <img class="img-thumbnail shadow-2-strong" src="<?php echo base_url(); ?>master_assets/assets/certificate_assets/cv_images/<?php echo $cv_personal_info['image']; ?>" width="160" height="160"/>
            </div>
            <div class="header-bio mt-3">
              <div data-aos="zoom-in" data-aos-delay="0">
                <h2 class="h1 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;" id="certificate_name_2"><?php echo $cv_personal_info['name']; ?></h2>
                <p class="text text-<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Passport Number -</strong> <?php echo $cv_personal_info['passport_number']; ?></p>
              </div>
              <div class="d-print-none">
                <button class="btn btn-outline-light btn-lg shadow-sm mt-1 me-3" onclick="call_delete_method_data();" data-aos="fade-right" data-aos-delay="700">Download CV - 2</button>
                <a href="<?php echo base_url();?>master/certificates/certificate_view" class="btn btn-outline-light btn-lg shadow-sm mt-1 me-3" data-aos="fade-left" data-aos-delay="700">CV - 1</a>
                <a href="<?php echo base_url();?>master/certificates/view_3" class="btn btn-outline-light btn-lg shadow-sm mt-1 me-3" data-aos="fade-middle" data-aos-delay="700">CV - 3</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="shadow-1-strong bg-white my-5 p-5" id="about">
    <div class="about-section">
      <div class="row">
        <div class="col-md-6">
          <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Career Objective:</h2>
          <p class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_personal_info['career_objective']; ?></p>
        </div>
        <div class="col-md-5 offset-lg-1">
          <div class="row mt-2">
            <h2 class="h2 fw-light mb-4">&nbsp</h2>
            <div class="col-sm-5">
              <div class="pb-2 fw-bolder text text-<?php echo $cv_colors['header_color'];?>"> Date Of Birth</div>
            </div>
            <div class="col-sm-7">
              <div class="pb-2 text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['date_of_birth']; ?></div>
            </div>
            <div class="col-sm-5">
              <div class="pb-2 fw-bolder text text-<?php echo $cv_colors['header_color'];?>"> Gender</div>
            </div>
            <div class="col-sm-7">
              <div class="pb-2 text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_personal_info['gender']; ?></div>
            </div>
            <div class="col-sm-5">
              <div class="pb-2 fw-bolder text text-<?php echo $cv_colors['header_color'];?>"> Nationality</div>
            </div>
            <div class="col-sm-7">
              <div class="pb-2 text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_personal_info['nationality']; ?></div>
            </div>
            <div class="col-sm-5">
              <div class="pb-2 fw-bolder text text-<?php echo $cv_colors['header_color'];?>"> Mobile</div>
            </div>
            <div class="col-sm-7">
              <div class="pb-2 text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_personal_info['mobile']; ?></div>
            </div>
            <div class="col-sm-5">
              <div class="pb-2 fw-bolder text text-<?php echo $cv_colors['header_color'];?>"> Email</div>
            </div>
            <div class="col-sm-7">
              <div class="pb-2 text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_personal_info['email']; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>








<?php if(!empty($cv_skills)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Skills:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_1_title']; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_1_description']; ?></div>
          </div>
        </div>

        <?php if(!$cv_skills['skill_2_title'] == '' && !$cv_skills['skill_2_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_2_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_2_description']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_skills['skill_3_title'] == '' && !$cv_skills['skill_3_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_3_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_3_description']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_skills['skill_4_title'] == '' && !$cv_skills['skill_4_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_4_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_4_description']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_skills['skill_5_title'] == '' && !$cv_skills['skill_5_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_5_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_5_description']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_skills['skill_6_title'] == '' && !$cv_skills['skill_6_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_6_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_6_description']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_skills['skill_7_title'] == '' && !$cv_skills['skill_7_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_7_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_skills['skill_7_description']; ?></div>
                </div>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
  <?php } ?>







<?php if(!empty($cv_experience)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Experience:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_1_title']; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_1_description']; ?></div>
            <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_1_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_1_date_to']; ?></span></div>
          </div>
        </div>
        
        <?php if(!$cv_experience['experience_2_title'] == '' && !$cv_experience['experience_2_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_2_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_2_description']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_2_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_2_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>  

        <?php if(!$cv_experience['experience_3_title'] == '' && !$cv_experience['experience_3_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_3_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_3_description']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_3_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_3_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>  

        <?php if(!$cv_experience['experience_4_title'] == '' && !$cv_experience['experience_4_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_4_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_4_description']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_4_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_4_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>  

        <?php if(!$cv_experience['experience_5_title'] == '' && !$cv_experience['experience_5_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_5_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_5_description']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_5_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_5_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>  

        <?php if(!$cv_experience['experience_6_title'] == '' && !$cv_experience['experience_6_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_6_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_6_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_6_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>  

        <?php if(!$cv_experience['experience_7_title'] == '' && !$cv_experience['experience_7_description'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_6_description']; ?></div>
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_7_title']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_experience['experience_7_description']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_7_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_7_date_to']; ?></span></div>
                </div>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
<?php } ?>






<?php if(!empty($cv_education)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Education:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo "Primary School"; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_education['primary_school_name']; ?></div>
            <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_education['primary_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_education['primary_date_to']; ?></span></div>
          </div>
        </div>

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo "Secondary School"; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_education['secondary_school_name']; ?></div>
            <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_education['secondary_date_from']; ?> -- </span><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_education['secondary_date_to']; ?></span></div>
          </div>
        </div>

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo "Certificate Level"; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_education['certification_title']; ?></div>
            <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['sub_header_color'];?>"><span class="h6 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_education['certification_date']; ?></div>
          </div>
        </div>

      </div>
    </div>
  </div>
<?php } ?>








<?php if(!empty($cv_languages)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Languages:</h2>
      <div class="timeline">

        <div class="row">
            <div class="col-md-4">
                <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                    <div class="timeline-head px-4 pt-3">
                        <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo "First Language"; ?></div>
                    </div>
                    <div class="timeline-body px-4 pb-4">
                        <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_languages['first_language']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                    <div class="timeline-head px-4 pt-3">
                        <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo "Second Language"; ?></div>
                    </div>
                    <div class="timeline-body px-4 pb-4">
                        <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_languages['second_language']; ?></div>
                    </div>
                </div>
            </div>
        </div>

      </div>
    </div>
  </div>
<?php } ?>







<?php if(!empty($cv_responsibility)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Duties and Responsibilities:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_1']; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_1']; ?></div>
          </div>
        </div>

        <?php if(!$cv_responsibility['responsibility_title_2'] == '' && !$cv_responsibility['responsibility_description_2'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_2']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_2']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_responsibility['responsibility_title_3'] == '' && !$cv_responsibility['responsibility_description_3'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_3']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_3']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_responsibility['responsibility_title_4'] == '' && !$cv_responsibility['responsibility_description_4'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_4']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_4']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_responsibility['responsibility_title_5'] == '' && !$cv_responsibility['responsibility_description_5'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_5']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_5']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_responsibility['responsibility_title_6'] == '' && !$cv_responsibility['responsibility_description_6'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_6']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_6']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_responsibility['responsibility_title_7'] == '' && !$cv_responsibility['responsibility_description_7'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_responsibility['responsibility_title_7']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_responsibility['responsibility_description_7']; ?></div>
                </div>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
<?php } ?>





<?php if(!empty($cv_project)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Projects:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_1']; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_1']; ?></div>
          </div>
        </div>

        <?php if(!$cv_project['project_title_2'] == '' && !$cv_project['project_description_2'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_2']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_2']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_project['project_title_3'] == '' && !$cv_project['project_description_3'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_3']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_3']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_project['project_title_4'] == '' && !$cv_project['project_description_4'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_4']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_4']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_project['project_title_5'] == '' && !$cv_project['project_description_5'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_5']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_5']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_project['project_title_6'] == '' && !$cv_project['project_description_6'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_6']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_6']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_project['project_title_7'] == '' && !$cv_project['project_description_7'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_project['project_title_7']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_project['project_description_7']; ?></div>
                </div>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
<?php } ?>




<?php if(!empty($cv_reference)){ ?>
  <div class="shadow-1-strong bg-white my-5 p-5" id="experience">
    <div class="work-experience-section">
      <h2 class="h2 fw-light mb-4 text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Reference:</h2>
      <div class="timeline">

        <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
          <div class="timeline-head px-4 pt-3">
            <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_1_company']; ?></div>
          </div>
          <div class="timeline-body px-4 pb-4">
            <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_1_admin']; ?></div>
            <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_1_contacts']; ?></div>
          </div>
        </div>

        <?php if(!$cv_reference['reference_2_company'] == '' && !$cv_reference['reference_2_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_2_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_2_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_2_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_reference['reference_3_company'] == '' && !$cv_reference['reference_3_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_3_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_3_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_3_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_reference['reference_4_company'] == '' && !$cv_reference['reference_4_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_4_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_4_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_4_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_reference['reference_5_company'] == '' && !$cv_reference['reference_5_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_5_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_5_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_5_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_reference['reference_6_company'] == '' && !$cv_reference['reference_6_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_6_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_6_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_6_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

        <?php if(!$cv_reference['reference_7_company'] == '' && !$cv_reference['reference_7_admin'] == ''){ ?>
            <div class="timeline-card timeline-card-<?php echo $cv_colors['sub_header_color'];?>" data-aos="fade-in" data-aos-delay="0">
                <div class="timeline-head px-4 pt-3">
                    <div class="h5 text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_7_company']; ?></div>
                </div>
                <div class="timeline-body px-4 pb-4">
                    <div class="text text-<?php echo $cv_colors['text_color'];?>"><?php echo $cv_reference['reference_7_admin']; ?></div>
                    <div class="text-muted text-small mb-3 text text-<?php echo $cv_colors['link_color'];?>"><span class="h6 text text-<?php echo $cv_colors['link_color'];?>"><?php echo $cv_reference['reference_7_contacts']; ?></div>
                </div>
            </div>
        <?php } ?>

      </div>
    </div>
  </div>
<?php } ?>

<?php }else{ ?>
  <div class="row">
    <div class="col-lg-12"><h2 class="page-header text-warning text-center">No Certificate Now</h2></div>
  </div>
<?php } ?>


  <script>
    function call_delete_method_data(){
      document.title = document.getElementById('certificate_name_2').innerHTML;
      if(confirm('Once the CV is saved, System will have to delete it from here, so you will import the document from your Device to the person you want, continue ?')){
        window.print();
        // document.getElementById('delete_button_2').click();
        alert('Thank you for using SWIFT program, please feel free to come again !');
      }else{
        alert('CV Could not be saved...');
      }
      // window.print();
      // // alert('Thank you for using SWIFT program, please feel free to come again !');
      // alert('Note: this document is going to be deleted after saving it to your Device !');
      // document.getElementById('delete_button_2').click();
      // alert('Thank you for using SWIFT program, please feel free to come again !');
    }
</script>