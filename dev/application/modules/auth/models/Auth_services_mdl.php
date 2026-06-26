<?php

    class Auth_services_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }


        // Get service data from here
        public function get_services_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                return $query;
            }
        }


        // add service 
        public function service_add($table_name, $image)
        {
            $data = array(
                'service_title' => $this->input->post('service_title'),
                'service_icon' => $this->input->post('service_icon'),
                'service_description' => $this->input->post('service_description'),
                'service_image' => $image,
            );
            $this->db->insert($table_name, $data);
            return true;
        }


        // update service 
        public function service_update($table_name, $image, $column_name, $service_id)
        {
            $data = array(
                'service_title' => $this->input->post('service_title'),
                'service_icon' => $this->input->post('service_icon'),
                'service_description' => $this->input->post('service_description'),
                'service_image' => $image,
            );
            $this->db->where($column_name, $service_id);
            $this->db->update($table_name, $data);
            return true;
        }


        // Delete service posts from here
        public function service_delete($table_name, $column_name, $service_id)
        {
            $this->db->where($column_name,$service_id);
            $this->db->delete($table_name);
            return true;
        }

    }