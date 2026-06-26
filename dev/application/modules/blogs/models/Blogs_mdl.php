<?php

    class Blogs_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get blogs single data from here
        public function get_single_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }


        // Get blogs by data tab id
        public function get_blogs_by_tab_id($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_categories', 'tbl_categories.category_id = tbl_blogs.category_id');
                $this->db->where($column_name, $value);
                $query = $this->db->get()->result();
                return $query;
            }
        }

        // Get blogs data from here
        public function get_blogs_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_categories', 'tbl_categories.category_id = tbl_blogs.category_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_categories', 'tbl_categories.category_id = tbl_blogs.category_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Get increase blogs count
        public function upload_blogs_count($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get()->row_array();

            $data = array(
                'views_count' => $query['views_count']+1
            );
            // die($query['views_count']);
            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return $query;
        }

        // Get blogs by ID DESC
        public function get_blogs_view_count($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by($column_name, $value);
            $this->db->join('tbl_categories', 'tbl_categories.category_id = tbl_blogs.category_id');
            $query = $this->db->get()->result();
            return $query;
        }

        // Get blogs quotes
        public function get_blog_quotes($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            shuffle($query);
            return $query;
        }

        // Count Comments
        public function count_comments($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Get Ads from here
        public function get_ads($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Add Comment from here
        public function add_comment($table_name)
        {
            $data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'comment' => $this->input->post('comment'),
                'website' => $this->input->post('website'),
                'blog_id' => $this->input->post('blog_id'),
            );
            $this->db->insert($table_name, $data);
            return true;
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