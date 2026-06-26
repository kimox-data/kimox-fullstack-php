<?php

      class Places extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('places_mdl');
            }

            // Load team
            public function index()
            {
                $data['title'] = "Places";
                $data['refresh'] = "auth/places";
                $data['header'] = $this->places_mdl->single_row_table_data('tbl_places_header');
                $data['places'] = $this->places_mdl->get_places_data('tbl_places');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/places', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update team header
            public function update_places_header()
            {

                $this->form_validation->set_rules('main_header', 'Main header', 'required');
                $this->form_validation->set_rules('sub_header', 'Sub header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('places_header_id');
                    $current_image = $this->input->post('current_image');

                    // Upload places image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/places/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiplace.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->places_mdl->update_places_header('tbl_places_header', $image, 'places_header_id', $id);
                        redirect('auth/places');
                }
            }

            // Add place data
            public function add_place(){

                $this->form_validation->set_rules('place_title', 'Place name', 'required');
                $this->form_validation->set_rules('place_description', 'Place description', 'required');
                $this->form_validation->set_rules('place_button_text', 'Batton text', 'required');
                $this->form_validation->set_rules('date_created', 'Date', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Upload place image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/places/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiplace.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "place.png";
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->places_mdl->add_place('tbl_places', $image);
                        redirect('auth/places');

                }
            }


            // Update place data
            public function update_place(){

                $this->form_validation->set_rules('place_title', 'Place name', 'required');
                $this->form_validation->set_rules('place_description', 'Place description', 'required');
                $this->form_validation->set_rules('place_button_text', 'Batton text', 'required');
                $this->form_validation->set_rules('date_created', 'Date', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('place_id');
                    $current_image = $this->input->post('current_image');

                    // Upload place image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/places/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiplace.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->places_mdl->update_place('tbl_places', $image, 'place_id', $id);
                        redirect('auth/places');

                }
            }


            // Delete place
            public function delete_place($place_id, $place_image){
                // Delete place data
                $file = "./assets/img/places/".$place_image;
                if(file_exists($file)):
                    unlink($file);
                endif;
                // die($file);
                $this->places_mdl->delete_place('tbl_places', 'place_id', $place_id);
                redirect('auth/places');
            }

      }