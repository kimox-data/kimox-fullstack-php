<?php

      class Process extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load Process
            public function index()
            {
                $data = $this->process();
                $this->load->view('templates/header', $data);
                $this->load->view('process', $data);
                $this->load->view('templates/footer', $data);
            }
      }