<?php

      class Recruites_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all recruites data nomally
            public function get_recruites_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($caller_value === FALSE){
                    if($table_name === 'tbl_master_recruites'){

                        $this->db->join('tbl_master_countries', 'tbl_master_countries.country_id = tbl_master_recruites.country_id');
                        $this->db->join('tbl_master_jobs', 'tbl_master_jobs.job_id = tbl_master_recruites.job_id', 'left');
                        $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id', 'left');
                        $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_recruites.our_country_id');
                        $this->db->join('tbl_master_education', 'tbl_master_education.education_id = tbl_master_recruites.education_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;

                    }elseif($table_name === "tbl_master_jobs"){
                            $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                            $query = $this->db_connector->get_swift_data_nomally($table_name);
                            return $query;
                    }else{
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }
                    

                }

                    $this->db->join('tbl_master_countries', 'tbl_master_countries.country_id = tbl_master_recruites.country_id');
                    $this->db->join('tbl_master_education', 'tbl_master_education.education_id = tbl_master_recruites.education_id');
                    $this->db->join('tbl_master_jobs', 'tbl_master_jobs.job_id = tbl_master_recruites.job_id', 'left');
                    $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id', 'left');
                    $this->db->join('tbl_master_payments', 'tbl_master_payments.job_id = tbl_master_jobs.job_id', 'left');
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_recruites.our_country_id');
                    // $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                    // $this->db->join('tbl_master_pay', 'tbl_master_pay.rec_id = tbl_master_recruites.rec_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Get payment History
            public function get_payment_history($table_name, $column_name, $rec_id)
            {
                $this->load->model('db/db_connector');
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $rec_id);
                $query = $this->db->get();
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

            // Get and sum recruits payments
            public function get_and_sum_recruites_payments($table_name, $amount, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->calculate_amount($table_name, $amount, $column_name, $caller_value);
                return $query; 
            }

            // Get all recruites data from other tables
            public function get_recruites_data_other($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Enroll recruite from here
            public function enroll_recruite($table_name, $image){
                $this->load->model('db/db_connector');
                $id = explode('-', $this->input->post('job_id'));
                $jb = $id[0];
                $co = $id[1];
                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'gender' => $this->input->post('gender'),
                        'date_of_birth' => $this->input->post('date_of_birth'),
                        'phone' => $this->input->post('phone'),
                        'email' => $this->input->post('email'),
                        'nin' => $this->input->post('nin'),
                        'passport_number' => $this->input->post('passport_number'),
                        'address' => $this->input->post('address'),
                        'description' => $this->input->post('description'),
                        'image' => $image,
                        'status' => 0,
                        'education_id' => $this->input->post('education_id'),
                        'country_id' => $this->input->post('country_id'),
                        'our_country_id' => $co,
                        'job_id' => $jb,
                    );
                    $this->db_connector->addDataNomally($table_name, $data);
                    return true;
            }

            // Update recruite from here
            public function update_recruite($table_name, $image){
                $this->load->model('db/db_connector');
                    $hidden_id = $this->input->post('hidden_id');
                    $id = explode('-', $this->input->post('job_id'));
                    $jb = $id[0];
                    $co = $id[1];
                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'gender' => $this->input->post('gender'),
                        'date_of_birth' => $this->input->post('date_of_birth'),
                        'phone' => $this->input->post('phone'),
                        'email' => $this->input->post('email'),
                        'nin' => $this->input->post('nin'),
                        'passport_number' => $this->input->post('passport_number'),
                        'address' => $this->input->post('address'),
                        'description' => $this->input->post('description'),
                        'image' => $image,
                        'status' => $this->input->post('status'),
                        'education_id' => $this->input->post('education_id'),
                        'country_id' => $this->input->post('country_id'),
                        'our_country_id' => $co,
                        'job_id' => $jb,
                    );
                    $this->db_connector->update_data_nomally($table_name, 'rec_id', $hidden_id, $data);
                    return true;
            }

            // Delete Recruite from here
            public function delete_recruite($table_name, $column_name, $caller_value){
                $this->load->model('db/db_connector');
                $this->db_connector->deleteDataNomallyWithID('tbl_master_transfers', 'rec_id', $caller_value);
                $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_value);
                return true;
            }

            // Get system settings
            public function get_system_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->limit(1);
                $query = $this->db->get()->row_array();
                return $query;
            }
      }