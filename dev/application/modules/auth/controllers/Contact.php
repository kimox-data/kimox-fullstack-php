<?php

    class Contact extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('auth_contact_mdl');
        }


        // Load Contact MESSAGES
        public function index(){
            $data['title'] = "Contact Messages";

            $data['messages'] = $this->auth_contact_mdl->get_contact_messages('tbl_contact_messages');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('contact/contact', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load Contact Message view 
        public function contact_message_view($message_id){
            $data['title'] = "Contact Messages";

            $data['message_view'] = $this->auth_contact_mdl->get_contact_messages('tbl_contact_messages', 'message_id', $message_id);
            $data['messages'] = $this->auth_contact_mdl->get_contact_messages('tbl_contact_messages');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('contact/contact_message_view', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Delete Contact Message 
        public function contact_message_delete($message_id){
            $data['deleted_id'] = $this->auth_contact_mdl->contact_message_delete('tbl_contact_messages', 'message_id', $message_id);
            redirect('auth/contact');
        }

    }