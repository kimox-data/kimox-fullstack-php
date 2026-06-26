<?php

    class Auth_blogs_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }


        // Get Blog data from here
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

        // Get nomal data
        public function get_nomal_data($table_name, $column_name = FALSE, $value = FALSE)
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



        // // Get Blog data from here
        // public function get_blogs_data($table_name, $column_name = FALSE, $value = FALSE)
        // {
        //     if($column_name === FALSE){
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $query = $this->db->get()->result();
        //         return $query;
        //     }else{
        //         $data = array(
        //             'status' => 1
        //         );
        //         $this->db->where($column_name, $value);
        //         $this->db->update($table_name, $data);
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $this->db->where($column_name, $value);
        //         $query = $this->db->get()->row_array();
        //         return $query;
        //     }
        // }


        // update blog post 
        public function blog_add($table_name, $image)
        {
            $data = array(
                'blog_title' => $this->input->post('blog_title'),
                'blog_author' => $this->input->post('blog_author'),
                'blog_image' => $image,
                'blog_icon' => $this->input->post('blog_icon'),
                'blog_status' => $this->input->post('blog_status'),
                // 'views_count' => $this->input->post('views_count'),
                // 'comments_count' => $this->input->post('comments_count'),
                'category_id' => $this->input->post('category_id'),
                'blog_description' => $this->input->post('blog_description'),
            );
            $this->db->insert($table_name, $data);
            return true;
        }


        // update blog post 
        public function blog_update($table_name, $image, $column_name, $blog_id)
        {
            $data = array(
                'blog_title' => $this->input->post('blog_title'),
                'blog_author' => $this->input->post('blog_author'),
                'blog_image' => $image,
                'blog_icon' => $this->input->post('blog_icon'),
                'blog_status' => $this->input->post('blog_status'),
                'views_count' => $this->input->post('views_count'),
                'comments_count' => $this->input->post('comments_count'),
                'category_id' => $this->input->post('category_id'),
                'blog_description' => $this->input->post('blog_description'),
            );
            $this->db->where($column_name, $blog_id);
            $this->db->update($table_name, $data);
            return true;
        }


        // Delete blog posts from here
        public function blog_delete($table_name, $column_name, $blog_id)
        {
            $this->db->where($column_name,$blog_id);
            $this->db->delete($table_name);
            return true;
        }

    }