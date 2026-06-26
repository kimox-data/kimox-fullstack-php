<?php

      class Team_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all team data from here
            public function get_team_data($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update team header to db
            public function update_team_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'team_title' => $this->input->post('team_title'),
                    'team_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Add team to db
            public function add_team($table_name, $image)
            {

                $data = array(
                    'name' => $this->input->post('name'),
                    'rol' => $this->input->post('rol'),
                    'contact_number' => $this->input->post('contact_number'),
                    'contact_email' => $this->input->post('contact_email'),
                    'description' => $this->input->post('description'),
                    'sub_description' => $this->input->post('sub_description'),
                    'image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update team to db
            public function update_team($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'name' => $this->input->post('name'),
                    'rol' => $this->input->post('rol'),
                    'contact_number' => $this->input->post('contact_number'),
                    'contact_email' => $this->input->post('contact_email'),
                    'description' => $this->input->post('description'),
                    'sub_description' => $this->input->post('sub_description'),
                    'image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // dalete blog
            public function delete_team($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


      }