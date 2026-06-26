<?php

    class Companies extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('companies_mdl');
        }

        // companies / Main View
        public function my_company($company_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $data['title'] = "Companies View";
            $data['companies'] = $this->companies_mdl->get_companies('tbl_companies');
            $data['users'] = $this->companies_mdl->get_companies('tbl_users');
            $data['company'] = $this->companies_mdl->get_companies('tbl_companies', 'company_id', $company_id);
            // $data['my_posts'] = array_slice(array_reverse($this->companies_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            // $data['experience'] = $this->companies_mdl->get_companies('tbl_experience', 'user_id', $user_id);
            // $data['education'] = $this->companies_mdl->get_companies('tbl_education', 'user_id', $user_id);
            // $data['count_friends'] = $this->companies_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            // $data['check_friend'] = $this->companies_mdl->check_friend('tbl_friends', $user_id);
            // $data['get_status'] = $this->companies_mdl->get_status('tbl_friends', $user_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['my_company_subscription'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('my_company', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // View Company Profile
        public function company_profile($company_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('company_logged_in') and !$this->session->userdata('logged_in')){
                redirect('');
            }

            $data['get_count'] = $this->companies_mdl->get_companies('tbl_companies', 'company_id', $company_id);

                $company_data = array('number_of_views' => $data['get_count']['number_of_views']+1);
                $this->companies_mdl->add_views_by_one('tbl_companies', 'company_id', $company_id, $company_data);

            $data['title'] = "Companies View";
            $data['companies'] = $this->companies_mdl->get_companies('tbl_companies');
            $data['users'] = $this->companies_mdl->get_companies('tbl_users');
            $data['company'] = $this->companies_mdl->get_companies('tbl_companies', 'company_id', $company_id);
            // $data['user_posts'] = array_slice(array_reverse($this->companies_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            // $data['experience'] = $this->companies_mdl->get_companies('tbl_experience', 'user_id', $user_id);
            // $data['education'] = $this->companies_mdl->get_companies('tbl_education', 'user_id', $user_id);
            // $data['count_friends'] = $this->companies_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            // $data['check_friend'] = $this->companies_mdl->check_friend('tbl_friends', $user_id);
            // $data['get_status'] = $this->companies_mdl->get_status('tbl_friends', $user_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            // Checking for company subscription
            $data['count_company_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $company_id);
            $data['my_company_subscription'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));
            $data['my_subscription'] = $this->subscriptions_mdl->get_subscriptions_user('tbl_users_subscriptions', $this->session->userdata('user_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('company_profile', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // companies data edit
        public function edit_company($company_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $camp = $this->session->userdata('company_id');
            $data['title'] = "Companies View";
            $data['users'] = $this->companies_mdl->get_companies('tbl_users');
            $data['countries'] = $this->companies_mdl->get_companies('tbl_countries');
            $data['company_categories'] = $this->companies_mdl->get_companies('tbl_company_categories');
            $data['company'] = $this->companies_mdl->get_companies('tbl_companies', 'company_id', $camp);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            // Checking for company subscription
            $data['count_company_subscriptions'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $camp);
            // $data['company_subscription_data'] = $this->subscriptions_mdl->get_all_subscriptions('tbl_companies_subscriptions','company_subscription_id', $this->session->userdata('company_id'));

            $this->load->view('main_temp/header', $data);
            $this->load->view('edit_company', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // Update Company Profile
        public function update_company($company_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $data['title'] = "Companies Edit";
            $data['users'] = $this->companies_mdl->get_companies('tbl_users');
            $data['countries'] = $this->companies_mdl->get_companies('tbl_countries');
            $data['company'] = $this->companies_mdl->get_companies('tbl_companies', 'company_id', $company_id);

            // $this->form_validation->set_rules('company_email', 'Company Email', 'required|valid_email');
            // $this->form_validation->set_rules('company_name', 'Company Name', 'required');
            // $this->form_validation->set_rules('company_role', 'Company Role', 'required');
            // $this->form_validation->set_rules('company_description', 'Company Description', 'required');
            // // $this->form_validation->set_rules('company_website', 'Company Website', 'required');
            // $this->form_validation->set_rules('company_address', 'Company Address', 'required');
            // $this->form_validation->set_rules('company_phone', 'Company Phone', 'required');
            // // $this->form_validation->set_rules('company_phone_2', 'Company Phone 2', 'required');
            // // $this->form_validation->set_rules('company_facebook_link', 'Company Facebook', 'required');
            // $this->form_validation->set_rules('number_of_employees', 'Number of Employees', 'required');
            // $this->form_validation->set_rules('number_of_departments', 'Number of Departments', 'required');

            // if($this->form_validation->run() == FALSE)
            // {
            //     redirect($_SERVER['HTTP_REFERER']);
            // }else
            // {

                // $show_posts     = $this->input->post('show_posts');
                // $company_id        = $this->session->userdata('company_id');
                $image    = $this->input->post('img');

                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/companies/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYCompanyImage.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $company_image = $image;
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $company_image = $config['file_name'];

                    }
                    $this->companies_mdl->update_company('tbl_companies', 'company_id', $company_image, $company_id);
                    // Set Flash Message
                    $this->session->set_flashdata('company_updated', 'Company profile has been updated Successfully...');
                    // redirect('users/company_logout');
                    redirect($_SERVER['HTTP_REFERER']);

            // }

        }


        // Change Company password 
        public function update_company_password(){

            $current_password = $this->session->userdata('password');
            $company_id = $this->session->userdata('company_id');
            $old_password = md5($this->input->post('old_password'));
            $new_password = $this->input->post('new_password');
            $confirm_new_password = $this->input->post('confirm_new_password');

            $data['result'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));
            if($data['result'] > 0){

                if($old_password != $current_password){
                    $this->session->set_flashdata('old_password_error', 'Unable to change the password, you provided the wrong old password ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }elseif($new_password != $confirm_new_password){
                    $this->session->set_flashdata('passwords_dont_match', 'Unable to change the password, The new password and the Confirm password fields did not match ...');
                    redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $data = array('password' => md5($new_password), 'normal_password' => $new_password);
                    $this->companies_mdl->update_company_password('tbl_companies', 'company_id', $company_id, $data);
                    $this->session->set_flashdata('company_password_changed', 'Your Password was updated Successfully ...');
                    redirect('users/company_logout');
                }
            }else{
                redirect('subscriptions');
            }
        }

        // Change theme
        public function theme($theme){
            $my_id = $this->session->userdata('company_id');
            if($theme == 'light'){
                $thm = 'style_light';
            }else{
                $thm = 'style';
            }
            $data = array(
                'company_style' => $thm,
            );
            $this->companies_mdl->theme('tbl_companies', 'company_id', $my_id, $data);
            $this->session->set_userdata('company_style', $thm);
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Show or hide content from here
        public function show_or_hide_content(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('');
            }

            $data['result'] = $this->subscriptions_mdl->get_subscriptions_company('tbl_companies_subscriptions', $this->session->userdata('company_id'));
            if($data['result'] > 0){

                $my_id = $this->session->userdata('company_id');
                $colum = $this->input->post('colum');
                $content = $this->input->post('content');
                $table_name = "tbl_companies";
                $column_name = "company_id";
                $col = "show_company_".$colum;

                $data = array(
                    $col => $content,
                );

                $this->companies_mdl->show_or_hide_content($table_name, $column_name, $my_id, $data);
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                $this->session->set_flashdata('please_subscribe', 'To perform this action you will have to subscribe first ...');
                redirect('subscriptions');
            }
        }



        // Upload a post
        public function update_companies($user_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('company_logged_in')){
                redirect('');
            }

            $data['title'] = "companies View";
            $data['users'] = $this->companies_mdl->get_companies('tbl_users');
            $data['user_companies'] = $this->companies_mdl->get_companies('tbl_users', 'user_id', $user_id);
            $data['my_posts'] = array_slice(array_reverse($this->companies_mdl->get_user_posts('tbl_posts', 'user_id', $user_id)), 0, 2);
            $data['experience'] = $this->companies_mdl->get_companies('tbl_experience', 'user_id', $user_id);
            $data['education'] = $this->companies_mdl->get_companies('tbl_education', 'user_id', $user_id);
            $data['count_friends'] = $this->companies_mdl->count_friends('tbl_friends', 'friend_id', $this->session->userdata('user_id'), 'status', 'Friends');
            $data['check_friend'] = $this->companies_mdl->check_friend('tbl_friends', $user_id);
            $data['get_status'] = $this->companies_mdl->get_status('tbl_friends', $user_id);

            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('first_name', 'First Name', 'required');
            $this->form_validation->set_rules('last_name', 'Last Name', 'required');
            $this->form_validation->set_rules('birth_date', 'Birth Date', 'required');

            if($this->form_validation->run() == FALSE)
            {

                // Global data
                $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');

                $this->load->view('templates/header', $data);
                $this->load->view('my_companies', $data);
                $this->load->view('templates/footer', $data);
                
            }else
            {

                $show_posts     = $this->input->post('show_posts');
                $user_id        = $this->session->userdata('user_id');
                $image    = $this->input->post('img');

                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/users/companies/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['encrypt_name']  = TRUE;
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'HEYUsercompaniesImage.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $company_image = $image;
                    }else{
                        
                        $file = "assets/img/users/profile/".$image;
                        if(file_exists($file) && $file != "assets/img/users/profile/no_image.jpg"){
                            unlink($file);
                        }
                        $upload_data = $this->upload->data();
                        $company_image = $upload_data['file_name'];
                    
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
                    $this->companies_mdl->update_companies('tbl_users', 'user_id', $company_image, $user_id);
                    // Set Flash Message
                    $this->session->set_flashdata('company_updated', 'Company profile has been updated Successfully...');
                    redirect('');

            }

        }


        // Change password 
        public function update_password(){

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
                $data = array('password' => md5($new_password));
                $this->companies_mdl->update_password('tbl_users', 'user_id', $user_id, $data);
                $this->session->set_flashdata('password_changed', 'Your Password was updated Successfully ...');
                redirect('');
            }
        }



    }