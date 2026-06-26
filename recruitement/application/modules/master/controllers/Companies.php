<?php

      class Companies extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load Companies view here
            public function index(){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
    
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }

                $this->load->model('companies_mdl');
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
                
                
                $data['title'] = "Companies";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Companies";
                $data['refresh'] = base_url('master/companies');
                $data['page_title'] = strtoupper($data['system']['system_name']." | COMPANIES");
                $data['page_icon'] = "pe-7s-culture ";

                    $data['companies'] = $this->companies_mdl->get_companies_data_main_table('tbl_master_companies');

                    // Getting Nomal data
                    $data['jobs'] = $this->companies_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                    $data['our_countries'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_our_countries'); // Get Our Countries data
                    // $data['todo_list'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_todo_list');
                    $data['recruites'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_recruites'); // Get recruites data
                    $data['wide_recruites'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                    $data['countries'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_countries');
                    $data['education'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_education');
                    $data['categories'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_categories');
                    $data['companies'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_companies');// Get companies data


                    $this->load->view('swift_templates/views/header', $data);
                    $this->load->view('companies/companies', $data);
                    $this->load->view('swift_templates/views/footer', $data);
            }

            // Company View
            public function view($id){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
        
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }

                $this->load->model('companies_mdl');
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

                
                $data['company'] = $this->companies_mdl->get_companies_data_main_table('tbl_master_companies', 'company_id', $id);
                if(empty($data['company'])){
                    redirect('errors/error_503');
                }else{
                    $data['title'] = $data['company']['company_name'];
                    $data['sub_title'] = $data['system']['system_name']." Web Application / Companies View";
                    $data['refresh'] = base_url("master/companies/view/".$data['company']['company_id']);
                    $data['page_title'] = strtoupper($data['system']['system_name']." | COMPANIES | VIEW");
                    $data['page_icon'] = "pe-7s-culture ";

                    // Getting Nomal data
                    $data['jobs'] = $this->companies_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                    $data['our_countries'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_our_countries'); // Get Our Countries data
                    // $data['todo_list'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_todo_list');
                    $data['recruites'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_recruites'); // Get recruites data
                    $data['wide_recruites'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                    $data['countries'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_countries');
                    $data['education'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_education');
                    $data['categories'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_categories');// Get categories data
                    $data['companies'] = $this->companies_mdl->get_companies_data_nomally('tbl_master_companies');// Get companies data


                    $this->load->view('swift_templates/views/header', $data);
                    $this->load->view('companies/company_view', $data);
                    $this->load->view('swift_templates/views/footer', $data);
                }


            }

            // Register company from here
            public function register(){

                                $from_public = $this->input->post('from_public');
                                    if($from_public == 0){
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }
                                            }


                $this->load->model('companies_mdl');

                $from_public = $this->input->post('from_public');

                if($from_public == 1){
                    $data['val'] = 'show';
                    $catch = $this->input->post('catch');
                    $answer = $this->input->post('answer');
                    if($catch != $answer){
                        $this->session->set_flashdata('wrong_answer', 'The answer provided is wrong, please try again...');
                        redirect($_SERVER['HTTP_REFERER'], $data);
                    }
                }
                // Upload Company logo
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/company_logos/";
                $config['allowed_types'] = "jpg|jpeg|gif|webp|png";
                $config['max_size'] = "100000";
                $config['max_width'] = "2000";
                $config['max_height'] = "2000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'compimg.').$ext;

                $this->load->library('upload', $config);

                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $company_logo = "company_avt.png";
                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $company_logo = $config['file_name'];
                }
                $data['get_returned_id'] = $this->companies_mdl->register_company('tbl_master_companies', $company_logo);
                // Set Flash Message
                $this->session->set_flashdata('company_registered', 'Company has been registered Successfully...');
                if($from_public == 0){
                    redirect('master/companies');
                }else{
                    redirect('master');
                }

            }

            // Update companies data from here
            public function update(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('companies_mdl');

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

                $logo = $this->input->post('hidden_logo'); // Getting hidden logo from view inputs

                // Upload Company logo
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/company_logos/";
                $config['allowed_types'] = "jpg|jpeg|gif|webp|png";
                $config['max_size'] = "100000";
                $config['max_width'] = "2000";
                $config['max_height'] = "2000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'compimg.').$ext;

                $this->load->library('upload', $config);

                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $company_logo = $logo;
                }else{
                    $file = "./master_assets/assets/files/img/company_logos/".$logo;
                    if(file_exists($file) and $logo != 'company_avt.png'){
                        unlink($file);
                    }
                    $data = array('upload_data' => $this->upload->data());
                    $company_logo = $config['file_name'];
                }
                $data['get_returned_id'] = $this->companies_mdl->update_company_data('tbl_master_companies', $company_logo);
                // Set Flash Message
                $this->session->set_flashdata('company_updated', 'Company has been Updated Successfully...');
                redirect('master/companies');
            }

            // Delete company data from here
            public function delete(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('companies_mdl');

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

                $this->companies_mdl->delete_company_data('tbl_master_companies');
                // Set Flash Message
                $this->session->set_flashdata('company_deleted', 'Company was deleted Successfully...');
                redirect('master/companies');
            }

}