<?php

    class About_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get about date
        public function get_about_data()
        {
            return true;
        }

        // Get posts here
        public function get_posts($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Get users here
        public function get_users($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_friends', 'tbl_friends.user_id = tbl_posts.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }



        // Get countries
        public function get_countries($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Count Users
        public function count_users($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Count Jobs
        public function count_jobs($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('application_deadline <=', date('Y-m-d'));
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Count Countries
        public function count_countries($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }
        // Count Countries
        public function count_companies($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }



        // Get friends
        public function get_friends($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_friends.user_id');
            $query = $this->db->get()->result();
            return $query;
        }



        // Count Table Rows
        public function count_table_rows($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }


        // Upload post
        public function upload_post($table_name, $post_image, $user_id)
        {
            $data = array(
                'post_description' => $this->input->post('post_description'),
                'privacy' => $this->input->post('privacy'),
                'post_status' => 'active',
                'post_image' => $post_image,
                'user_id' => $user_id,
            );

            $this->db->insert($table_name, $data);
            return true;
        }
    }