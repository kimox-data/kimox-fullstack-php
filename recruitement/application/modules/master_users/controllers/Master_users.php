<?php

      class Master_users extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Loding Registration view here
            public function register(){
                $data['page_title'] = "REGISTER";
                $data['title'] = "Register Here";
                $this->load->model('users_mdl');
                // $data['get_departments'] = $this->users_mdl->get_all_data('departments');

                    // Form validations
                    // $this->form_validation->set_rules('department_id', 'Department Name', 'required');
                    // $this->form_validation->set_rules('register_as', 'Access Position', 'required');
                    $this->form_validation->set_rules('full_name', 'full name', 'required');
                    $this->form_validation->set_rules('username', 'Username', 'required');
                    // $this->form_validation->set_rules('security_key', 'Security Key', 'required');
                    $this->form_validation->set_rules('password', 'Password', 'required');
                    $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');

                        if($this->form_validation->run() === FALSE){
                            // $this->load->view('templates/header', $data);
                            $this->load->view('register', $data);
                            // $this->load->view('templates/footer');
                        } else {

                            // Encrypt the password
                            $enc_password = md5($this->input->post('password'));

                            //  Upload Recruite Image here
                            $pic = explode('.', $_FILES['userfile']['name']);
                            $ext = end($pic);
                            $config['upload_path'] = "./assets/files/img/staff_img/";
                            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                            $config['max_size'] = "100000";
                            $config['max_width'] = "100000";
                            $config['max_height'] = "100000";
                            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'stfimg.').$ext;

                                $this->load->library('upload', $config);
                                if(!$this->upload->do_upload()){
                                    $errors = array('error' => $this->upload->display_errors());
                                    $stf_img = "avt.png";
                                }else{
                                    
                                    $data = array('upload_data' => $this->upload->data());
                                    $stf_img = $config['file_name'];

                                }
                            
                            $chech = $this->users_mdl->register_user('tbl_master_users', $enc_password, $stf_img);

                                if($chech === FALSE){

                                // Set Flash Message
                                $this->session->set_flashdata('user_registration_failed', 'Failed: System already have an Administrator...');
                                redirect('master_users/login');

                                }elseif($chech === "name_failed"){

                                // Set Flash Message
                                $this->session->set_flashdata('username_failed', 'Failed: Username already exist please choose another one ...');
                                redirect('master_users/login');

                                }else{

                                // Set Flash Message
                                $this->session->set_flashdata('user_registered', 'User registered you can now login...');
                                redirect('master_users/login');

                                }
                            

                        }


            }

            // User Login
            public function login(){
                $data['page_title'] = "LOGIN";
                $data['title'] = "Login Here";
                $this->load->model('users_mdl');

                $this->form_validation->set_rules('username', "Username", 'required');
                $this->form_validation->set_rules('password', "Password", 'required');



                if($this->form_validation->run() === FALSE){

                    // $this->load->view('templates/user_templates/users_header');
                    $this->load->view('login', $data);
                    // $this->load->view('templates/user_templates/users_footer');

                }else{
                    
                    $un = $this->input->post('username');
                    $pw = md5($this->input->post('password'));

                    $check_login=$this->users_mdl->logindata($un,$pw);
                    if($check_login<>'')
                    {
                        
                        
                            if($check_login[0]['user_access'] == 1){
                                $data = array(
                                    'master_logged_in'  =>  TRUE,
                                    'username' => $check_login[0]['username'],
                                    'user_access' => $check_login[0]['user_access'],
                                    'user_id' => $check_login[0]['user_id'],
                                    'full_name' => $check_login[0]['full_name'],
                                    'user_image' => $check_login[0]['user_image'],
                                    'security_key' => $check_login[0]['security_key'],
                                    'password' => $check_login[0]['password'],
                                );
                                $this->users_mdl->last_seen($data['user_access'], $data['user_id'], $data['security_key']);
                                $this->session->set_userdata($data);
                                $this->session->set_flashdata('login_passed', 'Administrator logged in Successfully...');
                                redirect('master/dashboard');
                            }elseif($check_login[0]['user_access'] == 2){
                                $data = array(
                                    'master_logged_in'  =>  TRUE,
                                    'username' => $check_login[0]['username'],
                                    'user_access' => $check_login[0]['user_access'],
                                    'user_id' => $check_login[0]['user_id'],
                                    'full_name' => $check_login[0]['full_name'],
                                    'user_image' => $check_login[0]['user_image'],
                                    'security_key' => $check_login[0]['security_key'],
                                    'password' => $check_login[0]['password'],
                                );
                                $this->users_mdl->last_seen($data['user_access'], $data['user_id'], $data['security_key']);
                                $this->session->set_userdata($data);
                                $this->session->set_flashdata('staff_passed', 'Staff logged in Successfully...');
                                redirect('master/dashboard');
                            }elseif($check_login[0]['user_access'] == 3){
                                $data = array(
                                    'master_logged_in'  =>  TRUE,
                                    'username' => $check_login[0]['username'],
                                    'user_access' => $check_login[0]['user_access'],
                                    'user_id' => $check_login[0]['user_id'],
                                    'full_name' => $check_login[0]['full_name'],
                                    'user_image' => $check_login[0]['user_image'],
                                    'security_key' => $check_login[0]['security_key'],
                                    'password' => $check_login[0]['password'],
                                );
                                $this->users_mdl->last_seen($data['user_access'], $data['user_id'], $data['security_key']);
                                $this->session->set_userdata($data);
                                $this->session->set_flashdata('staff_passed', 'Staff logged in Successfully...');
                                redirect('master/dashboard');
                            }
                            else{
                                $this->session->set_flashdata('login_failed', "Sorry, you can't login right now because you have no access...");
                                redirect('master_users/login');
                            }
                            
                        
                    }
                    else{
                        $this->session->set_flashdata('no_login', '<small>Invalid Login <br> Please check your username and password...</small>');
                        redirect('master_users/login');
                    }
                    
                }
                

            }

            // Forgot password
            public function forgot_password(){
                $data['page_title'] = "SWIFT | FORGOT PASSWORD";
                $data['title'] = "Forgot Password";
                $this->load->model('users_mdl');

                $data['members'] = $this->users_mdl->get_all_data('tbl_master_users');
                // $this->load->view('swift_templates/header', $data);
                $this->load->view('forgot_password', $data);
                // $this->load->view('swift_templates/footer', $data);
            }

            // Request new Password
            public function request_new_password(){
                $this->load->model('users_mdl');
                $data['pass'] = $this->users_mdl->request_new_password('tbl_master_users');
                if($data['pass'] === FALSE){
                    // Set flash Message
                    $this->session->set_flashdata('credantials_dont_match', 'Failed: looks like either Username or Security Key is wrong...');
                    redirect('master_users/forgot_password');
                }else{
                    // Set flash Message
                    $this->session->set_flashdata("credantials_match', 'Password was reset Successfully and your new password is"."<strong class='text text-warning'>".$data['pass']['password']."</strong>");
                    redirect('master_users/login');
                }

            }


            // Logout User
            public function logout(){
                $this->load->model('users_mdl');
                $this->users_mdl->logout('tbl_master_users');
                // Unset user data
                $this->session->unset_userdata('master_logged_in');
                $this->session->unset_userdata('user_id');
                $this->session->unset_userdata('username');
                $this->session->unset_userdata('user_access');

                // Set flash Message
                $this->session->set_flashdata('logout', 'User Logged Out...');
                redirect('master_users/login');
            }

      }