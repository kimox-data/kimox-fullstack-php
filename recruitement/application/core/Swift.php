<?php

      class Swift extends MX_Controller{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }


            // load system colors
            public function system_changes(){
                  $this->load->model('db/db_connector');
                  $data = $this->db_connector->get_system_changes('tbl_master_settings');
                  return $data;
            }

            // Load Job Categories from the DB_Connector itself
            public function get_job_categories(){
                  $this->load->model('db/db_connector');
                  $data = $this->db_connector->get_job_categories('tbl_job_categories');
                  return $data;
            }
            
      }