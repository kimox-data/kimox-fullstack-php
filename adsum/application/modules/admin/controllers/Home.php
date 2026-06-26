<?php

      class Home extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('home_mdl');
            }

            // Load Home
            public function index()
            {
                $data['title'] = "Home Cotents";
                $data['home_header'] = $this->home_mdl->single_row_table_data('tbl_home_headers');
                $data['features'] = $this->home_mdl->get_home_data('tbl_adsum_features');
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/home', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update home header
            public function update_home_header()
            {

                $this->form_validation->set_rules('home_main_header', 'Home header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $home_header_id = $this->input->post('home_header_id');
                    // Send image for insertion
                    $this->home_mdl->update_home_heaher('tbl_home_headers', 'home_header_id', $home_header_id);
                    redirect(base_url().'admin/home');
                }
            }

            // Update AdSUM features
            public function update_adsum_features(){
                $id = $this->input->post('id');

                $this->form_validation->set_rules('feature_title', 'Feature Title', 'required');
                $this->form_validation->set_rules('feature_description', 'Feature Description', 'required');
                if($this->form_validation->run() === FALSE){
                    die('Both fields should be filled to submit');
                }else{
                    $this->home_mdl->update_adsum_features('tbl_adsum_features', 'feature_id', $id);
                    redirect('admin/home');
                }
            }

            // Update home header image
            public function update_home_header_image($header_image = FALSE)
            {

                // if($this->form_validation->run() === FALSE){
                //     die('Select Image Please');
                // }else{
                    $header_id = $this->input->post('home_header_id');
                    $selected = $this->input->post('img');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/home/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $header_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send image for insertion
                        $this->home_mdl->update_home_header_image('tbl_home_headers', $image, 'home_header_id', $header_id, $selected);
                        redirect(base_url().'admin/home');
                // }
                
            }
      }