<?php

      class Global_data extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get public data single row
            public function get_global_data_single_row($table_name, $table_name2 = FALSE)
            {
                $this->db->select('*');
                $this->db->from($table_name, $table_name2);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }
      }