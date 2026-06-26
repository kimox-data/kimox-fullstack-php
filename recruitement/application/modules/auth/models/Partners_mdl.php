<?php

    class Partners_mdl extends CI_Model{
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

        // Get all partners data
        public function get_all_partners_data($table_name, $column_name = FALSE, $value =FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get()->result();
            return $query;
        }

        // Update partners header
        public function update_partners_header($table_name, $image, $column_name, $id)
        {
            $data = array(
                'top_title' => $this->input->post('top_title'),
                'partners_top_title' => $this->input->post('partners_top_title'),
                'partners_main_title' => $this->input->post('partners_main_title'),
                'partners_description' => $this->input->post('partners_description'),
                'partners_bg' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('Header updated');
            return true;
        }

        // Add partners
        public function add_partner($table_name, $image)
        {
            $data = array(
                'partner_name' => $this->input->post('partner_name'),
                'tel_number' => $this->input->post('tel_number'),
                'email' => $this->input->post('email'),
                'partner_description' => $this->input->post('partner_description'),
                // 'partner_contacts' => 0,
                'partner_logo' => $image,
            );
            $this->db->insert($table_name, $data);
            // die('partner added');
            return true;
        }

        // Update partners
        public function update_partner($table_name, $image, $column_name, $id)
        {
            $data = array(
                'partner_name' => $this->input->post('partner_name'),
                'tel_number' => $this->input->post('tel_number'),
                'email' => $this->input->post('email'),
                'partner_description' => $this->input->post('partner_description'),
                // 'partner_contacts' => 0,
                'partner_logo' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('partner updated');
            return true;
        }

        // Delete partners
        public function delete_partner($table_name, $column_name, $id)
        {
            $this->db->where($column_name, $id);
            $this->db->delete($table_name);
            return true;
        }
    }