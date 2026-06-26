<?php

    class Profile_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get profile date
        public function get_profile_data()
        {
            return true;
        }

        // Get profile here
        public function get_profile($table_name, $column_name = FALSE, $value = FALSE)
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

        // Get profile here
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

        // Add views by one whenever they view your profile
        public function add_views_by_one($table_name, $column, $value, $data)
        {
            $this->db->where($column, $value);
            $this->db->update($table_name, $data);
            return true;
        }

        // Update my profile
        public function update_profile($table_name, $column_name, $user_image, $user_id)
        {
            $posts = $this->input->post('show_posts');
            if($posts == "Show"){
                $pst = array(
                    'privacy' => "public",
                );
            }else{
                $pst = array(
                    'privacy' => "private",
                );
            }

            $data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'email' => $this->input->post('email'),
                'user_bio' => $this->input->post('user_bio'),
                'profile_image' => $user_image,
                'gender' => $this->input->post('gender'),
                'birth_date' => $this->input->post('birth_date'),
                'phone_number' => $this->input->post('phone_number'),
                'user_location' => $this->input->post('user_location'),
                'user_organization' => $this->input->post('user_organization'),
                'user_website' => $this->input->post('user_website'),
                'home_country' => $this->input->post('home_country'),
                'current_country' => $this->input->post('current_country'),
                'main_language' => $this->input->post('main_language'),
                'user_roll' => $this->input->post('user_roll'),
                'show_education' => $this->input->post('show_education'),
                'show_countries' => $this->input->post('show_countries'),
                'show_contacts' => $this->input->post('show_contacts'),
                'show_experience' => $this->input->post('show_experience'),
                'show_medias' => $this->input->post('show_medias'),
                'show_posts' => $this->input->post('show_posts'),
                'user_instagram' => $this->input->post('user_instagram'),
                'user_facebook' => $this->input->post('user_facebook'),
                'user_twitter' => $this->input->post('user_twitter'),
                'user_youtube' => $this->input->post('user_youtube'),
                'user_github' => $this->input->post('user_github'),
            );

            // die('Died');
            $this->db->where($column_name, $user_id);
            $this->db->update($table_name, $data);

            $this->db->where($column_name, $user_id);
            $this->db->update('tbl_posts', $pst);
            return true;
        }

        // Update password here
        public function update_password($table_name, $column, $user_id, $data)
        {
            $this->db->where($column, $user_id);
            $this->db->update($table_name, $data);
            return TRUE;
        }



        // Add Experience data
        public function add_experience($table_name, $exp_file, $user_id, $ext)
        {

            $data = array(
                'experience_title' => $this->input->post('experience_title'),
                'experience_description' => $this->input->post('experience_description'),
                'experience_company' => $this->input->post('experience_company'),
                'experience_start_date' => $this->input->post('experience_start_date'),
                'experience_end_date' => $this->input->post('experience_end_date'),
                'user_id' => $user_id,
                'experience_file' => $exp_file,
                'file_type' => $ext,
            );

            // die('Died');
            $this->db->insert($table_name, $data);
            return true;
        }


        // Add Education data
        public function add_education($table_name, $edu_file, $user_id, $ext)
        {

            if($ext == ''){
                $ext = 'png';
            }else{
                $ext = $ext;
            }

            $data = array(
                'school_name' => $this->input->post('school_name'),
                'course' => $this->input->post('course'),
                'edu_description' => $this->input->post('edu_description'),
                'school_start_date' => $this->input->post('school_start_date'),
                'school_end_date' => $this->input->post('school_end_date'),
                'user_id' => $user_id,
                'edu_file' => $edu_file,
                'file_type' => $ext,
            );

            // die('Died');
            $this->db->insert($table_name, $data);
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

        // Change theme
        public function theme($table_name, $column_name, $user_id, $data)
        {
            // die('Died');
            $this->db->where($column_name, $user_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // Delete Experience data
        public function delete_experience($table_name, $column_name, $exp_id)
        {
            // die('Died');
            $this->db->where($column_name, $exp_id);
            $this->db->delete($table_name);
            return true;
            // die('Deleted');
        }

        // Delete Education data
        public function delete_education($table_name, $column_name, $edu_id)
        {
            // die('Died');
            $this->db->where($column_name, $edu_id);
            $this->db->delete($table_name);
            return true;
            // die('Deleted');
        }



        // Set Reminder
        public function get_users_due_for_reminder() {
            $this->db->select('u.*');
            $this->db->from('tbl_users u');
            $this->db->join('tbl_users_subscriptions s', 'u.user_id = s.user_id AND s.status = "Approved"', 'left');
            $this->db->where('s.user_id IS NULL'); // means user has NO active subscription
            $this->db->group_start();
            $this->db->where('u.last_reminder_sent IS NULL');
            $this->db->or_where('u.last_reminder_sent <=', date('Y-m-d H:i:s', strtotime('-24 hours')));
            $this->db->group_end();
            return $this->db->get()->result();
        }
    
        // Update Reminder
        public function update_last_reminder($table_name, $column_name, $user_id) {
            $this->db->where($column_name, $user_id);
            $this->db->update($table_name, ['last_reminder_sent' => date('Y-m-d H:i:s')]);
        }

    }