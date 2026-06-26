<?php

      class Settings_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all settings data
            public function get_settings_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Get all staff data
            public function get_staff_members($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $query = $this->db->get();
                  return $query->result();
            }

            // Update Administrator User
            public function update_administrator_data($table_name, $column_name, $user_id, $password, $image)
            {
                  // $getDate = date('y:m:d-H:i:s');
                  // $dt = str_replace(':', '', $getDate);
                  $data = array(
                        'username' => $this->input->post('username'),
                        'email' => $this->input->post('email'),
                        'phone' => $this->input->post('phone'),
                        'full_name' => $this->input->post('full_name'),
                        'user_image' => $image,
                        'security_key' => $this->input->post('security_key'),
                        'password' => $password,
                  );
                  $this->db->where($column_name, $user_id);
                  $this->db->update($table_name, $data);
                  return true;
            }


            // update meta data
            public function update_meta_data($table_name, $column_name, $value)
            {
                  $data = array(
                        'author_name' => $this->input->post('author_name'),
                        'meta_keyword_1' => $this->input->post('meta_keyword_1'),
                        'meta_keyword_2' => $this->input->post('meta_keyword_2'),
                        'meta_keyword_3' => $this->input->post('meta_keyword_3'),
                        'meta_title' => $this->input->post('meta_title'),
                        'meta_description' => $this->input->post('meta_description'),
                  );
                  $this->db->where($column_name, $value);
                  $this->db->update($table_name, $data);
                  return true;
            }

            // Setup Featured images
            public function page_settings($table_name, $settings, $value)
            {
                  $data = array(
                        'show_featured_images' => $value,
                  );
                  $settings_data = array(
                        'featured_images' => $value,
                  );
                  $this->db->update($table_name, $data);
                  $this->db->update($settings, $settings_data);
                  return true;
            }

            // Give Staff access
            public function give_staff_access($table_name, $username, $password, $staff_image)
            {
                  $name = explode(' ', $this->input->post('full_name'));
                  $getDate = date('y:m:dH:i:s');
                  $dt = explode(':', $getDate);
                  $data = array(
                        'username' => $username,
                        'password' => $password,
                        'email' => $this->input->post('email'),
                        'phone' => $this->input->post('phone'),
                        'full_name' => $this->input->post('full_name'),
                        'user_access' => $this->input->post('user_access'),
                        'user_image' => $staff_image,
                        'security_key' => strtoupper($name[0])."-".$dt[2].$dt[3].$dt[4],
                  );
                  $this->db->insert($table_name, $data);
                  return true;
            }

            // Update Featured images
            public function update_staff_access($table_name, $column_name, $value)
            {
                  $data = array(
                        'user_access' => $this->input->post('user_access'),
                  );
                  $this->db->where($column_name, $value);
                  $this->db->update($table_name, $data);
                  return true;
            }

            // Reset Featured images
            public function reset_staff_data($table_name, $column_name, $value)
            {
                  // $name = explode(' ', $this->input->post('full_name'));
                  // $getDate = date('y:m:dH:i:s');
                  // $dt = explode(':', $getDate);
                  $data = array(
                        'username' => 'username',
                        'password' => md5('password'),
                        // 'security_key' => strtoupper($name[0])."-".$dt[2].$dt[3].$dt[4],
                  );
                  $this->db->where($column_name, $value);
                  $this->db->update($table_name, $data);
                  return true;
            }

            // Reset Featured images
            public function delete_staff_data($table_name, $column_name, $value)
            {
                  $this->db->where($column_name, $value);
                  $this->db->delete($table_name);
                  return true;
            }
      }