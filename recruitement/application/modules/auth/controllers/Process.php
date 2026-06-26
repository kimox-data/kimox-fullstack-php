<?php

    class Process extends Rec{

        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('process_mdl');
        }

        // Load process
        public function index()
        {
            $data['title'] = "Our process";
            $data['refresh'] = "auth/process";
            $data['process_header'] = $this->process_mdl->single_row_table_data('tbl_process_header');
            $data['process'] = $this->process_mdl->get_process_data('tbl_process');
            
            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/process', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update process header
        public function update_process_header()
        {

            $this->form_validation->set_rules('header_title', 'Page header', 'required');
            $this->form_validation->set_rules('process_top_title', 'Process top title', 'required');
            $this->form_validation->set_rules('process_main_title', 'Process main title', 'required');
            $this->form_validation->set_rules('process_description', 'Process description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                $id = $this->input->post('process_header_id');
                $current_image = $this->input->post('current_image');

                // Upload process image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/process/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiprocess.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->process_mdl->update_process_header('tbl_process_header', $image, 'process_header_id', $id);
                    redirect('auth/process');
            }
        }

        // Add process data
        public function add_process(){

            $this->form_validation->set_rules('process_title', 'Members name', 'required');
            $this->form_validation->set_rules('process_description', 'Members rol', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // $id = $this->input->post('process_header_id');
                // $current_image = $this->input->post('current_image');

                // Upload blog image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/process/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiprocess.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "process.png";
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->process_mdl->add_process('tbl_process', $image);
                    redirect('auth/process');

            }
        }


        // Update process data
        public function update_process(){

            $this->form_validation->set_rules('process_title', 'Members name', 'required');
            $this->form_validation->set_rules('process_description', 'Members rol', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                $id = $this->input->post('process_id');
                $current_image = $this->input->post('current_image');

                // Upload process image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/process/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiprocess.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->process_mdl->update_process('tbl_process', $image, 'process_id', $id);
                    redirect('auth/process');

            }
        }


        // Delete process
        public function delete_process($process_id){
            // Delete blog data
            $this->process_mdl->delete_process('tbl_process', 'process_id', $process_id);
            redirect('auth/process');
        }

    }