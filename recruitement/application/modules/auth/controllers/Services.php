<?php

    class Services extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('services_mdl');
        }

        // Load services
        public function index(){
            $data['title'] = "Our Services";
            $data['refresh'] = "auth/services";
            $data['services_header'] = $this->services_mdl->get_single_row_data('tbl_services_header');
            $data['services'] = $this->services_mdl->get_all_services_data('tbl_services');

            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/services', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update services header
        public function update_services_header()
        {

            $this->form_validation->set_rules('header_title', 'Page title', 'required');
            $this->form_validation->set_rules('services_top_title', 'Top header', 'required');
            $this->form_validation->set_rules('services_main_title', 'Main header', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('id');
                $current_image = $this->input->post('current_image');

                // Upload service image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/services/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiservices.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->services_mdl->update_services_header('tbl_services_header', $image, 'service_header_id', $id);
                    redirect('auth/services');
            }
            
        }

        // Add service
        public function add_service()
        {

            $this->form_validation->set_rules('service_title', 'Service title', 'required');
            $this->form_validation->set_rules('service_description', 'Service Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // Upload service image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/services/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiservices.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "service.png";
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->services_mdl->add_service('tbl_services', $image);
                    redirect('auth/services');
            }
            
        }

        // Update services
        public function update_service()
        {

            $this->form_validation->set_rules('service_title', 'Service title', 'required');
            $this->form_validation->set_rules('service_description', 'Service Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('service_id');
                $current_image = $this->input->post('current_image');

                // Upload service image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/services/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiservices.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->services_mdl->update_service('tbl_services', $image, 'service_id', $id);
                    redirect('auth/services');
            }
            
        }

        // Delete service
        public function delete_services($service_id){
            $this->services_mdl->delete_services('tbl_services', 'service_id', $service_id);
            redirect('auth/services');
        }
    }