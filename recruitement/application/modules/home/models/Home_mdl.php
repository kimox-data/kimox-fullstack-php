<?php

      class Home_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get home header data
            public function get_home_header_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get home data
            public function get_home_data_nomally($table_name, $column_name = FALSE, $caller = FALSE)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(4);
                  $query = $this->db->get();
                  return $query->result();
            }

            // Get blogs data
            public function get_blogs_data_nomally($table_name, $blog_id)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->order_by($blog_id, 'DESC');
                  $this->db->limit(4);
                  $query = $this->db->get();
                  return $query->result();
            }
      }