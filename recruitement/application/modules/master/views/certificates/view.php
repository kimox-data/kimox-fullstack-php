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
    <section class="content hidden">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <center>
              <div class="col-lg-12"><h5 class="text text-center">Change Colors</h5></div>
              <form method="post" action="<?php echo base_url();?>master/certificates/change_certificate_colors" enctype="multipart/form-data">
              <div class="row">
                <input type="hidden" value="<?php echo $cv_colors['color_id'];?>" name="caller_value">
                <input type="hidden" value="color_id" name="column_name">
                <input type="hidden" value="certificate_view" name="current_page">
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
      <br>
    </section>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <!-- Main content -->
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4> <small class="float-right"></small> </h4>
                </div>
                <!-- /.col -->
              </div>
              <!-- info row -->
              <div class="row invoice-info">
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                    <img id="certificate_image" src="<?php echo base_url(); ?>master_assets/assets/certificate_assets/cv_images/<?php echo $cv_personal_info['image']; ?>" alt="" width="160px" style="border-radius: 12px; margin-bottom:12px;">
                </div>
                <!-- /.col -->

                <div class="col-sm-4 invoice-col">
                    <address>
                        <table>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Gender: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['gender']; ?> </h6></td>
                            </tr>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Date of Birth: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['date_of_birth']; ?> </h6></td>
                            </tr>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Nationality: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['nationality']; ?> </h6></td>
                            </tr>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Passport No: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['passport_number']; ?> </h6></td>
                            </tr>
                            <tr></tr>
                            <tr></tr>
                        </table>
                    </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                    <address>
                        <table>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Mobile: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"><a class="text text-<?php echo $cv_colors['text_color'];?>" style="text-decoration: none;" href="tel:<?php echo $cv_personal_info['mobile']; ?> "><?php echo $cv_personal_info['mobile']; ?> </a></h6></td>
                            </tr>
                            <tr>
                                <td><h5 class="text text-success"><strong class="text text-<?php echo $cv_colors['header_color'];?>">Email: </strong> &nbsp</h5></td>
                                <td><h6 class="text text-<?php echo $cv_colors['text_color'];?>"> <?php echo $cv_personal_info['email']; ?> </h6></td>
                            </tr>
                        </table>
                    </address>
                </div>

              </div>
              <!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th colspan="3" style="padding: 0px;"> <h3 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;" id="certificate_name"><?php echo $cv_personal_info['name']; ?></h3> </th>
                    </tr>
                    <tr>
                      <th colspan="3"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Career Objective:</h5> <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="certificate_career_objective"><?php echo $cv_personal_info['career_objective']; ?></p></small></th>
                    </tr>
                    <tr>
                        <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Skills:</h5> 
                            <strong id="skill_1_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_1_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_1_content"><?php echo $cv_skills['skill_1_description']; ?></p></small></strong>
                            <?php if(!$cv_skills['skill_2_title'] == '' && !$cv_skills['skill_2_description'] == ''){ ?>
                            <strong id="skill_2_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_2_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_2_content"><?php echo $cv_skills['skill_2_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_skills['skill_3_title'] == '' && !$cv_skills['skill_3_description'] == ''){ ?>
                            <strong id="skill_3_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_3_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_3_content"><?php echo $cv_skills['skill_3_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_skills['skill_4_title'] == '' && !$cv_skills['skill_4_description'] == ''){ ?>
                            <strong id="skill_4_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_4_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_4_content"><?php echo $cv_skills['skill_4_description']; ?></p></small></strong>
                            <?php } ?>
                          </td>
                        <td>
                            <br>
                            <?php if(!$cv_skills['skill_5_title'] == '' && !$cv_skills['skill_5_description'] == ''){ ?>
                            <strong id="skill_5_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_5_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_5_content"><?php echo $cv_skills['skill_5_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_skills['skill_6_title'] == '' && !$cv_skills['skill_6_description'] == ''){ ?>                           
                            <strong id="skill_6_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_6_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_6_content"><?php echo $cv_skills['skill_6_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_skills['skill_7_title'] == '' && !$cv_skills['skill_7_description'] == ''){ ?>                           
                            <strong id="skill_7_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_skills['skill_7_title']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="skill_7_content"><?php echo $cv_skills['skill_7_description']; ?></p></small></strong>
                            <?php } ?>
                          </td>
                    </tr>
                    <tr>
                        <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Experience:</h5> 
                            <strong id="experience_1_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_1_title']; ?> &nbsp <small id="experience_1_date_from"><?php echo $cv_experience['experience_1_date_from']; ?></small> - <small id="experience_1_date_to"><?php echo $cv_experience['experience_1_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_1_content"><?php echo $cv_experience['experience_1_description']; ?></p></small></strong>
                            <?php if(!$cv_experience['experience_2_title'] == '' && !$cv_experience['experience_2_description'] == ''){ ?>
                            <strong id="experience_2_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_2_title']; ?> &nbsp <small id="experience_2_date_from"><?php echo $cv_experience['experience_2_date_from']; ?></small> - <small id="experience_2_date_to"><?php echo $cv_experience['experience_2_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_2_content"><?php echo $cv_experience['experience_2_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_experience['experience_3_title'] == '' && !$cv_experience['experience_3_description'] == ''){ ?>
                            <strong id="experience_3_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_3_title']; ?> &nbsp <small id="experience_3_date_from"><?php echo $cv_experience['experience_3_date_from']; ?></small> - <small id="experience_3_date_to"><?php echo $cv_experience['experience_3_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_3_content"><?php echo $cv_experience['experience_3_description']; ?></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_experience['experience_4_title'] == '' && !$cv_experience['experience_4_description'] == ''){ ?>
                            <strong id="experience_4_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_4_title']; ?> &nbsp <small id="experience_4_date_from"><?php echo $cv_experience['experience_4_date_from']; ?></small> - <small id="experience_4_date_to"><?php echo $cv_experience['experience_4_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_4_content"><?php echo $cv_experience['experience_4_description']; ?></p></small></strong>
                            <?php } ?>                    
                          </td>
                        <td>
                            <br>
                            <?php if(!$cv_experience['experience_5_title'] == '' && !$cv_experience['experience_5_description'] == ''){ ?>
                            <strong id="experience_5_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_5_title']; ?> &nbsp <small id="experience_5_date_from"><?php echo $cv_experience['experience_5_date_from']; ?></small> - <small id="experience_5_date_to"><?php echo $cv_experience['experience_5_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_5_content"><?php echo $cv_experience['experience_5_description']; ?></p></small></strong>
                            <?php } ?>                    
                            <?php if(!$cv_experience['experience_6_title'] == '' && !$cv_experience['experience_6_description'] == ''){ ?>                           
                            <strong id="experience_6_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_6_title']; ?> &nbsp <small id="experience_6_date_from"><?php echo $cv_experience['experience_6_date_from']; ?></small> - <small id="experience_6_date_to"><?php echo $cv_experience['experience_6_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_6_content"><?php echo $cv_experience['experience_6_description']; ?></p></small></strong>
                            <?php } ?>                    
                            <?php if(!$cv_experience['experience_7_title'] == '' && !$cv_experience['experience_7_description'] == ''){ ?>                                                   
                            <strong id="experience_7_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_experience['experience_7_title']; ?> &nbsp <small id="experience_7_date_from"><?php echo $cv_experience['experience_7_date_from']; ?></small> - <small id="experience_7_date_to"><?php echo $cv_experience['experience_7_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="experience_7_content"><?php echo $cv_experience['experience_7_description']; ?></p></small></strong>
                            <?php } ?>                    
                          </td>
                    </tr>
                    <tr>
                        <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Education:</h5> 
                            <strong id="primary_school" class="text text-<?php echo $cv_colors['sub_header_color'];?>">Primary School &nbsp <small id="primary_school_date_from"><?php echo $cv_education['primary_date_from']; ?></small> - <small id="primary_school_date_to"><?php echo $cv_education['primary_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="primary_school_name"><?php echo $cv_education['primary_school_name']; ?></p></small></strong>
                            <strong id="scondary_school" class="text text-<?php echo $cv_colors['sub_header_color'];?>">Secondary School &nbsp <small id="scondary_school_date_from"><?php echo $cv_education['secondary_date_from']; ?></small> - <small id="scondary_school_date_to"><?php echo $cv_education['secondary_date_to']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="scondary_school_name"><?php echo $cv_education['secondary_school_name']; ?></p></small></strong>
                        </td>
                        <td>
                            <br>
                            <strong id="certificate_level" class="text text-<?php echo $cv_colors['sub_header_color'];?>">Certificate Level &nbsp <small id="certification_date"><?php echo $cv_education['certification_date']; ?></small><small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="certification_title"><?php echo $cv_education['certification_title']; ?></p></small></strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Languages:</h5> 
                            <strong id="language_1" class="text text-<?php echo $cv_colors['sub_header_color'];?>">First Language &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="language_1_name"><?php echo $cv_languages['first_language']; ?></p></small></strong>
                        </td>
                        <td>
                            <br>
                            <?php if(!$cv_languages['second_language'] == ''){ ?>
                            <strong id="language_2" class="text text-<?php echo $cv_colors['sub_header_color'];?>">Second Language &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="language_1_name"><?php echo $cv_languages['second_language']; ?></p></small></strong>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php if(!empty($cv_responsibility)){ ?>
                    <tr>
                      <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Duties and Responsibilities:</h5> 
                          <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_1']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_1']; ?></span></p>
                          <?php if(!$cv_responsibility['responsibility_title_2'] == '' && !$cv_responsibility['responsibility_description_2'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"> <strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_2']; ?></strong> <span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_2']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_responsibility['responsibility_title_3'] == '' && !$cv_responsibility['responsibility_description_3'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_3']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_3']; ?></span></p>
                          <?php } ?> 
                          <?php if(!$cv_responsibility['responsibility_title_4'] == '' && !$cv_responsibility['responsibility_description_4'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_4']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_4']; ?></span></p>
                          <?php } ?>                        
                      </td>
                      <td>
                          <br>
                          <?php if(!$cv_responsibility['responsibility_title_5'] == '' && !$cv_responsibility['responsibility_description_5'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_5']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_5']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_responsibility['responsibility_title_6'] == '' && !$cv_responsibility['responsibility_description_6'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_6']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_6']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_responsibility['responsibility_title_7'] == '' && !$cv_responsibility['responsibility_description_7'] == ''){ ?>                           
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_responsibility['responsibility_title_7']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_responsibility['responsibility_description_7']; ?></span></p>
                          <?php } ?>                      
                      </td>
                    </tr>
                    <?php }?>
                    <?php if(!empty($cv_project)){ ?>
                    <tr>
                      <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Projects:</h5> 
                          <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_1']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_1']; ?></span></p>
                          <?php if(!$cv_project['project_title_2'] == '' && !$cv_project['project_description_2'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"> <strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_2']; ?></strong> <span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_2']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_project['project_title_3'] == '' && !$cv_project['project_description_3'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_3']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_3']; ?></span></p>
                          <?php } ?> 
                          <?php if(!$cv_project['project_title_4'] == '' && !$cv_project['project_description_4'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_4']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_4']; ?></span></p>
                          <?php } ?>                        
                      </td>
                      <td>
                          <br>
                          <?php if(!$cv_project['project_title_5'] == '' && !$cv_project['project_description_5'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_5']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_5']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_project['project_title_6'] == '' && !$cv_project['project_description_6'] == ''){ ?>
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_6']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_6']; ?></span></p>
                          <?php } ?>
                          <?php if(!$cv_project['project_title_7'] == '' && !$cv_project['project_description_7'] == ''){ ?>                           
                            <p class="text text<?php echo $cv_colors['text_color'];?>"><strong class="text text-<?php echo $cv_colors['sub_header_color'];?>"> <?php echo $cv_project['project_title_7']; ?> </strong><span class="text text-<?php echo $cv_colors['text_color'];?>"><br><?php echo $cv_project['project_description_7']; ?></span></p>
                          <?php } ?>                      
                      </td>
                    </tr>
                    <?php }?>
                    <tr>
                        <td colspan="2"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">Reference:</h5> 
                            <strong id="reference_1_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_1_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_1_content"><?php echo $cv_reference['reference_1_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_1_contacts']; ?></span></p></small></strong>
                            <?php if(!$cv_reference['reference_2_company'] == '' && !$cv_reference['reference_2_admin'] == ''){ ?>
                            <strong id="reference_2_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_2_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_2_content"><?php echo $cv_reference['reference_2_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_2_contacts']; ?></span></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_reference['reference_3_company'] == '' && !$cv_reference['reference_3_admin'] == ''){ ?>
                            <strong id="reference_3_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_3_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_3_content"><?php echo $cv_reference['reference_3_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_3_contacts']; ?></span></p></small></strong>
                            <?php } ?> 
                            <?php if(!$cv_reference['reference_4_company'] == '' && !$cv_reference['reference_4_admin'] == ''){ ?>
                            <strong id="reference_4_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_4_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_4_content"><?php echo $cv_reference['reference_4_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_4_contacts']; ?></span></p></small></strong>
                            <?php } ?>                        
                          </td>
                        <td>
                            <br>
                            <?php if(!$cv_reference['reference_5_company'] == '' && !$cv_reference['reference_5_admin'] == ''){ ?>
                            <strong id="reference_5_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_5_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_5_content"><?php echo $cv_reference['reference_5_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_5_contacts']; ?></span></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_reference['reference_6_company'] == '' && !$cv_reference['reference_6_admin'] == ''){ ?>
                            <strong id="reference_6_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_6_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_6_content"><?php echo $cv_reference['reference_6_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_6_contacts']; ?></span></p></small></strong>
                            <?php } ?>
                            <?php if(!$cv_reference['reference_7_company'] == '' && !$cv_reference['reference_7_admin'] == ''){ ?>                           
                            <strong id="reference_7_header" class="text text-<?php echo $cv_colors['sub_header_color'];?>"><?php echo $cv_reference['reference_7_company']; ?> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>" id="reference_7_content"><?php echo $cv_reference['reference_7_admin']; ?> <span class="text text-<?php echo $cv_colors['link_color'];?>"><br><?php echo $cv_reference['reference_7_contacts']; ?></span></p></small></strong>
                            <?php } ?>                      
                        </td>
                    </tr>
                    <!-- <form method="post" action="<?php echo base_url();?>master/certificates/generate_certificate" enctype="multipart/form-data">
                    <tr>
                        <td colspan="3"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">&nbsp</h5> 
                          <input type="file" name="userfile">
                        </td>
                    </tr>
                    </form>
                    <tr>
                        <td colspan="3"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">&nbsp</h5> 
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">&nbsp</h5> 
                        </td>
                    </tr> -->
                    <tr>
                        <td colspan="3"> <h5 class="text text-<?php echo $cv_colors['header_color'];?>" style="font-weight: bold; text-transform: uppercase;">&nbsp</h5> 
                            <strong> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>"> <span class="text"><br></span></p></small></strong>
                            <strong> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>"> <span class="text"><br></span></p></small></strong>
                            <strong> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>"> <span class="text"><br></span></p></small></strong>
                            <strong> &nbsp <small style="font-size: 16px;"><p class="text text-<?php echo $cv_colors['text_color'];?>"> <span class="text"><br></span></p></small></strong>
                        </td>
                        <a href="<?php echo base_url(); ?>certificates/delete_generated_cv" onclick="" id="delete_button"></a>
                    </tr>
                    </thead>
                    <tbody>
                    <?php //foreach($invoices->result() as $ivc): ?>
                    <tr>
                      <td class="text text-success"><?php //echo $ivc->date_paid; ?></td>
                      <td class="text text-success"><?php //echo $ivc->invoice_paid_amount; ?></td>
                      <td class="text text-success"><?php //echo $ivc->invoice_balance_amount; ?></td>
                    </tr>
                    <?php //endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- <div class="row">
                <div class="col-6">
                  <p class="lead">Payment Methods:</p>
                  <img src="<?php //echo base_url(); ?>school_assets/dist/img/credit/visa.png" alt="Visa">
                  <img src="<?php //echo base_url(); ?>school_assets/dist/img/credit/mastercard.png" alt="Mastercard">
                  <img src="<?php //echo base_url(); ?>school_assets/dist/img/credit/american-express.png" alt="American Express">
                  <img src="<?php //echo base_url(); ?>school_assets/dist/img/credit/paypal2.png" alt="Paypal">
                </div>

                <div class="col-6">
                  <p class="lead">Date: <?php //echo date('d-m-Y');?></p>

                  <div class="table-responsive">
                    <table class="table">
                      <tr>
                        <th style="width:50%">Paid Amount:</th>
                        <?php //foreach($paid_fees->result() as $paid): ?>
                        <td><?php //$paid->invoice_paid_amount;?></td>
                        <?php //endforeach; ?>
                      </tr>
                      <tr>
                        <th>Balance</th>
                        <?php //foreach($balance_fees->result() as $balance): ?>
                        <td><?php //echo $balance->invoice_balance_amount;?></td>
                        <?php //endforeach; ?>
                      </tr>
                      <tr>
                        <th>Total Paid Amount:</th>
                        <?php //foreach($paid_fees->result() as $paid): ?>
                        <td class="text text-warning"><?php //echo $paid->invoice_paid_amount;?></td>
                        <?php //endforeach; ?>
                      </tr>
                    </table>
                  </div>
                </div>

                
              </div> -->
              

              <!-- this row will not appear when printing -->
              <div class="row no-print">
                <div class="col-12">
                  <button onclick="call_delete_method();" rel="noopener" target="_blank" class="btn btn-outline-<?php echo $cv_colors['header_color'];?>"><i class="fas fa-print"></i> Download CV - 1</button>
                  <a href="<?php echo base_url();?>master/certificates/view_2" rel="noopener" class="btn btn-outline-warning"><i class="fas fa-eye"></i> Switch CV - 2 </a>
                  <a href="<?php echo base_url();?>master/certificates/view_3" rel="noopener" class="btn btn-outline-warning"><i class="fas fa-eye"></i> Switch CV - 3 </a>
                </div>
              </div>
            </div>
            <!-- /.invoice -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
      <?php
        //include('includes/modals/confirm_print.php');
      ?>
    </section>
    <!-- /.content -->
    <?php }else{ ?>
      <div class="row">
        <div class="col-lg-12"><h2 class="page-header system_color_text text-center">No Certificate Now</h2></div>
      </div>
    <?php } ?>

    
<script>
    function call_delete_method(){
      document.title = document.getElementById('certificate_name').innerHTML;
      if(confirm('Once the CV is saved, System will have to delete it from here, so you will import the document from your Device to the person you want, continue ?')){
        window.print();
        // document.getElementById('delete_button').click();
        alert('Thank you for using SWIFT program, please feel free to come again !');
      }else{
        alert('CV Could not be saved...');
      }
      // window.print();
      // // alert('Thank you for using SWIFT program, please feel free to come again !');
      // alert('Note: this document is going to be deleted after saving it to your Device !');
      // document.getElementById('delete_button').click();
      // alert('Thank you for using SWIFT program, please feel free to come again !');
    }
</script>