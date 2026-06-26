<?php

    class Services_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get single row data
        public function get_single_row_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->limit(1);
            $query = $this->db->get();
            return $query->row_array();
        }

        // Get all services data
        public function get_all_services_data($table_name, $column_name = FALSE, $value =FALSE)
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

        // Update services header
        public function update_services_header($table_name, $image, $column_name, $value)
        {
            $data = array(
                'header_title' => $this->input->post('header_title'),
                'services_top_title' => $this->input->post('services_top_title'),
                'services_main_title' => $this->input->post('services_main_title'),
                'header_bg' => $image,
            );

            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return true;
        }

        // Add services
        public function add_service($table_name, $image)
        {
            $data = array(
                'service_title' => $this->input->post('service_title'),
                'service_description' => $this->input->post('service_description'),
                'service_image' => $image,
            );

            $this->db->insert($table_name, $data);
            return true;
        }

        // Update services
        public function update_service($table_name, $image, $column_name, $value)
        {
            $data = array(
                'service_title' => $this->input->post('service_title'),
                'service_description' => $this->input->post('service_description'),
                'service_image' => $image,
            );

            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return true;
        }

        // Delete services
        public function delete_services($table_name, $column_name, $value)
        {
            $this->db->where($column_name, $value);
            $this->db->delete($table_name);
            return true;
        }
    }