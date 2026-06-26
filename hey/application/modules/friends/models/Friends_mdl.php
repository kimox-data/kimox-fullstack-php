<?php

    class Friends_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // // Get profile date
        // public function get_profile_data()
        // {
        //     return true;
        // }

        // // Get profile here
        // public function get_profile($table_name, $column_name = FALSE, $value = FALSE)
        // {
        //     if($column_name === FALSE){
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $this->db->join('tbl_posts', 'tbl_posts.user_id = tbl_users.user_id');
        //         $query = $this->db->get()->result();
        //         return $query;
        //     }else{
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $this->db->where($column_name, $value);
        //         // $this->db->join('tbl_posts.user_id', 'tbl_posts.user_id = tbl_users.user_id');
        //         $query = $this->db->get()->row_array();
        //         return $query;
        //     }
        // }

        // // Get profile here
        // public function get_user_posts($table_name, $column_name = FALSE, $value = FALSE)
        // {
        //     $this->db->select('*');
        //     $this->db->from($table_name);
        //     $this->db->where($column_name, $value);
        //     // $this->db->join('tbl_posts', 'tbl_posts.user_id = tbl_users.user_id');
        //     $query = $this->db->get()->result();
        //     return $query;
        // }

        // Add friend
        public function add_friend($table_name, $data)
        {
            $this->db->insert($table_name, $data);
            return true;
        }

        // Accept friend
        public function accept_friend($table_name, $id, $value, $data)
        {
            $this->db->where($id, $value);
            $this->db->update($table_name, $data);
            return true;
        }
    }