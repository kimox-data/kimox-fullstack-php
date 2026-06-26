<?php

    class Main extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('main_mdl');
        }

        // main / Main View
        public function index(){

            // Log user out if not logged in
            // if(!$this->session->userdata('logged_in')){
            //     redirect('users/login');
            // }

            // Capture
            $data['get_catch'] = $this->users_mdl->catches();

            $data['title'] = "Explore Posibilities";
            $data['users'] = $this->main_mdl->get_users('tbl_users');
            $data['jobs_data'] = $this->jobs_mdl->get_jobs('tbl_jobs');
            $data['companies'] = $this->main_mdl->get_users('tbl_companies');
            $data['posts'] = array_slice(array_reverse($this->main_mdl->get_posts('tbl_posts')), 0, 5);
            $data['friends'] = $this->main_mdl->get_friends('tbl_friends');
            $data['count_companies'] = $this->main_mdl->count_table_rows('tbl_companies');
            $data['count_users'] = $this->main_mdl->count_table_rows('tbl_users');

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
            $data['countries'] = $this->main_mdl->get_countries('tbl_countries');

            // Counts
            $data['count_users'] = $this->main_mdl->count_users('tbl_users');
            $data['count_jobs'] = $this->main_mdl->count_users('tbl_jobs');
            $data['count_countries'] = $this->main_mdl->count_countries('tbl_countries');
            $data['count_companies'] = $this->main_mdl->count_companies('tbl_companies');


            $this->load->view('main_temp/header', $data);
            $this->load->view('main', $data);
            $this->load->view('main_temp/footer', $data);
        }


        // // Upload a post
        // public function upload_post(){

        //     // Log user out if not logged in
        //     if(!$this->session->userdata('user_logged_in')){
        //         redirect('users/login');
        //     }

        //     $data['users'] = array_slice($this->main_mdl->get_users('tbl_users'), 0, 10);
        //     $data['posts'] = array_slice(array_reverse($this->main_mdl->get_posts('tbl_posts')), 0, 5);

        //     $this->form_validation->set_rules('post_description', 'Post Description', 'required');

        //     if($this->form_validation->run() == FALSE)
        //     {

        //         $this->load->view('templates/header', $data);
        //         $this->load->view('main', $data);
        //         $this->load->view('templates/footer', $data);
                
        //     }else
        //     {

        //         // $post_decision = $this->input->post('post_description');
        //         $privacy = $this->input->post('privacy');
        //         $user_id = $this->session->userdata('user_id');
                
        //         // Upload Post image
        //         $pic = explode('.', $_FILES['userfile']['name']);
        //         $ext = end($pic);
                
        //         $config['upload_path'] = "./assets/img/posts/";
        //         $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
        //         $config['max_size'] = "100000";
        //         $config['max_width'] = "100000";
        //         $config['max_height'] = "100000";
        //         $config['encrypt_name']  = TRUE;
        //         $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'heyPostImage.').$ext;
                
        //         $this->load->library('upload', $config);
                
        //         if (!$this->upload->do_upload()) {
        //             $errors = array('error' => $this->upload->display_errors());
        //             $post_image = "no_image";
        //         } else {
        //             $upload_data = $this->upload->data();
        //             $post_image = $upload_data['file_name'];
                
        //             // Crop Configuration
        //             $crop_config = array(
        //                 'image_library'  => 'gd2',
        //                 'source_image'   => $upload_data['full_path'],
        //                 'x_axis'         => 800 / 2,
        //                 'y_axis'         => 400 / 2,
        //                 'width'          => 800,
        //                 'height'         => 400,
        //                 'maintain_ratio' => FALSE,
        //             );
                
        //             // $this->load->library('image_lib', $crop_config);
        //             $this->load->library('image_lib');
        //             $this->image_lib->initialize($crop_config);
                
        //             // ✅ THIS LINE IS MANDATORY!
        //             if (!$this->image_lib->crop()) {
        //                 echo $this->image_lib->display_errors();
        //             }
                
        //             $this->image_lib->clear(); // Clear settings for next use (optional but good)
        //         }
                
        //         // Save post info
        //         $this->main_mdl->upload_post('tbl_posts', $post_image, $user_id);
                
        //         // Set Flash Message
        //         $this->session->set_flashdata('post_published', 'Post was uploaded Successfully...');
        //         redirect($_SERVER['HTTP_REFERER']);

        //     }

        // }


    }