<?php

      class Vission extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('vission_mdl');
            }

            // Load vission
            public function index()
            {
                $data['title'] = "Vission and Mission";
                $data['vission'] = $this->vission_mdl->get_vission_data('tbl_vission_and_mission'); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/vission', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Add vission here
            public function add_vission()
            {
                $data['title'] = "Add Item";

                $this->form_validation->set_rules('vission_title', 'Item Title', 'required');
                $this->form_validation->set_rules('vission_description', 'Item Description', 'required');

                if($this->form_validation->run() === FALSE){
                    $this->load->view('admin_templates/header', $data);
                    $this->load->view('admin/add_vission', $data);
                    $this->load->view('admin_templates/footer', $data);
                }else{
                    $header_id = $this->input->post('header_id');
                    // Upload vission image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/vission/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "no_image.png";
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];

                        }
                        // Send image for insertion
                        $this->vission_mdl->add_vission('tbl_vission_and_mission', $image);
                        redirect(base_url().'admin/vission');
                }
                

            }

            // Edit vission here
            public function edit_vission($vission_id)
            {
                $data['title'] = "Edit Item";
                $data['vission'] = $this->vission_mdl->get_vission_data('tbl_vission_and_mission', 'vission_id', $vission_id); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/edit_vission', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update vission header
            public function update_vission($vission_image = FALSE)
            {

                $this->form_validation->set_rules('vission_title', 'Item Title', 'required');
                $this->form_validation->set_rules('vission_description', 'Item Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $vission_id = $this->input->post('vission_id');
                    // Upload vission image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/vission/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $vission_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];

                        }
                        // Send image for insertion
                        $this->vission_mdl->update_vission('tbl_vission_and_mission', $image, 'vission_id', $vission_id);
                        redirect(base_url().'admin/vission');
                }
            }


            // Delete row from the db
            public function delete_vission($vission_id)
            {
                $this->vission_mdl->delete_vission('tbl_vission_and_mission', 'vission_id', $vission_id);
                redirect(base_url().'admin/vission');
            }

      }

