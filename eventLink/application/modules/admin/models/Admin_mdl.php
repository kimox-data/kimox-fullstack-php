<?php

    class Admin_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
            $this->load->model('database/events_db');
        }

        // Count Dashboard data
        public function count_all_data($table_name)
        {
            $query = $this->events_db->count_all_data($table_name);
            return $query;
        }

        // Add category
        public function add_category($table_name)
        {
            $data = array(
                'category_name' => $this->input->post('category_name'),
            );
            $this->events_db->add_category($table_name, $data);
            return TRUE;
        }

        // Set Ticket Charges
        public function set_ticket_charges($table_name)
        {
            // $data = array();
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get();

            $data = array(
                'charges' => $this->input->post('charges'),
                'account_number' => $this->input->post('account_number'),
                'account_names' => $this->input->post('account_names'),
                'platform_name' => $this->input->post('platform_name'),
                'currency' => $this->input->post('currency'),
            );

            if($query->num_rows() > 0){
                $this->events_db->update_ticket_charges($table_name, $data);
                return TRUE;
            }else{
                $this->events_db->set_ticket_charges($table_name, $data);
                return TRUE;
            }

        }

        // Delete category
        public function delete_category($table_name, $column_name, $id)
        {
            $this->events_db->delete_category($table_name, $column_name, $id);
            return TRUE;
        }

        // Delete subscription
        public function delete_subscription($table_name, $column_name, $id)
        {
            $this->events_db->delete_subscription($table_name, $column_name, $id);
            return TRUE;
        }

        // Activate Event
        public function activate_event($table_name, $event_id, $id)
        {
            $this->events_db->activate_event($table_name, $event_id, $id);
            return TRUE;
        }

        // Change user roles
        public function change_role($table_name, $user_role, $user_id, $role, $id)
        {
            $this->events_db->change_role($table_name, $user_role, $user_id, $role, $id);
            return TRUE;
        }

        // Delete user
        public function delete_user($table_name, $user_id, $id)
        {
            $this->events_db->delete_user($table_name, $user_id, $id);
            return TRUE;
        }

        // Delete event
        public function delete_event($table_name, $event_id, $id)
        {
            // die('Deleted');
            $this->events_db->delete_event($table_name, $event_id, $id);
            return TRUE;
        }

        // Add entrence staff
        public function add_entrence_staff($table_name, $organizer_id)
        {
            $data = array(
                'staff_id' => $this->input->post('user_id'),
            );

            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('event_id', $this->input->post('event_id'));
            $this->db->where('organizer_id', $organizer_id);
            $query = $this->db->get();

            if($query->num_rows() < 1){
                return FALSE;
            }else{
                $this->events_db->add_entrence_staff($table_name, 'event_id', $this->input->post('event_id'),  $data);
                return TRUE;
            }

        }

        // Count Dashboard data for organizers
        public function count_organizer_data($table_name, $column_name, $value)
        {
            $query = $this->events_db->count_organizer_data($table_name, $column_name, $value);
            return $query;
        }

        // Get Total Tickets
        public function get_total_tickets($table_name, $column_name, $value)
        {
            $query = $this->events_db->get_total_tickets($table_name, $column_name, $value);
            return $query;
        }

        // All Events
        public function all_events($table_name)
        {
            $query = $this->events_db->all_events($table_name);
            return $query;
        }

        // Count Dashboard data for organizers / Sold tickets
        // public function count_soled_tickets($table_name, $column_name, $value)
        // {
        //     $query = $this->events_db->count_soled_tickets($table_name, $column_name, $value);
        //     return $query;
        // }

        // Get my tickets
        public function get_tickets($table_name)
        {
            $query = $this->events_db->get_tickets($table_name);
            return $query;
        }

        // Get User
        public function get_user($table_name, $column_name, $user_id) {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $user_id);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Grant Ticket
        public function grant_ticket_record($table_name, $column_name, $value)
        {
            $query = $this->events_db->grant_ticket_record($table_name, $column_name, $value);
            return $query;
        }
        // Cancel Ticket
        public function cancel_ticket_record($table_name, $column_name, $value)
        {
            $query = $this->events_db->cancel_ticket_record($table_name, $column_name, $value);
            return $query;
        }
        // Used Ticket
        public function used_ticket_record($table_name, $column_name, $value)
        {
            $query = $this->events_db->used_ticket_record($table_name, $column_name, $value);
            return $query;
        }
        // Delete Ticket
        public function delete_ticket_record($table_name, $column_name, $value)
        {
            $query = $this->events_db->delete_ticket_record($table_name, $column_name, $value);
            return $query;
        }

        // Download my Ticket
        public function download_ticket($ticket_id)
        {
            $query = $this->events_db->download_ticket($ticket_id);
            return $query;
        }

        // Update my Tickets
        public function update_tickets($table_name, $column_name, $ticket_id)
        {
            $query = $this->events_db->update_tickets($table_name, $column_name, $ticket_id);
            return $query;            
        }

    }