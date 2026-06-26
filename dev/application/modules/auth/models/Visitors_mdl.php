<?php

    class Visitors_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }


        // Get visitors data from here
        public function get_visitors($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $data = array(
                    'status' => 1
                );
                $this->db->where($column_name, $value);
                $this->db->update($table_name, $data);


                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Delete visitors
        public function visitors_delete($table_name, $column_name, $visitor_id)
        {
            $this->db->where($column_name,$visitor_id);
            $this->db->delete($table_name);
            return true;
        }

        // Empty visitors
        public function visitors_empty($table_name)
        {
            $this->db->empty_table($table_name);
            return true;
        }

    }