<?php

      class Contact extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('contact_mdl');
                $this->load->database();
            }

            // Load contact_us
            public function index()
            {
                $data['title'] = "Contact";
                $data['refresh'] = "auth/contact";
                $data['contact_header'] = $this->contact_mdl->single_row_table_data('tbl_contact_header');
                $data['contact'] = $this->contact_mdl->single_row_table_data('tbl_page_contacts');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/contact', $data);
                $this->load->view('auth_templates/footer', $data);
            }


            // Update contact header
            public function update_contact_header()
            {

                $this->form_validation->set_rules('main_header', 'Main title', 'required');
                $this->form_validation->set_rules('address_title', 'Address title', 'required');
                $this->form_validation->set_rules('phones_title', 'Phones title', 'required');
                $this->form_validation->set_rules('emails_title', 'Emails title', 'required');
                $this->form_validation->set_rules('contact_form_top_header', 'Form top header ', 'required');
                $this->form_validation->set_rules('contact_form_main_header', 'Form main header', 'required');
                $this->form_validation->set_rules('contact_form_button_text', 'Button text', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('id');
                    $current_image = $this->input->post('current_image');
                    // Upload contact image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/contact/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robicontact.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send image for insertion
                        $this->contact_mdl->update_contact_header('tbl_contact_header', $image, 'contact_header_id', $id);
                        redirect('auth/contact');
                }
                
            }


            // Update contact content
            public function update_contact_content()
            {

                $id = $this->input->post('id');
                $current_image = $this->input->post('current_image');

                // Upload contact image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/contact/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robicontact.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die($image);
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die($image);
                    }

                    $content = array(
                        'phone_1' => $this->input->post('phone_1'),
                        'phone_2' => $this->input->post('phone_2'),
                        'phone_3' => $this->input->post('phone_3'),
                        'phone_4' => $this->input->post('phone_4'),
                        'phone_5' => $this->input->post('phone_5'),
                        'phone_6' => $this->input->post('phone_6'),
                        'phone_7' => $this->input->post('phone_7'),
                        'phone_8' => $this->input->post('phone_8'),
                        'phone_9' => $this->input->post('phone_9'),
                        'phone_10' => $this->input->post('phone_10'),
                        'email_1' => $this->input->post('email_1'),
                        'email_2' => $this->input->post('email_2'),
                        'email_3' => $this->input->post('email_3'),
                        'email_4' => $this->input->post('email_4'),
                        'email_5' => $this->input->post('email_5'),
                        'email_6' => $this->input->post('email_6'),
                        'email_7' => $this->input->post('email_7'),
                        'email_8' => $this->input->post('email_8'),
                        'email_9' => $this->input->post('email_9'),
                        'email_10' => $this->input->post('email_10'),
                        'address_1' => $this->input->post('address_1'),
                        'address_2' => $this->input->post('address_2'),
                        'address_3' => $this->input->post('address_3'),
                        'address_4' => $this->input->post('address_4'),
                        'address_5' => $this->input->post('address_5'),
                        'address_6' => $this->input->post('address_6'),
                        'whatsapp_number_1' => $this->input->post('whatsapp_number_1'),
                        'whatsapp_number_2' => $this->input->post('whatsapp_number_2'),
                        'whatsapp_number_3' => $this->input->post('whatsapp_number_2'),
                        'whatsapp_1_message' => $this->input->post('whatsapp_1_message'),
                        'whatsapp_2_message' => $this->input->post('whatsapp_2_message'),
                        'whatsapp_3_message' => $this->input->post('whatsapp_3_message'),
                        'facebook_1' => $this->input->post('facebook_1'),
                        'facebook_2' => $this->input->post('facebook_2'),
                        'youtube_1' => $this->input->post('youtube_1'),
                        'youtube_2' => $this->input->post('youtube_2'),
                        'linkedin_1' => $this->input->post('linkedin_1'),
                        'linkedin_2' => $this->input->post('linkedin_2'),
                        'twitter_1' => $this->input->post('twitter_1'),
                        'twitter_2' => $this->input->post('twitter_2'),
                        'contact_image' => $image,
                    );
                    // Send image for insertion
                    $this->contact_mdl->update_contact_content('tbl_page_contacts', $content, 'page_contacts_id', $id);
                    redirect('auth/contact');
            
            }

            // Load messages
            public function messages(){
                $data['title'] = "Contact Messages";
                $data['refresh'] = "auth/contact/messages";
                $data['messages'] = $this->contact_mdl->contact_messages('tbl_contact_messages');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/contact_messages', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Delete contact messages
            public function delete_contact_messages(){
                $selected_messages = $this->input->post('msg');
                $column_name = $this->input->post('column_name');
                $table_name = "tbl_contact_messages";

                if($selected_messages){
                    $this->db->where_in($column_name, $selected_messages);
                    $this->db->delete($table_name);
                }
                // else{
                //     die('No message selected');
                // }
                // $this->contact_mdl->delete_contact_messages('tbl_contact_messages', $column_name, $selected_messages);
                redirect('auth/contact/messages');
            }

            // Delete message
            public function delete_message($message_id){
                $this->contact_mdl->delete_message('tbl_contact_messages', 'message_id', $message_id);
                redirect('auth/contact/messages');
            }

      }