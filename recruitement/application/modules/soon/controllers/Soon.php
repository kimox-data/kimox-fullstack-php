<?php

      class Soon extends Rec{
            public function __construct(){
                parent:: __construct();
                // Load models
                // $this->soon();
                // $this->globel();
            }

            // Comint soon view
            public function index(){
                // $data['under_construction_data'] = $this->soon_mdl->get_data('soon');
                $this->load->view('soon');
            }
      }