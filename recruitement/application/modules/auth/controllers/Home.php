<?php

      class Home extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('home_mdl');
            }

            // Load Home
            public function index()
            {
                $data['title'] = "Home";
                $data['refresh'] = "auth/home";
                $data['home_header'] = $this->home_mdl->single_row_table_data('tbl_home_header');
                $data['why_choose_us'] = $this->home_mdl->single_row_table_data('tbl_why_choose_us_headers');

                $data['choose_us'] = $this->home_mdl->get_home_data('tbl_why_choose_us');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/home', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update home header
            public function update_home_header()
            {

                $this->form_validation->set_rules('home_top_header', 'Top header', 'required');
                $this->form_validation->set_rules('home_main_header', 'Main header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $home_header_id = $this->input->post('home_header_id');
                    $current_image = $this->input->post('current_image');

                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/home/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robric.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->home_mdl->update_home_header('tbl_home_header', $image, 'home_header_id', $home_header_id);
                        redirect('auth/home');
                }
            }

            // Update home data
            public function update_home(){

                $this->form_validation->set_rules('choose_top_header', 'Top header', 'required');
                $this->form_validation->set_rules('choose_main_header', 'Main header', 'required');
                $this->form_validation->set_rules('choose_rolling_text', 'Animated text', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('choose_us_header_id');
                    // Send data for insertion
                    $this->home_mdl->update_home('tbl_why_choose_us_headers', 'choose_us_header_id', $id);
                    redirect('auth/home');
                }
            }

            // Update home sections
            public function update_home_sections()
            {

                $this->form_validation->set_rules('item_title', 'Title', 'required');
                $this->form_validation->set_rules('item_description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $item_image = $this->input->post('item_image');
                    $item_id = $this->input->post('choose_us_id');

                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/choose_us/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robric.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $item_image;
                            // die('Not Selected');
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die('Selected');
                        }
                        // Send data for insertion
                        $this->home_mdl->update_home_sections('tbl_why_choose_us', $image, 'choose_us_id', $item_id);
                        redirect('auth/home');
                }
            }

      }