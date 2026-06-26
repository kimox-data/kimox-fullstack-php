<?php

      class Dashboard extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Dashboard
            public function index(){

                // Log push user out if not logged in
                if(!$this->session->userdata('master_logged_in')){
                    redirect('master_users/login');
                }

                // Log push user out if not logged in
                if(!$this->session->userdata('user_access') == 1){
                    redirect('master_users/login');
                }

                $this->load->model('dashboard_mdl');
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                
                $data['title'] = "Dashboard";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Dashboard";
                $data['refresh'] = base_url('master/dashboard');
                $data['page_title'] = strtoupper($data['system']['system_name']." | DASHBOARD");
                $data['page_icon'] = "fa fa-dashboard";

                // Counting Rows accoding to the passed in value
                $data['count_pending_recruites'] = $this->dashboard_mdl->count_table_rows('tbl_master_recruites', 'status', 0); // Pending is 0
                $data['count_transfered_recruites'] = $this->dashboard_mdl->count_table_rows('tbl_master_recruites', 'status', 1); // Transfered is 1
                $data['count_daily_transfers'] = $this->dashboard_mdl->get_daily_transfers('tbl_master_transfers', 'transfer_date', date('Y-m-d', strtotime('+2hours'))); // get daily transfer data

                $data['count_staff_members'] = $this->dashboard_mdl->count_table_rows('tbl_master_staff'); // All staff members
                $data['count_countries'] = $this->dashboard_mdl->count_table_rows('tbl_master_our_countries'); // All countries
                $data['count_employers'] = $this->dashboard_mdl->count_partners_and_employers('tbl_master_companies', 'category_access', 2); // Count Employers
                $data['count_partners'] = $this->dashboard_mdl->count_partners_and_employers('tbl_master_companies', 'category_access', 1); // Count Partners
                $data['count_certificates'] = $this->dashboard_mdl->count_table_rows('tbl_master_certificates'); // All Certificates
                $data['count_fransfers'] = $this->dashboard_mdl->count_table_rows('tbl_master_transfers'); // All Transfers
                $data['count_jobs'] = $this->dashboard_mdl->count_table_rows('tbl_master_jobs'); // All Transfers

                // Calculate Money
                $data['calculate_amount'] = $this->dashboard_mdl->calculate_amount('tbl_master_payments', 'input');
                $data['calculate_pay'] = $this->dashboard_mdl->calculate_amount('tbl_master_pay', 'paid_amount', 'date_paid', date('Y-m-d', strtotime('+2hours')));

                // Getting Nomal data
                $data['jobs'] = $this->dashboard_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_our_countries'); // Get Our Countries data
                $data['todo_list'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_todo_list');
                $data['countries'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_countries');
                $data['recruites'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_recruites');
                $data['education'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_education');
                $data['wide_recruites'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_recruites');
                $data['certificates'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_certificates');
                $data['categories'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_categories');// Get categories data
                $data['companies'] = $this->dashboard_mdl->get_dashboard_nomal_data('tbl_master_companies');// Get companies data


                // Getting the latest row/rows data
                $data['last_recruite'] = $this->dashboard_mdl->get_latest_rows('tbl_master_recruites', 'rec_id', 1);
                $data['last_staff'] = $this->dashboard_mdl->get_latest_rows('tbl_master_staff', 'stf_id', 1);
                $data['last_company'] = $this->dashboard_mdl->get_latest_rows('tbl_master_companies', 'company_id', 1);
                $data['last_certificate'] = $this->dashboard_mdl->get_latest_rows('tbl_master_certificates', 'certificate_id', 1);
                $data['last_transfer'] = $this->dashboard_mdl->get_latest_rows('tbl_master_transfers', 'transfer_id', 1);
                $data['base_country'] = $this->dashboard_mdl->get_latest_rows('tbl_master_base_country', 'base_country_id', 1);
                

                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('dashboard/dashboard', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Add items from here
            public function addTodo(){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }

                $this->load->model('dashboard_mdl');

                $data['get_todo_data_if_needed'] = $this->dashboard_mdl->addDataNomally('tbl_master_todo_list');

                // Set Flash Message
                $this->session->set_flashdata('item_added', 'Item has been added to the list...');
                redirect('master/dashboard');
            }

            // Delete data from here
            public function deleteTodo($todo_id){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }

                $this->load->model('dashboard_mdl');
                $data['get_todo_data_if_needed'] = $this->dashboard_mdl->deleteDataNomally('tbl_master_todo_list', 'todo_id', $todo_id);

                // Set Flash Message
                $this->session->set_flashdata('item_deleted', 'List Item was deleted Successfully...');
                redirect('master/dashboard');
            }
      }