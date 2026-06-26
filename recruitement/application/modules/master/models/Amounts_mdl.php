<?php

      class Amounts_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get all Amounts data from here
            public function get_all_amounts_data($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){

                    $this->db->join('tbl_master_jobs', 'tbl_master_jobs.job_id = tbl_master_payments.job_id');
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_payments.our_country_id');
                    $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_payments.company_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;

                }
                    $this->db->join('tbl_master_jobs', 'tbl_master_jobs.job_id = tbl_master_payments.job_id');
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_payments.our_country_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Get all Payments data from here
            public function get_all_payments_data($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');

                    $this->db->join('tbl_master_jobs', 'tbl_master_jobs.job_id = tbl_master_payments.job_id');
                    $this->db->join('tbl_master_pay', 'tbl_master_pay.job_id = tbl_master_payments.job_id');
                    $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_payments.our_country_id');
                    $this->db->join('tbl_master_recruites', 'tbl_master_recruites.rec_id = tbl_master_pay.rec_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Get all Amounts data from other tables
            public function get_amounts_data_other($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');
                if($column_name === FALSE){
                    if($table_name === "tbl_master_jobs"){
                        $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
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

            // Pay from here
            public function pay_from_here($table_name){
                $this->load->model('db/db_connector');
                $rec_id = $this->input->post('rec_id');
                $get_ids = explode('-', $this->input->post('job_id'));
                $jb_id = $get_ids[0];
                $count_id = $get_ids[1];
                $amount['total'] = $this->db_connector->get_data_for_pay_only('tbl_master_payments', 'job_id', $jb_id, 'our_country_id', $count_id, 1);
                $query = $this->db_connector->sum_data_by_row_id('tbl_master_pay', 'paid_amount', 'balance', 'rec_id', $rec_id);
                $get_rec_id['rec'] = $this->db_connector->get_swift_data_nomally('tbl_master_recruites', 'rec_id', $this->input->post('rec_id'));

                

                $paid_amount = $this->input->post('paid_amount');
                $paid = $query['paid_amount'];
                $bal = $query['balance'];
                $input = $amount['total']['input'];

                    if($paid_amount+$paid > $input){
                        return "the paid amount is greater than the expected amount";
                    }else{
                        if($get_rec_id['rec']['job_id'] != $jb_id || $get_rec_id['rec']['our_country_id'] != $count_id){
                            return "the paid amount is greater than the expected amount";
                        }else{
                            $data = array(
                                'paid_amount' => $this->input->post('paid_amount'),
                                'balance' => $input-$paid_amount-$paid,
                                'rec_id' => $this->input->post('rec_id'),
                                'job_id' => $jb_id,
                                'our_country_id' => $count_id,
                                'date_paid' => date('Y-m-d', strtotime(' + 2 hours')),
                            );
                            $this->db_connector->addDataNomally($table_name, $data);
                            return true;
                        }

                    }

            }

            // Add amounts data from here
            public function add_amounts_data($table_name){
                $this->load->model('db/db_connector');
                    $id = explode('-',$this->input->post('job_id'));

                    $job_id = $id[0];
                    $count_id = $id[1];
                    $comp_id = $id[2];

                    $get_job_ids['idz'] = $this->db_connector->get_data_for_pay_only('tbl_master_payments', 'job_id', $job_id, 'our_country_id', $count_id, 1);
                    if($get_job_ids['idz']['job_id'] == $job_id && $get_job_ids['idz']['our_country_id'] == $count_id){
                        return "Payment method is already there";
                    }
                    $data = array(
                        'input' => $this->input->post('input_amount'),
                        'salary_range' => $this->input->post('salary_range'),
                        'job_id' => $job_id,
                        'our_country_id' => $count_id,
                        'company_id' => $comp_id,
                    );
                    $this->db_connector->addDataNomally($table_name, $data);
                    return true;
            }

            // Update amounts data from here
            public function update_amounts_data($table_name, $caller_value){
                $this->load->model('db/db_connector');
                    $column_name = $this->input->post('column_name');
                    $id = explode('-',$this->input->post('job_id'));
                    $job_id = $id[0];
                    $count_id = $id[1];
                    $comp_id = $id[2];
                    $data = array(
                        'input' => $this->input->post('input_amount'),
                        'salary_range' => $this->input->post('salary_range'),
                        'job_id' => $job_id,
                        'our_country_id' => $count_id,
                        'company_id' => $comp_id,
                    );
                    $this->db_connector->update_jobs_data_nomally($table_name, $column_name, $caller_value, $data);
                    return true;
            }

            // Delete amounts data from here
            public function delete_amount_data($table_name){
                $this->load->model('db/db_connector');
                $column_name = $this->input->post('column_name');
                $caller_value = $this->input->post('caller_value');
                $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $caller_value);
                return true;
            }
      }