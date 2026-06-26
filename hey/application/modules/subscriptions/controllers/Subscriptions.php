<?php

    class Subscriptions extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('subscriptions_mdl');
            // $data = $this->master->global_data();
            $mail_lib = $this->load->library('email');
        }

        // Subscriptions / Main View
        public function index(){

            // Capture
            $data['get_catch'] = $this->users_mdl->catches();

            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    $this->session->set_flashdata('login_before_subscribe', 'Login if you have an account<br>Or create one ...');
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    $this->session->set_flashdata('login_before_subscribe', 'Login if you have an account<br>Or create one ...');
                    redirect('');
                }
            }
            // $data['sub'] = TRUE;
            $data['amounts'] = $this->subscriptions_mdl->get_subscription_amounts('tbl_subscription_amounts');
            $data['users_subscriptions'] = $this->subscriptions_mdl->get_user_subscriptions('tbl_users_subscriptions');
            $data['companies_subscriptions'] = $this->subscriptions_mdl->get_company_subscriptions('tbl_companies_subscriptions');

            $this->load->view('main_temp/header', $data);
            $this->load->view('subscriptions', $data);
            $this->load->view('main_temp/footer', $data);
        }
        

        // User Subscription
        public function subscribe_user(){
            $this->$mail_lib;

            // Log user out if not logged in
            if($this->session->userdata('company_logged_in')){
                $this->session->set_flashdata('not_user_subscription', 'This package is not for Employers ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $this->form_validation->set_rules('amount', 'Amount', 'required');
            $this->form_validation->set_rules('reference_number', 'Reference Number', 'required');
            $this->form_validation->set_rules('start_date', 'Start Date', 'required');
            // $this->form_validation->set_rules('transaction_id', 'Transaction Id', 'required');

            $user_id = $this->session->userdata('user_id');
            $user_email = $this->session->userdata('email');

            if($this->form_validation->run() === FALSE){
                $this->session->set_flashdata('validation_error', 'Please make sure you fill all fields...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{


                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "assets/img/subscriptions/users/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'CareerHQUserSubShot.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata('no_file_selected', 'Please make sure you attach a transaction screenshot ...');
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $screenshot = $config['file_name'];

                        // Prepare to send email for approval
                        $config = array(
                            'protocol'  => 'smtp',
                            'smtp_host' => 'ssl://mail.kimox.net',
                            'smtp_port' => 465,
                            'smtp_user' => 'career@kimox.net',
                            'smtp_pass' => $email_key,
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                            // 'smtp_crypto' => 'tls'
                        );
                
                        $this->email->initialize($config);
                        $this->email->from($email, 'USER SUBSCRIPTION - NEEDS ATTENTION');
                        // $this->email->to('hakimbuyondo@gmail.com');
                        $this->email->to($email);
                        $this->email->subject('USER SUBSCRIPTION - NEEDS ATTENTION');
                        $this->email->message('
                                    <p>Dear \'CAREER HQ\' ADMIN,</p>

                                    <p>You have received a new subscription request from User ,</p>
                                    <p> Freelancer\'s Name : '.$this->session->userdata('first_name').'</p>
                                ');
                        // === Attach file ===
                        $this->email->attach('assets/img/subscriptions/users/'.$screenshot);
            
                        if ($this->email->send()) {
                            $this->subscriptions_mdl->subscribe_user('tbl_users_subscriptions', $screenshot, $user_id);
                            $this->session->set_flashdata('user_subscribed', 'Your Subscription request was sent Successfully and under Review - Kindly hold on for confirmation email...');
                            redirect('home');
                        } else {
                            $this->session->set_flashdata('email_failed', 'We could not submit your subscription,<br>Error with email ...');
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }

                    // $this->subscriptions_mdl->subscribe_user('tbl_users_subscriptions', $screenshot, $user_id);
                    // $this->session->set_flashdata('user_subscribed', 'Your Subscription request was sent Successfully and under Review - Kindly wait for confirmation email...');
                    // redirect($_SERVER['HTTP_REFERER']);
            }


        }

        // Company Subscription
        public function subscribe_company(){
            $this->$mail_lib;

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                $this->session->set_flashdata('not_company_subscription', 'This package is not for Freelancers...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $this->form_validation->set_rules('amount', 'Amount', 'required');
            $this->form_validation->set_rules('reference_number', 'Reference Number', 'required');
            $this->form_validation->set_rules('start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('reference_number', 'Reference Number', 'required');

            $company_id = $this->session->userdata('company_id');

            if($this->form_validation->run() === FALSE){
                $this->session->set_flashdata('validation_error', 'Please make sure you fill all fields...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{


                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "assets/img/subscriptions/companies/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'CareerHQCompanySubShot.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata('no_file_selected', 'Please make sure you attach a transaction screenshot ...');
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $screenshot = $config['file_name'];

                        // Prepare to send email for approval
                        $config = array(
                            'protocol'  => 'smtp',
                            'smtp_host' => 'ssl://mail.kimox.net',
                            'smtp_port' => 465,
                            'smtp_user' => $email,
                            'smtp_pass' => $email_key,
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                            // 'smtp_crypto' => 'tls'
                        );
                
                        $this->email->initialize($config);
                        $this->email->from($email, 'COMPANY SUBSCRIPTION');
                        // $this->email->to('hakimbuyondo@gmail.com');
                        $this->email->to($email);
                        $this->email->subject('COMPANY SUBSCRIPTION - NEEDS ATTENTION');
                        $this->email->message('
                                    <p>Dear \'CAREER HQ\' ADMIN,</p>

                                    <p>You have received a new subscription request from Company,</p>
                                    <p> Company Name : '.$this->session->userdata('company_name').'</p>
                                ');
                        // === Attach file ===
                        $this->email->attach('assets/img/subscriptions/companies/'.$screenshot);
            
                        if ($this->email->send()) {
                            $this->subscriptions_mdl->subscribe_company('tbl_companies_subscriptions', $screenshot, $company_id);
                            $this->session->set_flashdata('user_subscribed', 'Your Subscription request was sent Successfully and under Review - Kindly hold on for confirmation email...');
                            redirect('home');
                        } else {
                            $this->session->set_flashdata('email_failed', 'We could not submit your subscription,<br>Error with email ...');
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }

                    // $this->subscriptions_mdl->subscribe_company('tbl_companies_subscriptions', $screenshot, $company_id);
                    // $this->session->set_flashdata('user_subscribed', 'Your Subscription request was sent Successfully and under Review - Kindly wait for confirmation email...');
                    // redirect($_SERVER['HTTP_REFERER']);
            }


        }



        // Approve User Subscription
        public function approve_user_subscription(){

            $this->$mail_lib;
            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                $this->session->set_flashdata('only_master_approve_subscription', 'You are not authorized to take this action...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{

            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $user_id = $this->input->post('user_id');
            $user_email = $this->input->post('user_email');

                // Prepare to send email for approval
                $config = array(
                    'protocol'  => 'smtp',
                    'smtp_host' => 'ssl://mail.kimox.net',
                    'smtp_port' => 465,
                    'smtp_user' => 'career@kimox.net',
                    'smtp_pass' => $email_key,
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'newline'   => "\r\n",
                    'smtp_crypto' => 'tls'
                );
        
                $this->email->initialize($config);
                $this->email->from($email, 'SUBSCRIPTION WAS APPROVED');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($user_email);
                $this->email->subject('SUBSCRIPTION WAS APPROVED');
                $this->email->message('
                            <p> Dear \'CAREER HQ\' User,</p>
                            <p>Your Subscription request was Approved, Enjoy unlimited features and feel free to ask anything whenever you want, <br> THANK YOU ...</p>
                        ');
    
                if ($this->email->send()) {
                    $this->subscriptions_mdl->approve_user_subscription('tbl_users_subscriptions', 'user_id', $user_id);
                    $this->session->set_flashdata('subscription_approved', 'Subscription request was Approved Successfully - Freelancer have been notified via Email...');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $this->session->set_flashdata('failed_to_approve_subscription', 'We could not notify this freelancer, Error with email ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                
            }
        }

        // Approve Company Subscription
        public function approve_company_subscription(){

            $this->$mail_lib;
            // Log user out if not logged in
            if(!$this->session->userdata('master')){
                $this->session->set_flashdata('only_master_approve_subscription', 'Only Master User can perform this action...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{

            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $company_id = $this->input->post('company_id');
            $company_email = $this->input->post('company_email');

                // Prepare to send email for approval
                $config = array(
                    'protocol'  => 'smtp',
                    'smtp_host' => 'ssl://mail.kimox.net',
                    'smtp_port' => 465,
                    'smtp_user' => 'career@kimox.net',
                    'smtp_pass' => $email_key,
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'newline'   => "\r\n",
                    'smtp_crypto' => 'tls'
                );
        
                $this->email->initialize($config);
                $this->email->from($email, 'SUBSCRIPTION WAS APPROVED');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($company_email);
                $this->email->subject('SUBSCRIPTION WAS APPROVED');
                $this->email->message('
                            <p> Dear \'CAREER HQ\' User,</p>
                            <p>Your Company Subscription request was Approved, Enjoy unlimited features and feel free to ask anything whenever you want, <br> THANK YOU ...</p>
                        ');
    
                if ($this->email->send()) {
                    $this->subscriptions_mdl->approve_company_subscription('tbl_companies_subscriptions', 'company_id', $company_id);
                    $this->session->set_flashdata('subscription_approved', 'Subscription request was Approved Successfully - Company have been notified via Email...');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $this->session->set_flashdata('failed_to_approve_subscription', 'We could not approve this subscription, Error with email ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                
            }
        }


        // Join the community
        public function join_community(){

            $this->$mail_lib;
            // Log user out if not logged in
            if(!$this->session->userdata('master')){
                $this->session->set_flashdata('community_reply', 'You have subscriped successfully...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{

            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $user_id = $this->input->post('user_id');
            $user_email = $this->input->post('user_email');

                // Prepare to send email for approval
                $config = array(
                    'protocol'  => 'smtp',
                    'smtp_host' => 'ssl://mail.kimox.net',
                    'smtp_port' => 465,
                    'smtp_user' => 'career@kimox.net',
                    'smtp_pass' => $email_key,
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'newline'   => "\r\n",
                    // 'smtp_crypto' => 'tls'
                );
        
                $this->email->initialize($config);
                $this->email->from($email, 'SUBSCRIPTION WAS APPROVED');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($user_email);
                $this->email->subject('SUBSCRIPTION WAS APPROVED');
                $this->email->message('
                            <p> Dear \'CAREER HQ\' User,</p>
                            <p>Your Freelancer Subscription request was Approved, Enjoy unlimited features and feel free to ask anything whenever you want, <br> THANK YOU ...</p>
                        ');
    
                if ($this->email->send()) {
                    $this->subscriptions_mdl->approve_user_subscription('tbl_users_subscriptions', 'user_id', $user_id);
                    $this->session->set_flashdata('subscription_approved', 'Subscription request was Approved Successfully - Freelancer have been notified via Email...');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $this->session->set_flashdata('failed_to_approve_subscription', 'We could not approve this subscription, Error with email ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                
            }
        }


        // Public subscription
        public function public_subscription(){


            $this->$mail_lib;

            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $sub_email = $this->input->post('email');

                // Prepare to send email for approval
                $config = array(
                    'protocol'  => 'smtp',
                    'smtp_host' => 'ssl://mail.kimox.net',
                    'smtp_port' => 465,
                    'smtp_user' => $email,
                    'smtp_pass' => $email_key,
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'newline'   => "\r\n",
                    // 'smtp_crypto' => 'tls'
                );
        
                // $recipients = array($email, $sub_email);
                $this->email->initialize($config);
                $this->email->from($email);
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($email);
                $this->email->subject('PUBLIC SUBSCRIPTION');
                $this->email->message('
                             <p> Dear \'CAREER HQ\'.</p>
                             <p>Your Subscription has been submited,  ...</p>
                ');
                // $this->email->message('
                //             <p> Dear \'CAREER HQ\' User,</p>
                //             <p>Your Subscription Email was received, Enjoy unlimited features, Please know that you will be getting notifications of new Oppotunities <br> THANK YOU ...</p>
                //         ');
    
                if ($this->email->send()) {
                    $this->subscriptions_mdl->public_subscription('tbl_public_subscriptions', $sub_email);
                    // $this->session->set_flashdata('subscription_approved', 'Subscription request was Approved Successfully - Freelancer have been notified via Email...');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    // die('FALSE');
                    // $this->session->set_flashdata('failed_to_approve_subscription', 'We could not approve this subscription, Error with email ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                
        }

        

    }