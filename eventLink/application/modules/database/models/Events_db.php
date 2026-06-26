<?php

    class Events_db extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Count Dashboard data
        public function count_all_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Add category
        public function add_category($table_name, $data)
        {
            $this->db->insert($table_name, $data);
            return TRUE;
        }

        // Set Ticket Charges
        public function set_ticket_charges($table_name, $data)
        {
            $this->db->insert($table_name, $data);
            return TRUE;
        }

        // Update Ticket Charges
        public function update_ticket_charges($table_name, $data)
        {
            $this->db->update($table_name, $data);
            return TRUE;
        }

        // Delete category
        public function delete_category($table_name, $column_name, $id)
        {
            $this->db->where($column_name, $id);
            $this->db->delete($table_name);
            return TRUE;
        }

        // Delete subscription
        public function delete_subscription($table_name, $column_name, $id)
        {
            $this->db->where($column_name, $id);
            $this->db->delete($table_name);
            return TRUE;
        }

        // Activate Event
        public function activate_event($table_name, $event_id, $id)
        {
            $event_data = array(
                'event_status' => 'Active',
            );
            $this->db->where($event_id, $id);
            $this->db->update($table_name, $event_data);
            return TRUE;
        }

        // Change User Role
        public function change_role($table_name, $user_role, $user_id, $role, $id)
        {
            $user_data = array(
                $user_role => $role,
            );
            $this->db->where($user_id, $id);
            $this->db->update($table_name, $user_data);
            return TRUE;
        }

        // Delete User from the system
        public function delete_user($table_name, $user_id, $id)
        {
            $this->db->where($user_id, $id);
            $this->db->delete($table_name);
            
            // Delete Events belongs to this user
            $this->db->where('organizer_id', $id);
            $this->db->delete('tbl_events');

            // Delete Tickets belongs to this user
            $this->db->where('organizer_id', $id);
            $this->db->delete('tbl_tickets');
            return TRUE;
        }

        // Delete Event from the system
        public function delete_event($table_name, $event_id, $id)
        {
            $this->db->where($event_id, $id);
            $this->db->delete($table_name);
            
            $this->db->where('event_id', $id);
            $this->db->delete('tbl_tickets');
            return TRUE;
        }

        // Add entrence staff
        public function add_entrence_staff($table_name, $column_name, $event_id, $data)
        {
            $this->db->where($column_name, $event_id);
            $this->db->update($table_name, $data);
            return TRUE;
        }

        // Count Dashboard data for organizers
        public function count_organizer_data($table_name, $column_name, $value)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Get total tickets
        public function get_total_tickets($table_name, $column_name, $value)
        {
            $this->db->select('
                SUM(standard_tickets_quantity) AS total_standard_tickets, 
                SUM(vip_tickets_quantity) AS total_vip_tickets, 
                SUM(vvip_tickets_quantity) AS total_vvip_tickets,
                SUM(standard_ticket_price) AS total_standard_price,
                SUM(vip_ticket_price) AS total_vip_price,
                SUM(vvip_ticket_price) AS total_vvip_price
            ');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get();
            return $query->row();
        }

        // All Events
        public function all_events($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Count Dashboard data for organizers // Soled tickets
        // public function count_soled_tickets($table_name, $column_name, $value)
        // {
        //     $this->db->select('*');
        //     $this->db->from($table_name);
        //     $this->db->where($column_name, $value);
        //     $this->db->where('status', 'Booked');
        //     $query = $this->db->get()->num_rows();
        //     return $query;
        // }





        // Subscription emails
        public function subscribe($table_name, $email)
        {
            $data = array(
                'email' => $email,
                'sub_status' => 'Active',
            );
            $this->db->insert($table_name, $data);
            return $query;
        }

        // Get public subscribers
        public function get_public_subscribers($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Get all events
        public function get_all_events($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name == FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_events.organizer_id');
                $this->db->where('event_end_date >=', date('Y-m-d'));
                $this->db->order_by('event_id', 'DESC');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_events.organizer_id');
                $this->db->order_by('event_id', 'DESC');
                $query = $this->db->get()->result();
                return $query;
            }

        }

        // Get old events
        public function get_old_events($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name == FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_events.organizer_id');
                $this->db->where('event_end_date <', date('Y-m-d'));
                $this->db->order_by('event_id', 'DESC');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_events.organizer_id');
                $this->db->order_by('event_id', 'DESC');
                $query = $this->db->get()->result();
                return $query;
            }

        }

        // Search Event here
        public function search_event($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $this->db->where('event_end_date >=', date('Y-m-d'));
            // $this->db->order_by('event_id', 'DESC');
            $query = $this->db->get()->result();
            return $query;
        }

        // Get Recent Events limit rows
        public function get_recent_limit_rows($table_name, $column_name, $limit)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by($column_name, 'DESC');
            $this->db->where('event_end_date >=', date('Y-m-d'));
            $this->db->limit($limit);
            $query = $this->db->get()->result();
            return $query;
        }

        // Get About data
        public function get_about_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get Event Categories
        public function get_event_categories($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Insert Data
        public function insert_data($table_name, $ticket_data)
        {
            $this->db->insert($table_name, $ticket_data);
            return TRUE;
        }

        // Get my tickets
        public function get_my_tickets($table_name, $column_name, $user_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = ' . $table_name . '.user_id');
            $this->db->join('tbl_events', 'tbl_events.event_id = ' . $table_name . '.event_id');
            $this->db->where($table_name . '.' . $column_name, $user_id);
            $this->db->order_by('ticket_id', 'DESC');
            $query = $this->db->get();
            return $query->result();
        }

        // Grant ticket
        public function grant_ticket_record($table_name, $column_name, $value)
        {
            $data = array(
                'status' => 'Booked',
            );

            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return TRUE;
        }

        // Cancel ticket
        public function cancel_ticket_record($table_name, $column_name, $value)
        {
            $data = array(
                'status' => 'Cancelled',
            );

            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return TRUE;
        }

        // Used ticket
        public function used_ticket_record($table_name, $column_name, $value)
        {
            $data = array(
                'status' => 'Used',
            );

            $this->db->where($column_name, $value);
            $this->db->update($table_name, $data);
            return TRUE;
        }

        // Delete ticket
        public function delete_ticket_record($table_name, $column_name, $value)
        {
            $this->db->where($column_name, $value);
            $this->db->delete($table_name);
            return TRUE;
        }

        // Print ticket
        public function download_ticket($ticket_id)
        {
            $this->db->select('*');
            $this->db->from('tbl_tickets');
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_tickets.user_id');
            $this->db->join('tbl_events', 'tbl_events.event_id = tbl_tickets.event_id');
            $this->db->where('tbl_tickets.ticket_id', $ticket_id);
            return $query = $this->db->get()->row_array();
        }

        // Update admin charges
        public function get_ticket_charges($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $result = $this->db->get()->row_array();
            return $result;
        }

        // Update admin charges
        public function update_charges($table_name, $event_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('event_id', $event_id);
            $result = $this->db->get();

            $ticket_charges = $this->get_ticket_charges('tbl_ticket_charges');
            if ($result->num_rows() > 0) {
                $row = $result->row_array();
                $new_ticket_count = $row['tickets'] + 1;
                $data = array(
                    'event_id' => $event_id,
                    'tickets' => $new_ticket_count,
                    'amount'  => $ticket_charges['charges'] * $new_ticket_count
                );
                $this->db->where('event_id', $event_id);
                $this->db->update($table_name, $data);
            } else {
                $data = array(
                    'event_id' => $event_id,
                    'tickets' => 1,
                    'amount'  => $ticket_charges['charges'] * 1
                );
                $this->db->insert($table_name, $data);
            }

            return TRUE;
        }

        // Update my Tickets
        public function update_tickets($table_name, $column_name, $ticket_code, $ticket_id)
        {

            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $ticket_id);
            $query = $this->db->get()->row_array();
            if($query['ticket_quantity'] > 0){
                $data = array(
                    'ticket_quantity' => $query['ticket_quantity'] - 1,
                    'ticket_code' => $ticket_code,
                );
                $this->db->where($column_name, $ticket_id);
                $this->db->update($table_name, $data);

                $used_tickets_data = array(
                    'ticket_code' => $ticket_code,
                    'ticket_status' => 'Downloaded',
                    'user_id' => $this->session->userdata('user_id'),
                    'alias' => $this->session->userdata('username'),
                );
                // Update Used Tickets table
                $this->db->insert('tbl_used_tickets', $used_tickets_data);
                return TRUE;
            }else{
                // $used_tickets_data = array(
                //     'ticket_code' => $ticket_code,
                //     'ticket_status' => 'Downloaded',
                //     'user_id' => $this->session->userdata('user_id'),
                //     'alias' => $this->session->userdata('username'),
                // );
                // // Update Used Tickets table
                // $this->db->insert('tbl_used_tickets', $used_tickets_data);
                return FALSE;
            }
        }

        // Insert Data
        public function upload_event_data($table_name, $ticket_data)
        {
            $tickets = $this->input->post('standard_tickets_quantity')+
            $this->input->post('vip_tickets_quantity')+
            $this->input->post('vvip_tickets_quantity');

            $this->db->insert($table_name, $ticket_data);
            // Get the inserted ID
            $insert_id = $this->db->insert_id();
            $calculation = array(
                'event_id' => $insert_id,
                'tickets' => $tickets,
                'amount' => 150 * $tickets,
            );
            return TRUE;
        }

        // Update Data
        public function update_event_data($table_name, $event_id, $value, $data)
        {
            $this->db->where($event_id, $value);
            $this->db->update($table_name, $data);
            return TRUE;
        }



        // ADMIN
        // Get all tickets
        public function get_tickets($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_tickets.user_id');
            $this->db->join('tbl_events', 'tbl_events.event_id = tbl_tickets.event_id');
            $this->db->order_by('ticket_id', 'DESC');
            $query = $this->db->get()->result();
            return $query;
        }
            


        // Mark tickets as used
        public function use_ticket($table_name, $column_name, $code){
            $data = array(
                'ticket_status' => "Granted",
            );
            $a_data = array(
                'status' => "Granted",
            );

            // Update used tickets
            $this->db->where($column_name, $code);
            $this->db->update($table_name, $data);

            // Actual Ticket
            $this->db->where($column_name, $code);
            $this->db->update('tbl_tickets', $a_data);
            return TRUE;
        }

        // Check event staff
        public function check_event_staff($table_name, $column_name, $staff_id) {
            $this->db->select('*');
            $this->db->from("$table_name AS t1");
            $this->db->where("t1.$column_name", $staff_id);
            $this->db->join('tbl_tickets AS t2', 't2.event_id = t1.event_id');
            $query = $this->db->get();

            if($query->num_rows() < 1){
                return 'ticket_unmatch';
            }else{
                return 'go_on';
            }
        }

        // Check ticket validity
        public function check_ticket_validity($table_name, $column_name, $code) {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $code);
            $query = $this->db->get()->row_array();

            if(empty($query)){
                return 'not_found';
            }
            if($query['expiry_date'] < date('Y-m-d')){
                return 'ticket_expired';
            }
            switch ($query['status']) {
                case 'Waiting':
                    return 'ticket_pending';
                case 'Booked':
                    return 'ticket_booked';
                case 'Granted':
                    return 'ticket_granted';
                default:
                    return 'unknown_status';
            }
        }
        
    }