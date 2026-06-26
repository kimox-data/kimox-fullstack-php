<?php

    class Profile_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Get my tickets
        public function get_my_tickets($table_name, $column_name, $user_id)
        {
            $query = $this->events_db->get_my_tickets($table_name, $column_name, $user_id);
            return $query;
        }

        // Print Ticket
        public function print_ticket($ticket_id)
        {
            $query = $this->events_db->print_ticket($ticket_id);
            return $query;
        }

        // Download my Ticket
        public function download_ticket($ticket_id)
        {
            $query = $this->events_db->download_ticket($ticket_id);
            return $query;
        }

        // Update admin charges
        public function update_charges($table_name, $event_id)
        {
            $query = $this->events_db->update_charges($table_name, $event_id);
            return $query;
        }

        // Update my Tickets
        public function update_tickets($table_name, $column_name, $ticket_code, $ticket_id)
        {
            $query = $this->events_db->update_tickets($table_name, $column_name, $ticket_code, $ticket_id);
            return $query;            
        }

    }