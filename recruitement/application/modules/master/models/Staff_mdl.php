<?php

      class Staff_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all staff data from here
            public function get_staff_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    if($table_name === 'tbl_master_staff'){

                        $this->db->join('tbl_master_countries', 'tbl_master_countries.country_id = tbl_master_staff.country_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;

                    }else{

                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;

                    }
                }
                $this->db->join('tbl_master_countries', 'tbl_master_countries.country_id = tbl_master_staff.country_id');
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                return $query;
            }
            // Get the latest row/rows data
            public function get_latest_rows($table_name, $id, $limit){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_latest_rows($table_name, $id, $limit);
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

            // Enroll Staff from here
            public function enroll_staff($table_name, $image){
                $this->load->model('db/db_connector');
                $query['stf_id'] = $this->db_connector->get_latest_rows($table_name, 'stf_id', 1);
                    if($query['stf_id'] > 0){
                        $staff_id = $query['stf_id']['stf_id'];
                    }else{
                        $staff_id = 00;
                    }

                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'gender' => $this->input->post('gender'),
                        'date_of_birth' => $this->input->post('date_of_birth'),
                        'phone' => $this->input->post('phone'),
                        'email' => $this->input->post('email'),
                        'nin' => $this->input->post('nin'),
                        'address' => $this->input->post('address'),
                        'description' => $this->input->post('description'),
                        'image' => $image,
                        'status' => 1,
                        'country_id' => $this->input->post('country_id'),
                        'staff_id' => 'SWI00ft0S'.$staff_id,
                    );
                    $this->db_connector->addDataNomally($table_name, $data);
                    $query = $this->db_connector->get_latest_rows($table_name, 'stf_id', 1);
                    return $query;
            }

            // Update recruite from here
            public function update_staff($table_name, $image){
                $this->load->model('db/db_connector');
                    $hidden_id = $this->input->post('hidden_id');
                    $only_id = $this->input->post('only_id');

                    if(!empty($only_id)){
                        $data = array(
                            'staff_id' => $this->input->post('staff_id'),
                        );
                    }else{
                        $data = array(
                            'first_name' => $this->input->post('first_name'),
                            'last_name' => $this->input->post('last_name'),
                            'gender' => $this->input->post('gender'),
                            'date_of_birth' => $this->input->post('date_of_birth'),
                            'phone' => $this->input->post('phone'),
                            'email' => $this->input->post('email'),
                            'nin' => $this->input->post('nin'),
                            'address' => $this->input->post('address'),
                            'description' => $this->input->post('description'),
                            'image' => $image,
                            'country_id' => $this->input->post('country_id'),
                            'staff_id' => $this->input->post('staff_id'),
                        );
                    }
                    $this->db_connector->update_data_nomally($table_name, 'stf_id', $hidden_id, $data);
                    return true;
            }

            // Delete Staff from here
            public function delete_staff($table_name, $column_name, $caller_value){
                $this->load->model('db/db_connector');
                $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_value);
                return true;
            }
      }