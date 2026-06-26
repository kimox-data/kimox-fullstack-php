<?php

    class Jobs extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('jobs_mdl');
            // $data = $this->master->global_data();

            $mail_lib = $this->load->library('email');
        }

        // jobs / Main View
        public function index(){

            // Log user out if not logged in
            // if(!$this->session->userdata('logged_in')){
                
            //     if(!$this->session->userdata('user_logged_in')){
            //         redirect('');
            //     }
            //     if(!$this->session->userdata('company_logged_in')){
            //         redirect('');
            //     }
            // }

            // Capture
            $data['get_catch'] = $this->users_mdl->catches();

            $data['title'] = "jobs";
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['my_applicants'] = array_slice($this->jobs_mdl->get_my_applicants('tbl_job_applications'), 0, 8);
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            // $data['jobs'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'user_id', $this->session->userdata('user_id'));
            // $data['job'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            // $data['comments'] = $this->jobs_mdl->get_job_comments('tbl_comments', 'job_id', $job_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));


            $this->load->view('main_temp/header', $data);
            $this->load->view('jobs', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // All Applications
        public function applications($user_id){
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }
            $data['title'] = "jobs";
            $data['my_jobs'] = $this->jobs_mdl->get_my_jobs('tbl_job_applications');
            $data['count_my_jobs'] = count($this->jobs_mdl->get_my_jobs('tbl_job_applications'));
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            $data['count_applications'] = count($this->jobs_mdl->get_all_applications('tbl_job_applications'));
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');

            $this->load->view('main_temp/header', $data);
            $this->load->view('applications', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // All Company Applications
        public function company_applications($company_id){
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }
            $data['title'] = "Applications";
            $data['my_jobs'] = $this->jobs_mdl->get_my_jobs('tbl_job_applications');
            $data['get_applications'] = $this->jobs_mdl->get_company_applications('tbl_job_applications');
            $data['count_applications'] = count($this->jobs_mdl->get_company_applications('tbl_job_applications'));
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');

            $this->load->view('main_temp/header', $data);
            $this->load->view('company_applications', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // job details
        public function details($job_id){

            // Log user out if not logged in
            // if(!$this->session->userdata('logged_in')){
                
            //     if(!$this->session->userdata('user_logged_in')){
            //         redirect('');
            //     }
            //     if(!$this->session->userdata('company_logged_in')){
            //         redirect('');
            //     }
            // }

            // Capture
            // $data['get_catch'] = $this->users_mdl->catches();

            $data['title'] = "jobs";
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['detail'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            $data['my_applicants'] = array_slice($this->jobs_mdl->get_my_applicants('tbl_job_applications'), 0, 8);
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            // $data['jobs'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'user_id', $this->session->userdata('user_id'));
            // $data['job'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            // $data['comments'] = $this->jobs_mdl->get_job_comments('tbl_comments', 'job_id', $job_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));
            $data['count_company_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('details', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // update job details
        public function update_job_details($job_id){

            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }

            $data['title'] = "jobs";
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['detail'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            $data['my_applicants'] = array_slice($this->jobs_mdl->get_my_applicants('tbl_job_applications'), 0, 8);
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            // $data['jobs'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'user_id', $this->session->userdata('user_id'));
            // $data['job'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            // $data['comments'] = $this->jobs_mdl->get_job_comments('tbl_comments', 'job_id', $job_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('update_job_details', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // job apply
        public function apply($job_id){

            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }

            // Capture
            // $data['get_catch'] = $this->users_mdl->catches();
            
            $data['title'] = "jobs";
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['detail'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            $data['my_applicants'] = array_slice($this->jobs_mdl->get_my_applicants('tbl_job_applications'), 0, 8);
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            // $data['jobs'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'user_id', $this->session->userdata('user_id'));
            // $data['job'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            // $data['comments'] = $this->jobs_mdl->get_job_comments('tbl_comments', 'job_id', $job_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('apply', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // jobs Search
        public function search(){

            $job = $this->input->post('job');
            $job_location = $this->input->post('job_location');
            $job_category = $this->input->post('job_category');

            // Capture
            $data['get_catch'] = $this->users_mdl->catches();

            $data['title'] = "jobs";
            $data['jobs_data'] = $this->jobs_mdl->search_jobs('tbl_jobs', $job, $job_location, $job_category);
            $data['my_applicants'] = array_slice($this->jobs_mdl->get_my_applicants('tbl_job_applications'), 0, 8);
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = count($this->jobs_mdl->search_jobs('tbl_jobs', $job, $job_location, $job_category));
            // $data['jobs'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'user_id', $this->session->userdata('user_id'));
            // $data['job'] = $this->jobs_mdl->get_jobs('tbl_jobs', 'job_id', $job_id);
            // $data['comments'] = $this->jobs_mdl->get_job_comments('tbl_comments', 'job_id', $job_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));


            $this->load->view('main_temp/header', $data);
            $this->load->view('jobs', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // jobs / Main View
        public function my_jobs($user_id){
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }
            $data['title'] = "jobs";
            $data['my_jobs'] = $this->jobs_mdl->get_my_jobs('tbl_job_applications');
            $data['count_my_jobs'] = count($this->jobs_mdl->get_my_jobs('tbl_job_applications'));
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');

            $this->load->view('main_temp/header', $data);
            $this->load->view('my_jobs', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // My posted Jobs (Company)
        public function my_posted_jobs(){
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }
            $data['title'] = "jobs";
            $data['my_jobs'] = $this->jobs_mdl->get_my_jobs('tbl_job_applications');
            $data['my_posted_jobs'] = $this->jobs_mdl->get_my_posted_jobs('tbl_jobs');
            $data['count_my_posted_jobs'] = count($this->jobs_mdl->get_my_posted_jobs('tbl_jobs'));
            $data['count_users'] = $this->jobs_mdl->count_rows('tbl_users');
            $data['count_companies'] = $this->jobs_mdl->count_rows('tbl_companies');
            $data['count_jobs'] = $this->jobs_mdl->count_rows('tbl_jobs');
            $data['all_applications'] = $this->jobs_mdl->get_all_applications('tbl_job_applications');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('my_posted_jobs', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // My post a job
        public function post_job(){
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                
                if(!$this->session->userdata('user_logged_in')){
                    redirect('');
                }
                if(!$this->session->userdata('company_logged_in')){
                    redirect('');
                }
            }
            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->jobs_mdl->get_countries('tbl_countries');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('post_job', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // Add Job
        public function add_job(){

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $job_title = $this->input->post('job_title');
            $this->form_validation->set_rules('job_title', 'Job Title', 'required');
            $this->form_validation->set_rules('job_description', 'Job Description', 'required');
            $this->form_validation->set_rules('job_location', 'Job Location', 'required');
            // $this->form_validation->set_rules('company_name', 'Company Name', 'required');
            $this->form_validation->set_rules('minimum_salary', 'Minimum Salary', 'required');
            $this->form_validation->set_rules('maximum_salary', 'Maximum Salary', 'required');
            $this->form_validation->set_rules('application_deadline', 'Application Deadline', 'required');
            $this->form_validation->set_rules('job_responsibilities', 'Job Responsibilities', 'required');

            if($this->form_validation->run() === FALSE){
                redirect($_SERVER['HTTP_REFERER']);
            }else{

                $company_id = $this->session->userdata('company_id');
                // Checking for company subscription
                $data['result'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $company_id);
                // die($data['result']);
                if($company_id > 0){

                    //  Upload Post image
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/jobs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYJobsImage.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $job_image = 'job_img.png';
                        }else{
                            
                            $data = array('upload_data' => $this->upload->data());
                            $job_image = $config['file_name'];

                        }
                        $this->jobs_mdl->add_job('tbl_jobs', $job_image);
                        $subscribers = $this->jobs_mdl->get_subscribers('tbl_public_subscriptions');
                        $mail_lib;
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

                        $this->email->initialize($config);
                        // 3. Loop through each subscriber and send
                        foreach ($subscribers as $row) {
                            // IMPORTANT: Clear previous data and attachments before the next email
                            $this->email->clear(); 
                            
                            $this->email->from($email, 'Career HQ');
                            $this->email->to($row->email); 
                            $this->email->subject('Opportunities Update');
                            // $this->email->message('<p>Dear <b>Career HQ</b> Subscriber, a new opportunity for <b>' . $job_title . '</b> has just been uploaded. Log in to your dashboard now to view the full requirements and submit your application.</p>');
                            $this->email->message('<p>Dear <b>Career HQ</b> Subscriber, a new opportunity has just been uploaded. Log in to your dashboard now to view the full requirements and submit your application.</p>');
                            
                            $this->email->send();
                        }
                        $this->session->set_flashdata('job_posted', 'Job data has been posted Successfully...');
                        redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                    redirect('subscriptions');
                }
            }


        }


        // Update Job
        public function update_job(){

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $this->form_validation->set_rules('job_title', 'Job Title', 'required');
            $this->form_validation->set_rules('job_description', 'Job Description', 'required');
            $this->form_validation->set_rules('job_location', 'Job Location', 'required');
            // $this->form_validation->set_rules('company_name', 'Company Name', 'required');
            $this->form_validation->set_rules('minimum_salary', 'Minimum Salary', 'required');
            $this->form_validation->set_rules('maximum_salary', 'Maximum Salary', 'required');
            $this->form_validation->set_rules('application_deadline', 'Application Deadline', 'required');
            $this->form_validation->set_rules('job_responsibilities', 'Job Responsibilities', 'required');

            if($this->form_validation->run() === FALSE){
                redirect('jobs');
            }else{

                // Checking for company subscription
                $data['result'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));
                if($data['result'] > 0){

                    $current_image = $this->input->post('img');
                    $job_id = $this->input->post('job_id');

                    //  Upload Post image
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/jobs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYJobsUpdateImage.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $job_image = $current_image;
                        }else{
                            
                            $file = "./assets/img/jobs/".$current_image;
                            if(file_exists($file) && $file != "./assets/img/jobs/job_img.png"){
                                unlink($file);
                            }
                            $data = array('upload_data' => $this->upload->data());
                            $job_image = $config['file_name'];

                        }
                        $this->jobs_mdl->update_job('tbl_jobs', 'job_id', $job_id, $job_image);
                        $this->session->set_flashdata('job_updated', 'Job data has been updated Successfully...');
                        redirect('jobs');

                }else{
                    $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                    redirect('subscriptions');
                }
            }


        }



        // Apply Job
        public function apply_job(){

            // Log user out if not logged in
            if(!$this->session->userdata('user_logged_in')){
                redirect('');
            }
            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";

            $mail_lib;
            $user_id = $this->session->userdata('user_id');
            $user_name = $this->session->userdata('first_name').' '.$this->session->userdata('last_name');
            $company_id = $this->input->post('company_id');
            $company_email = $this->jobs_mdl->company_email('tbl_companies', 'company_id', $company_id);
            $job_id = $this->input->post('job_id');
            $written_application = $this->input->post('written_application');

            $recipients = array($company_email['company_email'], $email);



            // Checking for user subscription
            $data['result'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $user_id);
            if($data['result'] > 0){
                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/jobs/job_applications/cv";
                $config['allowed_types'] = "pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYJobsApllicationFile.').$ext;

                $attachment_path = "./assets/img/jobs/job_applications/cv/".$config['file_name'];
                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata('attach_cv', 'We could not send your Application<br>CV must be attached in <strong> \'PDF\'</strong> ...');
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $application_file = $config['file_name'];

                    }
                    $check_application = $this->jobs_mdl->apply_job('tbl_job_applications', $job_id, $company_id, $user_id, $application_file, $written_application);
                    if($check_application == FALSE){
                        $this->session->set_flashdata('dont_apply_twice', 'Sorry, you have already applied to this job<br>\'Kindly hold on as Employer is reviewing your CV\'...');
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{

                        // Prepare to send email to the company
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
                        $this->email->from($email, 'HEY JOBS PLATFORM');
                        // $this->email->to('hakimbuyondo@gmail.com');
                        $this->email->to($recipients);
                        $this->email->subject('JOB APPLICATION RECEIVED');
                        $this->email->message('
                                    <p>Dear Employer,</p>

                                    <p>You have received a new job application from a freelancer\'s, Name: '.$user_name.'</p><br>
                                    <p>Please log in to your \'HEY\' dashboard to review and take action.</p>
                                    <p>THANK YOU ...</p><br>
                                    <p><b>Job Application:</b></p>
                                    '.$written_application.'

                                ');
                        $this->email->attach($attachment_path);
            
                        if ($this->email->send()) {
                            $this->session->set_flashdata('job_application_sent', 'Job Application sent Successfully<br>Your CV is being reviewd by the Employer ...');
                        } else {
                            $this->session->set_flashdata('job_application_not_sent', 'Unknown error detected<br>There was an error, Employer did not receive your email ...');
                        }
                        redirect($_SERVER['HTTP_REFERER']);
                    }
            }else{
                $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                redirect('subscriptions');
            }

        }


        // Delete Comment here
        public function delete_comment(){

            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $current_url = $this->input->job('tag');
            $job_id = $this->input->job('job_id');
            $comment_id = $this->input->job('comment_id');

            $this->jobs_mdl->delete_comment('tbl_comments', 'comment_id', $comment_id, 'tbl_jobs', 'job_id', $job_id);
            $this->session->set_flashdata('comment_deleted', 'Comment deleted ...');
            // redirect($current_url);
            redirect($_SERVER['HTTP_REFERER']);
        }


        // Delete job
        public function delete_job($job_id){

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }
            $img = $this->input->post('image');
            $file = "assets/img/jobs/".$img;
            if(file_exists($file) && $file != "assets/img/jobs/job_img.png"){
                unlink($file);
            }
            $this->jobs_mdl->delete_job('tbl_jobs','job_id', $job_id);
            $this->session->set_flashdata('job_post_deleted', 'Job post deleted ...');
            redirect('jobs');
        }


        // public function likes($job_id) {
        //     $user_id = $this->session->userdata('user_id');
    
        //     if ($this->jobs_mdl->is_liked($user_id, $job_id)) {
        //         $this->jobs_mdl->unlike_job($user_id, $job_id);
        //     } else {
        //         $this->jobs_mdl->like_job($user_id, $job_id);
        //     }
    
        //     redirect('job/view/' . $job_id); // or use AJAX instead
        // }

        // Delete Job Application
        public function delete_job_application($app_id){

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }
            $this->jobs_mdl->delete_job_application('tbl_job_applications', 'job_application_id', $app_id);
            $this->session->set_flashdata('job_application_deleted', 'Job application deleted ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // User Delete Job Application
        public function user_delete_job_application($app_id){

            $cv = $this->input->post('cv');
            // Log user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }
            $file = 'assets/img/jobs/job_applications/cv/'.$cv;
            if(file_exists($file)){
                unlink($file);
            }
            $this->jobs_mdl->user_delete_job_application('tbl_job_applications', 'job_application_id', $app_id);
            $this->session->set_flashdata('job_application_deleted', 'Job application deleted ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Approve Job Application
        public function approve_job_application($app_id){

            // Log user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            // Checking for company subscription
            $data['result'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $company_id);
            if($data['result'] > 0){

                $mail_lib;
                $email_key = "Code.Freelance@laravel.career";
                $email = "career@kimox.net";
                $user_id = $this->input->post('user_id');
                $approve = $this->jobs_mdl->approve_job_application('tbl_job_applications', 'job_application_id', $app_id, $user_id);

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
                $this->email->from($email, 'HEY JOBS PLATFORM');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($approve);
                $this->email->subject('JOB APPLICATION APPROVED');
                $this->email->message('Dear \'HEY\' User - Your Job Application was approved please log into your Dashboard for more info about this job..');
        
                if ($this->email->send()) {
                    $this->session->set_flashdata('application_approved', 'Job Application was approved Successfully, The applicant has been notified via...');
                } else {
                    $this->session->set_flashdata('application_not_approved', 'We couldn\'t notify the Candidate due to an error ...');
                }
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                redirect('subscriptions');
            }

        }

    }