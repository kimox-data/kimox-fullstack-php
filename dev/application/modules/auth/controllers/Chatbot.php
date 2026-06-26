<?php

    class Chatbot extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('chatbot_mdl');
        }


        // Load chatbot
        public function index(){
            $data['title'] = "Chatbot Data";

            $data['chatbot'] = $this->chatbot_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('chatbot/chatbot', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load chatbot
        public function chatbot_view($chat_id){
            $data['title'] = "chatbot Posts";

            $data['chatbot'] = $this->chatbot_mdl->get_chatbot_data('tbl_chatbot_data', 'chat_id', $chat_id);
            $data['main_chatbot'] = $this->chatbot_mdl->get_chatbot_data('tbl_chatbot_data');
            $data['chatbot_categories'] = $this->chatbot_mdl->get_nomal_data('tbl_categories');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('chatbot/chatbot_view', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Add chatbot 
        public function chatbot_add($add = FALSE){

            if($add === FALSE){
                $data['title'] = "Ahatbot Add";
                
                $data['main_chatbot'] = $this->chatbot_mdl->get_chatbot_data('tbl_chatbot_data');

                $this->load->view('dev_templates/header', $data);
                $this->load->view('chatbot/chatbot_add', $data);
                $this->load->view('dev_templates/footer', $data);

            }else{
                // Send data
                $this->chatbot_mdl->chatbot_add('tbl_chatbot_data');
                redirect(base_url().'auth/chatbot');
            }
        }


        // Update chatbot 
        public function chatbot_update($chat_id){
            // Send data for insertion
            $this->chatbot_mdl->chatbot_update('tbl_chatbot_data', 'chat_id', $chat_id);
            redirect(base_url().'auth/chatbot');
        }

        // Delete chatbot data 
        public function chatbot_delete($chat_id){
            $data['deleted_id'] = $this->chatbot_mdl->chatbot_delete('tbl_chatbot_data', 'chat_id', $chat_id);
            redirect('auth/chatbot');
        }

    }