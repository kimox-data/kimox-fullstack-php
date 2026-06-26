<?php

      class Blogs_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all blogs data from here
            public function get_blogs_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Update blogs header to db
            public function update_blogs_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'blogs_top_title' => $this->input->post('blogs_top_title'),
                    'blogs_main_title' => $this->input->post('blogs_main_title'),
                    'blogs_top_featured_header_1' => $this->input->post('blogs_top_featured_header_1'),
                    'blogs_top_featured_header_2' => $this->input->post('blogs_top_featured_header_2'),
                    'blogs_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Add blogs to db
            public function add_blogs($table_name, $image)
            {

                $data = array(
                    'blog_title' => $this->input->post('blog_title'),
                    'blog_description' => $this->input->post('blog_description'),
                    'blog_date' => $this->input->post('blog_date'),
                    'blog_image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update blog to db
            public function update_blog($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'blog_title' => $this->input->post('blog_title'),
                    'blog_description' => $this->input->post('blog_description'),
                    'blog_date' => $this->input->post('blog_date'),
                    'blog_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // dalete blog
            public function delete_blog($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


      }