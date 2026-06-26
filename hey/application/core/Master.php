<?php

    class Master extends MX_Controller{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->model('jobs/jobs_mdl');
        }

        // public function global_data(){
        //     $data['job_categories'] = $this->jobs_mdl->get_job_categories();
        //     // $data['categories'] = $this->jobs_mdl->get_categories();
        //     return $data['job_categories'];
        // }


    }