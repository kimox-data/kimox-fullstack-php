<?php

    class Settings_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get settings data
        public function get_settings_data($table_name, $column_name = FALSE, $value = FALSE){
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
    }