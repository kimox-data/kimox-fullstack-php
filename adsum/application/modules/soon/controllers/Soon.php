<?php

      class Soon extends Adsum{
            public function __construct(){
                parent:: __construct();
                // $this->load->model('soon_mdl');
            }

            // Comint soon view
            public function index(){
                // $data['under_construction_data'] = $this->soon_mdl->get_data('soon');
                $this->load->view('soon');
            }
      }