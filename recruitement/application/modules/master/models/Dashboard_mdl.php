<?php

      class Dashboard_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get Dashboard content nomally
            public function get_dashboard_nomal_data($table_name, $id = FALSE, $value = FALSE){
                $this->load->model('db/db_connector');
                if($id === FALSE){
                    if($table_name === "tbl_master_jobs"){
                        $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $id, $value);
                    return $query;
            }

            // Count Table rows
            public function count_table_rows($table_name, $status = FALSE, $status_value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->count_table_rows($table_name, $status, $status_value);
                return $query;
            }

            // Count Employers and Partners
            public function count_partners_and_employers($table_name, $column_name = FALSE, $value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->count_partners_and_employers($table_name, $column_name, $value);
                return $query;
            }

            // Get the latest row/rows data
            public function get_latest_rows($table_name, $id, $limit){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_latest_rows($table_name, $id, $limit);
                return $query;
            }

            // Get daily transfer data
            public function get_daily_transfers($table_name, $column_name, $caller_value){
                $this->load->model('db/db_connector');
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $caller_value);
                $query = $this->db->get();
                return $query->num_rows();
            }

            // Get the latest row/rows data
            public function calculate_amount($table_name, $sum_column, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    $query = $this->db_connector->calculate_amount($table_name, $sum_column);
                    return $query;
                }
                $query = $this->db_connector->calculate_amount($table_name, $sum_column, $column_name, $caller_value);
                return $query;
            }

            // Joining Jobs and Our Countries
            public function join_jobs_and_our_coutries($table_name){
                $this->load->model('db/db_connector');
                $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                $query = $this->db_connector->get_swift_data_nomally($table_name);
                return $query; 
            }

            // Add data nomally here
            public function addDataNomally($table_name){
                $this->load->model('db/db_connector');
                    $data = array(
                        'todo_list_item' => $this->input->post('todo_list_item'),
                        'access' => $this->session->userdata('user_access'),
                        'user_id' => $this->session->userdata('user_id'),
                    );

                $query = $this->db_connector->addDataNomally($table_name, $data);
                return $query;
            }

            // Delete data nomally by the id
            public function deleteDataNomally($table_name, $value, $todo_id){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->deleteDataNomallyWithID($table_name, $value, $todo_id);
                return $query;
            }

            public function drop_all_content($cert, $comp, $jobs, $our_countries, $pay, $payments, $rec, $stf, $todolist){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->delete_content_by_the_time($cert, $comp, $jobs, $our_countries, $pay, $payments, $rec, $stf, $todolist);
                return $query;
            }
      }