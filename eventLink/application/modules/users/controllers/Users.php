<?php

    class Users extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('users_mdl');
        }

        // Loding Registration view here
        public function enroll_user(){
            $email_key = "Code.Freelance@laravel.event";
            $email = "event@kimox.net";
            $admin_mail = "hakimbuyondo@gmail.com";
            

            // $data['get_catch'] = $this->users_mdl->catches();

            // Form validations
            $this->form_validation->set_rules('full_name', 'Full Name', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('user_email', 'Email', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                if($this->form_validation->run() === FALSE){
                    // $this->load->view('templates/header', $data);
                    redirect($_SERVER['HTTP_REFERER']);
                    // $this->load->view('templates/footer');
                } else {
                    
                    $username = $this->input->post('username');
                    $user_email = $this->input->post('user_email');
                    $enc_password = md5($this->input->post('password')); // Encypt the password

                        $user = $this->users_mdl->enroll_user('tbl_users', $username, $user_email, $enc_password);

                        if ($user === 'name') {
                            $this->session->userdata('username_exist', 'Username Already Exist ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        } elseif ($user === 'email') {
                            $this->session->userdata('email_exist', 'Email Already Exist ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        } elseif ($user === 'inserted') {


                            // Prepare to send email to the company
                            $config = array(
                                'protocol'  => 'smtp',
                                'smtp_host' => 'ssl://mail.kimox.net',
                                'smtp_port' => 465,
                                'smtp_user' => 'event@kimox.net',
                                'smtp_pass' => $email_key,
                                'mailtype'  => 'html',
                                'charset'   => 'utf-8',
                                'newline'   => "\r\n",
                                // 'smtp_crypto' => 'tls'
                            );
                    
                            $this->email->initialize($config);
                            $this->email->from($email, 'EventLink');
                            // $this->email->to('hakimbuyondo@gmail.com');
                            $this->email->to($user_email);
                            $this->email->subject('USER RESISTRATION SUCCESFUL');
                            $this->email->message('
                                        <html>
                                            <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                                            <p>Hello,</p>
                                        
                                            <p>
                                                Thank you for subscribing to <strong>EventLink</strong> – we’re excited to have you on board! 🎊
                                            </p>
                                        
                                            <p>
                                                From now on, you’ll be among the first to receive updates about
                                                <strong>new and exciting events</strong> posted on our platform.
                                            </p>
                                        
                                            <p>Don’t forget we also offer:</p>
                                            <ul>
                                                <li>✅ Easy Event Creation</li>
                                                <li>✅ Smart Ticketing (Standard, VIP, VVIP)</li>
                                                <li>✅ Secure Ticket Download & Email Delivery</li>
                                            </ul>
                                        
                                            <p>
                                                📧 <a href="mailto:event@kimox.com">event@kimox.net</a> |
                                                🌐 <a href="https://event.kimox.net" target="_blank">event.kimox.net</a>
                                            </p>
                                        
                                            <p>Let’s create and celebrate together!</p>
                                        
                                            <br>
                                            <p>– The EventLink Team</p>
                                            </body>
                                        </html>
                                    ');
                                    $this->email->send();

                            $config = array(
                                'protocol'  => 'smtp',
                                'smtp_host' => 'ssl://mail.kimox.net',
                                'smtp_port' => 465,
                                'smtp_user' => 'event@kimox.net',
                                'smtp_pass' => $email_key,
                                'mailtype'  => 'html',
                                'charset'   => 'utf-8',
                                'newline'   => "\r\n",
                                // 'smtp_crypto' => 'tls'
                            );

                            $this->email->initialize($config);
                            $this->email->from($email, 'EventLink');
                            // $this->email->to('hakimbuyondo@gmail.com');
                            $this->email->to($admin_mail);
                            $this->email->subject('NEW USER HAVE REGISTERED');
                            $this->email->message('
                                        <html>
                                            <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                                            <p>Hello Admin,</p>
                                        
                                            <p>
                                                A new user has successfully registered on <strong>EventLink</strong>.
                                            </p>
                                        
                                            <p>
                                                Please log in to the admin dashboard to review the new registration details and ensure everything is in order.
                                            </p>
                                        
                                            <p>🔔 <strong>Summary:</strong></p>
                                            <ul>
                                                <li>🆕 New Registration</li>
                                                <li>📅 Date/Time: [Insert Timestamp Here]</li>
                                                <li>🔍 Check details via: <a href="https://event.kimox.net/admin" target="_blank">Admin Dashboard</a></li>
                                            </ul>
                                        
                                            <p>
                                                If you have any concerns, feel free to reach out to the support team.
                                            </p>
                                        
                                            <p>Best regards,<br>
                                            EventLink System</p>
                                            </body>
                                        </html>
                                    ');
                                    $this->email->send();

                            // Proceed to send emails and success message
                            $this->session->set_flashdata('user_registered', 'You\'re registered Successfully - Now you can login ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;

                        } else {

                            $this->session->set_flashdata('registration_error', 'An error occurred during registration.');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        }
                        
                    
            }


        }


        // Add Entrence Staff
        public function add_entrence_staff(){

            // Log out logged in
            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'Organizer'){
                $this->session->set_flashdata('not_organizer', 'Only Admin / Organiser can approve this ticket ...');
                redirect('/');
            }

            $email_key = "Code.Freelance@laravel.event";
            $email = "event@kimox.net";
            $admin_mail = "hakimbuyondo@gmail.com";

            // Form validations
            $this->form_validation->set_rules('full_name', 'Full Name', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('user_email', 'Email', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                if($this->form_validation->run() === FALSE){
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    
                    $username = $this->input->post('username');
                    $user_email = $this->input->post('user_email');
                    $enc_password = md5($this->input->post('password')); // Encypt the password
                    $user_id = $this->session->userdata('user_id');

                        $user = $this->users_mdl->add_entrence_staff('tbl_users', $username, $user_email, $enc_password, $user_id);

                        if ($user === 'name') {
                            $this->session->userdata('username_exist', 'Username Already Exist ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        } elseif ($user === 'email') {
                            $this->session->userdata('email_exist', 'Email Already Exist ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        } elseif ($user === 'inserted') {

                            // Prepare to send email to the company
                            $config = array(
                                'protocol'  => 'smtp',
                                'smtp_host' => 'ssl://mail.kimox.net',
                                'smtp_port' => 465,
                                'smtp_user' => 'event@kimox.net',
                                'smtp_pass' => $email_key,
                                'mailtype'  => 'html',
                                'charset'   => 'utf-8',
                                'newline'   => "\r\n",
                                // 'smtp_crypto' => 'tls'
                            );
                            $this->email->initialize($config);
                            $this->email->from($email, 'EventLink');
                            // $this->email->to('hakimbuyondo@gmail.com');
                            $this->email->to($admin_mail);
                            $this->email->subject('NEW USER HAVE REGISTERED');
                            $this->email->message('
                                        <html>
                                            <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                                            <p>Hello Admin,</p>
                                        
                                            <p>
                                                A new user has successfully registered on <strong>EventLink</strong>.
                                            </p>
                                        
                                            <p>
                                                Please log in to the admin dashboard to review the new registration details and ensure everything is in order.
                                            </p>
                                        
                                            <p>🔔 <strong>Summary:</strong></p>
                                            <ul>
                                                <li>🆕 New Registration</li>
                                                <li>📅 Date/Time: [Insert Timestamp Here]</li>
                                                <li>🔍 Check details via: <a href="https://event.kimox.net/admin" target="_blank">Admin Dashboard</a></li>
                                            </ul>
                                        
                                            <p>
                                                If you have any concerns, feel free to reach out to the support team.
                                            </p>
                                        
                                            <p>Best regards,<br>
                                            EventLink System</p>
                                            </body>
                                        </html>
                                    ');
                                    $this->email->send();

                            // Proceed to send emails and success message
                            $this->session->set_flashdata('user_registered', 'You\'re registered Successfully - Now you can login ...');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;

                        } else {

                            $this->session->set_flashdata('registration_error', 'An error occurred during registration.');
                            redirect($_SERVER['HTTP_REFERER']);
                            exit;
                        }
                        
                    
            }


        }


        // User Login
        public function login(){

            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', "Password", 'required');



            if($this->form_validation->run() === FALSE){

                redirect($_SERVER['HTTP_REFERER']);
                exit;

            }else{
                
                $uname = $this->input->post('username');
                $pass = md5($this->input->post('password'));

                $check_user_login=$this->users_mdl->user_login($uname,$pass);
                if($check_user_login<>'')
                {
                    
                    $data = array(
                        'logged_in'  =>  TRUE,
                        'full_name' => $check_user_login[0]['full_name'],
                        'username' => $check_user_login[0]['username'],
                        'user_id' => $check_user_login[0]['user_id'],
                        'user_email' => $check_user_login[0]['user_email'],
                        'role' => $check_user_login[0]['role'],
                        'gender' => $check_user_login[0]['gender'],
                        'user_phone' => $check_user_login[0]['user_phone'],
                        'password' => $check_user_login[0]['password'],
                    );
                    $this->session->set_userdata($data);
                    
                    $this->session->set_flashdata('user_logged_in', 'You have logged in successfully...');
                    redirect($_SERVER['HTTP_REFERER']);
                    exit;
                    
                }
                else{
                    $this->session->set_flashdata('login_failed', 'Login Failed, Please check your email and password...</small>');
                    redirect($_SERVER['HTTP_REFERER']);
                    exit;
                }
                
            }
            
        }


        // Recover Password
        public function recover_password(){

            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('user_email', "Email", 'required');


            $email_key = "Code.Freelance@laravel.event";
            $email = "event@kimox.net";
            $admin_mail = "hakimbuyondo@gmail.com";

            if($this->form_validation->run() === FALSE){

                redirect($_SERVER['HTTP_REFERER']);
                exit;

            }else{
                
                $username = $this->input->post('username');
                $user_email = $this->input->post('user_email');
                $new_password = 'password' . date('YmdHis');
                $encrypted = md5($new_password);

                $recover = $this->users_mdl->recover_password($username,$user_email, $encrypted);
                if($recover<>'')
                {
                    
                    // Prepare to send email to the company
                    $config = array(
                        'protocol'  => 'smtp',
                        'smtp_host' => 'ssl://mail.kimox.net',
                        'smtp_port' => 465,
                        'smtp_user' => 'event@kimox.net',
                        'smtp_pass' => $email_key,
                        'mailtype'  => 'html',
                        'charset'   => 'utf-8',
                        'newline'   => "\r\n",
                        // 'smtp_crypto' => 'tls'
                    );
                    $this->email->initialize($config);
                    $this->email->from($email, 'EventLink');
                    // $this->email->to('hakimbuyondo@gmail.com');
                    $this->email->to($user_email);
                    $this->email->subject('PASSWORD RESET SUCCESSFULLY');
                    $this->email->message('
                                <html>
                                    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
                                    <p>Hello Admin,</p>
                                
                                    <p>
                                        Password reset successully | <strong>EventLink</strong>.
                                    </p>
                                
                                    <p>
                                        Your password was reset successfully, your new password is: \' '.$new_password.' \'
                                    </p>
                                
                                    <p>🔔 <strong>Summary:</strong></p>
                                    <ul>
                                        <li>🔍 You can now login to your account using the following password:</li>
                                        <li>🆕 New Password \' '.$new_password.' \' </li>
                                        <li>🔒 Check details via: <a href="https://event.kimox.net" target="_blank">Your Dashboard</a></li>
                                    </ul>
                                
                                    <p>
                                        If you have any concerns, feel free to reach out to our support team.
                                    </p>
                                
                                    <p>Best regards,<br>
                                    EventLink System</p>
                                    </body>
                                </html>
                            ');
                            $this->email->send();
                    
                    $this->session->set_flashdata('password_recovered', 'Password reset successfully, your new password was sent to your Email...');
                    redirect($_SERVER['HTTP_REFERER']);
                    exit;
                    
                }
                else{
                    $this->session->set_flashdata('not_recovered', 'Failed to reset the password, check your Username and Email and try again...</small>');
                    redirect($_SERVER['HTTP_REFERER']);
                    exit;
                }
                
            }
            
        }

        // Logout User
        public function user_logout(){
            $this->session->unset_userdata('logged_in');
            $this->session->unset_userdata('full_name');
            $this->session->unset_userdata('username');
            $this->session->unset_userdata('user_id');
            $this->session->unset_userdata('user_email');
            $this->session->unset_userdata('role');
            $this->session->unset_userdata('gender');
            $this->session->unset_userdata('user_phone');
            $this->session->unset_userdata('password');
            $this->session->unset_userdata('ref_id');

            // Set flash Message
            $this->session->set_flashdata('logged_out', 'You have logged out successfully...</small>');
            redirect('/');
            exit;
        }

        
    }