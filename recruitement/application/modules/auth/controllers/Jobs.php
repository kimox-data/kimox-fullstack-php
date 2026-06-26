<?php

      class Jobs extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('jobs_mdl');
            }

            // Load jobs
            public function index()
            {
                $data['title'] = "Jobs";
                $data['refresh'] = "auth/jobs";
                $data['jobs_header'] = $this->jobs_mdl->single_row_table_data('tbl_jobs_header');
                $data['jobs'] = $this->jobs_mdl->get_jobs_data('tbl_master_jobs');
                $data['categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/jobs', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update jobs header
            public function update_jobs_header()
            {

                $this->form_validation->set_rules('header_title', 'Page header', 'required');
                $this->form_validation->set_rules('jobs_top_title', 'Top title', 'required');
                $this->form_validation->set_rules('jobs_main_title', 'Main title', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('jobs_header_id');
                    $current_image = $this->input->post('current_image');

                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/jobs/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robijobs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->jobs_mdl->update_jobs_header('tbl_jobs_header', $image, 'jobs_header_id', $id);
                        redirect('auth/jobs');
                }
            }

            // Add jobs data
            public function add_jobs(){

                $this->form_validation->set_rules('job_title', 'Job title', 'required');
                $this->form_validation->set_rules('job_description', 'Job description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/jobs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiJobs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "jobs.png";
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->jobs_mdl->add_jobs('tbl_jobs', $image);
                        redirect('auth/jobs');

                }
            }


            // Update jobs data
            public function update_job(){

                $this->form_validation->set_rules('job_title', 'Job title', 'required');
                $this->form_validation->set_rules('job_description', 'Job description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('job_id');
                    $current_image = $this->input->post('current_image');

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/jobs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiUJobs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $file = "./assets/img/jobs/".$current_image;
                            if(file_exists($file)){
                                unlink($file);
                            }
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }

                        // Send data for insertion
                        $this->jobs_mdl->update_jobs('tbl_jobs', 'job_id', $image, $id);
                        redirect('auth/jobs');

                }
            }


            // Delete blog
            public function delete_job($jobs_id){
                // Delete blog data
                $this->jobs_mdl->delete_job('tbl_jobs', 'job_id', $jobs_id);
                redirect('auth/jobs');
            }

            // Add category data
            public function add_category(){

                $this->form_validation->set_rules('category_name', 'Category Name', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Send data for insertion
                    $this->jobs_mdl->add_category('tbl_job_categories');
                    redirect('auth/jobs');

                }
            }

            // Update category data
            public function update_category(){

                $id = $this->input->post('id');
                $this->form_validation->set_rules('category_name', 'Category Name', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Send data for insertion
                    $this->jobs_mdl->update_category('tbl_job_categories', 'category_id', $id);
                    redirect('auth/jobs');

                }
            }

            // Delete category data
            public function delete_category($category_id){
                $this->jobs_mdl->delete_category('tbl_job_categories', 'category_id', $category_id);
                redirect('auth/jobs');
            }

      }