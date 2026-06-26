<?php

      class Errors extends Swift{
            // Costructor
            public function __construct(){
                parent:: __construct();
            }

            // Load Error 404
            public function error_404(){

                $data['error_title'] = "SWIFT | 404 ERROR";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/404', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

            // Load Error Unexpected file type
            public function error_406(){

                $data['error_title'] = "SWIFT | 406 ERROR";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/406', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

            // Load Error Service Unavailable
            public function error_503(){

                $data['error_title'] = "SWIFT | 503 ERROR";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/503', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

            // Load Error Service Unavailable
            public function error_307(){

                $data['error_title'] = "SWIFT | 307 ERROR";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/307', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

            // Load Forbiden
            public function error_403(){

                $data['error_title'] = "SWIFT | 403 ERROR";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/403', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

            // Load Time Limit
            public function time_limit(){

                $data['error_title'] = "SWIFT | TRIAL EXPIRED";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/time_limit', $data);
                $this->load->view('errors/includes/error_footer', $data);
            }

      }