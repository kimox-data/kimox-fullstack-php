<?php

      class Jobs_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }


            // Get jobs header data
            public function get_jobs_header_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // get jobs data
            public function get_jobs_data($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE)
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->join('tbl_job_categories', 'tbl_job_categories.category_id = tbl_master_jobs.job_category_id', 'left');
                        // $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                        // $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                        $query = $this->db->get();
                        return $query->result();
                  }else
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $this->db->join('tbl_job_categories', 'tbl_job_categories.category_id = tbl_master_jobs.job_category_id', 'left');
                        // $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                        // $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }

            // get job categories data
            public function get_categories_data($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE)
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                  }else
                  {
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }

            // Get Shuffled data from here
            public function suffled_data()
            {

                  $data = array(
                        ['path' => 'catch-0.png', 'name' => "ziGcsD"],
                        ['path' => 'catch-1.png', 'name' => "cAtche"],
                        ['path' => 'catch-2.png', 'name' => "mbgcrs"],
                        ['path' => 'catch-3.png', 'name' => "nvbsjs"],
                        ['path' => 'catch-4.png', 'name' => "hd6sh7"],
                        ['path' => 'catch-5.png', 'name' => "gvds53"],
                        ['path' => 'catch-6.png', 'name' => "xs74fv"],
                        ['path' => 'catch-7.png', 'name' => "y3ury3"],
                        );
                        shuffle($data);

                        $my_slice = array_slice($data, 0, 1);
                        foreach($my_slice as $sls){
                        return $sls;
                        }

            }

            // Add job comments
            public function add_job_comment($table_name, $name, $email, $comment, $section, $job_id)
            {
                  $data = array(
                        'name' => $name,
                        'email' => $email,
                        'comment' => $comment,
                        'section' => $section,
                        'item_id' => $job_id,
                        'status' => 0,
                  );
                  $this->db->insert($table_name, $data);
                  return true;
            }
      }