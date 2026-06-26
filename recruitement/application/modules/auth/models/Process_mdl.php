<?php

      class Process_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all process data from here
            public function get_process_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update process header to db
            public function update_process_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'header_title' => $this->input->post('header_title'),
                    'process_top_title' => $this->input->post('process_top_title'),
                    'process_main_title' => $this->input->post('process_main_title'),
                    'process_description' => $this->input->post('process_description'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Add process to db
            public function add_process($table_name, $image)
            {

                $data = array(
                    'process_title' => $this->input->post('process_title'),
                    'process_description' => $this->input->post('process_description'),
                    'process_bg_image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update process to db
            public function update_process($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'process_title' => $this->input->post('process_title'),
                    'process_description' => $this->input->post('process_description'),
                    'process_bg_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // dalete blog
            public function delete_process($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


      }