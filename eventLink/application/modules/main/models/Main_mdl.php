<?php

    class Main_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Get data from the database
        public function get_recent_events($table_name, $column_name, $limit)
        {
            $query = $this->events_db->get_recent_limit_rows($table_name, $column_name, $limit);
            return $query;
        }

    }