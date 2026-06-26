<?php

      class Services_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                  parent::__construct();
                  $this->load->database();
            }

            // Get services header data
            public function get_services_header_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get services data
            public function get_services_data($table_name, $column_name = FALSE, $caller_value = FALSE)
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