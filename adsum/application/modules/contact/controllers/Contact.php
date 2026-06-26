<?php

      class Contact extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('contact_mdl');
            }

            // load contact
            public function index(){
                $data['metas'] = $this->contact_mdl->get_contact_data_single_row('tbl_adsum_settings');

                $data['contacts'] = $this->contact_mdl->get_contact_data_single_row('tbl_contacts');
                $data['contact_headers'] = $this->contact_mdl->get_contact_data_single_row('tbl_contact_headers');
                $data['home_services'] = $this->contact_mdl->get_contact_data('tbl_services');
                $data['home_blogs'] = $this->contact_mdl->get_contact_data('tbl_blogs');
                $data['countries'] = $this->contact_mdl->get_contact_data('tbl_countries');
                $data['title'] = $data['contact_headers']['contact_header_title'];

                $data['selected_catch'] = $this->contact_mdl->suffled_data();

                $this->load->view('templates/header', $data);
                $this->load->view('contact', $data);
                $this->load->view('templates/footer', $data);
            }

            // Send Contact message here
            public function send_contact_message(){
                $human_catch = $this->input->post('human_catch');
                $catch = $this->input->post('catch');

                if($human_catch === $catch){
                    $this->contact_mdl->send_contact_message('tbl_contact_messages');
                    $this->session->set_flashdata('message_sent', 'Your message was sent successfully...');
                    redirect('contact');
                }else{
                    $this->session->set_flashdata('message_not_sent', 'Text entered does not match the text in image...');
                    redirect('contact');
                }

            }
      }