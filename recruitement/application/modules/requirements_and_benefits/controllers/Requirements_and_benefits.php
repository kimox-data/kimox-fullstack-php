<?php

      class Requirements_and_benefits extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load requirements
            public function index()
            {
                $data = $this->requirements();
                $this->load->view('templates/header', $data);
                $this->load->view('requirements_and_benefits', $data);
                $this->load->view('templates/footer', $data);
            }
      }