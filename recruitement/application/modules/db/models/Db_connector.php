<?php

      class Db_connector extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }
            

            // Get job categories
            public function get_job_categories($table_name){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $query = $this->db->get()->result();
                  return $query;
            }

            // Count table rows
            public function count_table_rows($table_name, $status = FALSE, $status_value = FALSE){
                  if($status === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->num_rows();  
                  }
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($status, $status_value);
                        $query = $this->db->get();
                        return $query->num_rows();
            }

            // Count table rows
            public function count_partners_and_employers($table_name, $column_name = FALSE, $value = FALSE){
                  if($value === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->num_rows();  
                  }else{
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $value);
                        $query = $this->db->get();
                        return $query->num_rows();
                  }

            }

            // Get Swift data from here
            public function get_swift_data_nomally($table_name, $column_name = FALSE, $caller_value = FALSE){
                  if($caller_value === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query;
                  }
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
            }

            // Get system changes
            public function get_system_changes($table_name){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->limit(1);
                        $query = $this->db->get();
                        return $query->row_array();
            }

            // Get latest row/rows data
            public function get_latest_rows($table_name, $id, $limit){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->order_by($id, 'DESC');
                  $this->db->limit($limit);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get Row data by its ID
            public function get_row_data_by_id($table_name, $column_name, $caller_value){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->where($column_name, $caller_value);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get Base country itself
            public function get_base_country_only($table_name){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get()->row_array();
                  return $query;
                  // die($query['base_country_name'].' '.$query['base_country_short_name'].' '.$query['base_country_short_name']);
            }

            // Get CV Data nomally only one row
            public function get_cv_data_only($table_name, $limit){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit($limit);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Search Row data by its ID
            public function search_data_by_row_id($table_name, $column_name, $caller_value){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->where($column_name, $caller_value);
                  $query = $this->db->get();
                  return $query;
            }

            // Calculate Total amount
            public function calculate_amount($table_name, $sum_column, $column_name = FALSE, $caller_value = FALSE){
                  if($column_name === FALSE){

                        $this->db->select_sum($sum_column);
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
                        $this->db->select_sum($sum_column);
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
            }

            // Search Row data by its ID
            public function sum_data_by_row_id($table_name, $paid_amount, $balance, $column_name, $caller_value){
                  $this->db->select_sum($paid_amount);
                  $this->db->select_sum($balance);
                  $this->db->from($table_name);
                  $this->db->where($column_name, $caller_value);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Gett data for pay only
            public function get_data_for_pay_only($table_name, $column1, $id1, $column2, $id2, $limit){
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->where($column1, $id1);
                  $this->db->where($column2, $id2);
                  $this->db->limit($limit);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Add data nomally from here
            public function addDataNomally($table_name, $data){
                  $inserted = $this->db->insert($table_name, $data);
                  return $inserted;
            }

            // Add Certificate Content from here (Multiple Tables)
            public function addCertificateDataOnly($info,$info_data, $skills,$skills_data, $exp,$exp_data, $edu,$edu_data, $lang,$lang_data, $ref,$ref_data, $respons,$respons_data, $proj,$proj_data){
                  $this->db->insert($info, $info_data);
                  $this->db->insert($skills,$skills_data);
                  $this->db->insert($exp,$exp_data);
                  $this->db->insert($edu,$edu_data);
                  $this->db->insert($lang,$lang_data);
                  $this->db->insert($ref,$ref_data);
                  $this->db->insert($respons,$respons_data);
                  $this->db->insert($proj,$proj_data);
                  return true;
            }

            // Delete Generated Certificate Only
            public function delete_generated_cv_only($info, $skills, $exp, $edu, $lang, $ref, $respons, $proj){
                  $this->db->empty_table($info);
                  $this->db->empty_table($skills);
                  $this->db->empty_table($exp);
                  $this->db->empty_table($edu);
                  $this->db->empty_table($lang);
                  $this->db->empty_table($ref);
                  $this->db->empty_table($respons);
                  $this->db->empty_table($proj);
                  return true;
            }

            // Delete Content by the time
            public function delete_content_by_the_time($cert, $comp, $jobs, $our_countries, $pay, $payments, $rec, $stf, $todolist){
                        $this->db->empty_table($cert);
                        $this->db->empty_table($comp);
                        $this->db->empty_table($jobs);
                        $this->db->empty_table($our_countries);
                        $this->db->empty_table($pay);
                        $this->db->empty_table($payments);
                        $this->db->empty_table($rec);
                        $this->db->empty_table($stf);
                        $this->db->empty_table($todolist);
                        return true;

            }

            // Update data nomally
            public function update_jobs_data_nomally($table_name, $column_name, $caller_value, $data){
                  $this->db->where($column_name, $caller_value);
                  $this->db->update($table_name, $data);
                  return true;
            }

            // Update data
            public function update_data_nomally($table_name, $column_name, $caller_value, $data){
                  $this->db->where($column_name, $caller_value);
                  $this->db->update($table_name, $data);
                  return true;
            }

            // Delete data nomally with ID
            public function deleteDataNomallyWithID($table_name, $column_name, $caller_value){
                  $this->db->where($column_name, $caller_value);
                  $deleted = $this->db->delete($table_name);
                  return $deleted;
            }
            
      }