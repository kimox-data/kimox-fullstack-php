<?php

      class Jobs_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all jobs data from here
            public function get_jobs_data_nomally($table_name, $column_name = FALSE, $caller_id = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_id);
                return $query;

            }

            // Get all jobs data from here
            public function get_all_other_tables_nomally($table_name, $column_name = FALSE, $caller_id = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_id);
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

            // Get data by Row ID
            public function search_data_by_row_id($table_name, $column_name, $caller_value){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_row_data_by_id($table_name, $column_name, $caller_value);
                return $query;
            }

            // Add jobs data here
            public function add_jobs_data_nomally($table_name, $image = FALSE){
                $this->load->model('db/db_connector');
                    if($table_name === 'tbl_master_jobs'){
                        $data = array(
                            'job_title' => $this->input->post('job_title'),
                            'job_description' => $this->input->post('job_description'),
                            'our_country_id' => $this->input->post('our_country_id'),
                            'company_id' => $this->input->post('company_id'),
                            'job_category_id' => $this->input->post('job_category_id'),
                            'job_image' => $image,
                        );
                    }elseif($table_name === 'tbl_master_our_countries'){
                        $country = $this->input->post('country_id');
                        $get['count'] = $this->db_connector->get_row_data_by_id('tbl_master_countries', 'country_id', $country);
                        $get['our_count'] = $this->db_connector->get_row_data_by_id('tbl_master_our_countries', 'country_id', $country);

                        $country_name = $get['count']['country_name'];
                        $iso3 = $get['count']['iso3'];
                        $country_nicename = $get['count']['country_nicename'];

                        $main_country_name = "UGANDA";
                        $main_country_name_short = "UGA";
                        if(empty($get['our_count'])){
                            $data = array(
                                'our_country_name' => $country_name,
                                'country_name_short' => $iso3,
                                'main_country_name' => $main_country_name,
                                'main_country_name_short' => $main_country_name_short,
                                'country_id' => $country,
                            );
                        }else{
                            return "country already exist";
                        }

                    }else{
                        return false;
                    }
                    $query = $this->db_connector->addDataNomally($table_name, $data);
                    return $query;
            }

            // Add base data here
            public function add_base_country($table_name){
                $this->load->model('db/db_connector');
        
                    $country = $this->input->post('country_id');
                    $get['count'] = $this->db_connector->get_row_data_by_id('tbl_master_countries', 'country_id', $country);
                    $get['our_count'] = $this->db_connector->get_row_data_by_id('tbl_master_our_countries', 'our_country_id', $country);

                    $country_name = $get['count']['country_name'];
                    $iso3 = $get['count']['iso3'];

                        $data = array(
                            'base_country_name' => $country_name,
                            'base_country_short_name' => $iso3,
                        );
                        $base_data = array(
                            'main_country_name' => $country_name,
                            'main_country_name_short' => $iso3,
                        );

                        $query = $this->db_connector->addDataNomally($table_name, $data);
                        $this->db->update('tbl_master_our_countries', $base_data);
                        return $query;
            }

            // Update base data here
            public function update_base_country($table_name){
                $this->load->model('db/db_connector');
        
                    $country = $this->input->post('country_id');
                    $get['count'] = $this->db_connector->get_row_data_by_id('tbl_master_countries', 'country_id', $country);
                    $get['our_count'] = $this->db_connector->get_row_data_by_id('tbl_master_our_countries', 'our_country_id', $country);

                    $country_name = $get['count']['country_name'];
                    $iso3 = $get['count']['iso3'];

                        $data = array(
                            'base_country_name' => $country_name,
                            'base_country_short_name' => $iso3,
                        );
                        $base_data = array(
                            'main_country_name' => $country_name,
                            'main_country_name_short' => $iso3,
                            'country_id' => $country_name = $get['count']['country_id'],
                        );
                        $query = $this->db->update($table_name, $data);
                        $this->db->update('tbl_master_our_countries', $base_data);
                        return $query;
            }

            // Update jobs data here
            public function update_jobs_data_nomally($table_name, $image = FALSE){
                $this->load->model('db/db_connector');

                    $caller_id = $this->input->post('hidden_id');
                    
                    if($table_name === 'tbl_master_jobs'){
                        $column_name = 'job_id';
                        
                        $data = array(
                            'job_title' => $this->input->post('job_title'),
                            'job_description' => $this->input->post('job_description'),
                            'our_country_id' => $this->input->post('our_country_id'),
                            'company_id' => $this->input->post('company_id'),
                            'job_category_id' => $this->input->post('job_category_id'),
                            'job_image' => $image,
                        );
                        $job_id = array(
                            'job_id' => $caller_id,
                        );
                    }elseif($table_name === 'tbl_master_our_countries'){
                        $column_name = 'our_country_id';
                        $country = $this->input->post('country_id');
                        $get['count'] = $this->db_connector->get_row_data_by_id('tbl_master_countries', 'country_id', $country);
                        $get['base'] = $this->db_connector->get_base_country_only('tbl_master_base_country');
                        $country_name = $get['count']['country_name'];
                        $iso3 = $get['count']['iso3'];
                        $country_nicename = $get['count']['country_nicename'];

                        $main_country_name = $get['base']['base_country_name'];
                        $main_country_name_short = $get['base']['base_country_short_name'];
                        $data = array(
                            'our_country_name' => $country_name,
                            'country_name_short' => $iso3,
                            'main_country_name' => $main_country_name,
                            'main_country_name_short' => $main_country_name_short,
                        );
                        $jobs_data = array(
                            'our_country_id' => $caller_id,
                        );
                        $country_data = array(
                            'country_id' => $caller_id,
                        );
                        $this->db_connector->update_jobs_data_nomally('tbl_master_jobs', $column_name, $caller_id, $jobs_data);
                        $this->db_connector->update_jobs_data_nomally('tbl_master_pay', $column_name, $caller_id, $jobs_data);
                        $this->db_connector->update_jobs_data_nomally('tbl_master_payments', $column_name, $caller_id, $jobs_data);
                        $this->db_connector->update_jobs_data_nomally('tbl_master_recruites', $column_name, $caller_id, $jobs_data);
                        $this->db_connector->update_jobs_data_nomally('tbl_master_companies', 'country_id', $caller_id, $country_data);
                    }else{
                        return false;
                    }
                    $this->db_connector->update_jobs_data_nomally($table_name, $column_name, $caller_id, $data);
                    $this->db_connector->update_jobs_data_nomally('tbl_master_payments', $column_name, $caller_id, $data = array('our_country_id' => $this->input->post('our_country_id'),'company_id' => $this->input->post('company_id') ));
                    return true;
            }

            // Delete Jobs data from here
            public function dalete_jobs_data_nomally(){
                $this->load->model('db/db_connector');
                $caller_id = $this->input->post('hidden_id');
                $table_name = $this->input->post('hidden_table');
                $column_name = $this->input->post('hidden_column');
                if($table_name === 'tbl_master_jobs'){

                    $this->db_connector->deleteDataNomallyWithID('tbl_master_pay', $column_name, $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_payments', $column_name, $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_recruites', $column_name, $caller_id);

                    $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_id);
                    return true;
                }elseif($table_name === 'tbl_master_our_countries'){

                    $this->db_connector->deleteDataNomallyWithID('tbl_master_jobs', 'our_country_id', $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_pay', 'our_country_id', $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_payments', 'our_country_id', $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_recruites', 'our_country_id', $caller_id);
                    $this->db_connector->deleteDataNomallyWithID('tbl_master_companies', 'country_id', $caller_id);

                    $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_id);
                    return true;
                }else{
                    $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_id);
                    return true;
                }
            }
      }
