<?php

      class About_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all about_us data from here
            public function get_about_us_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $query = $this->admin_db->get_data_nomally($table_name);
                    return $query;
                }else{
                    $query = $this->admin_db->get_data_nomally($table_name, $colum_name, $value);
                    return $query;
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Update about_us header to db
            public function update_about_no_image($table_name, $colum_name, $about_id)
            {
                $data = array(
                    'about_us_title' => $this->input->post('about_us_title'),
                    'about_us_header' => $this->input->post('about_us_header'),
                    'about_us_description' => $this->input->post('about_us_description'),
                    'about_us_message_1' => $this->input->post('about_us_message_1'),
                    'about_us_switch_1_text' => $this->input->post('about_us_switch_1_text'),
                    'about_us_message_2' => $this->input->post('about_us_message_2'),
                    'about_us_switch_2_text' => $this->input->post('about_us_switch_2_text'),
                    'about_us_years_of_experience_number' => $this->input->post('about_us_years_of_experience_number'),
                    'about_us_years_of_experience_text' => $this->input->post('about_us_years_of_experience_text'),
                    'about_us_founder_name' => $this->input->post('about_us_founder_name'),
                    'about_us_founder_rol' => $this->input->post('about_us_founder_rol'),
                    'about_us_button_text' => $this->input->post('about_us_button_text'),
                    'about_us_button_url' => $this->input->post('about_us_button_url'),
                    'about_us_video_header' => $this->input->post('about_us_video_header'),
                    'vission_title' => $this->input->post('vission_title'),
                    'vission_header' => $this->input->post('vission_header'),
                    'vission_description' => $this->input->post('vission_description'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $about_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update about_us header to db
            public function update_about_file($table_name, $file, $colum_name, $about_id, $selected)
            {

                
                if($selected === 'header'){
                    $data = array(
                        'about_us_header_image' => $file,
                    );
                }elseif($selected === 'main'){
                    $data = array(
                        'about_us_main_image' => $file,
                    );
                }elseif($selected === 'sub'){
                    $data = array(
                        'about_us_sub_image' => $file,
                    );
                }elseif($selected === 'founder'){
                    $data = array(
                        'about_us_founder_image' => $file,
                    );
                }elseif($selected === 'video_bg'){
                    $data = array(
                        'about_us_video_bg' => $file,
                    );
                }elseif($selected === 'video'){
                    $data = array(
                        'about_us_video' => $file,
                    );
                }else{
                    die('No image selected...');
                }
                // Send data to db modem
                $this->db->where($colum_name, $about_id);
                $this->db->update($table_name, $data);
                return true;
            }
      }