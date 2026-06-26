<?php

      class Home_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get home data multi rows
            public function get_home_data_multi_rows($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                  }else{
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }

            // Get home data single row
            public function get_home_data_single_row($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get home data limited rows
            public function get_home_data_number_of_rows($table_name, $id)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->order_by($id, 'DESC');
                  $this->db->limit(3);
                  $query = $this->db->get();
                  return $query->result();
            }
      }