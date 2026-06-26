<?php

      class Services_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all Services data from here
            public function get_services_data($table_name, $column_name = FALSE, $value = FALSE)
            {
                if($column_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($column_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Add service to db
            public function add_service($table_name, $data)
            {
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update services header to db
            public function update_services_heaher_to_db($table_name, $image, $colum_name, $service_header_id)
            {
                $data = array(
                    'service_header_title' => $this->input->post('service_header_title'),
                    'service_header' => $this->input->post('service_header'),
                    'service_header_eligibility_title' => $this->input->post('service_header_eligibility_title'),
                    'service_header_requirements_title' => $this->input->post('service_header_requirements_title'),
                    'service_header_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $service_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update service data to db
            public function update_service($table_name, $colum_name, $service_id)
            {
                $data = array(
                    'service_title' => $this->input->post('service_title'),
                    'service_sub_title' => $this->input->post('service_sub_title'),
                    'service_description' => $this->input->post('service_description'),
                    'service_sub_description' => $this->input->post('service_sub_description'),
                    'service_features_description' => $this->input->post('service_features_description'),
                    'interest_rate' => $this->input->post('interest_rate'),
                    'service_interest_rates_title' => $this->input->post('service_interest_rates_title'),
                );
                // Send data to db
                $this->db->where($colum_name, $service_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update service images
            public function update_service_image($table_name, $image, $colum_name, $service_id, $selected_image)
            {
                if($selected_image === 'main'){
                    $data = array(
                        'service_image' => $image,
                    );
                }elseif($selected_image === 'sub'){
                    $data = array(
                        'service_sub_image' => $image,
                    );
                }elseif($selected_image === 'featured'){
                    $data = array(
                        'service_featured_image' => $image,
                    );
                }else{
                    die('No image selected...');
                }
                // Send data to db
                $this->db->where($colum_name, $service_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete row from services
            public function delete_row_from_services($table_name, $colum_name, $value)
            {
                $this->db->where($colum_name, $value);
                $this->db->delete($table_name);
                return true;
            }
      }