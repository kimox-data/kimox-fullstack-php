<?php

        class Transfers_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Getting Transfers data from here
            public function get_transfers_data($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                return $query;
            }

            // Getting Transfers data from here
            public function get_transfers_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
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

            // Update Logins from here
            public function transfer_recruite($table_name, $column_name, $rec_id){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');
    
                $hosts_table = "tbl_master_hosts";
                    $data = array(
                        'transfer_reason' => $this->input->post('transfer_reason'),
                        'passport_number' => $this->input->post('passport_number'),
                        'country_name' => $this->input->post('country_name'),
                        'company_name' => $this->input->post('company_name'),
                        'company_id' => $this->input->post('company_id'),
                        'transfer_status' => 1,
                        'rec_id' => $rec_id,
                    );
                    $host_data = array(
                        'host_name' => $this->input->post('host_name'),
                        'host_phone_number' => $this->input->post('host_phone_number'),
                        'host_phone_number_2' => $this->input->post('host_phone_number_2'),
                        'host_email' => $this->input->post('host_email'),
                        'host_physical_address' => $this->input->post('host_physical_address'),
                        'host_description' => $this->input->post('host_description'),
                        'company_id' => $this->input->post('company_id'),
                        'job_id' => $this->input->post('job_id'),
                        'rec_id' => $rec_id,
                    );

                    $recruite_data = array(
                        'status' => 1,
                    );
                    
                $this->db_connector->update_data_nomally('tbl_master_recruites', 'rec_id', $rec_id, $recruite_data);
                $this->db_connector->addDataNomally($table_name, $data);
                $this->db_connector->addDataNomally($hosts_table, $host_data);
                return true;
            }

            // Update Logins from here
            public function transfer_recruite_update($table_name, $column_name, $transfer_id){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');
    
                    $data = array(
                        'transfer_reason' => $this->input->post('transfer_reason'),
                    );
                
                $this->db_connector->update_data_nomally($table_name, $column_name, $transfer_id, $data);
                return true;
            }

            // Delete User Data from here
            public function delete_user_data($table_name, $column_name, $user_id){
                $this->load->model('db/db_connector');
                $this->load->model('db/users_db');
                $this->users_db->delete_user_data($table_name, $column_name, $user_id);
                return true;
            }

        }