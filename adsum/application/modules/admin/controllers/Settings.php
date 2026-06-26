<?php

      class Settings extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('settings_mdl');
                $this->load->library('input');
            }

            // Load settings
            public function index(){
                $data['title'] = "Settings";
                // $this->settings_mdl->get_settings_data('');
                $data['images_switch'] = $this->settings_mdl->get_settings_data('tbl_adsum_settings');
                $data['admin_staff'] = $this->settings_mdl->get_staff_members('tbl_adsum_users');
                $data['metas'] = $this->settings_mdl->get_settings_data('tbl_adsum_settings');
                // $data['all_adsum_staff'] = $this->settings_mdl->get_staff_members('tbl_adsum_team');

                $this->load->view('admin_templates/header', $data);
                $this->load->view('settings', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update Administrator User
            public function update_administrator_user($user_id, $current_image){
                $my_password = $this->session->userdata('password');
                $new_password = $this->input->post('new_password');


                // $current_image = $this->input->post('current_image');
                //  Upload User Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/private/users/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsumstaffimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $user_img = $current_image;
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $user_img = $config['file_name'];
                        // die('Selected');

                    }


                if($new_password != ''){
                    $password = $this->session->userdata('password');
                    $current_password = md5($this->input->post('current_password'));
                    if($current_password === $password){

                        $this->update_data_now('tbl_adsum_users', 'user_id', $user_id, md5($new_password), $user_img);
                        // redirect(base_url().'users/logout');
                    }else{
                    $this->session->set_flashdata('wrong_password', 'Faild: The password you\'ve typed doe not match the current password...');
                    redirect(base_url().'users/logout');
                    // die('Faild: The Current password you\'ve typed is wrong...');
                    }
                }else{
                    $this->update_data_now('tbl_adsum_users', 'user_id', $user_id, $my_password, $user_img);
                    // redirect(base_url().'admin/settings');
                }

            }

            // Update data now
            public function update_data_now($table_name, $column_name, $user_id, $password, $img)
            {
                $this->settings_mdl->update_administrator_data($table_name, $column_name, $user_id, $password, $img);
                redirect(base_url().'users/logout');
                // die($current_image);
            }

            // Setup Featured images
            public function page_settings()
            {
                $image_switch = $this->input->post('featured_images_switch');
                if($image_switch === '1'){
                    $this->settings_mdl->page_settings('tbl_services', 'tbl_adsum_settings', 1);
                    redirect(base_url().'admin/settings');
                }else{
                    $this->settings_mdl->page_settings('tbl_services', 'tbl_adsum_settings', 0);
                    redirect(base_url().'admin/settings');
                }
            }

            // Give staff access
            public function give_staff_access(){

                $this->form_validation->set_rules('username', 'Username', 'required');
                $this->form_validation->set_rules('full_name', 'Full Name', 'required');
                $this->form_validation->set_rules('email', 'Email', 'required');
                $this->form_validation->set_rules('phone', 'Phone', 'required');
                $this->form_validation->set_rules('password', 'Password', 'required');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                if($this->form_validation->run() === FALSE){
                    $data['title'] = "Settings";
                    $data['images_switch'] = $this->settings_mdl->get_settings_data('tbl_adsum_settings');
                    $data['admin_staff'] = $this->settings_mdl->get_staff_members('tbl_adsum_users');

                    $this->load->view('admin_templates/header', $data);
                    $this->load->view('settings', $data);
                    $this->load->view('admin_templates/footer', $data);
                }else{

                    $username = $this->input->post('username');
                    $password = md5($this->input->post('password'));
                    //  Upload User Image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/private/users/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'stfaccess.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $user_img = 'avt.png';
                        }else{
                            
                            $data = array('upload_data' => $this->upload->data());
                            $user_img = $config['file_name'];
                            // die('Selected');

                        }

                        $this->settings_mdl->give_staff_access('tbl_adsum_users', $username, $password, $user_img);
                        redirect(base_url().'admin/settings');

                }
            }

            // Update meta data
            public function update_meta_data($setting_id)
            {
                $this->settings_mdl->update_meta_data('tbl_adsum_settings', 'setting_id', $setting_id);
                redirect(base_url().'admin/settings');
            }

            // Update staff access
            public function update_staff_access($user_id)
            {
                $this->settings_mdl->update_staff_access('tbl_adsum_users', 'user_id', $user_id);
                redirect(base_url().'admin/settings');
            }

            // Update staff access
            public function reset_staff_data($user_id)
            {
                $this->settings_mdl->reset_staff_data('tbl_adsum_users', 'user_id', $user_id);
                redirect(base_url().'admin/settings');
            }

            // Dalate staff
            public function delete_staff_data($user_id)
            {
                $this->settings_mdl->delete_staff_data('tbl_adsum_users', 'user_id', $user_id);
                redirect(base_url().'admin/settings');
            }

      }