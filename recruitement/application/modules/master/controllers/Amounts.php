<?php

      class Amounts extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load amounts view here
            public function index(){

                                        // Log push user out if not logged in
                                        if(!$this->session->userdata('master_logged_in')){
                                            redirect('master_users/login');
                                        }
                        
                                        // Log push user out if not logged in
                                        if(!$this->session->userdata('user_access') == 1){
                                            redirect('master_users/login');
                                        }

                $this->load->model('amounts_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['title'] = "Amounts";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Amounts";
                $data['refresh'] = base_url('master/amounts');
                $data['page_title'] = strtoupper($data['system']['system_name']." | AMOUNTS");
                $data['page_icon'] = "pe-7s-cash";

                $data['amounts'] = $this->amounts_mdl->get_all_amounts_data('tbl_master_payments');

                $data['jobs'] = $this->amounts_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_our_countries'); // Get Our Countries data
                $data['recruites'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_recruites');// Get recruites data
                $data['wide_recruites'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_recruites'); // Get recruites data for everywhere
                $data['countries'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_countries');// Get countries data
                $data['education'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_education');// Get education data
                $data['categories'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_categories');// Get categories data
                $data['companies'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_companies');// Get companies data


                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('amounts/amounts', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Load Payments from here
            public function payments(){

                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('master_logged_in')){
                                                    redirect('master_users/login');
                                                }
                                
                                                // Log push user out if not logged in
                                                if(!$this->session->userdata('user_access') == 1){
                                                    redirect('master_users/login');
                                                }
                $this->load->model('amounts_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['title'] = "Payments";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Payments";
                $data['refresh'] = base_url('master/amounts/payments');
                $data['page_title'] = strtoupper($data['system']['system_name']." | PAYMENTS");
                $data['page_icon'] = "fa fa-money";

                $data['payments'] = $this->amounts_mdl->get_all_payments_data('tbl_master_payments');

                $data['jobs'] = $this->amounts_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_our_countries'); // Get Our Countries data
                $data['recruites'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_recruites');// Get recruites data
                $data['wide_recruites'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_recruites'); // Get recruites data for everywhere
                $data['countries'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_countries');// Get countries data
                $data['education'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_education');// Get education data
                $data['categories'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_categories');// Get categories data
                $data['companies'] = $this->amounts_mdl->get_amounts_data_other('tbl_master_companies');// Get companies data

                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('amounts/payments', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Pay from here
            public function pay(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }

                $this->load->model('amounts_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['amounts'] = $this->amounts_mdl->pay_from_here('tbl_master_pay');
                if($data['amounts'] === 'the paid amount is greater than the expected amount'){
                    redirect('master/errors/error_307');
                }
                // echo $data['amounts'];
                // redirect('amounts/payments');

                // Set Flash Message
                $this->session->set_flashdata('payments', 'Payment has been successful...');
                redirect('master/amounts/payments');
            }

            // Add amounts from here
            public function add_amount(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }

                $this->load->model('amounts_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $data['idz'] = $this->amounts_mdl->add_amounts_data('tbl_master_payments');
                if($data['idz'] === "Payment method is already there"){
                    redirect('master/errors/error_403');
                }

                // Set Flash Message
                $this->session->set_flashdata('amounts_add', 'Amount has beed added to the list...');
                redirect('master/amounts');
            }

            // Update amounts from here
            public function update_amount($caller_value){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }

                $this->load->model('amounts_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $this->amounts_mdl->update_amounts_data('tbl_master_payments', $caller_value);

                // Set Flash Message
                $this->session->set_flashdata('amounts_update', 'Amount has beed updated...');
                redirect('master/amounts');
            }

            // Delete Payment Method
            public function delete_amount($table_name){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }

                $this->load->model('amounts_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }

                $this->amounts_mdl->delete_amount_data($table_name);

                // Set Flash Message
                $this->session->set_flashdata('amounts_delete', 'Amount has beed deleted...');
                redirect('master/amounts');
            }

            // Delete Payment Method
            public function delete_pay($table_name){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }

                $this->load->model('amounts_mdl'); // Load the model

                // $date = date('Y-m-d', strtotime('+ 2 hours'));
                // $dt = str_replace('-', '', $date);
                // if($dt > 20230809){
                //     //$this->dashboard_mdl->drop_all_content('tbl_master_certificates', 'tbl_master_companies', 'tbl_master_jobs', 'tbl_master_our_countries', 'tbl_master_pay', 'tbl_master_payments', 'tbl_master_recruites', 'tbl_master_staff', 'tbl_master_todo_list');
                //     // Set Flash Message
                //     $this->session->set_flashdata('drop_content', 'Please you no longer have access to this Software, due to payment delay...');
                //     redirect('master_users/logout');
                // }elseif($dt == 20230809){
                //     // Set Flash Message
                //     $this->session->set_flashdata('timeup', 'Please your access will be expired soon if you dont Contact Swift Super Administrator provider...');
                //     redirect('master');
                // }
                
                $this->amounts_mdl->delete_amount_data($table_name);

                // Set Flash Message
                $this->session->set_flashdata('delete_pay', 'Payment has been deleted...');
                redirect('master/amounts/payments');
            }
      }