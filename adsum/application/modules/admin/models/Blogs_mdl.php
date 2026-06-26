<?php

      class Blogs_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all blogs data from here
            public function get_blogs_data($table_name, $column_name = FALSE, $value = FALSE)
            {
                if($column_name === FALSE){
                    if($table_name === 'tbl_blogs'):
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->join('tbl_blog_categories', 'tbl_blog_categories.category_id = tbl_blogs.category_id', 'left');
                        $query = $this->db->get();
                        return $query->result();
                    endif;
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($column_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Add blog category
            public function add_blog_category($table_name)
            {
                $data = array(
                    'category_name' => $this->input->post('category_name'),
                );
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Add blog to db
            public function add_blog($table_name, $data)
            {
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update blogs header to db
            public function update_blogs_heaher_to_db($table_name, $image, $colum_name, $blog_header_id)
            {
                $data = array(
                    'blog_header_title' => $this->input->post('blog_header_title'),
                    'blog_header' => $this->input->post('blog_header'),
                    'blog_other_recent_blog_title' => $this->input->post('blog_other_recent_blog_title'),
                    'blog_categories_title' => $this->input->post('blog_categories_title'),
                    'blog_tags_title' => $this->input->post('blog_tags_title'),
                    'blog_media_title' => $this->input->post('blog_media_title'),
                    'blog_comments_title' => $this->input->post('blog_comments_title'),
                    'blog_reply_title' => $this->input->post('blog_reply_title'),
                    'blog_header_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $blog_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update blog category
            public function update_blog_category($table_name, $colum_name, $category_id)
            {
                $data = array(
                    'category_name' => $this->input->post('category_name'),
                );
                // Send data to db
                $this->db->where($colum_name, $category_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update blog data to db
            public function update_blog($table_name, $colum_name, $blog_id)
            {
                $data = array(
                    'blog_title'    => $this->input->post('blog_title'),
                    'blog_date'    => $this->input->post('blog_date'),
                    'blog_description'    => $this->input->post('blog_description'),
                    'blog_sub_description'    => $this->input->post('blog_sub_description'),
                    'blog_quote'    => $this->input->post('blog_quote'),
                    'category_id'    => $this->input->post('category_id'),
                );
                // Send data to db
                $this->db->where($colum_name, $blog_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update blog images
            public function update_blog_image($table_name, $image, $colum_name, $blog_id, $selected_image)
            {
                if($selected_image === 'main'){
                    $data = array(
                        'blog_image' => $image,
                    );
                }elseif($selected_image === 'f1'){
                    $data = array(
                        'blog_feature_image_1' => $image,
                    );
                }elseif($selected_image === 'f2'){
                    $data = array(
                        'blog_feature_image_2' => $image,
                    );
                }else{
                    die('No image selected...');
                }
                // Send data to db
                $this->db->where($colum_name, $blog_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete row from blogs
            public function delete_row_from_blogs($table_name, $colum_name, $value)
            {
                $this->db->where($colum_name, $value);
                $this->db->delete($table_name);
                return true;
            }
      }