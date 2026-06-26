<?php

    class Services extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('auth_services_mdl');
        }


        // Load service
        public function index(){
            $data['title'] = "services";

            $data['services'] = $this->auth_services_mdl->get_services_data('tbl_services');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('services/services', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load service
        public function service_view($service_id){
            $data['title'] = "services: service View";

            $data['service'] = $this->auth_services_mdl->get_services_data('tbl_services', 'service_id', $service_id);
            // $data['main_services'] = $this->auth_services_mdl->get_services_data('tbl_services');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('services/service_view', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Add services 
        public function service_add($add = FALSE){

            if($add === FALSE){
                $data['title'] = "Services: Add service";
                
                $data['main_services'] = $this->auth_services_mdl->get_services_data('tbl_services');

                $this->load->view('dev_templates/header', $data);
                $this->load->view('services/service_add', $data);
                $this->load->view('dev_templates/footer', $data);

            }else{
            // Upload service image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./assets/images/services/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devServiceIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = 'noImage.png';
                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_services_mdl->service_add('tbl_services', $image);
                redirect('auth/services');
            }
        }


        // Update services 
        public function service_update($service_id){

            // $service_id = $this->input->post('service_id');
            $current_image = $this->input->post('img');
            // Upload service image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./assets/images/services/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devServiceIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = $current_image;
                }else{
                    $file = "./assets/images/services/".$current_image;
                    if(file_exists($file)){
                        unlink($file);
                    }
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_services_mdl->service_update('tbl_services', $image, 'service_id', $service_id);
                redirect('auth/services');
        }

        // Delete services post 
        public function service_delete($service_id, $current_image){
            $file = "./assets/images/services/".$current_image;
            if(file_exists($file)){
                unlink($file);
            }
            $data['deleted_id'] = $this->auth_services_mdl->service_delete('tbl_services', 'service_id', $service_id);
            redirect('auth/services');
        }

    }