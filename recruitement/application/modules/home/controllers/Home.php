<?php

      class Home extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                // Load models
                // $this->global();
            }

            // load home
            public function index(){
                $data['title'] = "Home";
                $data = $this->home();
                $this->load->view('templates/header', $data);
                $this->load->view('home', $data);
                $this->load->view('templates/footer', $data);
            }
      }