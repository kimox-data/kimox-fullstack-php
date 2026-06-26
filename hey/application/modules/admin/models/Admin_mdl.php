<?php

    class Admin_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Count Posts
        public function count_posts($table_name, $column_name, $value)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get();
            return $query->num_rows();
        }

        // Get posts here
        public function get_posts($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Get users here
        public function get_users($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_friends', 'tbl_friends.user_id = tbl_posts.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }



        // Get friends
        public function get_friends($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_friends.user_id');
            $query = $this->db->get()->result();
            return $query;
        }



        // Count Table Rows
        public function count_table_rows($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;
        }

        // Get total subscriptions amount
        public function get_total_amount($table_name)
        {
            $this->db->select_sum('amount');
            
            // Passing the table name directly inside get() saves a line of code
            $query = $this->db->get($table_name)->row();
            
            // Return just the numeric total directly (e.g., 50000)
            // If the table is empty, return 0 instead of NULL
            return ($query->amount != NULL) ? $query->amount : 0;
        }

        // Get Public subscriptions
        public function get_public_subscriptions($table_name){
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;
        }
        // Get Freelancers subscriptions
        public function get_freelancers_subscriptions($table_name){
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_users_subscriptions.user_id');
            $query = $this->db->get()->result();
            return $query;
        }
        // Get Eployers subscriptions
        public function get_employers_subscriptions($table_name){
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_companies_subscriptions.company_id');
            $query = $this->db->get()->result();
            return $query;
        }


        // Upload post
        public function upload_post($table_name, $post_image, $user_id)
        {
            $data = array(
                'post_description' => $this->input->post('post_description'),
                'privacy' => $this->input->post('privacy'),
                'post_status' => 'active',
                'post_image' => $post_image,
                'user_id' => $user_id,
            );

            $this->db->insert($table_name, $data);
            return true;
        }

        // Get user row
        public function get_user_row($table_name, $u_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_id', $u_id);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get company row
        public function get_company_row($table_name, $c_id)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('company_id', $c_id);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Approve User Subscription
        public function approve_user_subscription($table_name, $column_name, $sub_user_id)
        {
            $val = "Approved";
            $user_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_user_id);
            $this->db->update($table_name, $user_data);
            return true;
        }
        // Pending User Subscription
        public function pending_user_subscription($table_name, $column_name, $sub_user_id)
        {
            $val = "Pending";
            $user_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_user_id);
            $this->db->update($table_name, $user_data);
            return true;
        }
        // Reject User Subscription
        public function reject_user_subscription($table_name, $column_name, $sub_user_id)
        {
            $val = "Rejected";
            $user_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_user_id);
            $this->db->update($table_name, $user_data);
            return true;
        }

        // Approve Company Subscription
        public function approve_company_subscription($table_name, $column_name, $sub_company_id)
        {
            $val = "Approved";
            $company_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_company_id);
            $this->db->update($table_name, $company_data);
            return true;
        }
        // Pending Company Subscription
        public function pending_company_subscription($table_name, $column_name, $sub_company_id)
        {
            $val = "Pending";
            $company_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_company_id);
            $this->db->update($table_name, $company_data);
            return true;
        }
        // Reject Company Subscription
        public function reject_company_subscription($table_name, $column_name, $sub_company_id)
        {
            $val = "Rejected";
            $company_data = array(
                'status' => $val
            );

            $this->db->where($column_name, $sub_company_id);
            $this->db->update($table_name, $company_data);
            return true;
        }

        // Delete User Subscription
        public function delete_user_subscription($table_name, $column_name, $sub_id)
        {
            $this->db->where($column_name, $sub_id);
            $this->db->delete($table_name);
            return true;
        }

        // Delete Company Subscription
        public function delete_company_subscription($table_name, $column_name, $sub_id)
        {
            $this->db->where($column_name, $sub_id);
            $this->db->delete($table_name);
            return true;
        }

        // Delete Public Subscription
        public function delete_public_subscription($table_name, $column_name, $sub_id)
        {
            $this->db->where($column_name, $sub_id);
            $this->db->delete($table_name);
            return true;
        }

    }