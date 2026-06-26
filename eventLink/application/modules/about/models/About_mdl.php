<?php

    class About_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Get data from the database
        public function get_about_data($table_name)
        {
            $query = $this->events_db->get_about_data($table_name);
            return $query;
        }

    }