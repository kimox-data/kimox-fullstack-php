<?php

      class Team extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load team data
            public function index(){
                $data = $this->team();
                $this->load->view('templates/header', $data);
                $this->load->view('team', $data);
                $this->load->view('templates/footer', $data);
            }

            // Load details
            public function details($team_id){
                $data = $this->team_details($team_id);
                $this->load->view('templates/header', $data);
                $this->load->view('details', $data);
                $this->load->view('templates/footer', $data);
            }
      }