<?php

    class Auth extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('auth_mdl');
        }

        // Load Dashboard
        public function index(){


            $data['title'] = "Dashboard";
            $data['count_visitors'] = $this->auth_mdl->count_visitors('visitor_logs');


            // $data['home_data'] = $this->home_mdl->get_home_data('tbl_home');
            // $data['page_contacts'] = $this->home_mdl->get_home_data('tbl_page_contacts');
            // $data['services'] = $this->home_mdl->get_mutiple_data('tbl_services');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('dashboard', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load Contact
        public function contact(){
            $data['title'] = "Contact";

            
            // $data['home_data'] = $this->home_mdl->get_home_data('tbl_home');
            // $data['page_contacts'] = $this->home_mdl->get_home_data('tbl_page_contacts');
            // $data['services'] = $this->home_mdl->get_mutiple_data('tbl_services');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('contact', $data);
            $this->load->view('dev_templates/footer', $data);
        }
    }