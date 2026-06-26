<?php

      class Auth_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Count Normal data
            public function count_normal_data($table_name, $column_name = FALSE, $value = FALSE)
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

            // Count companies according to there roles
            public function count_companies($table_name, $column_name = FALSE, $value = FALSE)
            {
                  
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->where($column_name, $value);
                  $query = $this->db->get();
                  return $query->num_rows();

            }
      }