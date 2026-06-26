<?php

    class Events_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Get public subscribers
        public function get_public_subscribers($table_name)
        {
            $query = $this->events_db->get_public_subscribers($table_name);
            return $query;
        }

        // Get data from the database
        public function get_recent_events($table_name, $column_name, $limit)
        {
            $query = $this->events_db->get_recent_limit_rows($table_name, $column_name, $limit);
            return $query;
        }

        // Get all events
        public function get_all_events($table_name, $column_name = FALSE, $value = FALSE)
        {
            $query = $this->events_db->get_all_events($table_name, $column_name, $value);
            return $query;
        }

        // Get old events
        public function get_old_events($table_name, $column_name = FALSE, $value = FALSE)
        {
            $query = $this->events_db->get_old_events($table_name, $column_name, $value);
            return $query;
        }

        // Search Event
        public function search_event($table_name, $column_name = FALSE, $value = FALSE)
        {
            $query = $this->events_db->search_event($table_name, $column_name, $value);
            return $query;
        }

        // Get event categories
        public function get_event_categories($table_name)
        {
            $query = $this->events_db->get_event_categories($table_name);
            return $query;
        }

        // Upload event data
        public function upload_event_data($table_name, $poster)
        {
            $data = [
                'event_title'                => $this->input->post('event_title'),
                'organizer_id'               => $this->session->userdata('user_id'),
                'event_description'          => $this->input->post('event_description'),
                'category_id'                => $this->input->post('category_id'),
                'event_location'             => $this->input->post('event_location'),
                'event_start_date'           => $this->input->post('event_start_date'),
                'event_end_date'             => $this->input->post('event_end_date'),
                'event_start_time'           => $this->input->post('event_start_time'),
                'event_end_time'             => $this->input->post('event_end_time'),
        
                'standard_tickets_quantity'  => $this->input->post('standard_tickets_quantity'),
                'vip_tickets_quantity'       => $this->input->post('vip_tickets_quantity'),
                'vvip_tickets_quantity'      => $this->input->post('vvip_tickets_quantity'),
        
                'standard_ticket_price'      => $this->input->post('standard_ticket_price'),
                'vip_ticket_price'           => $this->input->post('vip_ticket_price'),
                'vvip_ticket_price'          => $this->input->post('vvip_ticket_price'),
        
                'account_number'             => $this->input->post('account_number'),
                'account_names'              => $this->input->post('account_names'),
                'event_image'                => $poster, // Only if saved name passed
                'event_status'               => $this->input->post('event_status'),
                'event_color'                => $this->input->post('event_color')
            ];

            $query = $this->events_db->upload_event_data($table_name, $data);
            return $query;
        }

        // Update event data
        public function update_event_data($table_name, $event_id, $value, $poster)
        {
            $data = [
                'event_title'                => $this->input->post('event_title'),
                'organizer_id'               => $this->session->userdata('user_id'),
                'event_description'          => $this->input->post('event_description'),
                'category_id'                => $this->input->post('category_id'),
                'event_location'             => $this->input->post('event_location'),
                'event_start_date'           => $this->input->post('event_start_date'),
                'event_end_date'             => $this->input->post('event_end_date'),
                'event_start_time'           => $this->input->post('event_start_time'),
                'event_end_time'             => $this->input->post('event_end_time'),
        
                'standard_tickets_quantity'  => $this->input->post('standard_tickets_quantity'),
                'vip_tickets_quantity'       => $this->input->post('vip_tickets_quantity'),
                'vvip_tickets_quantity'      => $this->input->post('vvip_tickets_quantity'),
        
                'standard_ticket_price'      => $this->input->post('standard_ticket_price'),
                'vip_ticket_price'           => $this->input->post('vip_ticket_price'),
                'vvip_ticket_price'          => $this->input->post('vvip_ticket_price'),
        
                'account_number'             => $this->input->post('account_number'),
                'account_names'              => $this->input->post('account_names'),
                'event_image'                => $poster, // Only if saved name passed
                'event_status'               => $this->input->post('event_status'),
                'event_color'                => $this->input->post('event_color')
            ];
            $query = $this->events_db->update_event_data($table_name, $event_id, $value, $data);
            return $query;
        }


    }