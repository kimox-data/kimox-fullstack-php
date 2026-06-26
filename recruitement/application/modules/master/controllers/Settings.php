<?php

      class Settings extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('dashboard_mdl');
                $this->load->model('settings_mdl');
            }

            // Load Settings here
            public function index(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $this->load->model('settings_mdl');
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                $data['title'] = "Settings";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Settings";
                $data['refresh'] = base_url('master/settings');
                $data['page_title'] = strtoupper($data['system']['system_name']." | SETTINGS");
                $data['page_icon'] = "pe-7s-config fa-spin";

                $data['staff'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_staff'); // Get Staff data
                $data['our_countries'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_our_countries'); // Get Our Countries
                $data['jobs'] = $this->settings_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Countries
                $data['logins'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_users'); // Get Logins here
                $data['countries'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_countries'); // Get Countries
                $data['education'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_education');// Get Education data
                $data['categories'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_companies');// Get companies data
                $data['wide_recruites'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['recruites'] = $this->settings_mdl->get_settings_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
                $data['base_country'] = $this->dashboard_mdl->get_latest_rows('tbl_master_base_country', 'base_country_id', 1);


                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('settings/settings', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Update Logins
            public function update_logins(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $this->load->model('settings_mdl'); // Load the model

                $old_password = md5($this->input->post('old_password'));
                $new_password = md5($this->input->post('new_password'));
                
                if($old_password != $this->session->userdata('password')){
                    // Set Flash Message
                    $this->session->set_flashdata('wrong_password', 'Old Password is wrong please check and try again...');
                    redirect('master/settings');
                }else{
                //  Upload Recruite Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/staff_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'recimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $admin_img = $this->session->userdata('user_image');
                    }else{
                        $file = "./master_assets/assets/files/img/staff_img/".$this->session->userdata('user_image');
                        if(file_exists($file) and $user_image != 'avt.png'){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $admin_img = $config['file_name'];

                    }

                    $this->load->model('settings_mdl');
                    $this->settings_mdl->update_admin_logins('tbl_master_users', $admin_img, $old_password, $new_password);
                    // Set Flash Message
                    $this->session->set_flashdata('logins_changed', 'Login Details has been changed Successfully...');
                    redirect('master_users/logout');
                }
            }

            // Update User logins
            public function update_user($user_id, $user_image){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }
                $this->load->model('settings_mdl'); // Calling a model


                //  Update User Image here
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
                        $user_img = $user_image;
                    }else{
                        $file = "./master_assets/assets/files/img/staff_img/".$user_image;
                        if(file_exists($file) and $user_image != 'avt.png'){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $user_img = $config['file_name'];

                    }

                    $this->settings_mdl->update_user_here('tbl_master_users', $user_id, $user_img);
                    // Set Flash Message
                    $this->session->set_flashdata('user_data_changed', 'User Login Details has been changed Successfully...');
                    redirect('master/settings');
            }

            // Update User logins
            public function update_user_by_self($user_id, $user_image){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
            
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }
            $this->load->model('settings_mdl'); // Calling a model


            $current_password = md5($this->input->post('current_password'));
            // $new_password = md5($this->input->post('new_password'));

                if($current_password != $this->session->userdata('password')){
                    // Set Flash Message
                    $this->session->set_flashdata('Current_password_wrong', 'Failed: the current password was wrong...');
                    redirect('master/settings');
                }else{

            //  Update User Image here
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
                    $stf_img = $user_image;
                }else{
                    $file = "./master_assets/assets/files/img/staff_img/".$user_image;
                    if(file_exists($file) and $user_image != 'avt.png'){
                        unlink($file);
                    }
                    $data = array('upload_data' => $this->upload->data());
                    $stf_img = $config['file_name'];

                }

                $this->settings_mdl->update_user_by_self('tbl_master_users', 'user_id', $user_id, $stf_img, $current_password);
                // Set Flash Message
                $this->session->set_flashdata('user_data_updated', 'User Login Details has been changed Successfully...');
                redirect('master_users/logout');
            }
        }


            // Delete User data from
            public function delete_user($user_id, $user_image = FALSE){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('settings_mdl');
                $file = "./master_assets/assets/files/img/staff_img/".$user_image;
                if(file_exists($file) and $user_image != 'avt.png'){
                    unlink($file);
                }

                $this->settings_mdl->delete_user_data('tbl_master_users', 'user_id', $user_id);
                // Set Flash Message
                $this->session->set_flashdata('user_data_deleted', 'User Login Details has been deleted Successfully...');
                redirect('master/settings');
            }

            // Resetting User data
            public function reset_user($user_id){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('settings_mdl');
                
                $password = md5('password');
                $username = "username";
                $this->settings_mdl->reset_user_data('tbl_master_users', 'user_id', $user_id, $username, $password);
                // Set Flash Message
                $this->session->set_flashdata('user_data_reset', 'User Login Details has been reset Successfully...');
                redirect('master/settings');
            }

            // Add user from the staff list
            public function add_user_from_staff()
            {
                $this->settings_mdl->add_user_from_staff('tbl_master_users');
                // Set Flash Message
                $this->session->set_flashdata('user_data_inserted', 'Staff has been added to the users list...');
                redirect('master/settings');
            }

            // Change system appearence
            public function change_system($setting_id)
            {
                $this->settings_mdl->change_system('tbl_master_settings', 'setting_id', $setting_id);
                // Set Flash Message
                $this->session->set_flashdata('system_changed', 'System changes were made successfully...');
                redirect('master/settings');
            }
      }