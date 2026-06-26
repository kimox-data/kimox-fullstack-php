<?php

      class Auth extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('auth_mdl');
            }

            // Load Auth Data
            public function index(){
                $data['title'] = "Dashboard";
                $data['refresh'] = "auth";
                $data['count_jobs'] = $this->auth_mdl->count_normal_data('tbl_master_jobs');
                $data['count_employers'] = $this->auth_mdl->count_companies('tbl_master_companies', 'category_access', 2);
                $data['count_partners'] = $this->auth_mdl->count_companies('tbl_master_companies', 'category_access', 1);
                $data['count_places'] = $this->auth_mdl->count_normal_data('tbl_places');
                $data['count_our_countries'] = $this->auth_mdl->count_normal_data('tbl_master_our_countries');
                $data['count_requirements'] = $this->auth_mdl->count_normal_data('tbl_requirements');
                $data['count_benefits'] = $this->auth_mdl->count_normal_data('tbl_benefits');
                $data['count_offers'] = $this->auth_mdl->count_normal_data('tbl_offers');
                $data['count_services'] = $this->auth_mdl->count_normal_data('tbl_services');
                $data['count_team'] = $this->auth_mdl->count_normal_data('tbl_team');

                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth', $data);
                $this->load->view('auth_templates/footer', $data);
            }
      }