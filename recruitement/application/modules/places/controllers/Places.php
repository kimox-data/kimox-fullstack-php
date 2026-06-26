<?php

      class Places extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            //Load places
            public function index(){
                $data = $this->places();
                $this->load->view('templates/header', $data);
                $this->load->view('places', $data);
                $this->load->view('templates/footer', $data);
            }

            //Load places
            public function view($id){
                $data = $this->service_view($id);
                $this->load->view('templates/header', $data);
                $this->load->view('view', $data);
                $this->load->view('templates/footer', $data);
            }
      }