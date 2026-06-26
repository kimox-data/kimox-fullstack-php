<?php

      class About extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                // $this->about();
            }

            // load about
            public function index(){
                $data = $this->about();
                $this->load->view('templates/header', $data);
                $this->load->view('about', $data);
                $this->load->view('templates/footer', $data);
            }

            // load how we work
            public function how_we_work(){
                $data = $this->work();
                $this->load->view('templates/header', $data);
                $this->load->view('how_we_work', $data);
                $this->load->view('templates/footer', $data);
            }
      }