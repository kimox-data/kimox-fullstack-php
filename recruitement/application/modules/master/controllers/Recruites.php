<?php

      class Recruites extends Swift{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Load all recruites data
            public function index(){

                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }


                $this->load->model('recruites_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories

                $data['title'] = "Recruites List";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Recruites";
                $data['refresh'] = base_url('master/recruites');
                $data['page_title'] = strtoupper($data['system']['system_name']." | RECRUITES");
                $data['page_icon'] = "pe-7s-users";

                $data['jobs'] = $this->recruites_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_our_countries'); // Get Our Countries data
                $data['recruites'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_recruites');// Get recruites data
                $data['wide_recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites'); // Get recruites data for everywhere
                $data['countries'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_countries');// Get countries data
                $data['education'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_education');// Get education data
                $data['categories'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_categories');// Get categories data
                $data['companies'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_companies');// Get companies data



                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('recruites/recruites', $data);
                $this->load->view('swift_templates/views/footer', $data);
            }

            // Load one recruite data
            public function view($id){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('recruites_mdl'); // Load the model
                $data['system'] = $this->system_changes(); // Load System changes
                $data['job_categories'] = $this->get_job_categories(); // Get job categories


                $data['jobs'] = $this->recruites_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
                $data['our_countries'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_our_countries'); // Get Our Countries data
                $data['todo_list'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_todo_list');
                $data['countries'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_countries');
                $data['education'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_education');
                $data['categories'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_categories');// Get categories data
                $data['companies'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_companies');// Get companies data
                $data['wide_recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites');
                $data['recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites');// Get recruites data by ID
                $data['paid_amount'] = $this->recruites_mdl->get_and_sum_recruites_payments('tbl_master_pay', 'paid_amount', 'rec_id', $id);// Get pay data by ID
                $data['balance'] = $this->recruites_mdl->get_and_sum_recruites_payments('tbl_master_pay', 'balance', 'rec_id', $id);// Get balance data by ID
                $data['recruite'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_recruites', 'rec_id', $id);// Get recruites data by ID
                $data['transfer_history'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_transfers', 'rec_id', $id);// Get transfers data by ID
                $data['payment_history'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_pay');// Get recruites data by ID
                $data['certificates'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_certificates', 'rec_id', $id);// Get certificates data by ID
                $data['host'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_hosts', 'rec_id', $id);// Get certificates data by ID
                

                $data['title'] = "Recruite";
                $data['sub_title'] = $data['system']['system_name']." Web Application / Recruite View";
                $data['refresh'] = base_url('master/recruites/view/'.$data['recruite']['rec_id']);
                $data['page_title'] = strtoupper($data['system']['system_name']." | RECRUITE | VIEW");
                $data['page_icon'] = "pe-7s-user";

                    if(empty($data['recruite'])){
                        redirect('master/errors/error_503');
                    }else{

                        $this->load->view('swift_templates/views/header', $data);
                        $this->load->view('recruites/recruite_view', $data);
                        $this->load->view('swift_templates/views/footer', $data);

                    }


            }

            
            // Load one recruite data
            public function payment_history($id){

                    // Log push user out if not logged in
                    if(!$this->session->userdata('master_logged_in')){
                        redirect('master_users/login');
                    }

                    // Log push user out if not logged in
                    if(!$this->session->userdata('user_access') == 1){
                        redirect('master_users/login');
                    }


            $this->load->model('recruites_mdl'); // Load the model
            $data['system'] = $this->system_changes(); // Load System changes
            $data['job_categories'] = $this->get_job_categories(); // Get job categories

            $data['payments'] = $this->recruites_mdl->get_payment_history('tbl_master_pay', 'rec_id', $id);// Get payments data by ID

            $data['jobs'] = $this->recruites_mdl->join_jobs_and_our_coutries('tbl_master_jobs'); // Get Jobs data
            $data['our_countries'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_our_countries'); // Get Our Countries data
            $data['todo_list'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_todo_list');
            $data['countries'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_countries');
            $data['education'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_education');
            $data['categories'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_categories');// Get categories data
            $data['companies'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_companies');// Get companies data
            $data['wide_recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites');
            $data['recruites'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_recruites');// Get recruites data by ID
            $data['paid_amount'] = $this->recruites_mdl->get_and_sum_recruites_payments('tbl_master_pay', 'paid_amount', 'rec_id', $id);// Get pay data by ID
            $data['balance'] = $this->recruites_mdl->get_and_sum_recruites_payments('tbl_master_pay', 'balance', 'rec_id', $id);// Get balance data by ID
            $data['recruite'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_recruites', 'rec_id', $id);// Get recruites data by ID
            $data['transfer_history'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_transfers', 'rec_id', $id);// Get transfers data by ID
            $data['payment_history'] = $this->recruites_mdl->get_recruites_data_nomally('tbl_master_pay');// Get recruites data by ID
            $data['certificates'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_certificates', 'rec_id', $id);// Get certificates data by ID


            $data['title'] = "Payment History";
            $data['sub_title'] = $data['system']['system_name']." Web Application / Payment History";
            $data['refresh'] = base_url('master/recruites/payment_history/'.$data['recruite']['rec_id']);
            $data['page_title'] = strtoupper($data['system']['system_name']." | PAYMENT | HISTORY");
            $data['page_icon'] = "pe-7s-user";



                $this->load->view('swift_templates/views/header', $data);
                $this->load->view('recruites/payment_history', $data);
                $this->load->view('swift_templates/views/footer', $data);



            }

            // Enroll / Recruite
            public function enroll(){

                $from_public = $this->input->post('from_public');
                                if($from_public == 0){
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('master_logged_in')){
                                        redirect('master_users/login');
                                    }
                    
                                    // Log push user out if not logged in
                                    if(!$this->session->userdata('user_access') == 1){
                                        redirect('master_users/login');
                                    }
                                }

                $this->load->model('recruites_mdl'); // Load the model
                $system_name = $this->recruites_mdl->get_system_data('tbl_master_settings');
                $from_public = $this->input->post('from_public');

                if($from_public == 1){
                    $data['val'] = 'show';
                    $catch = $this->input->post('catch');
                    $answer = $this->input->post('answer');
                    if($catch != $answer){
                        $this->session->set_flashdata('wrong_answer', 'The answer provided is wrong, please try again...');
                        redirect($_SERVER['HTTP_REFERER'], $data);
                    }
                }

                //  Upload Recruite Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/recruites_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'recimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $recruite_img = "avt.png";
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $recruite_img = $config['file_name'];

                    }

                    // echo $data['employees']['emp_id'];
                    $this->load->model('recruites_mdl');
                    $this->recruites_mdl->enroll_recruite('tbl_master_recruites', $recruite_img);
                    // Set Flash Message
                    $this->session->set_flashdata('rec_enrolled', 'Recruite has been Enrolled Successfully...');

                    // Load email library
                    $this->load->library('email');
                    $email_key = "info@2024";
                    $email = "info@robinson-recruitment.com";
        
        
                        // Email configuration
                        $email_config = array(
                            'protocol'     => 'smtp',
                            'smtp_host'    => 'tls://robinson-recruitment.com',
                            'smtp_port'    => 465,
                            'smtp_user'    => $email,      // your SMTP username
                            'smtp_pass'    => $email_key,  // your SMTP password
                            'mailtype'     => 'html',
                            'charset'      => 'utf-8',
                            'newline'      => "\r\n",
                            'smtp_timeout' => 30,
                            // 'smtp_crypto'  => 'tls'
                        );
                
                        $this->email->initialize($email_config);
                        $this->email->from($email, $system_name['system_name']);
                        $this->email->to($system_name['quick_email']);
                        $this->email->subject('CANDIDATE ENROLD');


                    if($from_public == 0){
                        $this->email->message('
                                <p><em> Swift Management System,<em></p>
                                <p>A new user have been successfully registered through the <em>Swift Management System.<em></p>
                                <p>Thank you for using Swift to streamline your recruitment process.</p>
                                <p>Best regards,<br><em>Swift Management System<em></p>
                            ');
                            $this->email->send();
                        redirect('master/recruites');
                    }else{
                        $gender = $this->input->post('gender');
                        $candidate_email = $this->input->post('email');
                        $first_name = $this->input->post('first_name');
                        $last_name = $this->input->post('last_name');
                        $this->email->message('
                            <p><em> Swift Management System,<em></p>
                            <p>A new user have registered in the <em>Swift Management System.<em></p>
                            <p>You can log in to your dashboard to view the candidate’s details and manage their profile.</p>
                            <p>Thank you for using Swift to streamline your recruitment process.</p>
                            <p>Best regards,<br><em>Swift Management System<em></p>
                        ');
                        $this->email->send();
                        if($gender == "Male"){
                            $gdr = "Mr. ";
                        }elseif($gender == "Female"){
                            $gdr = "Ms. ";
                        }else{
                            $gdr = "";
                        }
                        if($system_name['quick_email_reply'] == ''){
                            $msg = '
                                    <p>'.$gdr.$first_name.' '.$last_name.',</p>
                                    <p>Thank you for registering with <em>'.$system_name['system_name'].'.<em> Your details have been received, and our team will contact you shortly for more info. THANK YOU.</p>
                                    <p>Best regards,<br><em>'.$system_name['system_name'].': Team.<em></p>
                                ';
                        }else{
                            $msg = '<p>' . $gdr . ' ' . $first_name . ' ' . $last_name . ',</p><br>' .
                            $system_name['quick_email_reply'];
                                
                        }

                        $this->email->initialize($email_config);
                        $this->email->from($email, $system_name['system_name']);
                        // $this->email->to('hakimbuyondo@gmail.com');
                        $this->email->to($candidate_email);
                        $this->email->subject('WE HAVE RECEIVED YOUR INFO');
                        $this->email->message($msg);
                        $this->email->send();
                        $this->session->set_flashdata('enrolled', 'Thank you for Enrolling with us, your details have been have been received...');
                        redirect('master');
                    }
                    
            }

            // Update / Recruite
            public function update($photo = FALSE){

                            // Log push user out if not logged in
                            if(!$this->session->userdata('master_logged_in')){
                                redirect('master_users/login');
                            }
            
                            // Log push user out if not logged in
                            if(!$this->session->userdata('user_access') == 1){
                                redirect('master_users/login');
                            }


                $this->load->model('recruites_mdl'); // Load the model

                    
                //  Upload Recruite Image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./master_assets/assets/files/img/recruites_img/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'recimg.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $recruite_img = $photo;
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $recruite_img = $config['file_name'];

                    }

                    // echo $data['employees']['emp_id'];
                    $this->load->model('recruites_mdl');
                    $this->recruites_mdl->update_recruite('tbl_master_recruites', $recruite_img);
                    // Set Flash Message
                    $this->session->set_flashdata('rec_updated', 'Recruite has been Updated Successfully...');
                    redirect('master/recruites');
            }

            // Delete Recruite
            public function delete($rec_id, $rec_image = FALSE){

                                // Log push user out if not logged in
                                if(!$this->session->userdata('master_logged_in')){
                                    redirect('master_users/login');
                                }
                
                                // Log push user out if not logged in
                                if(!$this->session->userdata('user_access') == 1){
                                    redirect('master_users/login');
                                }


                $this->load->model('recruites_mdl'); // Load the model
                $file = "master_assets/assets/files/img/recruites_img/".$rec_image;
                if(file_exists($file) and $rec_image != 'avt.png'){
                    unlink($file);
                }
                
                $this->recruites_mdl->delete_recruite('tbl_master_recruites', 'rec_id', $rec_id);
                $this->recruites_mdl->delete_recruite('tbl_master_certificates', 'rec_id', $rec_id);
                $this->delete_file_from_directory($rec_id);
                // Set Flash Message
                $this->session->set_flashdata('rec_deleted', 'Recruite has been Deleted Successfully...');
                redirect('master/recruites');
            }

            // Delete File from the directory
            public function delete_file_from_directory($rec_id){

                        // Log push user out if not logged in
                        if(!$this->session->userdata('master_logged_in')){
                            redirect('master_users/login');
                        }
    
                        // Log push user out if not logged in
                        if(!$this->session->userdata('user_access') == 1){
                            redirect('master_users/login');
                        }

                $data['certificates'] = $this->recruites_mdl->get_recruites_data_other('tbl_master_certificates', 'rec_id', $rec_id);// Get certificates data by ID
                if(file_exists('./master_assets/assets/files/certificates/recruite_cv/'.$data['certificates']['certificate_title'])){
                    unlink('./master_assets/assets/files/certificates/recruite_cv/'.$data['certificates']['certificate_title']);
                    $this->recruites_mdl->delete_recruite('tbl_master_certificates', 'rec_id', $rec_id);
                }else{
                    $this->recruites_mdl->delete_recruite('tbl_master_certificates', 'rec_id', $rec_id);
                }
            }
      }