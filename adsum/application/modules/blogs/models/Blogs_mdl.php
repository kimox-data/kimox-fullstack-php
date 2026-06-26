<?php

      class Blogs_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get blogs data single row
            public function get_blogs_data_single_row($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get blogs data multi rows
            public function get_blogs_data($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                  }else{
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }

            // Get comments for each blog
            public function get_comments_for_each_blog($table_name, $comment_id, $column_name, $blog_id, $count = FALSE)
            {
                  if($count === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $blog_id);
                        $this->db->order_by($comment_id, 'DESC');
                        $query = $this->db->get();
                        return $query->result();
                  }else{
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $blog_id);
                        $query = $this->db->get();
                        return $query->num_rows();
                  }

            }

            // Get blogs data limited rows
            public function get_home_data_number_of_rows($table_name, $id)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->order_by($id, 'DESC');
                  $this->db->limit(3);
                  $query = $this->db->get();
                  return $query->result();
            }

            // Send blog comment
            public function send_blog_comment($table_name, $blog_id, $is_approved){
                  $data = array(
                        'client_name' => $this->input->post('client_name'),
                        'client_image' => 'client_avt.png',
                        'client_email' => $this->input->post('client_email'),
                        'comment' => $this->input->post('comment'),
                        'blog_id' => $blog_id,
                        'is_approved' => $is_approved,
                  );
                  $this->db->insert($table_name, $data);
                  return true;
            }
      }