<?php

      class Users extends Master{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('users_mdl');
                // $this->load->library('session');
            }

            // User Login
            public function login(){
                $data['title'] = "SIGN IN";

                $this->form_validation->set_rules('email', "Email", 'required|valid_email');
                $this->form_validation->set_rules('password', "Password", 'required');



                if($this->form_validation->run() === FALSE){

                    $this->load->view('users/header', $data);
                    $this->load->view('users/login', $data);
                    $this->load->view('users/footer', $data);

                }else{
                    
                    $un = $this->input->post('email');
                    $pw = md5($this->input->post('password'));

                    $check_login=$this->users_mdl->logindata($un,$pw);
                    if($check_login<>'')
                    {
                        
                        $data = array(
                            'logged_in'  =>  TRUE,
                            'username' => $check_login[0]['username'],
                            'email' => $check_login[0]['email'],
                            'password' => $check_login[0]['password'],
                            'name' => $check_login[0]['name'],
                        );
                        if($data['name'] == 'get_cv'){
                            $this->session->set_userdata($data);
                            redirect('/about');
                        }else{
                            $this->session->set_userdata($data);
                            $this->session->set_flashdata('login_passed', 'Administrator logged in Successfully...');
                            redirect('/auth');
                        }
                            
                    }
                    else{
                        $this->session->set_flashdata('no_login', '<small>Invalid Login <br> Please check your username and password...</small>');
                        redirect('users/login');
                    }
                    
                }
                

            }


            // Logout User
            public function logout(){
                // $this->users_mdl->logout('tbl_users');
                // Unset user data
                
                $this->session->sess_destroy();
                // $this->session->unset_userdata('logged_in');
                // $this->session->unset_userdata('username');
                // $this->session->unset_userdata('email');
                // $this->session->unset_userdata('password');
                
                // Set flash Message
                $this->session->set_flashdata('logout', 'User Logged Out...');
                redirect('users/login');
            }

      }