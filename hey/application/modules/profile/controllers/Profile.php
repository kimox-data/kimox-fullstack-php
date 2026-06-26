<?php

    class Profile extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('profile_mdl');

            $mail_lib = $this->load->library('email');
        }

        // profile / Main View
        public function my_profile($user_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $data['title'] = "Profile View";
            $data['users'] = $this->profile_mdl->get_profile('tbl_users');
            $data['user_profile'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);
            $data['my_posts'] = array_slice(array_reverse($this->profile_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            $data['experience'] = $this->profile_mdl->get_experience_and_education('tbl_experience', 'user_id', $user_id);
            $data['education'] = $this->profile_mdl->get_experience_and_education('tbl_education', 'user_id', $user_id);
            $data['count_friends'] = $this->profile_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            $data['check_friend'] = $this->profile_mdl->check_friend('tbl_friends', $user_id);
            $data['get_status'] = $this->profile_mdl->get_status('tbl_friends', $user_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            
            $this->load->view('main_temp/header', $data);
            $this->load->view('my_profile', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // Profile data edit
        public function edit_profile($user_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $data['title'] = "Profile View";
            $data['users'] = $this->profile_mdl->get_profile('tbl_users');
            $data['countries'] = $this->profile_mdl->get_profile('tbl_countries');
            $data['user_profile'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);
            $data['my_posts'] = array_slice(array_reverse($this->profile_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            $data['experience'] = $this->profile_mdl->get_profile('tbl_experience', 'user_id', $user_id);
            $data['education'] = $this->profile_mdl->get_profile('tbl_education', 'user_id', $user_id);
            $data['count_friends'] = $this->profile_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            $data['check_friend'] = $this->profile_mdl->check_friend('tbl_friends', $user_id);
            $data['get_status'] = $this->profile_mdl->get_status('tbl_friends', $user_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            // Checking for company subscription
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));
            
            $this->load->view('main_temp/header', $data);
            $this->load->view('edit_profile', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // profile / user View
        public function user_profile($user_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $data['get_count'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);

                $user_data = array('count_views' => $data['get_count']['count_views']+6);
                $this->profile_mdl->add_views_by_one('tbl_users', 'user_id', $user_id, $user_data);

            $data['title'] = "Profile View";
            $data['users'] = $this->profile_mdl->get_profile('tbl_users');
            $data['companies'] = $this->profile_mdl->get_profile('tbl_companies');
            $data['user_profile'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);
            $data['user_posts'] = array_slice(array_reverse($this->profile_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 5);
            $data['experience'] = $this->profile_mdl->get_experience_and_education('tbl_experience', 'user_id', $user_id);
            $data['education'] = $this->profile_mdl->get_experience_and_education('tbl_education', 'user_id', $user_id);
            $data['count_friends'] = $this->profile_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            $data['check_friend'] = $this->profile_mdl->check_friend('tbl_friends', $user_id);
            $data['get_status'] = $this->profile_mdl->get_status('tbl_friends', $user_id);

                // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['count_user_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));
            $data['count_company_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));
            
            $this->load->view('main_temp/header', $data);
            $this->load->view('user_profile', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // Show or hide content from here
        public function show_or_hide_content(){

            // Checking for user subscription
            $data['result'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));
            if($data['result'] > 0){

                $my_id = $this->session->userdata('user_id');
                $colum = $this->input->post('colum');
                $content = $this->input->post('content');
                $table_name = "tbl_users";
                $column_name = "user_id";
                $col = "show_".$colum;

                $data = array(
                    $col => $content,
                );

                $this->profile_mdl->show_or_hide_content($table_name, $column_name, $my_id, $data);
                $this->session->set_userdata('show_'.$colum, $content);
                if(strtolower($content) == 'hide'):
                    $this->session->set_flashdata('hide_data', ucfirst($colum).' Have been set to <b>hide</b> mode ...');
                else:
                    $this->session->set_flashdata('show_data', ucfirst($colum).' Have been set to <b>show</b> mode ...');
                endif;
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                redirect('subscriptions');
            }
        }

        // Change theme
        public function theme($theme){
            $my_id = $this->session->userdata('user_id');
            if($theme == 'light'){
                $thm = 'style_light';
            }else{
                $thm = 'style';
            }
            $data = array(
                'user_style' => $thm,
            );
            $this->profile_mdl->theme('tbl_users', 'user_id', $my_id, $data);
            $this->session->set_userdata('user_style', $thm);
            redirect($_SERVER['HTTP_REFERER']);
        }





        // Upload a post
        public function update_profile($user_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('user_logged_in')){
                redirect('');
            }

            $data['title'] = "Profile View";
            $data['users'] = $this->profile_mdl->get_profile('tbl_users');
            $data['user_profile'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);
            $data['my_posts'] = array_slice(array_reverse($this->profile_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            $data['experience'] = $this->profile_mdl->get_profile('tbl_experience', 'user_id', $user_id);
            $data['education'] = $this->profile_mdl->get_profile('tbl_education', 'user_id', $user_id);
            $data['count_friends'] = $this->profile_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            $data['check_friend'] = $this->profile_mdl->check_friend('tbl_friends', $user_id);
            $data['get_status'] = $this->profile_mdl->get_status('tbl_friends', $user_id);

            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('first_name', 'First Name', 'required');
            $this->form_validation->set_rules('last_name', 'Last Name', 'required');
            $this->form_validation->set_rules('birth_date', 'Birth Date', 'required');

            if($this->form_validation->run() == FALSE)
            {

                    // Global data
                $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
                
                $this->load->view('main_temp/header', $data);
                $this->load->view('my_profile', $data);
                $this->load->view('main_temp/footer', $data);
                
            }else
            {

                $show_posts     = $this->input->post('show_posts');
                $user_id        = $this->session->userdata('user_id');
                $image    = $this->input->post('img');

                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/users/profile/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['encrypt_name']  = TRUE;
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYUserProfileImage.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $user_image = $image;
                    }else{
                        $file = "assets/img/users/profile/".$image;
                        if(file_exists($file) && $file != "assets/img/users/profile/no_image.jpg"){
                            unlink($file);
                        }
                        $upload_data = $this->upload->data();
                        $user_image = $upload_data['file_name'];
                    
                        $source_width  = $upload_data['image_width'];
                        $source_height = $upload_data['image_height'];
                        
                        // Desired crop size
                        $crop_width  = 2400;
                        $crop_height = 2400;
                        
                        // Center point calculation
                        $x_axis = ($source_width / 2) - ($crop_width / 2);
                        $y_axis = ($source_height / 2) - ($crop_height / 2);
                        
                        // Crop config
                        $crop_config = array(
                            'image_library'  => 'gd2',
                            'source_image'   => $upload_data['full_path'],
                            'x_axis'         => $x_axis,
                            'y_axis'         => $y_axis,
                            'width'          => $crop_width,
                            'height'         => $crop_height,
                            'maintain_ratio' => FALSE
                        );

                        // $this->load->library('image_lib', $crop_config);
                        $this->load->library('image_lib');
                        $this->image_lib->initialize($crop_config);
                    
                        // ✅ THIS LINE IS MANDATORY!
                        if (!$this->image_lib->crop()) {
                            echo $this->image_lib->display_errors();
                        }
                
                        $this->image_lib->clear(); // Clear settings for next use (optional but good)

                    }
                    $this->profile_mdl->update_profile('tbl_users', 'user_id', $user_image, $user_id);
                    // Set Flash Message
                    $this->session->set_flashdata('profile_updated', 'Profile has been updated Successfully...');
                    redirect('users/logout');

            }

        }


        // Change password 
        public function update_password(){

            $user_id = $this->session->userdata('user_id');
            // Checking for user subscription
            $data['result'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $user_id);
            if($data['result'] > 0){

                $current_password = $this->session->userdata('password');
                $user_id = $this->session->userdata('user_id');
                $old_password = md5($this->input->post('old_password'));
                $new_password = $this->input->post('new_password');
                $confirm_new_password = $this->input->post('confirm_new_password');

                if($old_password != $current_password){
                    $this->session->set_flashdata('old_password_error', 'Unable to change the password, you provided the wrong old password ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }elseif($new_password != $confirm_new_password){
                    $this->session->set_flashdata('passwords_dont_match', 'Unable to change the password, The new password and the Confirm password fields did not match ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $data = array('password' => md5($new_password), 'normal_password' => $new_password);
                    $this->profile_mdl->update_password('tbl_users', 'user_id', $user_id, $data);
                    $this->session->set_flashdata('password_changed', 'Your Password was updated Successfully ...');
                    redirect('');
                }
            }else{
                $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                redirect('subscriptions');
            }
        }





        // Add experience data
        public function add_experience(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $this->form_validation->set_rules('experience_title', 'Experience Title', 'required');
            $this->form_validation->set_rules('experience_description', 'Experience Description', 'required');
            $this->form_validation->set_rules('experience_company', 'Company Name', 'required');
            $this->form_validation->set_rules('experience_start_date', 'Date From', 'required');
            $this->form_validation->set_rules('experience_end_date', 'Date To', 'required');

            if($this->form_validation->run() == FALSE)
            {

                $data['title'] = "Profile View";
                $data['users'] = $this->profile_mdl->get_profile('tbl_users');
                $data['countries'] = $this->profile_mdl->get_profile('tbl_countries');
                $data['user_profile'] = $this->profile_mdl->get_profile('tbl_users', 'user_id', $user_id);
                $data['my_posts'] = array_slice(array_reverse($this->profile_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
                $data['experience'] = $this->profile_mdl->get_profile('tbl_experience', 'user_id', $user_id);
                // $data['education'] = $this->profile_mdl->get_profile('tbl_education', 'user_id', $user_id);
                $data['count_friends'] = $this->profile_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
                $data['check_friend'] = $this->profile_mdl->check_friend('tbl_friends', $user_id);
                $data['get_status'] = $this->profile_mdl->get_status('tbl_friends', $user_id);
    
                    // Global data
                $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
                
                $this->load->view('main_temp/header', $data);
                $this->load->view('edit_profile', $data);
                $this->load->view('main_temp/footer', $data);
                
            }else
            {

                $user_id = $this->session->userdata('user_id');

                // Checking for user subscription
                $data['result'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $user_id);
                if($data['result'] > 0){

                    //  Upload Post image
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/user_files/experience/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYExperienceFile.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $exp_file = 'no_exp_file.png';
                        }else{
                            
                            $data = array('upload_data' => $this->upload->data());
                            $exp_file = $config['file_name'];

                        }
                        $this->profile_mdl->add_experience('tbl_experience', $exp_file, $user_id, $ext);
                        // Set Flash Message
                        // $this->session->set_flashdata('profile_updated', 'Profile has been updated Successfully...');
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_flashdata('experience_added', 'Experience data added successfully ...');
                        redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                    redirect('subscriptions');
                }
            }

        }


        // Add education data
        public function add_education(){

            // Log push user out if not logged in
            if(!$this->session->userdata('user_logged_in')){
                redirect('');
            }

            $this->form_validation->set_rules('school_name', 'School Name', 'required');
            $this->form_validation->set_rules('edu_description', 'Education Description', 'required');
            $this->form_validation->set_rules('school_start_date', 'Date From', 'required');
            $this->form_validation->set_rules('school_end_date', 'Date To', 'required');

            if($this->form_validation->run() == FALSE)
            {

                redirect($_SERVER['HTTP_REFERER']);
                
            }else
            {

                $user_id = $this->session->userdata('user_id');

                // Checking for user subscription
                $data['result'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $user_id);
                if($data['result'] > 0){

                    //  Upload Post image
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/user_files/education/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'CareerEducationFile.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $edu_file = 'no_edu_file.png';
                        }else{
                            
                            $data = array('upload_data' => $this->upload->data());
                            $edu_file = $config['file_name'];

                        }
                        $this->profile_mdl->add_education('tbl_education', $edu_file, $user_id, $ext);
                        // Set Flash Message
                        // $this->session->set_flashdata('profile_updated', 'Profile has been updated Successfully...');
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_flashdata('education_added', 'Education data added successfully ...');
                        redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $this->session->set_flashdata('please_subscribe', 'Subscription required to continue with this action ...');
                    redirect('subscriptions');
                }

            }

        }


        // Delete Experience data
        public function delete_experience($exp_id){
            $this->profile_mdl->delete_experience('tbl_experience', 'experience_id', $exp_id);
            $this->session->set_userdata('user_logged_in', TRUE);
            $this->session->set_flashdata('experience_deleted', 'Experience data was deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete Education data
        public function delete_education($edu_id){
            $this->profile_mdl->delete_education('tbl_education', 'education_id', $edu_id);
            $this->session->set_userdata('user_logged_in', TRUE);
            $this->session->set_flashdata('education_deleted', 'Education data was deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }


        public function send_reminders() {
            // $this->load->library('email', $config);

            $users = $this->profile_mdl->get_users_due_for_reminder();


            $email_key = "Code.Freelance@laravel.career";
            $email = "career@kimox.net";
            $admin_mail = "hakimbuyondo@gmail.com";
            $host = "ssl://mail.kimox.net";
            
            $mail_lib;
            $config = array(
                'protocol'  => 'smtp',
                'smtp_host' => $host,
                'smtp_port' => 465,
                'smtp_user' => $email,
                'smtp_pass' => $email_key,
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'newline'   => "\r\n",
                // 'smtp_crypto' => 'tls'
            );
        
            $this->load->library('email', $config);
            $this->email->initialize($config);
        
        
            foreach ($users as $user) {
                $this->email->clear(TRUE);
                $this->email->from($email, 'CAREER HQ');
                $this->email->to($user->email);
                $this->email->subject('SUBSCRIPTION REMINDER to CAREER HQ');
            
                $message = "Hello " . $user->first_name . ' ' . $user->last_name . ",<br><br>";
                $message .= "We noticed you haven't subscribed yet. Don’t miss out on new job opportunities and exclusive offers.<br><br>";
                $message .= "<strong><a href='" . base_url() . "'>Click here to subscribe</a></strong><br><br>";
                $message .= "Regards,<br>CAREER HQ Team";
            
                $this->email->message($message);
            
                if ($this->email->send()) {
                    $this->profile_mdl->update_last_reminder('tbl_users', 'user_id', $user->user_id);
                    $this->session->set_flashdata('subscription_reminder_sent', 'Subscription reminder was sent successfully ...');
                } else {
                    // echo 'Failed to send reminder email to ' . $user->email . '<br>';
                    $this->session->set_flashdata('subscription_reminder_not_sent', 'Failed to send reminder email to'.$user->email.' ...');
                    echo $this->email->print_debugger();
                    exit;  // stops script to see the error clearly
                }
            }
        
            // Count total reminders sent
            $total_reminded = count($users);

            if($total_reminded > 0){
                // Prepare admin summary message
                $summary_message = "Hello 'HEY' Admin,<br><br>";
                $summary_message .= "You have successfully reminded <strong>$total_reminded user(s)</strong> to subscribe on <strong> on " . date('Y-M-d H:i:s') . "</strong>.<br><br>";
                $summary_message .= "Regards,<br>CAREER HQ System";

                // Send email to admin
                $this->email->from($email, 'CAREER HQ');
                $this->email->to($admin_mail);
                $this->email->subject('Subscription Reminder Summary');
                $this->email->message($summary_message);
                $this->email->send(); // Optional: you can add `if` to confirm it sent

                $this->session->set_flashdata('users_reminded', 'You have successfully reminded' . $total_reminded . 'user(s) to subscribe...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                // Prepare admin summary message
                $summary_message = "Hello 'CAREER HQ' Admin,<br><br>";
                $summary_message .= "You can\'t remind users at this time to subscribe on <strong>" . date('Y-M-d H:i:s') . "</strong>.<br><br>";
                $summary_message .= "The reminder was set to every after 24 hours<br>";
                $summary_message .= "Regards,<br>CAREER HQ System";

                // Send email to admin
                $this->email->from($email, 'CAREER HQ');
                $this->email->to($admin_mail);
                $this->email->subject('Subscription Reminder Summary');
                $this->email->message($summary_message);
                $this->email->send(); // Optional: you can add `if` to confirm it sent

                $this->session->set_flashdata('no_users_reminded', 'The reminder was set to be every after 24 hours...');
                redirect($_SERVER['HTTP_REFERER']);
            }


        }

    }