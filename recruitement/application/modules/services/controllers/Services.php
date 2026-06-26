<?php

      class Services extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            //Load services
            public function index(){
                $data = $this->services();
                $this->load->view('templates/header', $data);
                $this->load->view('services', $data);
                $this->load->view('templates/footer', $data);
            }

            //Load services
            public function view($id){
                $data = $this->service_view($id);
                $this->load->view('templates/header', $data);
                $this->load->view('view', $data);
                $this->load->view('templates/footer', $data);
            }
      }