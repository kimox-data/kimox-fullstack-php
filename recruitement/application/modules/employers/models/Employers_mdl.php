<?php

      class Employers_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }


            // Get employers header data
            public function get_employers_header_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get employers data
            public function get_employers_data($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE)
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                  }else
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }
      }