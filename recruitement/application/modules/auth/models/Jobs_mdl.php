<?php

      class Jobs_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            
            // Get all jobs data from here
            public function get_jobs_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->join('tbl_job_categories', 'tbl_job_categories.category_id = tbl_master_jobs.job_category_id', 'left');
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $value);
                    $this->db->join('tbl_job_categories', 'tbl_job_categories.category_id = tbl_master_jobs.job_category_id', 'left');
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Get all categories
            public function get_job_categories($table_name, $colum_name = FALSE, $value = FALSE)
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

            // Update jobs header to db
            public function update_jobs_header($table_name, $image, $colum_name, $id)
            {

                $data = array(
                    'header_title' => $this->input->post('header_title'),
                    'jobs_top_title' => $this->input->post('jobs_top_title'),
                    'jobs_main_title' => $this->input->post('jobs_main_title'),
                    'header_bg' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Add jobs to db
            public function add_jobs($table_name, $image)
            {

                $data = array(
                    'job_title' => $this->input->post('job_title'),
                    'job_description' => $this->input->post('job_description'),
                    'category_id' => $this->input->post('category_id'),
                    'job_image' => $image,
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // update jobs to db
            public function update_jobs($table_name, $colum_name, $image, $id)
            {

                $data = array(
                    'job_title' => $this->input->post('job_title'),
                    'job_description' => $this->input->post('job_description'),
                    'category_id' => $this->input->post('category_id'),
                    'job_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // dalete blog
            public function delete_job($table_name, $colum_name, $id)
            {
                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


            // Add category to db
            public function add_category($table_name)
            {

                $data = array(
                    'category_name' => $this->input->post('category_name'),
                );
                // Send data to db modem
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update category to db
            public function update_category($table_name, $colum_name, $id)
            {

                $data = array(
                    'category_name' => $this->input->post('category_name'),
                );
                // Send data to db modem
                $this->db->where($colum_name, $id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete category
            public function delete_category($table_name, $colum_name, $id)
            {

                $this->db->where($colum_name, $id);
                $this->db->delete($table_name);
                return true;
            }


      }