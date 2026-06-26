<?php

      class About extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('about_mdl');
            }

            // Load about_us
            public function index()
            {
                $data['title'] = "about_us Cotents";
                $data['about'] = $this->about_mdl->single_row_table_data('tbl_about_us');
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/about', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update about no image
            public function update_about_no_image()
            {

                $this->form_validation->set_rules('about_us_title', 'About Us Title', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $about_id = $this->input->post('about_id');
                    // Send image for insertion
                    $this->about_mdl->update_about_no_image('tbl_about_us', 'about_id', $about_id);
                    redirect(base_url().'admin/about');
                }
            }

            // Update about_us header image
            public function update_about_file($about_file = FALSE)
            {

                // if($this->form_validation->run() === FALSE){
                //     die('Select Image Please');
                // }else{
                    $about_id = $this->input->post('about_id');
                    $selected = $this->input->post('img');
                    $path = $this->input->post('path');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = $path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|mp4|m4v|mpeg|mov|3gp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $file = $about_file;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $file = $config['file_name'];
                        }
                        // Send image for insertion
                        $this->about_mdl->update_about_file('tbl_about_us', $file, 'about_id', $about_id, $selected);
                        redirect(base_url().'admin/about');
                // }
                
            }
      }