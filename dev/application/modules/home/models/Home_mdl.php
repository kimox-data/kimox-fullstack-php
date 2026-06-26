<?php

    class Home_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get home data from here
        public function get_home_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }


        // Get home head sliders
        public function get_home_sliders($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }


        // Get home data from here
        public function get_mutiple_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(3);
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

        // Get testimonial headers
        public function get_home_testimonial_headers($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get testimonial
        public function get_testimonials($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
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