<?php

    class Main extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('main_mdl');
            // $this->load->model('database/events_db');
        }

        // Load main View
        public function index(){
            $data['title'] = "";
            $data['recent_events'] = $this->main_mdl->get_recent_events('tbl_events', 'event_id', 6);
            if(!empty($data['recent_events'])):
                $data['title'] = "Current and Incoming Events";
            else:
                $data['title'] = "No Active or Incoming Events";
            endif;
            $this->load->view('templates/header', $data);
            $this->load->view('main', $data);
            $this->load->view('templates/footer', $data);
        }



        // Book Ticket
        public function book_ticket(){

            // Log out logged in
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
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
                
                $this->load->view('templates/header', $data);
                $this->load->view('edit_profile', $data);
                $this->load->view('templates/footer', $data);
                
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
                        redirect($_SERVER['HTTP_REFERER']);
                }else{
                    $this->session->set_flashdata('please_subscribe', 'To perform this action you will have to subscribe first ...');
                    redirect('subscriptions');
                }
            }

        }
        
    }