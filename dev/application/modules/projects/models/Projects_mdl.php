<?php

    class Projects_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get projects single data from here
        public function get_single_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get projects data from here
        public function get_projects_data($table_name, $column_name = FALSE, $value = FALSE)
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

        // Get comments
        public function get_comments($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by('testimonial_id', 'DESC');
            $this->db->limit(4);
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

        // Get ChatBot Data from here
        public function get_chatbot_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Drop a comment here
        public function drop_comment($table_name, $comment, $client_name, $client_email)
        {
            // Drop comment
            $data = array(
                'client_name' => '— '.$client_name,
                'comment' => $comment,
                'email' => $client_email,
                'status' => 0,
                'client_image' => 'avt.png'
            );
            
            if(!empty($data)){
                // die('NO DATA');
                $this->db->insert($table_name, $data);
                return true;
            }else{
                return false;
            }
        }

    }