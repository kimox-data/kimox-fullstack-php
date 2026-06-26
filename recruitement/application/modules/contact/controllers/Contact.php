<?php

      class Contact extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load contact
            public function index()
            {
                $data = $this->contact();
                $this->load->view('templates/header', $data);
                $this->load->view('contact', $data);
                $this->load->view('templates/footer', $data);
            }

            // Send contact message
            public function contact_message(){
                $data = $this->send_contact_message();
                redirect('contact');
            }
      }