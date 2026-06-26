<?php

    class Employers_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get single row data
        public function get_single_row_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->limit(1);
            $query = $this->db->get();
            return $query->row_array();
        }

        // Get all employers data
        public function get_all_employers_data($table_name, $column_name = FALSE, $value =FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get();
            return $query->result();
        }

        // Update employers header
        public function update_employers_header($table_name, $image, $column_name, $id)
        {
            $data = array(
                'header_title' => $this->input->post('header_title'),
                'employers_top_title' => $this->input->post('employers_top_title'),
                'employers_main_title' => $this->input->post('employers_main_title'),
                'employers_description' => $this->input->post('employers_description'),
                'header_bg' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('Header updated');
            return true;
        }

        // Add employers
        public function add_employer($table_name, $image)
        {
            $data = array(
                'employer_name' => $this->input->post('employer_name'),
                'employer_email' => $this->input->post('employer_email'),
                'employer_phone' => $this->input->post('employer_phone'),
                'employer_address' => $this->input->post('employer_address'),
                'employer_description' => $this->input->post('employer_description'),
                'country' => $this->input->post('country'),
                'employer_contacts' => 0,
                'employer_logo' => $image,
            );

            $this->db->insert($table_name, $data);
            // die('Employer added');
            return true;
        }

        // Update employers
        public function update_employer($table_name, $image, $column_name, $id)
        {
            $data = array(
                'employer_name' => $this->input->post('employer_name'),
                'employer_email' => $this->input->post('employer_email'),
                'employer_phone' => $this->input->post('employer_phone'),
                'employer_address' => $this->input->post('employer_address'),
                'employer_description' => $this->input->post('employer_description'),
                'country' => $this->input->post('country'),
                // 'employer_contacts' => 0,
                'employer_logo' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('Employer updated');
            return true;
        }

        // Delete employers
        public function delete_employer($table_name, $column_name, $id)
        {
            $this->db->where($column_name, $id);
            $this->db->delete($table_name);
            return true;
        }
    }