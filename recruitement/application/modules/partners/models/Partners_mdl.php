<?php

      class Partners_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get partner header data
            public function get_partners_header_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get partners data
            public function get_partners_data($table_name, $column_name = FALSE, $caller_value = FALSE, $id = FALSE, $id_value = FALSE)
            {
                  if($id === FALSE)
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get()->result();
                        return $query;
                  }else
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $this->db->where($id, $id_value);
                        $query = $this->db->get()->row_array();
                        return $query;
                  }
            }

            // Get system data
            public function get_system_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get()->row_array();
                  return $query;
            }

            // Add partner
            public function add_partner($table_name, $data)
            {
                  $this->db->insert($table_name, $data);
                  $current_id = $this->db->insert_id();
                  return $current_id;
            }
      }