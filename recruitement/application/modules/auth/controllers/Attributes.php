<?php

    class Attributes extends Rec{

        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('attributes_mdl');
        }

        // Load attributes
        public function index()
        {
            $data['title'] = "Our Attributes";
            $data['refresh'] = "auth/attributes";
            $data['attributes_header'] = $this->attributes_mdl->single_row_table_data('tbl_attribute_header');
            $data['attributes'] = $this->attributes_mdl->get_attributes_data('tbl_attributes');
            
            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/attributes', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update attributes header
        public function update_attributes_header()
        {

            $this->form_validation->set_rules('header_title', 'Page header', 'required');
            $this->form_validation->set_rules('attribute_top_title', 'Attributes top title', 'required');
            $this->form_validation->set_rules('attribute_main_title', 'Attributes main title', 'required');
            $this->form_validation->set_rules('attribute_description', 'Attributes description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                $id = $this->input->post('attribute_header_id');
                $current_image = $this->input->post('current_image');

                // Upload attributes image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/attributes/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiAttributes.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                    }else{
                        $file = "./assets/img/attributes/bg/".$current_image;
                        if(file_exists($file)){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->attributes_mdl->update_attributes_header('tbl_attribute_header', $image, 'attribute_header_id', $id);
                    redirect('auth/attributes');
            }
        }

        // Add attributes data
        public function add_attribute(){

            $this->form_validation->set_rules('attribute_title', 'Attribute Title', 'required');
            $this->form_validation->set_rules('attribute_description', 'Attribute Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // Upload blog image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/attributes/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiAttributes.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "attributes.png";
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->attributes_mdl->add_attribute('tbl_attributes', $image);
                    redirect('auth/attributes');

            }
        }


        // Update attributes data
        public function update_attribute(){

            $this->form_validation->set_rules('attribute_title', 'Attribute Title', 'required');
            $this->form_validation->set_rules('attribute_description', 'Attribute Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                $id = $this->input->post('attribute_id');
                $current_image = $this->input->post('current_image');

                // Upload attributes image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/attributes/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiattributes.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                    }else{
                        $file = "./assets/img/attributes/".$current_image;
                        if(file_exists($file)){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                    }
                    // Send data for insertion
                    $this->attributes_mdl->update_attribute('tbl_attributes', $image, 'attribute_id', $id);
                    redirect('auth/attributes');

            }
        }


        // Delete attributes
        public function delete_attribute($attribute_id, $attribute_image = FALSE){
            // Delete attribute data
            $file = "./assets/img/attributes/".$attribute_image;
            if(file_exists($file)){
                unlink($file);
            }
            // else{
            //     die('This item has no image');
            // }
            $this->attributes_mdl->delete_attribute('tbl_attributes', 'attribute_id', $attribute_id);
            redirect('auth/attributes');
        }

    }