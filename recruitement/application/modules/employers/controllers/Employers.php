<?php

      class Employers extends Rec{
            // Constructor 
            public function __construct(){
                parent:: __construct();
            }

            // Load employers
            public function index()
            {
                $data = $this->employers();
                $this->load->view('templates/header', $data);
                $this->load->view('employers', $data);
                $this->load->view('templates/footer', $data);
            }

            //Load employers
            public function view($id){
                $data = $this->employer_view($id);
                $this->load->view('templates/header', $data);
                $this->load->view('view', $data);
                $this->load->view('templates/footer', $data);
            }
      }