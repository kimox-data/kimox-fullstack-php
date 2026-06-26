<?php

    class Contact_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get contacts single data from here
        public function get_single_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get contact data from here
        public function get_contact_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        public function send_message($table_name) {
            // Capture user input
            $data = array(
                'name'    => $this->input->post('name'),
                'phone'    => $this->input->post('phone'),
                'email'   => $this->input->post('email'),
                'message' => $this->input->post('message'),
                'status' => 1,
            );
    
            // Insert the message into the database
            $this->db->insert($table_name, $data);
            $message_id = $this->db->insert_id(); // Get inserted message ID
            return $message_id;
        }

        public function get_quote($table_name) {
            // Capture user input
            $data = array(
                'name'    => $this->input->post('name'),
                'phone'    => $this->input->post('phone'),
                'email'   => $this->input->post('email'),
                'subject'   => $this->input->post('subject'),
                'message' => $this->input->post('message'),
            );
    
            // Insert the message into the database
            $this->db->insert($table_name, $data);
            $message_id = $this->db->insert_id(); // Get inserted message ID
            return $message_id;
        }

        // Get ChatBot Data from here
        public function get_chatbot_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

}