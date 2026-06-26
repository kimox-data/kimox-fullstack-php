<?php

    class Tickets_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/events_db');
        }

        // Book tickets
        public function book_ticket($table_name, $user_id, $ticket_code, $screenshot)
        {
            $organizer_id = $this->input->post('organizer_id');
            $expiry_date = $this->input->post('expiry_date');

            $event_id = $this->input->post('event_id');
            $ticket_type = $this->input->post('ticket_type');
            $ticket_quantity = $this->input->post('ticket_quantity');

            $standard_quantity = $this->input->post('standard_tickets_quantity');
            $standard_price = $this->input->post('standard_price');

            $vip_quantity = $this->input->post('vip_tickets_quantity');
            $vip_price = $this->input->post('vip_price');

            $vvip_quantity = $this->input->post('vvip_tickets_quantity');
            $vvip_price = $this->input->post('vip_price');

            $ev_data = [];
            $price = 0;
            if($ticket_type == 'Standard'){
                // $tPrice = $this->input->post('standard_price');
                $ev_data = array(
                    'standard_tickets_quantity' => $standard_quantity - $ticket_quantity,
                    // 'standard_ticket_price' => $standard_price * $ticket_quantity,
                );
                $this->db->select('standard_ticket_price');
                $this->db->where('event_id', $event_id);
                $price = $this->db->get('tbl_events')->row()->standard_ticket_price;
            }elseif($ticket_type == 'VIP'){
                // $tPrice = $this->input->post('vip_price');
                $ev_data = array(
                    'vip_tickets_quantity' => $vip_quantity - $ticket_quantity,
                    // 'vip_ticket_price' => $vip_price * $ticket_quantity,
                );
                $this->db->select('vip_ticket_price');
                $this->db->where('event_id', $event_id);
                $price = $this->db->get('tbl_events')->row()->vip_ticket_price;
            }elseif($ticket_type == 'VVIP'){
                // $tPrice = $this->input->post('vip_price');
                $ev_data = array(
                    'vvip_tickets_quantity' => $vvip_quantity - $ticket_quantity,
                    // 'vvip_ticket_price' => $vvip_price * $ticket_quantity,
                );
                $this->db->select('vvip_ticket_price');
                $this->db->where('event_id', $event_id);
                $price = $this->db->get('tbl_events')->row()->vvip_ticket_price;
            }
            $this->db->where('event_id', $event_id);
            $this->db->update('tbl_events', $ev_data);
            // EVENT IS BEEN UPDATED


            // if($price * $ticket_quantity >= $tPrice * $ticket_quantity){

            // }

            $ticket_data = array(
                'event_id' => $event_id,
                'user_id' => $user_id,
                'organizer_id' => $organizer_id,
                'ticket_quantity' => $ticket_quantity,
                'total_amount' => $price * $ticket_quantity,
                'ticket_type' => $ticket_type,
                'ticket_code' => $ticket_code,
                'transaction_id' => $this->input->post('transaction_id'),
                'transaction_screenshot' => $screenshot,
                'expiry_date' => $expiry_date,
            );

            $this->events_db->insert_data($table_name, $ticket_data);
            return TRUE;


            
        }

        // Get organizer
        public function get_organizer($table_name, $column_name, $org_id) {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $org_id);
            $query = $this->db->get()->row_array();
            return $query;
        }

        public function get_by_code($table_name, $column_name, $code) {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $code);
            $this->db->where('ticket_status', 'Downloaded');
            $query = $this->db->get()->row();
            return $query;

            // $this->db->group_start();
            // $this->db->where('ticket_status', 'Downloaded');
            // $this->db->or_where('ticket_status', 'Granted');
            // $this->db->group_end();
        }

        // Check event staff
        public function check_event_staff($table_name, $column_name, $staff_id) {
            $query = $this->events_db->check_event_staff($table_name, $column_name, $staff_id);
            return $query;
        }

        // Check ticket validity
        public function check_ticket_validity($table_name, $column_name, $code) {
            $query = $this->events_db->check_ticket_validity($table_name, $column_name, $code);
            return $query;
        }

        // Mark tickets as used
        public function use_ticket($table_name, $column_name, $code){
            $this->events_db->use_ticket($table_name, $column_name, $code);
            return TRUE;
        }

    }