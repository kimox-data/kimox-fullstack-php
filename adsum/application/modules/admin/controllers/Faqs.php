<?php

      class Faqs extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('faqs_mdl');
            }

            // Load faqs
            public function index()
            {
                $data['title'] = "faqs Content";
                $data['faqs_header'] = $this->faqs_mdl->single_row_table_data('tbl_faqs_headers'); // Data from single row table
                $data['faqs'] = $this->faqs_mdl->get_faqs_data('tbl_faqs'); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/faqs', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Add faq here
            public function add_faq()
            {
                $data['title'] = "Add Faq";

                $this->form_validation->set_rules('faq_question', 'Question', 'required');
                $this->form_validation->set_rules('faq_answer', 'Answer', 'required');

                if($this->form_validation->run() === FALSE){

                    $this->load->view('admin_templates/header', $data);
                    $this->load->view('admin/add_faq', $data);
                    $this->load->view('admin_templates/footer', $data);

                }else{

                    $result_set = $this->faqs_mdl->add_faq('tbl_faqs');
                    redirect(base_url().'admin/faqs');
                }
                

            }

            // Edit faq here
            public function edit_faq($faq_id)
            {
                $data['title'] = "Edit faq";
                $data['faq'] = $this->faqs_mdl->get_faqs_data('tbl_faqs', 'faq_id', $faq_id); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/edit_faq', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update faq header
            public function update_faqs_header($header_image = FALSE)
            {

                $this->form_validation->set_rules('faqs_header_title', 'Faq Title', 'required');
                $this->form_validation->set_rules('faqs_header', 'Faq Header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $faqs_header_id = $this->input->post('faqs_header_id');
                    // Upload faq image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/faqs/bg/";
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
                        $this->faqs_mdl->update_faqs_header('tbl_faqs_headers', $image, 'faqs_header_id', $faqs_header_id);
                        redirect(base_url().'admin/faqs');
                }
            }

            // Update faq data
            public function update_faq()
            {
                $this->form_validation->set_rules('faq_question', 'Question', 'required');
                $this->form_validation->set_rules('faq_answer', 'Answer', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $faq_id = $this->input->post('faq_id');
                    // Send image for insertion
                    $this->faqs_mdl->update_faq('tbl_faqs', 'faq_id', $faq_id);
                    redirect(base_url().'admin/faqs');
                }
            }

            // Delete row from the db
            public function delete_faq($faq_id)
            {
                $this->faqs_mdl->delete_faq('tbl_faqs', 'faq_id', $faq_id);
                redirect(base_url().'admin/faqs');
            }

      }

