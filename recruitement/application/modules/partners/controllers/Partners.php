<?php

      class Partners extends Rec{
            // Constructor 
            public function __construct(){
                parent:: __construct();
            }

            // Load partners
            public function index()
            {
                $data = $this->partners();
                $this->load->view('templates/header', $data);
                $this->load->view('partners', $data);
                $this->load->view('templates/footer', $data);
            }

            //Partner view
            public function view($id){
                $data = $this->partner_view($id);
                $this->load->view('templates/header', $data);
                $this->load->view('view', $data);
                $this->load->view('templates/footer', $data);
            }

            // Become our Partner
            public function become_partner(){
                $data = $this->partner();
                $this->load->view('templates/header', $data);
                $this->load->view('become_partner', $data);
                $this->load->view('templates/footer', $data);
            }

            // Add Partner
            public function add_partner()
            {
                    $image_error = 1;
                    $catch_error = 2;
                    $data['mdl'] = $this->load->model('partners_mdl');
                    $input_data = $this->input->post();

                    // Upload p[artner image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./master_assets/assets/files/img/company_logos/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robipatners.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            // return $this->partner($image_error);
                            die('Please select image');
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }

                    $data = [
                        'partner_name' => $input_data['partner_name'],
                        'tel_number' => $input_data['tel_number'],
                        'email' => $input_data['email'],
                        'partner_description' => $input_data['partner_description'],
                        'partner_logo' => $image,
                    ];

                    if($input_data['catch'] === $input_data['get_catch']){
                        $system_name = $this->system_data();
                        $current_id = $this->partners_mdl->add_partner('tbl_partners', $data);
                        
                        // Load email library
                        $this->load->library('email');
                        //  Prepare to send an emeil
                        // $email_key = "Code.Freelance@larave.info";
                        // $email = "info@kimox.net";
                        $email_key = "Freelance@laravel";
                        $email = "hey@samexsaffco.com";
            
            
                            // Email configuration
                            $email_config = array(
                                'protocol'     => 'smtp',
                                'smtp_host'    => 'mail.samexsaffco.com',
                                'smtp_port'    => 587,
                                'smtp_user'    => $email,      // your SMTP username
                                'smtp_pass'    => $email_key,  // your SMTP password
                                'mailtype'     => 'html',
                                'charset'      => 'utf-8',
                                'newline'      => "\r\n",
                                'smtp_crypto'  => 'tls'
                            );
                    
                            $this->email->initialize($email_config);
                            $this->email->from($email, $system_name['system_name']);
                            // $this->email->to('hakimbuyondo@gmail.com');
                            $this->email->to($system_name['quick_email']);
                            $this->email->subject('PARTNERSHIP REQUEST');
                            $this->email->message('
                                <p><em>'.$system_name['system_name'].' Management,<em></p>
                                <p>A new partnership request has been submitted on the <em>Swift System.<em></p>
                                <p>You can log in to your dashboard to review the details and take further action.</p>
                                <p>Thank you for using Swift to streamline your processes.</p>
                                <p>Best regards,<br><em>Swift System<em></p>
                            ');
                            $this->email->send();

                            if($system_name['quick_email_reply'] == ''){
                                $msg = '
                                    <p>'.$input_data['partner_name'].',</p>
                                    <p>Thank you for your partnership request with <em>'.$system_name['system_name'].'.<em> Our team will review it and take the necessary action shortly.</p>
                                    <p>Best regards,<br><em>'.$system_name['system_name'].' Team.<em></p>
                                ';
                            }else{
                                $msg = $system_name['quick_email_reply'];
                            }

                            // Email configuration
                            $email_config = array(
                                'protocol'     => 'smtp',
                                'smtp_host'    => 'mail.samexsaffco.com',
                                'smtp_port'    => 587,
                                'smtp_user'    => $email,      // your SMTP username
                                'smtp_pass'    => $email_key,  // your SMTP password
                                'mailtype'     => 'html',
                                'charset'      => 'utf-8',
                                'newline'      => "\r\n",
                                'smtp_crypto'  => 'tls'
                            );

                            $this->email->initialize($email_config);
                            $this->email->from($email, $system_name['system_name']);
                            // $this->email->to('hakimbuyondo@gmail.com');
                            $this->email->to($input_data['email']);
                            $this->email->subject('PARTNERSHIP REQUEST SENT');
                            $this->email->message($msg);
                            $this->email->send();
                            redirect('partners/become_partner');
                    }else{
                        // $data = die('Catch is invalid');
                        // return $this->partner($catch_error);
                        die('Faild');
                    }
                    
            }

      }