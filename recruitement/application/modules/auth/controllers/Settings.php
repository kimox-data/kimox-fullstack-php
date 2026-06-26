<?php

    class Settings extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('settings_mdl');
        }

        // Settings view
        public function index(){
            $data['title'] = "Settings";
            $data['data'] = $this->settings_mdl->get_settings_data('tbl_settings');

            $this->load->view('templates/header', $data);
            $this->load->view('settings', $data);
            $this->load->view('templates/footer', $data);
        }
    }