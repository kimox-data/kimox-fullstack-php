<?php

      class Attributes_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all attributes data from here
            public function get_attributes_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update attributes header to db
            public function update_attributes_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'header_title' => $this->input->post('header_title'),
                    'attribute_top_title' => $this->input->post('attribute_top_title'),
                    'attribute_main_title' => $this->input->post('attribute_main_title'),
                    'attribute_description' => $this->input->post('attribute_description'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Add attributes to db
            public function add_attribute($table_name, $image)
            {

                $data = array(
                    'attribute_title' => $this->input->post('attribute_title'),
                    'attribute_description' => $this->input->post('attribute_description'),
                    'attribute_bg_image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update attributes to db
            public function update_attribute($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'attribute_title' => $this->input->post('attribute_title'),
                    'attribute_description' => $this->input->post('attribute_description'),
                    'attribute_bg_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // dalete attribute
            public function delete_attribute($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


      }