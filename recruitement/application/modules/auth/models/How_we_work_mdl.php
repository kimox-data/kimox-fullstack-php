<?php

      class How_we_work_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all about_us data from here
            public function get_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update main header
            public function update_main_header($table_name, $image, $colum_name, $id)
            {
                $data = array(
                    'how_we_work_title' => $this->input->post('how_we_work_title'),
                    'how_we_work_bg_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update main header
            public function update_no_image_headers($moments, $moments_column, $moments_id, $stories, $stories_column, $stories_id, $pricing, $pricing_column, $pricing_id)
            {
                $moments_data = array(
                    'top_title' => $this->input->post('top_title'),
                    'main_title' => $this->input->post('main_title'),
                );
                $stories_data = array(
                    'top_header' => $this->input->post('top_header'),
                    'main_header' => $this->input->post('main_header'),
                );
                $pricing_data = array(
                    'top_title' => $this->input->post('pricing_top_title'),
                    'main_title' => $this->input->post('pricing_main_title'),
                );
                // Send data to db modem
                $this->db->where($moments_column, $moments_id);
                $this->db->update($moments, $moments_data);

                $this->db->where($stories_column, $stories_id);
                $this->db->update($stories, $stories_data);

                $this->db->where($pricing_column, $pricing_id);
                $this->db->update($pricing, $pricing_data);
                return true;
            }

            // Add a moment of joy
            public function add_moment_of_joy($table_name, $image)
            {

                $data = array(
                    'moment_title' => $this->input->post('moment_title'),
                    'moment_description' => $this->input->post('moment_description'),
                    'date_of_moment' => $this->input->post('date_of_moment'),
                    'moment_image' => $image
                );
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update moments of joy
            public function update_moment_of_joy($table_name, $image, $colum_name, $value)
            {

                $data = array(
                    'moment_title' => $this->input->post('moment_title'),
                    'moment_description' => $this->input->post('moment_description'),
                    'date_of_moment' => $this->input->post('date_of_moment'),
                    'moment_image' => $image
                );
                // Send data to db
                $this->db->where($colum_name, $value);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delet moment of joy
            public function delete_moment_of_joy($table_name, $colum_name, $value)
            {
                $this->db->where($colum_name, $value);
                $this->db->delete($table_name);
                return true;
            }

            // Add our history
            public function add_our_history($table_name, $image)
            {

                $data = array(
                    'history_title' => $this->input->post('history_title'),
                    'history_description' => $this->input->post('history_description'),
                    'date_of_event' => $this->input->post('date_of_event'),
                    'history_image' => $image
                );
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update our history
            public function update_our_history($table_name, $image, $colum_name, $value)
            {

                $data = array(
                    'history_title' => $this->input->post('history_title'),
                    'history_description' => $this->input->post('history_description'),
                    'date_of_event' => $this->input->post('date_of_event'),
                    'history_image' => $image
                );
                // Send data to db
                $this->db->where($colum_name, $value);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delet our history
            public function delete_our_history($table_name, $colum_name, $value)
            {
                $this->db->where($colum_name, $value);
                $this->db->delete($table_name);
                return true;
            }

            // Update counters
            public function update_counters($table_name, $image, $colum_name, $value)
            {

                $data = array(
                    'placements_text' => $this->input->post('placements_text'),
                    'placements_number' => $this->input->post('placements_number'),
                    'partners_text' => $this->input->post('partners_text'),
                    'partners_number' => $this->input->post('partners_number'),
                    'jobs_text' => $this->input->post('jobs_text'),
                    'jobs_number' => $this->input->post('jobs_number'),
                    'destinations_text' => $this->input->post('destinations_text'),
                    'destinations_number' => $this->input->post('destinations_number'),
                    'how_we_work_counter_bg_image' => $image
                );
                // Send data to db
                $this->db->where($colum_name, $value);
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
                    'vision_content_header' => $this->input->post('vision_content_header'),
                    'mission_content_header' => $this->input->post('mission_content_header'),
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
      }