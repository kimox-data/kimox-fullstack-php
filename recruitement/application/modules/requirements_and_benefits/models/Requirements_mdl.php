<?php

      class Requirements_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // get requirements data
            public function get_requirements_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $query = $this->db->get();
                  return $query->result();
            }

            // get requirements header
            public function get_requirements_header($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }
      }