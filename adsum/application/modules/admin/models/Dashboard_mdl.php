<?php

      class Dashboard_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Count Dashboard Content
            public function count_dashboard_content($table_name, $column_name = FALSE, $value = FALSE)
            {
                if($column_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->num_rows();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($column_name, $value);
                    $query = $this->db->get();
                    return $query->num_rows();
                }
            }

            // Get all content nomally from here
            public function get_dashboard_data($table_name, $column_name = FALSE, $value = FALSE)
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
      }