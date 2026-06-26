<?php

    class Subscription_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Save subscribed emails
        public function subscribe($table_name, $email)
        {
            $query = $this->events_db->subscribe($table_name, $email);
            return $query;
        }

    }