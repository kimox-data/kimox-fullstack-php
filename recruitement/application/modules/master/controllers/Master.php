<?php

      class Master extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('recruites_mdl'); // Load the model
                $this->load->model('public_mdl'); // Load the model
            }

            // Load public view
            public function index(){
                
                $data['title'] = "Recruites List";
                $data['sub_title'] = "Swift Web Application / Recruites";
                $data['refresh'] = base_url('master/recruites');
                $data['page_title'] = "SWIFT | RECRUITES";
                $data['page_icon'] = "pe-7s-users";

                $data['jobs'] = $this->recruites_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_our_countries'); // Get Our Countries data
                $data['recruites'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_recruites');// Get recruites data
                $data['wide_recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites'); // Get recruites data for everywhere
                $data['countries'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_countries');// Get countries data
                $data['education'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_education');// Get education data
                $data['categories'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_companies');// Get companies data
                $data['quick_help'] = $this->public_mdl->get_data('tbl_master_settings');// Get quick help data

                $data['get_catch'] = $this->public_mdl->catches();

                $this->load->view('public/header', $data);
                $this->load->view('public/footer', $data);
            }
      }