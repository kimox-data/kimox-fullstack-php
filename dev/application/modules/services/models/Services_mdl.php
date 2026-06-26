<?php

    class Services_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get services single data from here
        public function get_single_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }


        // Get services data from here
        public function get_services_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->order_by('service_id', 'DESC');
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

        // Get general services
        public function general_services($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by('service_id', 'DESC');
            $query = $this->db->get()->result();
            return $query;
        }

        // Get quotes
        public function get_quotes($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            $data = shuffle($query);
            return array_slice($query, 0, 1);
        }

        // Get tools
        public function get_tools($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            $data = shuffle($query);
            return $query;
        }

        // Get ChatBot Data from here
        public function get_chatbot_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

    }