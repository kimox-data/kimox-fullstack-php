<?php

      class Contact_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all contact_us data from here
            public function get_contact_us_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $query = $this->admin_db->get_data_nomally($table_name);
                    return $query;
                }else{
                    $query = $this->admin_db->get_data_nomally($table_name, $colum_name, $value);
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

            // Update contact header to db
            public function update_contact_header($table_name, $image, $colum_name, $id)
            {
                $data = array(
                    'main_header' => $this->input->post('main_header'),
                    'address_title' => $this->input->post('address_title'),
                    'phones_title' => $this->input->post('phones_title'),
                    'emails_title' => $this->input->post('emails_title'),
                    'contact_form_top_header' => $this->input->post('contact_form_top_header'),
                    'contact_form_main_header' => $this->input->post('contact_form_main_header'),
                    'contact_form_button_text' => $this->input->post('contact_form_button_text'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                // die('Header updated');
                return true;
            }

            // Update contact content to db
            public function update_contact_content($table_name, $content, $colum_name, $id)
            {
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $content);
                // die('Content Updated');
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

            // Get contact messages
            public function contact_messages($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get()->result();
                    return $query;
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $query = $this->db->grt()->row_array();
                    return $query;
                }
            }

            // Delete message
            public function delete_message($table_name, $colum_name, $message_id){
                $this->db->where($colum_name, $message_id);
                $this->db->delete($table_name);
                return true;
            }
      }