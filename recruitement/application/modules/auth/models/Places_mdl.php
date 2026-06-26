<?php

      class Places_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all team data from here
            public function get_places_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update places header to db
            public function update_places_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'main_header' => $this->input->post('main_header'),
                    'sub_header' => $this->input->post('sub_header'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                // die($image);
                return true;
            }

            // Add place to db
            public function add_place($table_name, $image)
            {

                $data = array(
                    'place_title' => $this->input->post('place_title'),
                    'place_description' => $this->input->post('place_description'),
                    'place_sub_description' => $this->input->post('place_sub_description'),
                    'place_button_text' => $this->input->post('place_button_text'),
                    'date_created' => $this->input->post('date_created'),
                    'place_image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update place to db
            public function update_place($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'place_title' => $this->input->post('place_title'),
                    'place_description' => $this->input->post('place_description'),
                    'place_sub_description' => $this->input->post('place_sub_description'),
                    'place_button_text' => $this->input->post('place_button_text'),
                    'date_created' => $this->input->post('date_created'),
                    'place_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                // die($image);
                return true;
            }

            // dalete place
            public function delete_place($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                // die('place deleted');
                return true;
            }


      }