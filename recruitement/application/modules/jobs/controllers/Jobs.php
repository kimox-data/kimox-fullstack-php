<?php

    class Jobs extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
        }

        // Load jobs data
        public function index()
        {
            $data = $this->jobs();
            $this->load->view('templates/header', $data);
            $this->load->view('jobs', $data);
            $this->load->view('templates/footer', $data);
        }

        // Load job details
        public function view($job_id)
        {
            $data = $this->job_view($job_id);
            $this->load->view('templates/header', $data);
            $this->load->view('jobs/view', $data);
            $this->load->view('templates/footer', $data);
        }

        // Send job comments
        public function job_comment(){
            $job_id = $this->input->post('job_id');
            $data = $this->add_job_comment($job_id);
            redirect('jobs/view/'.$job_id);
        }
    }