<?php

      class Home_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all home data from here
            public function get_home_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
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

            // Update home header to db
            public function update_home_header($table_name, $image, $colum_name, $home_header_id)
            {

                $data = array(
                    'home_top_header' => $this->input->post('home_top_header'),
                    'home_main_header' => $this->input->post('home_main_header'),
                    'home_featured_header_1' => $this->input->post('home_featured_header_1'),
                    'home_featured_header_2' => $this->input->post('home_featured_header_2'),
                    'home_button_text' => $this->input->post('home_button_text'),
                    'home_button_url' => $this->input->post('home_button_url'),
                    'home_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $home_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update home to db
            public function update_home($table_name, $colum_name, $id)
            {

                $data = array(
                    'choose_top_header' => $this->input->post('choose_top_header'),
                    'choose_main_header' => $this->input->post('choose_main_header'),
                    'choose_rolling_text' => $this->input->post('choose_rolling_text'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update home sections
            public function update_home_sections($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'item_title' => $this->input->post('item_title'),
                    'item_description' => $this->input->post('item_description'),
                    'item_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }
      }