<?php

    class Subscriptions_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get user subscriptions date
        public function get_subscriptions_user($table_name, $user_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_id', $user_id);
            $this->db->where('status', 'Approved');
            $this->db->where('start_date <=', date('Y-m-d'));
            $this->db->where('end_date >=', date('Y-m-d'));
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Get company subscriptions date
        public function get_subscriptions_company($table_name, $company_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('company_id', $company_id);
            $this->db->where('status', 'Approved');
            $this->db->where('start_date <=', date('Y-m-d'));
            $this->db->where('end_date >=', date('Y-m-d'));
            $query = $this->db->get()->num_rows();
            return $query;

        }

        // Get all subscriptions by id
        public function get_all_subscriptions($table_name, $column_name, $caller_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $caller_id);
            $this->db->where('status', 'Approved');
            $this->db->where('start_date <=', date('Y-m-d'));
            $this->db->where('end_date >=', date('Y-m-d'));
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Get users subscriptions here
        public function get_user_subscriptions($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Get companies subscriptions here
        public function get_company_subscriptions($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }

        // Get subscription amounts
        public function get_subscription_amounts($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->limit(1);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Subscribe user here
        public function subscribe_user($table_name, $screenshot, $user_id)
        {
            $user_data = array(
                'user_id' => $user_id,
                'network' => $this->input->post('network'),
                'amount' => $this->input->post('amount'),
                'reference_number' => $this->input->post('reference_number'),
                'screenshot' => $screenshot,
                'subscribed_for' => $this->input->post('subscribed_for'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => date('Y-m-d', strtotime($this->input->post('start_date') . ' +1 year')),
            );

            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_id', $user_id);
            $query = $this->db->get();

            if($query->num_rows() > 0){
                // Update
                $this->db->where('user_id', $user_id);
                $this->db->update($table_name, $user_data);
                return TRUE;
            }else{
                // Insert
                $this->db->insert($table_name, $user_data);
                return TRUE;
            }
        }

        // Subscribe company here
        public function subscribe_company($table_name, $screenshot, $company_id)
        {
            $company_data = array(
                'company_id' => $company_id,
                'network' => $this->input->post('network'),
                'amount' => $this->input->post('amount'),
                'reference_number' => $this->input->post('reference_number'),
                'screenshot' => $screenshot,
                'subscribed_for' => $this->input->post('subscribed_for'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => date('Y-m-d', strtotime($this->input->post('start_date') . ' +1 year')),
            );

            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('company_id', $company_id);
            $query = $this->db->get();

            if($query->num_rows() > 0){
                // Update
                $this->db->where('company_id', $company_id);
                $this->db->update($table_name, $company_data);
                return TRUE;
            }else{
                // Insert
                $this->db->insert($table_name, $company_data);
                return TRUE;
            }
        }

        // Approve User subscription
        public function approve_user_subscription($table_name, $column_name, $user_id)
        {
            $approve = "Approved";
            $user_data = array(
                'status' => $approve
            );
            $this->db->where($column_name, $user_id);
            $this->db->update($table_name, $user_data);
            return TRUE;
        }

        // Approve Company subscription
        public function approve_company_subscription($table_name, $column_name, $company_id)
        {
            $approve = "Approved";
            $company_data = array(
                'status' => $approve
            );
            $this->db->where($column_name, $company_id);
            $this->db->update($table_name, $company_data);
            return TRUE;
        }

        // Get user subscription
        public function get_user_subscriptions_row($table_name, $sub_user_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_subscription_id', $sub_user_id);
            $this->db->order_by('user_subscription_id', 'DESC');
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get user subscription
        public function get_company_subscriptions_row($table_name, $sub_company_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('company_subscription_id', $sub_company_id);
            $this->db->order_by('company_subscription_id', 'DESC');
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get Public subscription
        public function get_public_subscriptions($table_name){
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by('public_sub_id', 'DESC');
            $query = $this->db->get()->result();
            return $query;
        }

        // Public subscription
        public function public_subscription($table_name, $sub_email){
            $data = array(
                'email' => $sub_email
            );
            $this->db->insert($table_name, $data);
            return TRUE;
        }

    }