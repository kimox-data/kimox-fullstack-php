<?php

      class Requirements_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all about_us data from here
            public function get_about_us_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Update header to db
            public function update_header($table_name, $image, $colum_name, $id)
            {
                $data = array(
                    'main_title' => $this->input->post('main_title'),
                    'requirements_title' => $this->input->post('requirements_title'),
                    'benefits_title' => $this->input->post('benefits_title'),
                    'offers_title' => $this->input->post('offers_title'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }


            // Add item
            public function add_item($table_name, $colum_name, $item)
            {

                $data = array(
                    $colum_name => $item
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update item
            public function update_item($table_name, $colum_name, $id, $caller, $item)
            {

                $data = array(
                    $colum_name => $item
                );
                // Send data to db modem
                $this->db->where($id, $caller);
                $this->db->update($table_name, $data);
                return true;
            }

            // delete item
            public function delete_item($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }
      }