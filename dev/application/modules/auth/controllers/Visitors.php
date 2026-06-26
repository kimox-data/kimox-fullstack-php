<?php

    class Visitors extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('visitors_mdl');
        }


        // Load visitors
        public function index(){
            $data['title'] = "Site Visitors";

            $data['visitors'] = $this->visitors_mdl->get_visitors('visitor_logs');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('visitors', $data);
            $this->load->view('dev_templates/footer', $data);
        }



        // Delete visitors 
        public function visitors_delete($visitor_id){
            $data['deleted_id'] = $this->visitors_mdl->visitors_delete('visitor_logs', 'id', $visitor_id);
            redirect('auth/visitors');
        }

        // Empty visitors 
        public function visitors_empty(){
            $this->visitors_mdl->visitors_empty('visitor_logs');
            redirect('auth/visitors');
        }

    }