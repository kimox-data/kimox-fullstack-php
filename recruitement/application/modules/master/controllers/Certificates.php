<?php

      class Certificates extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load all Certificates from here
            public function index(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }

                $this->load->model('certificates_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['title'] = "Certificates List";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Certificates";
                $data['refresh'] = base_url('master/certificates');
                $data['page_title'] = strtoupper($data['system']['system_name']." | CERTIFICATES");
                $data['page_icon'] = "pe-7s-file";

                $data['certificates'] = $this->certificates_mdl->get_main_certificates_data('tbl_master_certificates'); // Get Certificates data


                $data['jobs'] = $this->certificates_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_our_countries'); // Get Our Countries data
                $data['wide_recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites'); // Get recruites data for everywhere
                $data['recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites');// Get recruites data
                $data['countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_countries');// Get countries data
                $data['education'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_education');// Get education data
                $data['categories'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_categories');// Get categories data
                $data['companies'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_companies');// Get companies data



                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('certificates/certificates', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // View Generated CV
            public function certificate_view(){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('certificates_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['title'] = "Generated CV <p style='font-size: 12px;'>You will have to navigate and import the Generated Certificate to the Person after saving it,</p><p style='font-size: 12px;'><strong class='text text-warning'>Note: </strong> Once the Generated Certificate is being Saved, you will not be able to see it here.</p>";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Certificate View";
                $data['refresh'] = base_url('master/certificates/certificate_view');
                $data['page_title'] = strtoupper($data['system']['system_name']." | CERTIFICATE | VIEW");
                $data['page_icon'] = "pe-7s-file";

                $data['jobs'] = $this->certificates_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_our_countries'); // Get Our Countries data
                $data['wide_recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites'); // Get recruites data for everywhere
                $data['recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites');// Get recruites data
                $data['countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_countries');// Get countries data
                $data['education'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_education');// Get education data
                $data['categories'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_categories');// Get categories data
                $data['companies'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_companies');// Get companies data



                // Certificate content is here
                $data['cv_colors'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_colors');
                $data['cv_education'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_education');
                $data['cv_experience'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_experience');
                $data['cv_languages'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_languages');
                $data['cv_personal_info'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_personal_info');
                $data['cv_reference'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_reference');
                $data['cv_skills'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_skills');
                $data['cv_responsibility'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_responsibilities');
                $data['cv_project'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_projects');


                $this->load->view('cert_temp/header', $data);
                $this->load->view('certificates/view', $data);
                $this->load->view('cert_temp/footer', $data);
            }


            // View Generated CV 2
            public function view_2(){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
            
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }


            $this->load->model('certificates_mdl'); // Load the model
            $data['system'] = $this->system_changes(); // Load System changes
            $data['job_categories'] = $this->get_job_categories(); // Get job categories

            // $date = date('Y-m-d', strtotime('+ 2 hours'));
            // $dt = str_replace('-', '', $date);
            // if($dt > 20230809){
            //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
            //     // Set Flash Message
            //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
            //     redirect('master_users/logout');
            // }elseif($dt == 20230809){
            //     // Set Flash Message
            //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
            //     redirect('master');
            // }

            $data['title'] = "Generated CV <p style='font-size: 12px;'>You will have to navigate and import the Generated Certificate to the Person after saving it,</p><p style='font-size: 12px;'><strong class='text text-warning'>Note: </strong> Once the Generated Certificate is being Saved, you will not be able to see it here.</p>";
            $data['sub_title'] = $data['system']['system_name']." Web Application / Certificate View";
            $data['refresh'] = base_url('master/certificates/certificate_view');
            $data['page_title'] = strtoupper($data['system']['system_name']." | CERTIFICATE | VIEW");
            $data['page_icon'] = "pe-7s-file";

            $data['jobs'] = $this->certificates_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
            $data['our_countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_our_countries'); // Get Our Countries data
            $data['wide_recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites'); // Get recruites data for everywhere
            $data['recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites');// Get recruites data
            $data['countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_countries');// Get countries data
            $data['education'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_education');// Get education data
            $data['categories'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_categories');// Get categories data
            $data['companies'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_companies');// Get companies data



            // Certificate content is here
            $data['cv_colors'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_colors');
            $data['cv_education'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_education');
            $data['cv_experience'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_experience');
            $data['cv_languages'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_languages');
            $data['cv_personal_info'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_personal_info');
            $data['cv_reference'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_reference');
            $data['cv_skills'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_skills');
            $data['cv_responsibility'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_responsibilities');
            $data['cv_project'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_projects');


            $this->load->view('certificates/includes/view_2_parts/header', $data);
            $this->load->view('certificates/view_2', $data);
            $this->load->view('certificates/includes/view_2_parts/footer', $data);
        }


        // View Generated CV 3
        public function view_3(){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
        
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }


        $this->load->model('certificates_mdl'); // Load the model
        $data['system'] = $this->system_changes(); // Load System changes
        $data['job_categories'] = $this->get_job_categories(); // Get job categories

        // $date = date('Y-m-d', strtotime('+ 2 hours'));
        // $dt = str_replace('-', '', $date);
        // if($dt > 20230809){
        //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
        //     // Set Flash Message
        //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
        //     redirect('master_users/logout');
        // }elseif($dt == 20230809){
        //     // Set Flash Message
        //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
        //     redirect('master');
        // }

        $data['title'] = "Generated CV <p style='font-size: 12px;'>You will have to navigate and import the Generated Certificate to the Person after saving it,</p><p style='font-size: 12px;'><strong class='text text-warning'>Note: </strong> Once the Generated Certificate is being Saved, you will not be able to see it here.</p>";
        $data['sub_title'] = $data['system']['system_name']." Web Application / Certificate View";
        $data['refresh'] = base_url('master/certificates/certificate_view');
        $data['page_title'] = strtoupper($data['system']['system_name']." | CERTIFICATE | VIEW");
        $data['page_icon'] = "pe-7s-file";

        $data['jobs'] = $this->certificates_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
        $data['our_countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_our_countries'); // Get Our Countries data
        $data['wide_recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites'); // Get recruites data for everywhere
        $data['recruites'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_recruites');// Get recruites data
        $data['countries'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_countries');// Get countries data
        $data['education'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_education');// Get education data
        $data['categories'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_categories');// Get categories data
        $data['companies'] = $this->certificates_mdl->get_certificate_other_tables('tbl_master_companies');// Get companies data


        // Certificate content is here
        $data['cv_colors'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_colors');
        $data['cv_education'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_education');
        $data['cv_experience'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_experience');
        $data['cv_languages'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_languages');
        $data['cv_personal_info'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_personal_info');
        $data['cv_reference'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_reference');
        $data['cv_skills'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_skills');
        $data['cv_responsibility'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_responsibilities');
        $data['cv_project'] = $this->certificates_mdl->get_cv_data_only('tbl_master_cv_generator_projects');


        $this->load->view('certificates/includes/view_3_parts/header', $data);
        $this->load->view('certificates/view_3', $data);
        $this->load->view('certificates/includes/view_3_parts/footer', $data);
    }

            // Import Certificates
            public function import(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $this->load->model('certificates_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                // Upload Certificate
                $cv = explode('.', $_FILES['userfile']['name']);
                $ext = end($cv);
                $config['upload_path'] = "./master_assets/assets/files/certificates/recruite_cv/";
                $config['allowed_types'] = "pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'cv.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());

                    redirect('master/errors/error_406');

                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $certificate = $config['file_name'];
                }

                $this->certificates_mdl->import_certificate('tbl_master_certificates', $certificate);

                // Set Flash Message
                $this->session->set_flashdata('certificate_impoted', 'Certificate was imported Successfully...');
                redirect('master/certificates');
            }

            // Update Certificate here
            public function update_certificate(){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('certificates_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                // Upload Certificate
                $cv = explode('.', $_FILES['userfile']['name']);
                $ext = end($cv);
                $config['upload_path'] = "./master_assets/assets/files/certificates/recruite_cv/";
                $config['allowed_types'] = "pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'cv.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    
                    redirect('master/errors/error_406');

                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $certificate = $config['file_name'];
                }

                $this->certificates_mdl->update_certificate('tbl_master_certificates', $certificate);

                // Set Flash Message
                $this->session->set_flashdata('certificate_updated', 'Certificate was Updated Successfully...');
                redirect('master/certificates');
                
            }

            // Delete CV From here
            public function delete_certificate($certificate_id){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('certificates_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $this->certificates_mdl->delete_certificate('tbl_master_certificates', $certificate_id);
                // Set Flash Message
                $this->session->set_flashdata('certificate_deleted', 'Certificate was deleted Successfully...');
                redirect('master/certificates');
            }

            // Generate Certificate here
            public function generate_certificate(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('certificates_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }


                // Upload Certificate
                $cv_img = explode('.', $_FILES['userfile']['name']);
                $ext = end($cv_img);
                $config['upload_path'] = "./master_assets/assets/certificate_assets/cv_images/";
                $config['allowed_types'] = "gif|jpg|jpeg|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'cvimg.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $certificate = "cv.png";
                }else{
                    $data = array('upload_data' => $this->upload->data());
                    // $certificate = $config['file_name'];
                    $certificate = $config['file_name'];
                }

                $this->certificates_mdl->generate_certificate('tbl_master_cv_generator_personal_info', 'tbl_master_cv_generator_skills', 'tbl_master_cv_generator_experience', 'tbl_master_cv_generator_education', 'tbl_master_cv_generator_languages', 'tbl_master_cv_generator_reference', 'tbl_master_cv_generator_responsibilities', 'tbl_master_cv_generator_projects', $certificate);
                // Set Flash Message
                $this->session->set_flashdata('certificate_generated', 'Certificate was generated Successfully...');
                redirect('master/certificates/certificate_view');
            }

            // Change Certificate Colors
            public function change_certificate_colors(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $this->load->model('certificates_mdl'); // Load the model
                $current_page = $this->input->post('current_page');
                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $this->certificates_mdl->change_certificate_colors('tbl_master_cv_generator_colors');
                // Set Flash Message
                $this->session->set_flashdata('certificate_colors', 'Certificate colors Changed Successfully...');
                redirect('master/certificates/'.$current_page);
            }

            // Delete Generated Certificates
            public function delete_generated_cv(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('certificates_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }
                
                $this->certificates_mdl->delete_generated_cv('tbl_master_cv_generator_personal_info', 'tbl_master_cv_generator_skills', 'tbl_master_cv_generator_experience', 'tbl_master_cv_generator_education', 'tbl_master_cv_generator_languages', 'tbl_master_cv_generator_reference', 'tbl_master_cv_generator_responsibilities', 'tbl_master_cv_generator_projects');
                // Set Flash Message
                $this->session->set_flashdata('generated_certificate_deleted', 'Generated Certificate was deleted Successfully...');
                redirect('master/certificates');
            }

      }