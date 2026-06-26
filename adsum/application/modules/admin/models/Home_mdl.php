<?php

      class Home_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all home data from here
            public function get_home_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update home header to db
            public function update_home_heaher($table_name, $colum_name, $home_header_id)
            {
                $data = array(
                    'home_main_header' => $this->input->post('home_main_header'),
                    'home_sub_header' => $this->input->post('home_sub_header'),
                    'home_button_text' => $this->input->post('home_button_text'),
                    'home_button_url' => $this->input->post('home_button_url'),
                    'home_what_we_offer_title' => $this->input->post('home_what_we_offer_title'),
                    'home_what_we_offer_header' => $this->input->post('home_what_we_offer_header'),
                    'home_what_we_offer_description' => $this->input->post('home_what_we_offer_description'),
                    'home_apply_process_title' => $this->input->post('home_apply_process_title'),
                    'home_apply_process_header' => $this->input->post('home_apply_process_header'),
                    'home_apply_process_description' => $this->input->post('home_apply_process_description'),
                    'home_quick_notes_description' => $this->input->post('home_quick_notes_description'),
                    'home_quick_notes_title' => $this->input->post('home_quick_notes_title'),
                    'home_quick_notes_header' => $this->input->post('home_quick_notes_header'),
                    'home_quick_notes_question_1' => $this->input->post('home_quick_notes_question_1'),
                    'home_quick_notes_answer_1' => $this->input->post('home_quick_notes_answer_1'),
                    'home_quick_notes_question_2' => $this->input->post('home_quick_notes_question_2'),
                    'home_quick_notes_answer_2' => $this->input->post('home_quick_notes_answer_2'),
                    'home_quick_notes_question_3' => $this->input->post('home_quick_notes_question_3'),
                    'home_quick_notes_answer_3' => $this->input->post('home_quick_notes_answer_3'),
                    'home_testimonials_title' => $this->input->post('home_testimonials_title'),
                    'home_testimonials_header' => $this->input->post('home_testimonials_header'),
                    'home_blogs_title' => $this->input->post('home_blogs_title'),
                    'home_blogs_header' => $this->input->post('home_blogs_header'),
                    'home_blogs_description' => $this->input->post('home_blogs_description'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $home_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update Adsun features
            public function update_adsum_features($table_name, $colum_name, $id)
            {
                $data = array(
                    'feature_title' => $this->input->post('feature_title'),
                    'feature_description' => $this->input->post('feature_description'),
                );
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update home header to db
            public function update_home_header_image($table_name, $image, $colum_name, $header_id, $selected)
            {

                
                if($selected === 'main'){
                    $data = array(
                        'home_main_background' => $image,
                    );
                }elseif($selected === 'process'){
                    $data = array(
                        'home_apply_process_background_image' => $image,
                    );
                }elseif($selected === 'notes'){
                    $data = array(
                        'home_quick_notes_image' => $image,
                    );
                }else{
                    die('No image selected...');
                }
                // Send data to db modem
                $this->db->where($colum_name, $header_id);
                $this->db->update($table_name, $data);
                return true;
            }
      }