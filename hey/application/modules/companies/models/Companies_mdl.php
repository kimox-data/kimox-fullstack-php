<?php

    class Companies_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get companies date
        public function get_companies_data()
        {
            return true;
        }

        // Get companies here
        public function get_companies($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_posts', 'tbl_posts.user_id = tbl_users.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_posts.user_id', 'tbl_posts.user_id = tbl_users.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Experience and Education here
        public function get_experience_and_education($table_name, $column_name = FALSE, $value = FALSE)
        {
            
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get()->result();
            return $query;

        }

        // Counting Friends here
        public function count_friends($table_name, $column1, $value1, $column2, $value2)
        {
            
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column1, $value1);
            $this->db->where($column2, $value2);
            $query = $this->db->get()->num_rows();
            return $query;

        }

        // Check if you are friends
        public function check_friend($table_name, $user_id)
        {
            
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_id', $this->session->userdata('user_id'));
            $this->db->where('friend_id', $user_id);
            $this->db->where('status', 'Friends');
            $query = $this->db->get()->num_rows();
            return $query;

        }

        // Get friends status
        public function get_status($table_name, $user_id)
        {
            
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where('user_id', $this->session->userdata('user_id'));
            $this->db->where('friend_id', $user_id);
            $query = $this->db->get()->num_rows();
            return $query;

        }

        // Get companies here
        public function get_user_posts($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            // $this->db->join('tbl_posts', 'tbl_posts.user_id = tbl_users.user_id');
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

        // Add views by one whenever they view your companies
        public function add_views_by_one($table_name, $column, $value, $data)
        {
            $this->db->where($column, $value);
            $this->db->update($table_name, $data);
            return true;
        }

        // Update my company
        public function update_company($table_name, $column_name, $company_image, $company_id)
        {
            // $posts = $this->input->post('show_posts');
            // if($posts == "Show"){
            //     $pst = array(
            //         'privacy' => "public",
            //     );
            // }else{
            //     $pst = array(
            //         'privacy' => "private",
            //     );
            // }

            $data = array(
                'company_name' => $this->input->post('company_name'),
                'company_role' => $this->input->post('company_role'),
                'company_description' => $this->input->post('company_description'),
                'number_of_employees' => $this->input->post('number_of_employees'),
                'number_of_departments' => $this->input->post('number_of_departments'),
                'company_image' => $company_image,
                'company_logo' => $company_image,
                'company_address' => $this->input->post('company_address'),
                'company_website' => $this->input->post('company_website'),
                'company_email' => $this->input->post('company_email'),
                'company_phone' => $this->input->post('company_phone'),
                'company_phone_2' => $this->input->post('company_phone_2'),
                'company_facebook_link' => $this->input->post('company_facebook_link'),
                'company_linkedin_url' => $this->input->post('company_linkedin_url'),
                'company_tiktok_url' => $this->input->post('company_tiktok_url'),
                'company_category_name' => $this->input->post('company_category_name'),
                'show_company_handles' => $this->input->post('show_company_handles'),
                'show_company_contacts' => $this->input->post('show_company_contacts'),
                'show_company_posts' => $this->input->post('show_company_posts'),
                'show_company_address' => $this->input->post('show_company_address'),
                'company_country_name' => $this->input->post('company_country_name'),
            );

            // die('Died');
            $this->db->where($column_name, $company_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // Change theme
        public function theme($table_name, $column_name, $company_id, $data)
        {
            // die('Died');
            $this->db->where($column_name, $company_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // Show / Hide content
        public function show_or_hide_content($table_name, $column_name, $user_id, $data)
        {
            // die('Died');
            $this->db->where($column_name, $user_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // Update password here
        public function update_company_password($table_name, $column, $company_id, $data)
        {
            $this->db->where($column, $company_id);
            $this->db->update($table_name, $data);
            return TRUE;
        }


    }