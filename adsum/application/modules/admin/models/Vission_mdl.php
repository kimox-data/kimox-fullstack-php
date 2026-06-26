<?php

      class Vission_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all vission data from here
            public function get_vission_data($table_name, $column_name = FALSE, $value = FALSE)
            {
                if($column_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($column_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Add vission to db
            public function add_vission($table_name, $image)
            {
                $data = array(
                    'vission_title' => $this->input->post('vission_title'),
                    'vission_description' => $this->input->post('vission_description'),
                    'vission_image' => $image,
                );
                // Send data to db
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update vission header to db
            public function update_vission($table_name, $image, $colum_name, $vission_id)
            {
                $data = array(
                    'vission_title' => $this->input->post('vission_title'),
                    'vission_description' => $this->input->post('vission_description'),
                    'vission_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $vission_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete row from vission
            public function delete_vission($table_name, $colum_name, $vission_id)
            {
                $this->db->where($colum_name, $vission_id);
                $this->db->delete($table_name);
                return true;
            }
      }