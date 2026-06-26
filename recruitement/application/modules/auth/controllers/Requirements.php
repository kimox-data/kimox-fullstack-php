<?php

      class Requirements extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('requirements_mdl');
            }

            // Load about_us
            public function index()
            {
                $data['title'] = "Requirements & Benefits";
                $data['refresh'] = "auth/requirements";
                $data['header'] = $this->requirements_mdl->single_row_table_data('tbl_requirements_header');
                $data['requirements'] = $this->requirements_mdl->get_about_us_data('tbl_requirements');
                $data['benefits'] = $this->requirements_mdl->get_about_us_data('tbl_benefits');
                $data['offers'] = $this->requirements_mdl->get_about_us_data('tbl_offers');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/requirements', $data);
                $this->load->view('auth_templates/footer', $data);
            }


            // Update about header
            public function update_header()
            {

                $this->form_validation->set_rules('main_title', 'Main header', 'required');
                $this->form_validation->set_rules('requirements_title', 'Requirements header', 'required');
                $this->form_validation->set_rules('benefits_title', 'Benefits header', 'required');
                $this->form_validation->set_rules('offers_title', 'Offers header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('id');
                    $current_image = $this->input->post('current_image');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/requirements/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robirequi.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send image for insertion
                        $this->requirements_mdl->update_header('tbl_requirements_header', $image, 'requirement_header_id', $id);
                        redirect('auth/requirements');
                }
                
            }

            // Add item
            public function add_item()
            {
                $table = $this->input->post('table');
                $column = $this->input->post('column');
                $item = $this->input->post('item');
                // Send data for insertion
                $this->requirements_mdl->add_item($table, $column, $item);
                redirect('auth/requirements');
            }

            // Update item
            public function update_item()
            {
                $table = $this->input->post('table');
                $id = $this->input->post('id');
                $caller = $this->input->post('caller');
                $column = $this->input->post('column');
                $item = $this->input->post('item');
                // Send data for insertion
                $this->requirements_mdl->update_item($table, $column, $id, $caller, $item);
                redirect('auth/requirements');
            }

            // Delete item
            public function delete_item($table_name, $column_name, $id)
            {
                $table = "tbl_".$table_name;
                $column = $column_name."_id";
                $this->requirements_mdl->delete_item($table, $column, $id);
                redirect('auth/requirements');
            }


      }