<?php

      class Jobs extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load Jobs from here
            public function index(){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
            
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }


                $this->load->model('jobs_mdl');
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                $data['title'] = "Jobs List";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Jobs";
                $data['refresh'] = base_url('master/jobs');
                $data['page_title'] = strtoupper($data['system']['system_name']." | JOBS");
                $data['page_icon'] = "pe-7s-light";

                $data['jobs'] = $this->jobs_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_our_countries'); // Get Our Countries data
                $data['recruites'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_recruites'); // Get Our Countries data
                $data['wide_recruites'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['countries'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_countries'); // Get Countries data
                $data['base_country'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_base_country'); // Get Base Country
                $data['education'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_education');// Get Education data
                $data['categories'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->jobs_mdl->get_all_other_tables_nomally('tbl_master_companies');// Get companies data


                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('jobs/jobs', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Add Jobs from here
            public function add($table_name){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
            
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }


                $this->load->model('jobs_mdl');


                if($table_name === 'tbl_master_jobs'){

                
                //  Upload Staff Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/jobs_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'jobimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $job_img = "job_avt.png";
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $job_img = $config['file_name'];

                    }
                    $data['jobs'] = $this->jobs_mdl->add_jobs_data_nomally($table_name, $job_img); // Add Jobs data
                }else{
                    $data['jobs'] = $this->jobs_mdl->add_jobs_data_nomally($table_name); // Add Jobs data
                    if($data['jobs'] === 'country already exist'){
                        redirect('master/errors/error_403');
                    }
                }
                // Set Flash Message
                $this->session->set_flashdata('job_added', 'Added Successfully...');
                redirect('master/jobs');
            }

            // Add Base Country
            public function add_base_country(){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
        
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }

                $this->load->model('jobs_mdl');

                $this->jobs_mdl->add_base_country('tbl_master_base_country'); // Add Base Country data
                // Set Flash Message
                $this->session->set_flashdata('base_country_added', 'Base Added Successfully...');
                redirect('master/dashboard');
            }

                // Update Base Country
                public function update_base_country(){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
        
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }

                $this->load->model('jobs_mdl');

                $this->jobs_mdl->update_base_country('tbl_master_base_country'); // Add Base Country data
                // Set Flash Message
                $this->session->set_flashdata('update_base_country', 'Base Updated Successfully...');
                redirect('master/settings');
            }

            // Update Jobs from here
            public function update($table_name){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $job_img = '';
                $this->load->model('jobs_mdl');


                $job_image = $this->input->post('hidden_job_image');
                if($table_name === 'tbl_master_jobs'){

                    //  Upload Staff Image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./master_assets/assets/files/img/jobs_img/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'jobimg.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $job_img = $job_image;
                        }else{
                            $file = "./master_assets/assets/files/img/jobs_img/".$job_image;
                            if(file_exists($file) and $job_image != 'job_avt.png'){
                                unlink($file);
                            }
                            $data = array('upload_data' => $this->upload->data());
                            $job_img = $config['file_name'];

                        }
                }

                $this->jobs_mdl->update_jobs_data_nomally($table_name, $job_img); // Add Jobs data
                // Set Flash Message
                $this->session->set_flashdata('job_updated', 'Updated Successfully...');
                redirect('master/jobs');
            }

            // Delete Jobs data from here
            public function delete($job_image = FALSE){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('jobs_mdl');

                $file = "./master_assets/assets/files/img/jobs_img/".$job_image;
                if(file_exists($file) and $job_image != 'job_avt.png'){
                    unlink($file);
                }
                
                $this->jobs_mdl->dalete_jobs_data_nomally(); // Delete Jobs data
                // Set Flash Message
                $this->session->set_flashdata('job_deleted', 'Deleted Successfully...');
                redirect('master/jobs');
            }

      }
