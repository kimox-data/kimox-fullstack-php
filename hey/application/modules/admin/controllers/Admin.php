<?php

    class Admin extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('admin_mdl');
            $mail_lib = $this->load->library('email');
        }

        // admin / Main View
        public function index(){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_login');
            }

            $data['title'] = "Adminpage";
            $data['users'] = $this->admin_mdl->get_users('tbl_users');
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['companies'] = $this->admin_mdl->get_users('tbl_companies');
            $data['posts'] = array_slice(array_reverse($this->admin_mdl->get_posts('tbl_posts')), 0, 5);
            $data['friends'] = $this->admin_mdl->get_friends('tbl_friends');
            $data['count_companies'] = $this->admin_mdl->count_table_rows('tbl_companies');
            $data['count_freelancers'] = $this->admin_mdl->count_table_rows('tbl_users');
            $data['count_jobs'] = $this->admin_mdl->count_table_rows('tbl_jobs');
            $data['count_public_subscriptions'] = $this->admin_mdl->count_table_rows('tbl_public_subscriptions');
            $data['count_coutries'] = $this->admin_mdl->count_table_rows('tbl_countries');
            $data['count_freelancer_posts'] = $this->admin_mdl->count_table_rows('tbl_posts');
            $data['count_freelancers_subscriptions'] = $this->admin_mdl->count_table_rows('tbl_users_subscriptions');
            $data['count_companies_subscriptions'] = $this->admin_mdl->count_table_rows('tbl_companies_subscriptions');
            $data['count_job_categories'] = $this->admin_mdl->count_table_rows('tbl_job_categories');
            $data['count_companies_categories'] = $this->admin_mdl->count_table_rows('tbl_company_categories');

            // Subscription Amounts
            $data['users_sub_amount'] = $this->admin_mdl->get_total_amount('tbl_users_subscriptions');
            $data['companies_sub_amount'] = $this->admin_mdl->get_total_amount('tbl_companies_subscriptions');


            $this->load->view('main_temp/header', $data);
            $this->load->view('admin', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // Subscriptions List
        public function subscriptions_list(){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $data['title'] = 'SUBSCRIPTION / FREELANCERS / EMPLOYERS';
            // Global data
            $data['public_subscriptions'] = $this->admin_mdl->get_public_subscriptions('tbl_public_subscriptions');
            $data['freelancers_subscriptions'] = $this->admin_mdl->get_freelancers_subscriptions('tbl_users_subscriptions');
            $data['employers_subscriptions'] = $this->admin_mdl->get_employers_subscriptions('tbl_companies_subscriptions');


            $this->load->view('main_temp/header', $data);
            $this->load->view('subscriptions_list', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // Approve User Subscription
        public function approve_user_subscription($sub_user_id, $u_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for user subscription
            $subscription = $this->subscriptions_mdl->get_user_subscriptions_row('tbl_users_subscriptions', $sub_user_id);
            $user = $this->admin_mdl->get_user_row('tbl_users', $u_id);

            $mail_lib;
            $this->admin_mdl->approve_user_subscription('tbl_users_subscriptions', 'user_subscription_id', $sub_user_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($user['email']);
            $this->email->subject('SUBSCRIPTION REQUEST APPROVED');
            $this->email->message('
                                    <p>Dear User: '.$user['first_name'].' '.$user['last_name'].'</p>

                                    <p>Your Subscription Request has been Approved,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and enjoy the unlimited fetures.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_approved', 'Subscription was approved Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_approved', 'We could not Approve this Subscription due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }

        // Pending User Subscription
        public function pending_user_subscription($sub_user_id, $u_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for user subscription
            $subscription = $this->subscriptions_mdl->get_user_subscriptions_row('tbl_users_subscriptions', $sub_user_id);
            $user = $this->admin_mdl->get_user_row('tbl_users', $u_id);

            $mail_lib;
            $this->admin_mdl->pending_user_subscription('tbl_users_subscriptions', 'user_subscription_id', $sub_user_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($user['email']);
            $this->email->subject('SUBSCRIPTION REQUEST RESET TO PENDING');
            $this->email->message('
                                    <p>Dear User: '.$user['first_name'].' '.$user['last_name'].'</p>

                                    <p>Your Subscription Request has been Reversed to Pending because of some issues,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and see why.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_pending', 'Subscription was Reversed back to Pending Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_pending', 'We could not Reverse this Subscription back to Pending, this is due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }

        // Reject User Subscription
        public function reject_user_subscription($sub_user_id, $u_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for user subscription
            $subscription = $this->subscriptions_mdl->get_user_subscriptions_row('tbl_users_subscriptions', $sub_user_id);
            $user = $this->admin_mdl->get_user_row('tbl_users', $u_id);

            $mail_lib;
            $this->admin_mdl->reject_user_subscription('tbl_users_subscriptions', 'user_subscription_id', $sub_user_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($user['email']);
            $this->email->subject('SUBSCRIPTION REQUEST WAS REJECTED');
            $this->email->message('
                                    <p>Dear User: '.$user['first_name'].' '.$user['last_name'].'</p>

                                    <p>Your Subscription Request has been Rejected because of some issues,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and see why.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_rejected', 'Subscription was Rejected Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_rejected', 'We could not Reject this Subscription, this is due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }



        // Approve Company Subscription
        public function approve_company_subscription($sub_company_id, $c_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for company subscription
            $subscription = $this->subscriptions_mdl->get_company_subscriptions_row('tbl_companies_subscriptions', $sub_company_id);
            $company = $this->admin_mdl->get_company_row('tbl_companies', $c_id);

            $mail_lib;
            $this->admin_mdl->approve_company_subscription('tbl_companies_subscriptions', 'company_subscription_id', $sub_company_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($user['email']);
            $this->email->subject('SUBSCRIPTION REQUEST APPROVED');
            $this->email->message('
                                    <p>Dear User: '.$company['company_name'].'</p>

                                    <p>Your Subscription Request has been Approved,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and enjoy the unlimited fetures.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_approved', 'Subscription was approved Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_approved', 'We could not Approve this Subscription due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }


        // Pending Company Subscription
        public function pending_company_subscription($sub_company_id, $c_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for company subscription
            $subscription = $this->subscriptions_mdl->get_company_subscriptions_row('tbl_companies_subscriptions', $sub_company_id);
            $company = $this->admin_mdl->get_company_row('tbl_companies', $c_id);

            $mail_lib;
            $this->admin_mdl->pending_company_subscription('tbl_companies_subscriptions', 'company_subscription_id', $sub_company_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($company['company_email']);
            $this->email->subject('SUBSCRIPTION REQUEST RESET TO PENDING');
            $this->email->message('
                                    <p>Dear User: '.$company['company_name'].'</p>

                                    <p>Your Subscription Request has been Reset back to Pending,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and learn why.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_approved', 'Subscription was approved Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_approved', 'We could not Approve this Subscription due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }


        // Reject Company Subscription
        public function reject_company_subscription($sub_company_id, $c_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";


            // Checking for company subscription
            $subscription = $this->subscriptions_mdl->get_company_subscriptions_row('tbl_companies_subscriptions', $sub_company_id);
            $company = $this->admin_mdl->get_company_row('tbl_companies', $c_id);

            $mail_lib;
            $this->admin_mdl->reject_company_subscription('tbl_companies_subscriptions', 'company_subscription_id', $sub_company_id);
            // Prepare to send email to the user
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
            $this->email->from($email, 'CAREER HQ JOBS PLATFORM');
            // $this->email->to('hakimbuyondo@gmail.com');
            $this->email->to($company['company_email']);
            $this->email->subject('SUBSCRIPTION REQUEST REJECTED');
            $this->email->message('
                                    <p>Dear User: '.$company['company_name'].'</p>

                                    <p>Your Subscription Request has been Rejected ,</p><br>
                                    <p>Please log in to your \'CAREER HQ\' dashboard to review and learn why.</p>
                                    <p>THANK YOU ...</p>
                                ');

            if ($this->email->send()) {
                $this->session->set_flashdata('subscription_approved', 'Subscription was approved Successfully - and subscriber has been notified via email...');
            } else {
                $this->session->set_flashdata('subscription_not_approved', 'We could not Approve this Subscription due to an error ...');
            }
            redirect($_SERVER['HTTP_REFERER']);

        }


        // Delete User Subscription from List
        public function delete_user_subscription($sub_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }

            $this->admin_mdl->delete_user_subscription('tbl_users_subscriptions', 'user_subscription_id', $sub_id);
            $this->session->set_flashdata('subscription_deleted', 'Subscription was deleted Successfully...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete Company Subscription from List
        public function delete_company_subscription($sub_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }

            $this->admin_mdl->delete_company_subscription('tbl_companies_subscriptions', 'company_subscription_id', $sub_id);
            $this->session->set_flashdata('subscription_deleted', 'Subscription was deleted Successfully...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete PublicSubscription from List
        public function delete_public_subscription($sub_id){

            // Log user out if not logged in
            if(!$this->session->userdata('master_login')){
                redirect('users/master_logout');
            }

            $this->admin_mdl->delete_public_subscription('tbl_public_subscriptions', 'public_sub_id', $sub_id);
            $this->session->set_flashdata('subscription_deleted', 'Subscription was deleted Successfully...');
            redirect($_SERVER['HTTP_REFERER']);
        }


    }