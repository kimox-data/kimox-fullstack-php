<?php

      class Staff extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load all staff data
            public function index(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('staff_mdl');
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


                $data['title'] = "Staff List";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Staff";
                $data['refresh'] = base_url('master/staff');
                $data['page_title'] = strtoupper($data['system']['system_name']." | STAFF");
                $data['page_icon'] = "pe-7s-user";

                $data['staff'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_staff'); // Get Staff data
                $data['our_countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_our_countries'); // Get Our Countries
                $data['jobs'] = $this->staff_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Countries
                $data['countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_countries'); // Get Countries
                $data['education'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_education');// Get Education data
                $data['wide_recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['categories'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_companies');// Get companies data



                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('staff/staff', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Load one staff data
            public function view($id){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('staff_mdl'); // Load the model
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


                // $data['staff'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_staff'); // Get Staff data
                $data['our_countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_our_countries'); // Get Our Countries
                $data['jobs'] = $this->staff_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Countries
                $data['countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_countries'); // Get Countries
                $data['education'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_education');// Get Education data
                $data['wide_recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['categories'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_companies');// Get companies data
                $data['staff'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_staff', 'stf_id', $id);// Get staff data by ID

                $data['title'] = "Staff";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Staff View";
                $data['refresh'] = base_url('master/staff/view/'.$data['staff']['stf_id']);
                $data['page_title'] = strtoupper($data['system']['system_name']." | STAFF | VIEW");
                $data['page_icon'] = "pe-7s-user";

                    if(empty($data['staff'])){
                        redirect('master/errors/error_503');
                    }else{

                        $this->load->view('swift_templates/views/header', $data);
                        $this->load->view('staff/staff_view', $data);
                        $this->load->view('swift_templates/views/footer', $data);

                    }


            }

            // Enroll / Staff
            public function enroll(){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('staff_mdl'); // Load the model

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


                //  Upload Staff Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/staff_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'stfimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $staff_img = "avt.png";
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $staff_img = $config['file_name'];

                    }

                $data['get_staff_id'] = $this->staff_mdl->enroll_staff('tbl_master_staff', $staff_img);
                // Set Flash Message
                $this->session->set_flashdata('staff_enrolled', 'Staff has been enrolled Successfully...');
                redirect('master/staff');
            }

            // Load all staff data
            public function update_id(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('staff_mdl');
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


                $data['title'] = "Update Staff ID";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Update ID";
                $data['refresh'] = base_url('master/staff/update_id');
                $data['page_title'] = strtoupper($data['system']['system_name']." | UPDATE");
                $data['page_icon'] = "pe-7s-id";

                $data['latest_staff'] = $this->staff_mdl->get_latest_rows('tbl_master_staff', 'stf_id', 1); // Get Staff data
                $data['staff'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_staff'); // Get Staff data
                $data['our_countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_our_countries'); // Get Our Countries
                $data['jobs'] = $this->staff_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Countries
                $data['recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites');// Get recruites data by ID
                $data['countries'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_countries'); // Get Countries
                $data['wide_recruites'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['education'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_education');// Get Education data
                $data['categories'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->staff_mdl->get_staff_data_nomally('tbl_master_companies');// Get companies data



                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('staff/update_staff_id', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Update / Staff
            public function update($photo = FALSE){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }

                                                
                $this->load->model('staff_mdl'); // Load the model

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

                    
                //  Upload Recruite Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/staff_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'stfimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $staff_img = $photo;
                    }else{
                        $file = "./master_assets/assets/files/img/staff_img/".$photo;
                        if(file_exists($file) and $photo != 'avt.png'){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $staff_img = $config['file_name'];

                    }

                $this->staff_mdl->update_staff('tbl_master_staff', $staff_img);
                // Set Flash Message
                $this->session->set_flashdata('staff_updated', 'Staff has been updated Successfully...');
                redirect('master/staff');
            }

            // Delete Staff
            public function delete($stf_id, $photo = FALSE){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }


                $this->load->model('staff_mdl'); // Load the model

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
                $file = "./master_assets/assets/files/img/staff_img/".$photo;
                if(file_exists($file) and $photo != 'avt.png'){
                    unlink($file);
                }
                $this->staff_mdl->delete_staff('tbl_master_staff', 'stf_id', $stf_id);
                // Set Flash Message
                $this->session->set_flashdata('staff_deleted', 'Staff has been deleted Successfully...');
                redirect('master/staff');
            }
      }