<?php

    class Jobs_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get jobs date
        public function get_jobs_data()
        {
            return true;
        }

        // Get jobs here
        public function get_jobs($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
                $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_jobs.company_id', 'left');
                $query = $this->db->get()->result();
                return array_reverse($query);
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
                $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_jobs.company_id', 'left');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Get jobs here
        public function my_posted_jobs($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('company_id', $this->ssion->userdata('company_id'));
                $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
                $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_jobs.company_id', 'left');
                $query = $this->db->get()->result();
                return array_reverse($query);
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
                $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_jobs.company_id', 'left');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Search jobs
        public function search_jobs($table_name, $job, $job_location, $job_category)
        {
            $job = $job ?? '';
            $job_location = $job_location ?? '';
            $job_category = $job_category ?? '';

            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
            $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_jobs.company_id', 'left');

            $this->db->group_start();
                $this->db->like('tbl_jobs.job_title', $job);
                $this->db->or_like('tbl_jobs.job_location', $job_location);
                // Added 'tbl_jobs.' prefix here to fix the ambiguity
                $this->db->or_like('tbl_jobs.job_category_id', $job_category); 
            $this->db->group_end();

            $query = $this->db->get()->result();
            return array_reverse($query);

            // return [
            //     'count_jobs' => $query->num_rows(), //
            //     'results' => array_reverse($query->result())
            // ];
        }



        // Get job categories
        public function get_job_categories($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_comments.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_comments.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }

        }

        // Get countries
        public function get_countries($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_comments.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                // $this->db->join('tbl_users', 'tbl_users.user_id = tbl_comments.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }

        }

        // Get Company ID
        public function company_email($table_name, $column_name, $value)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $query = $this->db->get()->row_array();
            return $query;
        }

        // Get My Jobs
        public function get_my_jobs($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_jobs', 'tbl_jobs.job_id = tbl_job_applications.job_id', 'left');
            $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_job_applications.company_id', 'left');
            $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
            $this->db->where('user_id', $this->session->userdata('user_id'));
            $query = $this->db->get()->result();
            return $query;
        }

        // Get My Posted Jobs
        public function get_my_posted_jobs($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            // $this->db->join('tbl_jobs', 'tbl_jobs.job_id = tbl_job_applications.job_id', 'left');
            // $this->db->join('tbl_companies', 'tbl_companies.company_id = tbl_job_applications.company_id', 'left');
            // $this->db->join('tbl_job_categories', 'tbl_job_categories.job_category_id = tbl_jobs.job_category_id', 'left');
            $this->db->where('company_id', $this->session->userdata('company_id'));
            $query = $this->db->get()->result();
            return $query;
        }

        // Get Applicants
        public function get_my_applicants($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_job_applications.user_id', 'left');
            $this->db->where('company_id', $this->session->userdata('company_id'));
            $query = $this->db->get()->result();
            return $query;
        }

        // Get All Applications
        public function get_all_applications($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_job_applications.user_id', 'left');
            $this->db->join('tbl_jobs as j', 'j.job_id = tbl_job_applications.job_id', 'left');
            $this->db->join('tbl_companies as c', 'c.company_id = tbl_job_applications.company_id');
            $this->db->where('tbl_job_applications.user_id', $this->session->userdata('user_id'));
            $query = $this->db->get()->result();
            return $query;
        }

        // Get Company Applications
        public function get_company_applications($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_job_applications.user_id', 'left');
            $this->db->join('tbl_jobs as j', 'j.job_id = tbl_job_applications.job_id', 'left');
            $this->db->join('tbl_companies as c', 'c.company_id = tbl_job_applications.company_id');
            $this->db->where('tbl_job_applications.company_id', $this->session->userdata('company_id'));
            $query = $this->db->get()->result();
            return $query;
        }

        // Count Rows
        public function count_rows($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->num_rows();
            return $query;

        }

        // Post a Job
        public function add_job($table_name, $job_image)
        {
            $data = array(
                'job_title' => $this->input->post('job_title'),
                'company_id' => $this->session->userdata('company_id'),
                'job_category_id' => $this->input->post('job_category_id'),
                'job_type' => $this->input->post('job_type'),
                'job_location' => $this->input->post('job_location'),
                'minimum_salary' => $this->input->post('minimum_salary'),
                'maximum_salary' => $this->input->post('maximum_salary'),
                'experience_level' => $this->input->post('experience_level'),
                'job_description' => $this->input->post('job_description'),
                'job_responsibilities' => $this->input->post('job_responsibilities'),
                'application_deadline' => $this->input->post('application_deadline'),
                'job_status' => $this->input->post('job_status'),
                'job_image' => $job_image,
            );

            $this->db->insert($table_name, $data);
            return true;
        }

        // Get Subscribers
        public function get_subscribers($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $query = $this->db->get()->result();
            return $query;

        }

        // Update a Job
        public function update_job($table_name, $column_name, $job_id, $job_image)
        {
            $data = array(
                'job_title' => $this->input->post('job_title'),
                'company_id' => $this->session->userdata('company_id'),
                'job_category_id' => $this->input->post('job_category_id'),
                'job_type' => $this->input->post('job_type'),
                'job_location' => $this->input->post('job_location'),
                'minimum_salary' => $this->input->post('minimum_salary'),
                'maximum_salary' => $this->input->post('maximum_salary'),
                'experience_level' => $this->input->post('experience_level'),
                'job_description' => $this->input->post('job_description'),
                'job_responsibilities' => $this->input->post('job_responsibilities'),
                'application_deadline' => $this->input->post('application_deadline'),
                'job_status' => $this->input->post('job_status'),
                'job_image' => $job_image,
            );

            $this->db->where($column_name, $job_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // Apply Job
        public function apply_job($table_name, $job_id, $company_id, $user_id, $application_file, $written_application)
        {
            $data = array(
                'job_id' => $job_id,
                'company_id' => $company_id,
                'user_id' => $user_id,
                'user_name' => $this->session->userdata('first_name')." ".$this->session->userdata('last_name'),
                'cv' => $application_file,
                'written_application' => $written_application,
                'application_status' => 'Pending',
            );
            
            $this->db->where('job_id', $job_id);
            $this->db->where('user_id', $user_id);
            $query = $this->db->get($table_name);
            if($query->num_rows() == 0){
                $this->db->insert($table_name, $data);
                return TRUE;
            }else{
                return FALSE;
            }

        }

        // Comment on job here
        public function job_comment($table_name, $comment, $jobs_table, $column, $job_id)
        {
            $this->db->insert($table_name, $comment);

            // Increas comments by 1 after inserting a new comment
            $comments_count = $this->input->job('c_count');
            $increase_comment = $comments_count+1;
            $job_data = array(
                'comments_count' => $increase_comment
            );
            $this->db->where($column, $job_id);
            $this->db->update($jobs_table, $job_data);

            return true;
        }

        // Delete Comment here
        public function delete_comment($comment_table, $comment_id, $value, $jobs_table, $job_id, $value2)
        {
            $this->db->where($comment_id, $value);
            $this->db->delete($comment_table);

            // Reduce comments by 1 after deleting a comment
            $comments_count = $this->input->job('c_count');
            $reduce_comment = $comments_count-1;
            $job_data = array(
                'comments_count' => $reduce_comment
            );
            $this->db->where($job_id, $value2);
            $this->db->update($jobs_table, $job_data);

            return true;
        }

        // Delete job
        public function delete_job($table_name, $column_name, $job_id)
        {
            // Delete job
            $this->db->where($column_name, $job_id);
            $this->db->delete($table_name);
            return true;
        }

        // Delete Job Application
        public function delete_job_application($table_name, $column_name, $app_id)
        {
            $data = array(
                'application_status' => 'Deleted'
            );
            // Delete job
            $this->db->where($column_name, $app_id);
            $this->db->update($table_name, $data);
            return true;
        }

        // User Delete Job Application
        public function user_delete_job_application($table_name, $column_name, $app_id)
        {
            // Delete job
            $this->db->where($column_name, $app_id);
            $this->db->delete($table_name);
            return true;
        }

        // Approve Job Application
        public function approve_job_application($table_name, $column_name, $app_id, $user_id)
        {
            $data = array(
                'application_status' => 'Approved'
            );

            // Delete job
            $this->db->where($column_name, $app_id);
            $this->db->update($table_name, $data);

            $this->db->where('user_id', $user_id);
            $query = $this->db->get('tbl_users')->row_array();
            return $query->email;
        }



        // public function toggle_like($user_id, $job_id) {
        //     if ($this->is_liked($user_id, $job_id)) {
        //         $this->unlike_job($user_id, $job_id);
        //         return 'unliked';
        //     } else {
        //         $this->like_job($user_id, $job_id);
        //         return 'liked';
        //     }
        // }
    
        // public function like_job($user_id, $job_id) {
        //     $this->db->insert('likes', ['user_id' => $user_id, 'job_id' => $job_id]);
        // }
    
        // public function unlike_job($user_id, $job_id) {
        //     $this->db->where(['user_id' => $user_id, 'job_id' => $job_id]);
        //     $this->db->delete('likes');
        // }
    
        // public function count_likes($job_id) {
        //     return $this->db->where('job_id', $job_id)->count_all_results('likes');
        // }
    
        // public function is_liked($user_id, $job_id) {
        //     $this->db->where(['user_id' => $user_id, 'job_id' => $job_id]);
        //     return $this->db->get('likes')->num_rows() > 0;
        // }


    }