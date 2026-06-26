<?php

      class Users extends Master{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('users_mdl');

                $mail_lib = $this->load->library('email');
            }

            // Loding Registration view here
            public function register(){
                $this->load->model('users_mdl');
                $email_key = "Code.Freelance@laravel.career";
                $email = "career@kimox.net";
                $admin_mail = "hakimbuyondo@gmail.com";
                

                    $this->$mail_lib;
                    $data['get_catch'] = $this->users_mdl->catches();

                    // Form validations
                    $this->form_validation->set_rules('first_name', 'First Name', 'required');
                    $this->form_validation->set_rules('last_name', 'Last Name', 'required');
                    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                    $this->form_validation->set_rules('password', 'Password', 'required');
                    $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                        if($this->form_validation->run() === FALSE){
                            // $this->load->view('templates/header', $data);
                            redirect('');
                            // $this->load->view('templates/footer');
                        } else {
                            
                            $user_email = $this->input->post('email');
                            // Encrypt the password
                            $enc_password = md5($this->input->post('password'));
                            $normal_password = $this->input->post('password');
                            $answer = $this->input->post('answer');
                            $catch = $this->input->post('catch');

                            if($answer == $catch){
                                // $this->users_mdl->register_user('tbl_users', $enc_password, $normal_password);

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
                                $this->email->from($email, 'USER RESISTRATION');
                                // $this->email->to('hakimbuyondo@gmail.com');
                                $this->email->to($user_email);
                                $this->email->subject('USER RESISTRATION SUCCESFUL');
                                $this->email->message('
                                            <p>Dear User:</p>
                                            <p>Your Registration was Succesful, <br>
                                             you can now explore Jobs and much more services of <br>
                                             \'CAREER HQ\'. THANK YOU !
                                            </p>
                                        ');
                                        $this->email->send();

                                $this->email->from($email, 'USER RESISTRATION');
                                // $this->email->to('hakimbuyondo@gmail.com');
                                $this->email->to($email);
                                $this->email->subject('NEW USER HAVE REGISTERED');
                                $this->email->message('
                                            <p>Dear User:</p>
                                            <p> New User have registered to \'CAREER HQ\' . You can go and check on them please, <br> THANK YOU !
                                            </p>
                                        ');
                                        $this->email->send();

                                // $this->session->set_flashdata('user_registered', 'User registered Succssfully - You can now login ...');
                                $this->session->set_flashdata('server_error', 'We are unable to process your request at this moment due to a temporary <b>Server</b> disruption<br> Please refresh the page or try again shortly.');
                                redirect('');
                            }else{
                                $this->session->set_flashdata('registration_failed', 'Unable to register user - Wrong answer given ...');
                                redirect('');
                            }
                            
                        }


            }


            // Loding Company Registration view here
            public function company_register(){
                $data['main_title'] = "Create 'CAREER HQ' Company Account";
                $data['description'] = "Stay connected to your clients and grow your brand.";
                $this->load->model('users_mdl');
                $email_key = "Code.Freelance@laravel.career";
                $email = "career@kimox.net";
                $admin_mail = "hakimbuyondo@gmail.com";

                    $data['get_catch'] = $this->users_mdl->catches();

                    $this->$mail_lib;
                    // Form validations
                    $this->form_validation->set_rules('company_name', 'Company Name', 'required');
                    $this->form_validation->set_rules('company_email', 'Email', 'required|valid_email');
                    $this->form_validation->set_rules('company_role', 'Company Role', 'required');
                    $this->form_validation->set_rules('password', 'Password', 'required');
                    $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                        if($this->form_validation->run() === FALSE){
                            // $this->load->view('templates/header', $data);
                            redirect('');
                            // $this->load->view('templates/footer');
                        } else {

                            // Encrypt the password
                            $company_email = $this->input->post('company_email');
                            $normal_pass = $this->input->post('password');
                            $enc_password = md5($this->input->post('password'));
                            $answer = $this->input->post('answer');
                            $catch = $this->input->post('catch');

                            if($answer == $catch){
                                $this->users_mdl->company_register('tbl_companies', $enc_password, $normal_pass);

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
                                $this->email->from($email, 'COMPANY RESISTRATION');
                                // $this->email->to('hakimbuyondo@gmail.com');
                                $this->email->to($company_email);
                                $this->email->subject('COMPANY RESISTRATION SUCCESFUL');
                                $this->email->message('
                                            <p>Dear User:</p>
                                            <p>Your Registration was Succesful, <br>
                                                you can now explore Candidates and much more services of <br>
                                                \'CAREER HQ\' . THANK YOU !
                                            </p>
                                        ');
                                        $this->email->send();

                                $this->email->from($email, 'COMPANY RESISTRATION');
                                // $this->email->to('hakimbuyondo@gmail.com');
                                $this->email->to($admin_mail);
                                $this->email->subject('NEW COMPANY HAVE REGISTERED');
                                $this->email->message('
                                            <p>Dear User:</p>
                                            <p> New Company have registered to \'CAREER HQ\' . You can go and check on them please, <br> THANK YOU !
                                            </p>
                                        ');
                                        $this->email->send();

                                $this->session->set_flashdata('company_registered', 'Company registered Succssfully -You can now login ...');
                                redirect('');
                            }else{
                                $this->session->set_flashdata('company_registration_failed', 'Unable to register company - Wrong answer given ...');
                                redirect('');
                            }
                            
                        }


            }



            // Master Login
            public function master_login(){
                $data['main_title'] = "Master Account";
                $data['description'] = "Master account will help only admins to manage all other accounts";
                $this->load->model('users_mdl');

                $this->form_validation->set_rules('master_email', 'Master Email', 'required|valid_email');
                $this->form_validation->set_rules('master_password', "Master Password", 'required');



                if($this->form_validation->run() === FALSE){

                    $this->load->view('main_temp/header');
                    $this->load->view('users/master_login', $data);
                    $this->load->view('main_temp/footer');

                }else{
                    
                    $em = $this->input->post('master_email');
                    $pw = md5($this->input->post('master_password'));

                    $check_master_login=$this->users_mdl->master_login($em,$pw);
                    if($check_master_login<>'')
                    {
                        
                        $data = array(
                            'master_login'  =>  TRUE,
                            'logged_in'  =>  TRUE,
                            'master_id' => $check_master_login[0]['master_id'],
                            'master_email' => $check_master_login[0]['master_email'],
                            'master_password' => $check_master_login[0]['master_password'],
                            'master_role' => $check_master_login[0]['master_role'],
                        );
                        
                        $this->session->set_userdata($data);
                        $this->session->set_flashdata('master_login_passed', '<small>Login passed <br> Master logged in successfully ...</small>');
                        redirect('admin');
                        
                    }
                    else{
                        $this->session->set_flashdata('master_login_failed', '<small>Invalid Login <br> Please check your email and password...</small>');
                        redirect('users/master_login');
                    }
                    
                }
                

            }

            // User Login
            public function login(){
                $data['main_title'] = "Login to 'CAREER HQ' User Account";
                $data['description'] = "Stay connected to what matters. Sign in to get in real-time communication";
                $this->load->model('users_mdl');

                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('password', "Password", 'required');



                if($this->form_validation->run() === FALSE){

                    // $this->load->view('templates/user_templates/users_header');
                    redirect('');
                    // $this->load->view('templates/user_templates/users_footer');

                }else{
                    
                    $em = $this->input->post('email');
                    $pw = md5($this->input->post('password'));

                    $check_user_login=$this->users_mdl->logindata($em,$pw);
                    if($check_user_login<>'')
                    {
                        
                        $data = array(
                            'user_logged_in'  =>  TRUE,
                            'logged_in'  =>  TRUE,
                            'user_style' => $check_user_login[0]['user_style'],
                            'first_name' => $check_user_login[0]['first_name'],
                            'last_name' => $check_user_login[0]['last_name'],
                            'email' => $check_user_login[0]['email'],
                            'hey_key' => $check_user_login[0]['hey_key'],
                            'user_bio' => $check_user_login[0]['user_bio'],
                            'profile_image' => $check_user_login[0]['profile_image'],
                            // 'cover_image' => $check_user_login[0]['cover_image'],
                            'gender' => $check_user_login[0]['gender'],
                            'birth_date' => $check_user_login[0]['birth_date'],
                            'phone_number' => $check_user_login[0]['phone_number'],
                            'user_location' => $check_user_login[0]['user_location'],
                            'is_verified' => $check_user_login[0]['is_verified'],
                            'user_organization' => $check_user_login[0]['user_organization'],
                            'user_website' => $check_user_login[0]['user_website'],
                            'main_language' => $check_user_login[0]['main_language'],
                            'home_country' => $check_user_login[0]['home_country'],
                            'current_country' => $check_user_login[0]['current_country'],
                            'user_roll' => $check_user_login[0]['user_roll'],
                            'count_friends' => $check_user_login[0]['count_friends'],
                            'count_views' => $check_user_login[0]['count_views'],
                            'user_instagram' => $check_user_login[0]['user_instagram'],
                            'user_facebook' => $check_user_login[0]['user_facebook'],
                            'user_twitter' => $check_user_login[0]['user_twitter'],
                            'user_youtube' => $check_user_login[0]['user_youtube'],
                            'user_github' => $check_user_login[0]['user_github'],
                            'show_education' => $check_user_login[0]['show_education'],
                            'show_countries' => $check_user_login[0]['show_countries'],
                            'show_contacts' => $check_user_login[0]['show_contacts'],
                            'show_experience' => $check_user_login[0]['show_experience'],
                            'show_posts' => $check_user_login[0]['show_posts'],
                            'show_medias' => $check_user_login[0]['show_medias'],
                            'user_id' => $check_user_login[0]['user_id'],
                            'password' => $check_user_login[0]['password'],
                        );
                        
                        $this->session->set_userdata($data);
                        $this->session->set_flashdata('login_success', '<small>Logged In <br> Welcome Back <b>'.$this->session->userdata('first_name').' '.strtoupper($this->session->userdata('last_name')[0]).'</b><br>You are now connected to global freelance opportunities.  </small>');
                        redirect('');
                        
                    }
                    else{
                        $this->session->set_flashdata('login_failed', '<small>Invalid User Login <br> Please check your email and password...</small>');
                        redirect('');
                    }
                    
                }
                

            }

            // Forgot password
            public function forgot_password(){
                $data['main_title'] = "Let's find your account";
                $data['description'] = "Reset your password to restore access. Your 'Security Key' will act as your password until you set a new one in your account ";
                $this->load->model('users_mdl');

                $data['members'] = $this->users_mdl->get_all_data('tbl_users');
                // $this->load->view('swift_templates/header', $data);
                $this->load->view('forgot_password', $data);
                // $this->load->view('swift_templates/footer', $data);
            }


            // Forgot Company password
            public function forgot_company_password(){
                $data['main_title'] = "Let's find your Company's account";
                $data['description'] = "Reset your Company password to restore access. Company 'Security Key' will act as your password until you set a new one in Company account ";
                $this->load->model('users_mdl');

                $data['members'] = $this->users_mdl->get_all_data('tbl_users');
                // $this->load->view('swift_templates/header', $data);
                $this->load->view('forgot_company_password', $data);
                // $this->load->view('swift_templates/footer', $data);
            }


            // Request new Password
            public function request_new_password(){
                $this->load->model('users_mdl');
                $data['pass'] = $this->users_mdl->request_new_password('tbl_users');
                
                if($data['pass'] === FALSE){
                    // Set flash Message
                    $this->session->set_flashdata('incorrect_hey_key', 'Failed to reset the Freelancer password - Wrong key was given ...');
                    redirect('');
                }else{
                    // Set flash Message
                    $New_pass = 
                    $this->session->set_flashdata("password_reset', 'Password was reset Successfully <br>Use your recovery key as password untill you set a new one ...");
                    redirect('');
                }

            }

            // Request new Password
            public function request_new_company_password(){
                $this->load->model('users_mdl');
                $data['pass'] = $this->users_mdl->request_new_company_password('tbl_companies');
                
                if($data['pass'] === FALSE){
                    // Set flash Message
                    $this->session->set_flashdata('incorrect_company_hey_key', 'Failed to reset the password<br>Wrong Key was given ...');
                    redirect('');
                }else{
                    // Set flash Message
                    $New_pass = 
                    $this->session->set_flashdata("company_password_reset', 'Employer Password reset Successfully<br>Use your key as password until you set a new one ...");
                    redirect('');
                }

            }

            // Logout Master User
            public function master_logout(){
                $this->load->model('users_mdl');
                // $this->users_mdl->logout('tbl_users');
                // Unset user data
                $this->session->unset_userdata('master_login');
                $this->session->unset_userdata('logged_in');
                $this->session->unset_userdata('master_id');
                $this->session->unset_userdata('master_email');
                $this->session->unset_userdata('master_password');
                $this->session->unset_userdata('master_role');

                // Set flash Message
                $this->session->set_flashdata('logout', 'Master Logged Out...');
                redirect('users/master_login');
            }


            // Logout User
            public function logout(){
                $this->load->model('users_mdl');
                // $this->users_mdl->logout('tbl_users');
                // Unset user data
                $this->session->unset_userdata('logged_in');
                $this->session->unset_userdata('user_logged_in');
                $this->session->unset_userdata('user_id');
                $this->session->unset_userdata('first_name');
                $this->session->unset_userdata('last_name');
                $this->session->unset_userdata('email');
                $this->session->unset_userdata('hey_key');
                $this->session->unset_userdata('password');
                $this->session->unset_userdata('user_bio');
                $this->session->unset_userdata('user_github');
                $this->session->unset_userdata('user_youtube');
                $this->session->unset_userdata('user_twiiter');
                $this->session->unset_userdata('user_facebook');
                $this->session->unset_userdata('user_instagram');
                $this->session->unset_userdata('user_roll');
                $this->session->unset_userdata('count_friends');
                $this->session->unset_userdata('count_views');
                $this->session->unset_userdata('language');
                $this->session->unset_userdata('user_website');
                $this->session->unset_userdata('user_organization');
                $this->session->unset_userdata('is_verified');
                $this->session->unset_userdata('user_location');
                $this->session->unset_userdata('phone_number');
                $this->session->unset_userdata('birth_date');
                $this->session->unset_userdata('gender');
                $this->session->unset_userdata('cover_image');
                $this->session->unset_userdata('profile_image');

                // Set flash Message
                $this->session->set_flashdata('logout', 'Logged Out <br><small><b>GoodBye, </b> Hope to see you back soon! ...');
                redirect('');
            }



            // Company login here
            public function company_login(){
                $data['main_title'] = "Login to 'CAREER HQ' Company Login";
                $data['description'] = "Stay connected to what matters";
                $this->load->model('users_mdl');

                $this->form_validation->set_rules('company_email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('password', "Password", 'required');



                if($this->form_validation->run() === FALSE){

                    // $this->load->view('templates/user_templates/users_header');
                    redirect('');
                    // $this->load->view('templates/user_templates/users_footer');

                }else{
                    
                    $em = $this->input->post('company_email');
                    $pw = md5($this->input->post('password'));

                    $check_company_login=$this->users_mdl->company_login($em,$pw);
                    if($check_company_login<>'')
                    {
                        
                        $data = array(
                            'company_logged_in'  =>  TRUE,
                            'logged_in'  =>  TRUE,
                            'company_style' => $check_company_login[0]['company_style'],
                            'company_name' => $check_company_login[0]['company_name'],
                            'company_role' => $check_company_login[0]['company_role'],
                            'company_email' => $check_company_login[0]['company_email'],
                            'company_hey_key' => $check_company_login[0]['company_hey_key'],
                            'number_of_employees' => $check_company_login[0]['number_of_employees'],
                            'number_of_departments' => $check_company_login[0]['number_of_departments'],
                            'count_views' => $check_company_login[0]['number_of_views'],
                            'company_description' => $check_company_login[0]['company_description'],
                            'company_image' => $check_company_login[0]['company_image'],
                            'company_address' => $check_company_login[0]['company_address'],
                            'company_website' => $check_company_login[0]['company_website'],
                            'company_phone' => $check_company_login[0]['company_phone'],
                            'company_phone_2' => $check_company_login[0]['company_phone_2'],
                            'company_logo' => $check_company_login[0]['company_logo'],
                            'company_facebook_link' => $check_company_login[0]['company_facebook_link'],
                            'company_category_name' => $check_company_login[0]['company_category_name'],
                            'company_country_name' => $check_company_login[0]['company_country_name'],
                            'show_company_handles' => $check_company_login[0]['show_company_handles'],
                            'show_company_contacts' => $check_company_login[0]['show_company_contacts'],
                            'show_company_posts' => $check_company_login[0]['show_company_posts'],
                            'show_company_address' => $check_company_login[0]['show_company_address'],
                            'company_date_created' => $check_company_login[0]['company_date_created'],
                            'company_id' => $check_company_login[0]['company_id'],
                            'password' => $check_company_login[0]['password'],
                        );
                        
                        $this->session->set_userdata($data);
                        $company_id = $this->session->userdata('company_id');
                        $this->session->set_flashdata('login_success', '<small>Logged In <br> Welcome Back <br>You are now connected to global freelancers ...</small>');
                        redirect('companies/my_company/'.$company_id);
                        
                    }
                    else{
                        $this->session->set_flashdata('login_failed', '<small>Invalid Login <br> Please check your email and password...</small>');
                        redirect('');
                    }
                    
                }
                

            }


            // Logout Company
            public function company_logout(){
                $this->load->model('users_mdl');
                // $this->users_mdl->logout('tbl_users');
                // Unset user data
                $this->session->unset_userdata('logged_in');
                $this->session->unset_userdata('company_logged_in');
                $this->session->unset_userdata('company_id');
                $this->session->unset_userdata('company_name');
                $this->session->unset_userdata('company_email');
                $this->session->unset_userdata('company_hey_key');
                $this->session->unset_userdata('password');
                $this->session->unset_userdata('company_description');
                $this->session->unset_userdata('company_role');
                $this->session->unset_userdata('number_of_employees');
                $this->session->unset_userdata('number_of_departments');
                $this->session->unset_userdata('number_of_views');
                $this->session->unset_userdata('company_image');
                $this->session->unset_userdata('company_address');
                $this->session->unset_userdata('company_website');
                $this->session->unset_userdata('company_phone');
                $this->session->unset_userdata('company_phone_2');
                $this->session->unset_userdata('company_logo');
                $this->session->unset_userdata('company_facebook_link');
                $this->session->unset_userdata('company_category_name');
                $this->session->unset_userdata('company_country_name');
                $this->session->unset_userdata('show_company_handles');
                $this->session->unset_userdata('show_company_contacts');
                $this->session->unset_userdata('show_company_posts');
                $this->session->unset_userdata('show_company_address');
                $this->session->unset_userdata('company_date_created');
                $this->session->unset_userdata('company_id');

                // Set flash Message
                $this->session->set_flashdata('logout', 'Logged Out <br><small><b>GoodBye, </b> Looking forward to your next visit! ...');
                redirect('');
            }

      }