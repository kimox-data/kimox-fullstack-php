<?php

    class Services extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('services_mdl');
        }

        // Load services index
        public function index(){
            $data['title'] = "Services";

            $data['home_data'] = $this->services_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->services_mdl->get_single_data('tbl_page_contacts');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['services'] = $this->services_mdl->get_services_data('tbl_services');
            $data['chatbot'] = $this->services_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('templates/header', $data);
            $this->load->view('services', $data);
            $this->load->view('templates/footer', $data);
        }

        // Load service view
        public function view($service_id){
            $data['service'] = $this->services_mdl->get_services_data('tbl_services', 'service_id', $service_id);
            $data['title'] = $data['service']['service_title'];
            $data['services'] = $this->services_mdl->get_services_data('tbl_services');
            $data['quote'] = $this->services_mdl->get_quotes('tbl_quotes');
            $data['tools'] = $this->services_mdl->get_tools('tbl_tools');


            $data['home_data'] = $this->services_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->services_mdl->get_single_data('tbl_page_contacts');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['chatbot'] = $this->services_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('templates/header', $data);
            $this->load->view('view', $data);
            $this->load->view('templates/footer', $data);
        }
    }