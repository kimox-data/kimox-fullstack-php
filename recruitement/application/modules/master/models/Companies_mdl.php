<?php

      class Companies_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all companies data from here
            public function get_companies_data_main_table($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_companies.country_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_companies.country_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Get all companies data from Other tables
            public function get_companies_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    if($table_name === 'tbl_master_companies'){
                        $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_companies.country_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }else{
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }

                }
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

            // Register company from here
            public function register_company($table_name, $company_logo){
                $this->load->model('db/db_connector');

                    $data = array(
                        'company_name' => $this->input->post('company_name'),
                        'company_address' => $this->input->post('company_address'),
                        'company_description' => $this->input->post('company_description'),
                        'company_phone' => $this->input->post('company_phone'),
                        'other_phone' => $this->input->post('other_phone'),
                        'company_email' => $this->input->post('company_email'),
                        'company_logo' => $company_logo,
                        'company_status' => $this->input->post('company_status'),
                        'date_of_agreement' => $this->input->post('date_of_agreement'),
                        'country_id' => $this->input->post('country_id'),
                        'category_access' => $this->input->post('category_access'),
                    );
                    $query = $this->db_connector->addDataNomally($table_name, $data);
                    return true;
            }

            // Update company data from here
            public function update_company_data($table_name, $company_logo){
                $this->load->model('db/db_connector');

                    $column_name = $this->input->post('column_name');
                    $caller_value = $this->input->post('hidden_id');
                    $data = array(
                        'company_name' => $this->input->post('company_name'),
                        'company_address' => $this->input->post('company_address'),
                        'company_description' => $this->input->post('company_description'),
                        'company_phone' => $this->input->post('company_phone'),
                        'other_phone' => $this->input->post('other_phone'),
                        'company_email' => $this->input->post('company_email'),
                        'company_logo' => $company_logo,
                        'company_status' => $this->input->post('company_status'),
                        'date_of_agreement' => $this->input->post('date_of_agreement'),
                        'country_id' => $this->input->post('country_id'),
                        'category_access' => $this->input->post('category_access'),
                    );
                    $query = $this->db_connector->update_jobs_data_nomally($table_name, $column_name, $caller_value, $data);
                    return true;
            }

            // Delete companies data from here
            public function delete_company_data($table_name){
                $this->load->model('db/db_connector');
                $column_name = $this->input->post('column_name');
                $caller_value = $this->input->post('hidden_id');
                $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_value);
                return true;
            }
      }