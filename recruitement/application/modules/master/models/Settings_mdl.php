<?php

      class Settings_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Getting Settings data from here
            public function get_settings_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                return $query;
            }

            // Joining Jobs and Our Countries
            public function join_jobs_and_our_coutries($table_name){
                $this->load->model('db/db_connector');
                $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                $query = $this->db_connector->get_swift_data_nomally($table_name);
                return $query; 
            }

            // Update Logins from here
            public function update_admin_logins($table_name, $admin_img, $old_password, $new_password){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');
                if($this->input->post('new_password') === ''){
                    $new_password = $old_password;
                }else{
                    $new_password = $new_password;
                }
                    $data = array(
                        'username' => $this->input->post('username'),
                        'user_image' => $admin_img,
                        'full_name' => $this->input->post('full_name'),
                        'password' => $new_password,
                        'login' => 0
                    );
                

                $this->users_db->update_logins($table_name, $this->session->userdata('username'), $old_password, $data);
                return true;
            }

            // Update User Data here
            public function update_user_here($table_name, $user_id, $user_image){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');

                    $column_name = "user_id";
                    $data = array(
                        'full_name' => $this->input->post('full_name'),
                        'username' => $this->input->post('username'),
                        'user_image' => $user_image,
                        'user_access' => $this->input->post('user_access'),
                        'login' => 0
                    );
                    $this->users_db->update_user_here($table_name, $column_name, $user_id, $data);
                    return true;
            }

            // Update user data by self
            public function update_user_by_self($table_name, $column_name, $user_id, $stf_image, $current_password){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');

                    $new_password = $this->input->post('new_password');
                    if(!empty($new_password)){
                        $new_password = md5($this->input->post('new_password'));
                    }else{
                        $new_password = $current_password;
                    }

                    $data = array(
                        'username' => $this->input->post('username'),
                        'user_access' => $this->input->post('user_access'),
                        'user_image' => $stf_image,
                        'full_name' => $this->input->post('full_name'),
                        'password' => $new_password,
                        'login' => 0
                    );

                $this->users_db->update_user_by_self($table_name, $column_name, $user_id, $data);
                return true;
            }

            // Delete User Data from here
            public function delete_user_data($table_name, $column_name, $user_id){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');
                $this->users_db->delete_user_data($table_name, $column_name, $user_id);
                return true;
            }

            // Reset User data from here
            public function reset_user_data($table_name, $column_name, $user_id, $username, $password){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');

                    $key = date('H:i:s');
                    $k = str_replace(':', '', $key);
                    $data = array(
                        'username' => $username.$k,
                        'password' => $password,
                        'security_key' => "swift".$k,
                        'login' => 0
                    );
                    $this->users_db->reset_user_data($table_name, $column_name, $user_id, $data);
                    return true;
            }

            // Add user from the staff list
            public function add_user_from_staff($table_name)
            {
                $this->load->model('db/db_connector');
                $staff['data'] = $this->db_connector->get_swift_data_nomally('tbl_master_staff', 'stf_id', $this->input->post('staff_id'));
                $key = date('H:i:s');
                $k = str_replace(':', '', $key);
                $data = array(
                    'user_access' => $this->input->post('user_access'),
                    'security_key' => "swift".$k,
                    'username' => $staff['data']['email'],
                    'user_image' => $staff['data']['image'],
                    'full_name' => $staff['data']['first_name']." ".$staff['data']['last_name'],
                    'password' => md5($staff['data']['email']),
                    'login' => 0,
                    'last_seen' => "Staff Online"
                );
                $this->db->insert($table_name, $data);
                return true;
            }

            // Change system appearence
            public function change_system($table_name, $column_name, $caller_value)
            {
                $this->load->model('db/db_connector');
                $data = array(
                    'system_name' => $this->input->post('system_name'),
                    'quick_contact_phone' => $this->input->post('quick_contact_phone'),
                    'quick_email' => $this->input->post('quick_email'),
                    'other_email' => $this->input->post('other_email'),
                    'quick_email_reply' => $this->input->post('quick_email_reply'),
                    'system_color' => $this->input->post('system_color'),
                    'system_top_bar_color' => $this->input->post('system_top_bar_color'),
                );
                $this->db->where($column_name, $caller_value);
                $this->db->update($table_name, $data);
                return true;
            }
      }