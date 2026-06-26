<?php

      class About_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all about_us data from here
            public function get_about_us_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->join('tbl_jobs', 'tbl_jobs.job_id = tbl_comments.item_id');
                    $query = $this->db->get()->result();
                    return $query;
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $query = $this->db->get()->row_array();
                    return $query;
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

            // Update about header to db
            public function update_about_header($table_name, $image, $colum_name, $about_id)
            {
                $data = array(
                    'about_header_title' => $this->input->post('about_header_title'),
                    'about_header_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $about_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update about content to db
            public function update_about_content($table_name, $image, $colum_name, $about_id)
            {

                
                $data = array(
                    'about_top_title' => $this->input->post('about_top_title'),
                    'about_main_title' => $this->input->post('about_main_title'),
                    'about_main_description' => $this->input->post('about_main_description'),
                    'about_sub_description' => $this->input->post('about_sub_description'),
                    'image' => $image,
                    'about_button_text' => $this->input->post('about_button_text'),
                    'about_button_url' => $this->input->post('about_button_url'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $about_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update vision and mission headers no image
            public function update_no_image_data($table_name, $colum_name, $id)
            {

                
                $data = array(
                    'vision_top_header' => $this->input->post('vision_top_header'),
                    'vision_main_header' => $this->input->post('vision_main_header'),
                    'vision_tab_text' => $this->input->post('vision_tab_text'),
                    'mission_tab_text' => $this->input->post('mission_tab_text'),
                    'values_tab_text' => $this->input->post('values_tab_text'),
                    'vision_content_header' => $this->input->post('vision_content_header'),
                    'mission_content_header' => $this->input->post('mission_content_header'),
                    'values_content_header' => $this->input->post('values_content_header'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update vision and mission data
            public function update_vision_and_mission_data($table_name, $image, $colum_name, $id)
            {

                
                $data = array(
                    'image' => $image,
                    'item_1' => $this->input->post('item_1'),
                    'item_2' => $this->input->post('item_2'),
                    'item_3' => $this->input->post('item_3'),
                    'item_4' => $this->input->post('item_4'),
                    'item_5' => $this->input->post('item_5'),
                    'item_6' => $this->input->post('item_6'),
                    'item_7' => $this->input->post('item_7'),
                    'item_8' => $this->input->post('item_8'),
                    'item_9' => $this->input->post('item_9'),
                    'item_10' => $this->input->post('item_10'),
                    'button_text' => $this->input->post('button_text'),
                    // 'button_url' => $this->input->post('button_url'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update testimonials headers
            public function update_testimonial_header($table_name, $colum_name, $id)
            {

                $data = array(
                    'top_title' => $this->input->post('top_title'),
                    'main_title' => $this->input->post('main_title'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete comment
            public function delete_comment($table_name, $colum_name, $comment_id)
            {
                $this->db->where($colum_name, $comment_id);
                $this->db->delete($table_name);
                return true;
            }

            // approve or disapprove comment
            public function switch_comment($table_name, $colum_name, $comment_id, $switch_data){
                $data = array(
                    'status' => $switch_data,
                );
                $this->db->where($colum_name, $comment_id);
                $this->db->update($table_name, $data);
                return true;
            }
      }