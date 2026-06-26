<?php

    class About extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('about_mdl');
        }

        // about / about View
        public function index(){

            // Log user out if not logged in
            // if(!$this->session->userdata('logged_in')){
            //     redirect('users/login');
            // }

            // Capture
            $data['get_catch'] = $this->users_mdl->catches();

            $data['title'] = "About Career HQ";
            $data['users'] = $this->about_mdl->get_users('tbl_users');
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['companies'] = $this->about_mdl->get_users('tbl_companies');
            $data['posts'] = array_slice(array_reverse($this->about_mdl->get_posts('tbl_posts')), 0, 5);
            $data['friends'] = $this->about_mdl->get_friends('tbl_friends');
            $data['count_companies'] = $this->about_mdl->count_table_rows('tbl_companies');
            $data['count_users'] = $this->about_mdl->count_table_rows('tbl_users');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->about_mdl->get_countries('tbl_countries');

            // Counts
            $data['count_users'] = $this->about_mdl->count_users('tbl_users');
            $data['count_jobs'] = $this->about_mdl->count_users('tbl_jobs');
            $data['count_countries'] = $this->about_mdl->count_countries('tbl_countries');
            $data['count_companies'] = $this->about_mdl->count_companies('tbl_companies');


            $this->load->view('main_temp/header', $data);
            $this->load->view('about', $data);
            $this->load->view('main_temp/footer', $data);
        }


    }