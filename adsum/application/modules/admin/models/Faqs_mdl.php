<?php

      class Faqs_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all faqs data from here
            public function get_faqs_data($table_name, $column_name = FALSE, $value = FALSE)
            {
                if($column_name === FALSE){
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

            // Add faq to db
            public function add_faq($table_name)
            {
                $data = array(
                    'faq_question' => $this->input->post('faq_question'),
                    'faq_answer' => $this->input->post('faq_answer'),
                    'faq_status' => $this->input->post('faq_status'),
                );
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update faqs header to db
            public function update_faqs_header($table_name, $image, $colum_name, $faqs_header_id)
            {
                $data = array(
                    'faqs_header_title' => $this->input->post('faqs_header_title'),
                    'faqs_header' => $this->input->post('faqs_header'),
                    'faqs_description' => $this->input->post('faqs_description'),
                    'faqs_header_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $faqs_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update faq data to db
            public function update_faq($table_name, $colum_name, $faq_id)
            {
                $data = array(
                    'faq_question' => $this->input->post('faq_question'),
                    'faq_answer' => $this->input->post('faq_answer'),
                    'faq_status' => $this->input->post('faq_status'),
                );
                // Send data to db
                $this->db->where($colum_name, $faq_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete row from faqs
            public function delete_faq($table_name, $colum_name, $faq_id)
            {
                $this->db->where($colum_name, $faq_id);
                $this->db->delete($table_name);
                return true;
            }
      }