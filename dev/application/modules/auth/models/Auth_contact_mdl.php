<?php

    class Auth_contact_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get home data from here
        public function get_home_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get contact data from here
        public function get_contact_messages($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $data = array(
                    'status' => 1
                );
                $this->db->where($column_name, $value);
                $this->db->update($table_name, $data);


                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Delete message from here
        public function contact_message_delete($table_name, $column_name, $message_id)
        {
            $this->db->where($column_name,$message_id);
            $this->db->delete($table_name);
            return true;
        }

    }