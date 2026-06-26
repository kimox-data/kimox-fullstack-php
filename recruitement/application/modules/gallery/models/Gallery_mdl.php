<?php

      class Gallery_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get gallery data
            public function get_gallery_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $query = $this->db->get();
                  return $query->result();
            }

            // Get gallery header
            public function get_gallery_header($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }
      }