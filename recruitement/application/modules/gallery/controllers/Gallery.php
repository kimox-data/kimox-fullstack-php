<?php

      class Gallery extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load gallery
            public function index()
            {
                $data = $this->gallery();
                $this->load->view('templates/header', $data);
                $this->load->view('gallery', $data);
                $this->load->view('templates/footer', $data);
            }
      }