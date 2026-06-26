<?php

      class Templates extends Sch{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            public function index(){
                // $this->load->view('templates');
                $this->load->view('cert_temp/templates/header');
                $this->load->view('cert_temp/templates/footer');
            }
      }