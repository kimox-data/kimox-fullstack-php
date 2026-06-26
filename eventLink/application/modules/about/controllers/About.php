<?php

    class About extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('about_mdl');
            // $this->load->model('database/events_db');
        }

        // Load about View
        public function index(){
            $data['title'] = "Welcome EventLink";
            $data['about_data'] = $this->about_mdl->get_about_data('tbl_about');

            $this->load->view('templates/header', $data);
            $this->load->view('about', $data);
            $this->load->view('templates/footer', $data);
        }
        
    }