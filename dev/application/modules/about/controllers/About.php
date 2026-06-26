<?php

    class About extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('about_mdl');
        }

        // Load about index
        public function index(){

            $data['about_data'] = $this->about_mdl->get_about_data('tbl_about');
            $data['home_data'] = $this->about_mdl->get_about_data('tbl_home');
            $data['page_contacts'] = $this->about_mdl->get_about_data('tbl_page_contacts');

            $data['skills'] = $this->about_mdl->get_about_multiple_data('tbl_skills');
            $data['experience'] = $this->about_mdl->get_about_multiple_data('tbl_experience');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');
            $data['faqs'] = $this->about_mdl->get_faqs_data('tbl_faqs');

            $data['chatbot'] = $this->about_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('templates/header', $data);
            $this->load->view('about', $data);
            $this->load->view('templates/footer', $data);
        }

    }