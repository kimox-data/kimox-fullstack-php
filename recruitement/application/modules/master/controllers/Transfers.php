<?php

    class Transfers extends Swift{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('dashboard_mdl');
            $this->load->model('transfers_mdl');
        }

        // Load transfers here
        public function index(){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
        
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }


            $this->load->model('transfers_mdl');
            $data['system'] = $this->system_changes(); // Load System changes
            $data['job_categories'] = $this->get_job_categories(); // Get job categories


            $data['title'] = "Transfers";
            $data['sub_title'] = $data['system']['system_name']." Web Application / Transfers";
            $data['refresh'] = base_url('master/transfers');
            $data['page_title'] = strtoupper($data['system']['system_name']." | TRANSFERS");
            $data['page_icon'] = "pe-7s-less fa-spin";

            $data['transfers'] = $this->transfers_mdl->get_transfers_data('tbl_master_transfers'); // Get Staff data

            $data['staff'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_staff'); // Get Staff data
            $data['our_countries'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_our_countries'); // Get Our Countries
            $data['jobs'] = $this->transfers_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Countries
            $data['logins'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_users'); // Get Logins here
            $data['countries'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_countries'); // Get Countries
            $data['education'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_education');// Get Education data
            $data['categories'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_categories');// Get categories data
            $data['companies'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_companies');// Get companies data
            $data['wide_recruites'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere
            $data['recruites'] = $this->transfers_mdl->get_transfers_data_nomally('tbl_master_recruites'); // Get recruites data for everywhere


            $this->load->view('swift_templates/views/header', $data);
            $this->load->view('transfers/transfers', $data);
            $this->load->view('swift_templates/views/footer', $data);
        }

        // Transfer recruite
        public function transfer_recruite($rec_id)
        {
        
                    // Log push user out if not logged in
                    if(!$this->session->userdata('master_logged_in')){
                        redirect('master_users/login');
                    }
    
                    // Log push user out if not logged in
                    if(!$this->session->userdata('user_access') == 1){
                        redirect('master_users/login');
                    }

            $total_input = $this->input->post('total_input');
            $paid_amount = $this->input->post('paid_amount');
            $balance = $this->input->post('balance');
            if ($total_input == 0){
                $data['error_title'] = "ERROR 555";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/555', $data);
                $this->load->view('errors/includes/error_footer');
            }elseif ($paid_amount < $total_input){
                $data['error_title'] = "ERROR 556";
                $this->load->view('errors/includes/error_header', $data);
                $this->load->view('errors/556', $data);
                $this->load->view('errors/includes/error_footer');
            }else{
                $this->transfers_mdl->transfer_recruite('tbl_master_transfers', 'rec_id', $rec_id);

                // Set Flash Message
                $this->session->set_flashdata('recruite_transfered', 'Recruite has been transfered Successfully...');
                redirect('master/transfers');
            }
        }

        // Transfer recruite
        public function transfer_recruite_update($transfer_id)
        {

                    // Log push user out if not logged in
                    if(!$this->session->userdata('master_logged_in')){
                        redirect('master_users/login');
                    }

                    // Log push user out if not logged in
                    if(!$this->session->userdata('user_access') == 1){
                        redirect('master_users/login');
                    }

            $this->load->model('transfers_mdl');
            $this->transfers_mdl->transfer_recruite_update('tbl_master_transfers', 'transfer_id', $transfer_id);

            // Set Flash Message
            $this->session->set_flashdata('recruite_update_transfered', 'Transfer reason updated Successfully...');
            redirect('master/transfers');
        }


    }