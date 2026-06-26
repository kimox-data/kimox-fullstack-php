<?php

      class Attributes extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load attributes
            public function index()
            {
                $data = $this->attributes();
                $this->load->view('templates/header', $data);
                $this->load->view('attributes', $data);
                $this->load->view('templates/footer', $data);
            }
      }