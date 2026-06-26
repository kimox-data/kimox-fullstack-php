<?php

      class Contact extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('contact_mdl');
            }

            // Load contact
            public function index()
            {
                $data['title'] = "Contact Cotents";
                $data['contact_header'] = $this->contact_mdl->single_row_table_data('tbl_contact_headers');
                $data['contacts'] = $this->contact_mdl->single_row_table_data('tbl_contacts');
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/contact', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update contact header
            public function update_contact_header($header_image = FALSE)
            {

                $this->form_validation->set_rules('contact_header_title', 'Contact Title', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $contact_header_id = $this->input->post('contact_header_id');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/contact/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'smx.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $header_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];

                        }
                        // Send image for insertion
                        $this->contact_mdl->update_contact_heaher('tbl_contact_headers', $image, 'contact_header_id', $contact_header_id);
                        redirect(base_url().'admin/contact');
                }
            }

            // Update company contacts
            public function update_contacts($contact_id){
                $this->contact_mdl->update_contacts('tbl_contacts', 'contact_id', $contact_id);
                redirect(base_url().'admin/contact');
            }

            // Contact Messages
            public function contact_messages(){
                $data['title'] = "Messages";
                $data['contact_messages'] = array_reverse($this->contact_mdl->get_all_messages_nomaly('tbl_contact_messages'));

                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/contact_messages', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Read contact message
            public function read_contact_message($contact_message_id){
                $this->mark_message_as_read($contact_message_id);
                $data['contact_messages'] = array_reverse($this->contact_mdl->get_all_messages_nomaly('tbl_contact_messages'));
                $data['message'] = $this->contact_mdl->get_all_messages_nomaly('tbl_contact_messages', 'contact_message_id', $contact_message_id);
                $data['title'] = "Sender : ".$data['message']['name'];

                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/read_contact_message', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Mark message as reed
            public function mark_message_as_read($contact_message_id){
                $this->contact_mdl->mark_message_as_read('tbl_contact_messages', 'contact_message_id', $contact_message_id, 1);
                return true;
            }

            // Delete contact message
            public function delete_selected_contact_message($contact_message_id){
                $this->contact_mdl->delete_selected_contact_message('tbl_contact_messages', 'contact_message_id', $contact_message_id);
                redirect(base_url().'admin/contact/contact_messages');
            }

            // Delete all contact messages
            public function delete_all_contact_messages(){
                $this->contact_mdl->delete_all_contact_messages('tbl_contact_messages');
                redirect(base_url().'admin/contact/contact_messages');
            }
      }